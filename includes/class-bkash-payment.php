<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RD_Bkash_Payment {

    private $base_url;
    private $username;
    private $password;
    private $app_key;
    private $app_secret;

    public function __construct() {
        $opt = get_option('rd_settings', []);
        
        $this->username   = $opt['bkash_username'] ?? '';
        $this->password   = $opt['bkash_password'] ?? '';
        $this->app_key    = $opt['bkash_app_key'] ?? '';
        $this->app_secret = $opt['bkash_app_secret'] ?? '';
        
        $mode = isset($opt['bkash_mode']) ? $opt['bkash_mode'] : 'sandbox';
        
        $this->base_url = ($mode == 'live') 
            ? 'https://tokenized.pay.bka.sh/v1.2.0-beta/tokenized' 
            : 'https://tokenized.sandbox.bka.sh/v1.2.0-beta/tokenized';

        add_action('init', [$this, 'handle_donation_submission']);
        add_action('init', [$this, 'handle_bkash_callback']);
    }

    /**
     * Helper: Get Smart Redirect URL (Full or Relative)
     */
    private function get_smart_url($url) {
        if ( empty($url) ) {
            return home_url('/');
        } elseif ( strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0 ) {
            return $url;
        } else {
            return home_url($url);
        }
    }

    public function handle_donation_submission() {
        if ( isset($_POST['rd_submit_donation']) ) {
            
            if ( !isset($_POST['payment_method']) || $_POST['payment_method'] !== 'bkash' ) return;

            $raw_amount = isset($_POST['rd_amount']) ? sanitize_text_field($_POST['rd_amount']) : 0;
            $name       = isset($_POST['rd_name']) ? sanitize_text_field($_POST['rd_name']) : '';
            $phone      = isset($_POST['rd_phone']) ? sanitize_text_field($_POST['rd_phone']) : '';
            $email      = isset($_POST['rd_email']) ? sanitize_email($_POST['rd_email']) : '';
            $fund_id    = isset($_POST['rd_fund_id']) ? intval($_POST['rd_fund_id']) : 0;

            $amount = number_format((float)$raw_amount, 2, '.', '');
            if ( $amount < 1 ) wp_die('Invalid Amount');

            $invoice_no = 'RD-' . uniqid(); 

            global $wpdb;
            $table = $wpdb->prefix . 'royal_donations';
            
            // 1. Insert Initial Record
            $wpdb->insert($table, [
                'invoice_no'     => $invoice_no,
                'fund_id'        => $fund_id,
                'donor_name'     => $name,
                'phone'          => $phone,
                'email'          => $email,
                'amount'         => $amount,
                'payment_method' => 'bkash',
                'status'         => 'pending',
                'created_at'     => current_time('mysql')
            ]);

            $token = $this->grant_token();
            
            if ($token) {
                $callback_url = home_url('/?rd_bkash=callback');
                
                // 2. Create Payment
                $create_response = $this->create_payment($token, $amount, $invoice_no, $callback_url);

                if (isset($create_response['bkashURL'])) {
                    
                    // [FIX] Save paymentID in trx_id column temporarily to track status later
                    $paymentID = $create_response['paymentID'];
                    $wpdb->update($table, 
                        ['trx_id' => $paymentID], 
                        ['invoice_no' => $invoice_no]
                    );

                    wp_redirect($create_response['bkashURL']);
                    exit;
                } else {
                    wp_die('Create Failed: ' . ($create_response['message'] ?? 'Error'));
                }
            } else {
                wp_die('Token Failed');
            }
        }
    }

    public function handle_bkash_callback() {
        if (isset($_GET['rd_bkash']) && $_GET['rd_bkash'] == 'callback') {
            
            $opt = get_option('rd_settings', []);
            $cancel_url_base = !empty($opt['cancel_url']) ? $opt['cancel_url'] : '/';
            $success_url_base = !empty($opt['redirect_url']) ? $opt['redirect_url'] : '/thanks';
            
            $paymentID = $_GET['paymentID'] ?? null;
            $status    = $_GET['status'] ?? null;

            // --- Case 1: Success ---
            if ($status === 'success' && $paymentID) {
                $token = $this->grant_token();
                if ($token) {
                    $execute_res = $this->execute_payment($token, $paymentID);

                    if (isset($execute_res['transactionStatus']) && $execute_res['transactionStatus'] === 'Completed') {
                        
                        global $wpdb;
                        $table = $wpdb->prefix . 'royal_donations';
                        $trxID = $execute_res['trxID'];
                        $invoice_no = $execute_res['merchantInvoiceNumber'];

                        // Update Status to Completed & Save Real TrxID
                        $wpdb->update($table, 
                            [ 'status' => 'completed', 'trx_id' => $trxID ],
                            [ 'invoice_no' => $invoice_no ]
                        );

                        // Email & Fund Update Logic
                        $donation = $wpdb->get_row("SELECT * FROM $table WHERE invoice_no = '$invoice_no'");
                        if ($donation) {
                            $this->process_successful_donation($donation, $trxID, $opt);
                            
                            // Redirect to Success URL
                            $redirect_to = $this->get_smart_url($success_url_base);
                            wp_redirect($redirect_to);
                            exit;
                        }

                    } else {
                        // Execution Failed (e.g. Insufficient Balance)
                        // Update DB to Failed
                        $this->update_status_by_payment_id($paymentID, 'failed');
                        
                        $redirect_to = $this->get_smart_url($cancel_url_base);
                        wp_redirect(add_query_arg('status', 'failed', $redirect_to));
                        exit;
                    }
                }
            } 
            // --- Case 2: Cancel or Failure (Wrong PIN etc.) ---
            else {
                // Map bKash status to our DB status
                $db_status = ($status === 'failure') ? 'failed' : 'cancelled';
                
                // Update DB Status using paymentID
                if ($paymentID) {
                    $this->update_status_by_payment_id($paymentID, $db_status);
                }

                // Redirect to Cancel URL
                $redirect_to = $this->get_smart_url($cancel_url_base);
                wp_redirect(add_query_arg('status', $db_status, $redirect_to));
                exit;
            }
        }
    }

    /**
     * Helper: Update Status by Payment ID (Stored in trx_id col initially)
     */
    private function update_status_by_payment_id($paymentID, $status) {
        global $wpdb;
        $table = $wpdb->prefix . 'royal_donations';
        $wpdb->query( $wpdb->prepare(
            "UPDATE $table SET status = %s WHERE trx_id = %s AND status = 'pending'",
            $status, $paymentID
        ));
    }

    /**
     * Helper: Process Email & Fund Updates
     */
    private function process_successful_donation($donation, $trxID, $opt) {
        $cpt_title = 'General Donation';
        $notify_email = '';

        if ($donation->fund_id > 0) {
            $current_raised = (float) get_post_meta($donation->fund_id, '_rd_fund_raised', true);
            update_post_meta($donation->fund_id, '_rd_fund_raised', $current_raised + $donation->amount);
            
            $cpt_title = get_the_title($donation->fund_id);
            $notify_email = get_post_meta($donation->fund_id, '_rd_fund_notification_email', true);
        }

        if ( empty($notify_email) ) {
            $notify_email = $opt['company_email'] ?? get_option('admin_email');
        }

        if ( !empty($notify_email) ) {
            $subject = "New Donation Received: " . $donation->amount;
            $message = "You received a new donation of {$donation->amount} from {$donation->donor_name}.\nTrxID: {$trxID}";
            wp_mail($notify_email, $subject, $message);
        }

        if ( !empty($donation->email) ) {
            $template = !empty($opt['email_template']) ? $opt['email_template'] : '';
            if ( empty($template) ) {
                $template = "You just made a contribution!\nAssalamualaikum DONORNAME,\nThank you for your donation with amount of AMOUNT BDT for CPTTITLE.\n\nCOMPANYNAME";
            }

            $placeholders = [
                'DONORNAME'      => $donation->donor_name,
                'CPTTITLE'       => $cpt_title,
                'AMOUNT'         => $donation->amount,
                'COMPANYNAME'    => $opt['company_name'] ?? get_bloginfo('name'),
                'COMPANYADDRESS' => $opt['address'] ?? '',
                'COMPANYCONTACT' => $opt['contact_number'] ?? '',
            ];
            foreach ($placeholders as $key => $value) {
                $template = str_replace($key, $value, $template);
            }
            $headers = array('Content-Type: text/html; charset=UTF-8');
            wp_mail($donation->email, 'Donation Confirmation', nl2br($template), $headers);
        }
    }

    // --- API Methods ---
    private function grant_token() {
        $existing_token = get_transient('rd_bkash_token');
        if ($existing_token) return $existing_token;

        $url = $this->base_url . '/checkout/token/grant';
        $headers = [ 'Content-Type' => 'application/json', 'username' => $this->username, 'password' => $this->password ];
        $body = [ 'app_key' => $this->app_key, 'app_secret' => $this->app_secret ];

        $response = wp_remote_post($url, [ 'headers' => $headers, 'body' => json_encode($body), 'timeout' => 30 ]);
        if (is_wp_error($response)) return false;

        $body = json_decode(wp_remote_retrieve_body($response), true);
        if (isset($body['id_token']) && !empty($body['id_token'])) {
            set_transient('rd_bkash_token', $body['id_token'], 50 * MINUTE_IN_SECONDS);
            return $body['id_token'];
        }
        return false;
    }

    private function create_payment($token, $amount, $invoice_no, $callback_url) {
        $url = $this->base_url . '/checkout/create';
        $headers = [ 'Content-Type' => 'application/json', 'Authorization' => $token, 'X-APP-Key' => $this->app_key ];
        $body = [
            'mode' => '0011', 'payerReference' => 'Donation', 'callbackURL' => $callback_url,
            'amount' => $amount, 'currency' => 'BDT', 'intent' => 'sale', 'merchantInvoiceNumber' => $invoice_no
        ];
        
        $response = wp_remote_post($url, [ 'headers' => $headers, 'body' => json_encode($body, JSON_UNESCAPED_SLASHES), 'timeout' => 30 ]);
        if (is_wp_error($response)) return ['status' => 'error', 'message' => $response->get_error_message()];
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        if (isset($body['paymentID']) && isset($body['bkashURL'])) {
            return [ 'paymentID' => $body['paymentID'], 'bkashURL' => $body['bkashURL'] ];
        } else {
            return ['status' => 'error', 'message' => $body['statusMessage'] ?? 'Failed'];
        }
    }

    private function execute_payment($token, $paymentID) {
        $url = $this->base_url . '/checkout/execute';
        $headers = [ 'Content-Type' => 'application/json', 'Authorization' => $token, 'X-APP-Key' => $this->app_key ];
        $body = [ 'paymentID' => $paymentID ];

        $response = wp_remote_post($url, [ 'headers' => $headers, 'body' => json_encode($body), 'timeout' => 30 ]);
        if (is_wp_error($response)) return ['status' => 'error', 'message' => $response->get_error_message()];

        return json_decode(wp_remote_retrieve_body($response), true);
    }
}