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
                    $rd_version = defined( 'RD_VERSION' ) ? RD_VERSION : '26.12.01';
                    $rd_icon    = defined( 'RD_URL' ) ? RD_URL . 'assets/images/royal-donation-icon-128x128.png' : '';
                ?>
                <div class="tab-content" style="padding-top: 20px;">
                    <div class="rd-about-container">

                        <div class="rd-about-header">
                            <div class="rd-about-header-left">
                                <?php if ( ! empty( $rd_icon ) ): ?>
                                    <img src="<?php echo esc_url( $rd_icon ); ?>" alt="<?php esc_attr_e( 'Royal Donation', 'royal-donation' ); ?>" class="rd-about-logo">
                                <?php endif; ?>
                                <div>
                                    <h2 class="rd-about-title"><?php esc_html_e( 'Royal Donation', 'royal-donation' ); ?></h2>
                                    <div class="rd-about-badges">
                                        <span class="rd-about-version">v<?php echo esc_html( $rd_version ); ?></span>
                                        <span class="rd-about-free-pill"><?php esc_html_e( '100% Free & Open Source', 'royal-donation' ); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="rd-about-header-actions">
                                <a href="https://github.com/Royal-Technologies/royal-donation" target="_blank" rel="noopener noreferrer" class="rd-about-btn rd-about-btn-ghost">
                                    <span class="dashicons dashicons-randomize"></span> <?php esc_html_e( 'GitHub Repo', 'royal-donation' ); ?>
                                </a>
                                <a href="https://www.royaltechbd.com" target="_blank" rel="noopener noreferrer" class="rd-about-btn rd-about-btn-primary">
                                    <span class="dashicons dashicons-external"></span> <?php esc_html_e( 'Visit Website', 'royal-donation' ); ?>
                                </a>
                            </div>
                        </div>

                        <div class="rd-about-section">
                            <h3><span class="rd-section-icon"><span class="dashicons dashicons-info"></span></span> <?php esc_html_e( 'About This Plugin', 'royal-donation' ); ?></h3>
                            <p><?php esc_html_e( 'Royal Donation is a free, open-source WordPress donation and fundraising plugin featuring campaign funds with progress tracking, tokenized bKash checkout, analytics charts, printable summary reports, automated donor confirmation emails, and GitHub auto-updates.', 'royal-donation' ); ?></p>
                        </div>

                        <div class="rd-about-section">
                            <h3><span class="rd-section-icon"><span class="dashicons dashicons-star-filled"></span></span> <?php esc_html_e( 'Key Features', 'royal-donation' ); ?></h3>
                            <div class="rd-feature-grid">
                                <div class="rd-feature-item"><span class="dashicons dashicons-heart"></span> <?php esc_html_e( 'Campaign Funds & Progress Bar', 'royal-donation' ); ?></div>
                                <div class="rd-feature-item"><span class="dashicons dashicons-money-alt"></span> <?php esc_html_e( 'bKash Tokenized Checkout', 'royal-donation' ); ?></div>
                                <div class="rd-feature-item"><span class="dashicons dashicons-chart-bar"></span> <?php esc_html_e( 'Chart.js Analytics & Reports', 'royal-donation' ); ?></div>
                                <div class="rd-feature-item"><span class="dashicons dashicons-email-alt"></span> <?php esc_html_e( 'Automated Donor Emails', 'royal-donation' ); ?></div>
                                <div class="rd-feature-item"><span class="dashicons dashicons-shortcode"></span> <?php esc_html_e( 'Shortcode Form Embedding', 'royal-donation' ); ?></div>
                                <div class="rd-feature-item"><span class="dashicons dashicons-update"></span> <?php esc_html_e( 'GitHub Auto-Updates', 'royal-donation' ); ?></div>
                            </div>
                        </div>

                        <div class="rd-developer-card">
                            <div class="rd-developer-top">
                                <span class="rd-developer-kicker"><?php esc_html_e( 'Developed & Maintained By', 'royal-donation' ); ?></span>
                                <p class="company-name">Royal Technologies</p>
                                <p class="company-desc"><?php esc_html_e( 'Professional Web Development, WordPress Plugins & Software Solutions', 'royal-donation' ); ?></p>
                            </div>

                            <div class="rd-contact-grid">
                                <div class="rd-contact-card address">
                                    <span class="rd-contact-icon"><span class="dashicons dashicons-location"></span></span>
                                    <h4><?php esc_html_e( 'Address', 'royal-donation' ); ?></h4>
                                    <p>D - 408, Housing Estate,<br>Kushtia -7000</p>
                                </div>
                                <div class="rd-contact-card email">
                                    <span class="rd-contact-icon"><span class="dashicons dashicons-email"></span></span>
                                    <h4><?php esc_html_e( 'Email', 'royal-donation' ); ?></h4>
                                    <a href="mailto:info@royaltechbd.com">info@royaltechbd.com</a>
                                </div>
                                <div class="rd-contact-card website">
                                    <span class="rd-contact-icon"><span class="dashicons dashicons-admin-site-alt3"></span></span>
                                    <h4><?php esc_html_e( 'Website', 'royal-donation' ); ?></h4>
                                    <a href="https://www.royaltechbd.com" target="_blank" rel="noopener noreferrer">https://www.royaltechbd.com</a>
                                </div>
                                <div class="rd-contact-card phone">
                                    <span class="rd-contact-icon"><span class="dashicons dashicons-phone"></span></span>
                                    <h4><?php esc_html_e( 'Phone', 'royal-donation' ); ?></h4>
                                    <a href="tel:01552333272">01552333272</a>
                                </div>
                            </div>
                        </div>

                        <div class="rd-about-footer">
                            <?php
                            printf(
                                /* translators: 1: plugin version, 2: current year */
                                esc_html__( 'Royal Donation v%1$s | © %2$s Royal Technologies', 'royal-donation' ),
                                esc_html( $rd_version ),
                                esc_html( date( 'Y' ) )
                            );
                            ?>
                        </div>

                    </div>
                </div>
                <?php endif; ?>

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