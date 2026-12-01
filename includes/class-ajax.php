<?php
class RD_Ajax {

    public function __construct() {
        add_action('wp_ajax_rd_submit', [$this,'submit']);
        add_action('wp_ajax_nopriv_rd_submit', [$this,'submit']);
    }

    public function submit() {
        check_ajax_referer('rd_nonce');

        global $wpdb;
        $table = $wpdb->prefix.'royal_donations';

        $wpdb->insert($table, [
            'fund_id' => intval($_POST['fund_id']),
            'amount' => floatval($_POST['amount']),
            'trx_id' => sanitize_text_field($_POST['trx_id']),
            'donor_name' => sanitize_text_field($_POST['donor_name']),
            'phone' => sanitize_text_field($_POST['phone']),
            'email' => sanitize_email($_POST['email']),
            'payment_method' => 'bkash'
        ]);

        RD_Mailer::admin_notice($_POST['fund_id']);

        wp_send_json_success(['msg'=>'Donation submitted']);
    }
}
