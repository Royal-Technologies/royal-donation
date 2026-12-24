<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RD_Settings {

    public static function render() {
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );
        wp_enqueue_media();

        $saved = false;
        if ( isset( $_POST['rd_save'] ) ) {
            $new_settings = isset($_POST['rd']) ? $_POST['rd'] : [];
            $existing_settings = get_option('rd_settings', []);
            $settings = array_merge($existing_settings, $new_settings);
            
            if(isset($_POST['rd']['email_template'])) {
                $settings['email_template'] = wp_kses_post($_POST['rd']['email_template']);
            }

            update_option( 'rd_settings', $settings );
            $saved = true;
        }

        $opt = get_option( 'rd_settings', [] );
        $bkash_enabled = !empty($opt['bkash_enable']);
        $mode = $opt['bkash_mode'] ?? 'sandbox';
        $active_tab = isset( $_GET['tab'] ) ? $_GET['tab'] : 'general';
        ?>
        
        <div class="wrap">
            <h1><?php _e( 'Royal Donation Settings', 'royal-donation' ); ?></h1>

            <?php if ( $saved ): ?>
            <div id="message" class="updated notice is-dismissible">
                <p><strong><?php _e('Settings Saved Successfully.', 'royal-donation'); ?></strong></p>
            </div>
            <?php endif; ?>

            <h2 class="nav-tab-wrapper">
                <a href="?page=royal-donation-settings&tab=general" class="nav-tab <?php echo $active_tab == 'general' ? 'nav-tab-active' : ''; ?>"><?php _e('General', 'royal-donation'); ?></a>
                <a href="?page=royal-donation-settings&tab=style" class="nav-tab <?php echo $active_tab == 'style' ? 'nav-tab-active' : ''; ?>"><?php _e('Style & Color', 'royal-donation'); ?></a>
                <a href="?page=royal-donation-settings&tab=payment" class="nav-tab <?php echo $active_tab == 'payment' ? 'nav-tab-active' : ''; ?>"><?php _e('Payment Gateway', 'royal-donation'); ?></a>
                <a href="?page=royal-donation-settings&tab=about" class="nav-tab <?php echo $active_tab == 'about' ? 'nav-tab-active' : ''; ?>"><?php _e('About Us', 'royal-donation'); ?></a>
            </h2>

            <form method="post" action="">
                
                <?php if ( $active_tab == 'general' ): ?>
                <div class="tab-content" style="padding-top: 20px;">
                    
                    <h3><?php _e('Donation Rules', 'royal-donation'); ?></h3>
                    <table class="form-table">
                        <tr>
                            <th><?php _e('Minimum Donation Amount', 'royal-donation'); ?></th>
                            <td>
                                <input type="number" name="rd[min_donation_amount]" value="<?php echo esc_attr( $opt['min_donation_amount'] ?? '10' ); ?>" class="regular-text">
                                <p class="description"><?php _e('Minimum amount allowed to donate.', 'royal-donation'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><?php _e('Redirect URL (Success)', 'royal-donation'); ?></th>
                            <td>
                                <input type="text" name="rd[redirect_url]" value="<?php echo esc_attr( $opt['redirect_url'] ?? '/thanks' ); ?>" class="regular-text">
                                <p class="description"><?php _e('Users will be redirected here after successful donation.', 'royal-donation'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><?php _e('Cancel URL (Failed/Cancelled)', 'royal-donation'); ?></th>
                            <td>
                                <input type="text" name="rd[cancel_url]" value="<?php echo esc_attr( $opt['cancel_url'] ?? '/cancel' ); ?>" class="regular-text">
                                <p class="description"><?php _e('Users will be redirected here if they cancel the payment or if it fails.', 'royal-donation'); ?></p>
                            </td>
                        </tr>
                    </table>

                    <h3><?php _e('Currency Settings', 'royal-donation'); ?></h3>
                    <table class="form-table">
                        <tr>
                            <th><?php _e('Currency Symbol', 'royal-donation'); ?></th>
                            <td><input type="text" name="rd[currency_symbol]" value="<?php echo esc_attr( $opt['currency_symbol'] ?? '৳' ); ?>" class="regular-text"></td>
                        </tr>
                        <tr>
                            <th><?php _e('Currency Full Name', 'royal-donation'); ?></th>
                            <td><input type="text" name="rd[currency_name]" value="<?php echo esc_attr( $opt['currency_name'] ?? 'Taka' ); ?>" class="regular-text"></td>
                        </tr>
                        <tr>
                            <th><?php _e('Currency Fraction Name', 'royal-donation'); ?></th>
                            <td><input type="text" name="rd[currency_fraction]" value="<?php echo esc_attr( $opt['currency_fraction'] ?? 'Poisha' ); ?>" class="regular-text"></td>
                        </tr>
                    </table>

                    <h3><?php _e('Company Information', 'royal-donation'); ?></h3>
                    <table class="form-table">
                        <tr>
                            <th><?php _e('Company Name', 'royal-donation'); ?></th>
                            <td><input type="text" name="rd[company_name]" value="<?php echo esc_attr( $opt['company_name'] ?? get_bloginfo('name') ); ?>" class="regular-text"></td>
                        </tr>
                        <tr>
                            <th><?php _e('Company Logo', 'royal-donation'); ?></th>
                            <td>
                                <input type="text" name="rd[company_logo]" id="rd_company_logo" value="<?php echo esc_attr( $opt['company_logo'] ?? '' ); ?>" class="regular-text">
                                <button type="button" class="button" id="rd_upload_logo"><?php _e('Upload Logo', 'royal-donation'); ?></button>
                                <p class="description"><?php _e('URL of your company logo.', 'royal-donation'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><?php _e('Company Email', 'royal-donation'); ?></th>
                            <td>
                                <input type="email" name="rd[company_email]" value="<?php echo esc_attr( $opt['company_email'] ?? '' ); ?>" class="regular-text">
                                <p class="description"><?php _e('This email will receive notifications if no fund-specific email is set.', 'royal-donation'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><?php _e('Contact Number', 'royal-donation'); ?></th>
                            <td><input type="text" name="rd[contact_number]" value="<?php echo esc_attr( $opt['contact_number'] ?? '' ); ?>" class="regular-text"></td>
                        </tr>
                        <tr>
                            <th><?php _e('Address', 'royal-donation'); ?></th>
                            <td><textarea name="rd[address]" class="regular-text" rows="3"><?php echo esc_textarea( $opt['address'] ?? '' ); ?></textarea></td>
                        </tr>
                    </table>

                    <h3><?php _e('Email Template (For Donor)', 'royal-donation'); ?></h3>
                    <table class="form-table">
                        <tr>
                            <th><?php _e('Template Body', 'royal-donation'); ?></th>
                            <td>
                                <textarea name="rd[email_template]" id="rd_email_template" rows="12" class="large-text code"><?php echo esc_textarea( $opt['email_template'] ?? '' ); ?></textarea>
                                <br><br>
                                <button type="button" class="button" id="rd_load_default_template"><?php _e('Load Default Template', 'royal-donation'); ?></button>
                                <p class="description">
                                    <strong><?php _e('Placeholders:', 'royal-donation'); ?></strong> <code>DONORNAME</code>, <code>AMOUNT</code>, <code>CPTTITLE</code>, <code>COMPANYNAME</code>, <code>COMPANYADDRESS</code>, <code>COMPANYCONTACT</code>
                                </p>
                            </td>
                        </tr>
                    </table>

                </div>
                <?php endif; ?>

                <?php if ( $active_tab == 'style' ): ?>
                <div class="tab-content" style="padding-top: 20px;">
                    <h3><?php _e('Donation Form Appearance', 'royal-donation'); ?></h3>
                    <table class="form-table">
                        <tr>
                            <th><?php _e('Form Background Color', 'royal-donation'); ?></th>
                            <td><input type="text" name="rd[form_bg_color]" value="<?php echo esc_attr( $opt['form_bg_color'] ?? '#ffffff' ); ?>" class="rd-color-field" data-default-color="#ffffff" /></td>
                        </tr>
                        <tr>
                            <th><?php _e('Primary Color', 'royal-donation'); ?></th>
                            <td><input type="text" name="rd[primary_color]" value="<?php echo esc_attr( $opt['primary_color'] ?? '#e2136e' ); ?>" class="rd-color-field" data-default-color="#e2136e" /></td>
                        </tr>
                        <tr>
                            <th><?php _e('Text Color', 'royal-donation'); ?></th>
                            <td><input type="text" name="rd[text_color]" value="<?php echo esc_attr( $opt['text_color'] ?? '#333333' ); ?>" class="rd-color-field" data-default-color="#333333" /></td>
                        </tr>
                        <tr>
                            <th><?php _e('Border Color', 'royal-donation'); ?></th>
                            <td><input type="text" name="rd[border_color]" value="<?php echo esc_attr( $opt['border_color'] ?? '#eee' ); ?>" class="rd-color-field" data-default-color="#eee" /></td>
                        </tr>
                        <tr>
                            <th><?php _e('Button Text Color', 'royal-donation'); ?></th>
                            <td><input type="text" name="rd[btn_text_color]" value="<?php echo esc_attr( $opt['btn_text_color'] ?? '#ffffff' ); ?>" class="rd-color-field" data-default-color="#ffffff" /></td>
                        </tr>
                    </table>
                </div>
                <?php endif; ?>

                <?php if ( $active_tab == 'payment' ): ?>
                <div class="tab-content" style="padding-top: 20px;">
                    <h3><?php _e('bKash Payment Settings', 'royal-donation'); ?></h3>
                    <label style="font-weight:bold; font-size: 16px;">
                        <input type="checkbox" id="rd_bkash_enable" name="rd[bkash_enable]" value="1" <?php checked( $bkash_enabled ); ?>>
                        <?php _e( 'Enable bKash', 'royal-donation' ); ?>
                    </label>

                    <div id="rd_bkash_fields" style="<?php echo $bkash_enabled ? '' : 'display:none'; ?>; margin-top:20px; border:1px solid #ddd; padding:20px; background:#fff; max-width: 600px;">
                        <p>
                            <label><strong><?php _e('Mode', 'royal-donation'); ?></strong></label><br>
                            <select name="rd[bkash_mode]" id="rd_bkash_mode" style="width:100%">
                                <option value="sandbox" <?php selected( $mode, 'sandbox' ); ?>><?php _e('Sandbox', 'royal-donation'); ?></option>
                                <option value="live" <?php selected( $mode, 'live' ); ?>><?php _e('Live', 'royal-donation'); ?></option>
                            </select>
                        </p>
                        <p><label><strong><?php _e('Username', 'royal-donation'); ?></strong></label><br><input type="text" name="rd[bkash_username]" id="rd_bkash_username" style="width:100%" value="<?php echo esc_attr( $opt['bkash_username'] ?? '' ); ?>"></p>
                        <p><label><strong><?php _e('Password', 'royal-donation'); ?></strong></label><br><input type="password" name="rd[bkash_password]" id="rd_bkash_password" style="width:100%" value="<?php echo esc_attr( $opt['bkash_password'] ?? '' ); ?>"></p>
                        <p><label><strong><?php _e('App Key', 'royal-donation'); ?></strong></label><br><input type="text" name="rd[bkash_app_key]" id="rd_bkash_app_key" style="width:100%" value="<?php echo esc_attr( $opt['bkash_app_key'] ?? '' ); ?>"></p>
                        <p><label><strong><?php _e('App Secret', 'royal-donation'); ?></strong></label><br><input type="text" name="rd[bkash_app_secret]" id="rd_bkash_app_secret" style="width:100%" value="<?php echo esc_attr( $opt['bkash_app_secret'] ?? '' ); ?>"></p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ( $active_tab == 'about' ):
                    require_once dirname( __DIR__ ) . '/includes/royal-hub/class-royal-hub-client.php';
                    require_once dirname( __DIR__ ) . '/includes/royal-hub/class-royal-hub-about.php';
                    Royal_Hub_About::render( array(
                        'slug'       => 'royal-donation',
                        'name'       => 'Royal Donation',
                        'version'    => defined( 'RD_VERSION' ) ? RD_VERSION : '1.0',
                        'logo_url'   => ( defined( 'RD_URL' ) ? RD_URL : '' ) . 'includes/royal-hub/royal-logo.png',
                        'plugin_url' => 'https://www.royaltechbd.com/plugins/',
                        'license'    => 'free',
                    ) );
                endif; ?>

                <?php if ( $active_tab !== 'about' ): ?>
                <br><br>
                <button class="button button-primary" name="rd_save"><?php _e('Save Settings', 'royal-donation'); ?></button>
                <?php endif; ?>
            </form>
        </div>

        <script>
        jQuery(document).ready(function($){
            $('.rd-color-field').wpColorPicker();
            
            $('#rd_bkash_enable').change(function(){
                if($(this).is(':checked')){ $('#rd_bkash_fields').slideDown(); } else { $('#rd_bkash_fields').slideUp(); }
            });

            $('#rd_bkash_mode').change(function(){
                if($(this).val() === 'sandbox'){
                    $('#rd_bkash_username').val('sandboxTokenizedUser02');
                    $('#rd_bkash_password').val('sandboxTokenizedUser02@12345');
                    $('#rd_bkash_app_key').val('4f6o0cjiki2rfm34kfdadl1eqq');
                    $('#rd_bkash_app_secret').val('2is7hdktrekvrbljjh44ll3d9l1dtjo4pasmjvs5vl5qr3fug4b');
                }
            });

            $('#rd_upload_logo').click(function(e) {
                e.preventDefault();
                var image = wp.media({ title: '<?php _e('Upload Image', 'royal-donation'); ?>', multiple: false }).open()
                .on('select', function(e){
                    var uploaded_image = image.state().get('selection').first();
                    $('#rd_company_logo').val(uploaded_image.toJSON().url);
                });
            });

            $('#rd_load_default_template').click(function(){
                var defaultTemplate = "You just made a contribution!\n" +
                "Assalamualaikum DONORNAME,\n\n" +
                "Thank you for your donation with amount of AMOUNT BDT for CPTTITLE.\n\n" +
                "You have received this email because you have completed an online donation at COMPANYNAME.\n\n" +
                "If this was not you, you can safely ignore this email.\n\n" +
                "COMPANYNAME\n" +
                "COMPANYADDRESS\n" +
                "COMPANYCONTACT";
                $('#rd_email_template').val(defaultTemplate);
            });
        });
        </script>
        <?php
    }
}