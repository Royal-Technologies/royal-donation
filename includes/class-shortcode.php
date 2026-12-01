<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RD_Shortcode {

    public function __construct() {
        add_shortcode( 'royal_donation_form', [ $this, 'render_form' ] );
    }

    public function render_form( $atts ) {
        
        $atts = shortcode_atts(['fund_id' => 0], $atts);
        $fund_id = intval($atts['fund_id']);

        $opt = get_option( 'rd_settings', [] );
        $currency = !empty($opt['currency_symbol']) ? $opt['currency_symbol'] : '৳';
        $min_amount = !empty($opt['min_donation_amount']) ? intval($opt['min_donation_amount']) : 10;
        
        $bg_color = !empty($opt['form_bg_color']) ? $opt['form_bg_color'] : '#ffffff';
        $primary_color = !empty($opt['primary_color']) ? $opt['primary_color'] : '#e2136e'; 
        $text_color = !empty($opt['text_color']) ? $opt['text_color'] : '#333333';
        
        $is_bkash_active = !empty($opt['bkash_enable']);
        $presets = [100, 500, 1000, 5000];
        $default_amount = $presets[0]; 

        $show_progress = false;
        $target = 0; $raised = 0; $percent = 0;

        if ($fund_id > 0) {
            $is_fund_enabled = get_post_meta($fund_id, '_rd_fund_enabled', true);
            if ($is_fund_enabled) {
                $show_progress = true;
                $target = (float) get_post_meta($fund_id, '_rd_fund_target', true);
                $raised = (float) get_post_meta($fund_id, '_rd_fund_raised', true);
                if($target > 0) {
                    $percent = ($raised / $target) * 100;
                    if($percent > 100) $percent = 100;
                }
            }
        }

        ob_start();
        ?>
        <style>
            :root {
                --rd-bg: <?php echo esc_attr($bg_color); ?>;
                --rd-primary: <?php echo esc_attr($primary_color); ?>;
                --rd-text: <?php echo esc_attr($text_color); ?>;
            }
            .rd-donation-wrapper {
                max-width: 480px; margin: 30px auto; padding: 30px;
                border-radius: 16px; background: var(--rd-bg);
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                color: var(--rd-text); border: 1px solid #eee;
            }
            .rd-progress-wrap { margin-bottom: 25px; }
            .rd-progress-labels { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px; font-weight: 600; }
            .rd-progress-bar { height: 10px; background: #f1f1f1; border-radius: 10px; overflow: hidden; }
            .rd-progress-fill { height: 100%; background: var(--rd-primary); width: 0; border-radius: 10px; transition: width 1.5s ease-in-out; }
            .rd-section-title { font-size: 14px; font-weight: 700; margin-bottom: 15px; margin-top: 20px; text-transform: uppercase; opacity: 0.8; }
            .rd-presets { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 20px; }
            .rd-preset-btn { padding: 10px 5px; border: 2px solid #e9ecef; border-radius: 8px; cursor: pointer; background: #f8f9fa; font-weight: 600; font-size: 14px; color: var(--rd-text); width: 100%; }
            .rd-preset-btn.active { background: var(--rd-primary); color: #fff; border-color: var(--rd-primary); }
            .rd-input { width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 15px; box-sizing: border-box; }
            .rd-submit-btn { background: var(--rd-primary); color: #fff; border: none; padding: 16px; border-radius: 10px; cursor: pointer; width: 100%; font-size: 16px; font-weight: 700; margin-top: 20px; }
        </style>
        
        <div class="rd-donation-wrapper modern-ui">
            <?php if ($show_progress): ?>
            <div class="rd-progress-wrap">
                <div class="rd-progress-labels">
                    <span><?php echo __('Raised:', 'royal-donation') . ' ' . $currency . number_format($raised); ?></span>
                    <span><?php echo __('Target:', 'royal-donation') . ' ' . $currency . number_format($target); ?></span>
                </div>
                <div class="rd-progress-bar">
                    <div class="rd-progress-fill" style="width: <?php echo esc_attr($percent); ?>%;"></div>
                </div>
            </div>
            <?php endif; ?>

            <form action="" method="post" id="rd-form">
                <input type="hidden" name="rd_fund_id" value="<?php echo esc_attr($fund_id); ?>">

                <div class="rd-section-title"><?php _e('Select Amount', 'royal-donation'); ?></div>
                <div class="rd-presets">
                    <?php foreach($presets as $index => $amt): ?>
                        <button type="button" class="rd-preset-btn <?php echo ($index === 0) ? 'active' : ''; ?>" data-amount="<?php echo esc_attr($amt); ?>">
                            <?php echo esc_html($currency . $amt); ?>
                        </button>
                    <?php endforeach; ?>
                    <button type="button" class="rd-preset-btn rd-any-amount" data-amount="any"><?php _e('Custom', 'royal-donation'); ?></button>
                </div>

                <div class="rd-input-group rd-amount-group" style="position:relative; margin-bottom:20px;">
                    <span style="position:absolute; left:15px; top:50%; transform:translateY(-50%); font-weight:bold; color:#888;"><?php echo esc_html($currency); ?></span>
                    <input type="number" name="rd_amount" id="rd-amount" value="<?php echo esc_attr($default_amount); ?>" required class="rd-input" style="padding-left:45px; font-size:22px; font-weight:700; color:var(--rd-primary);" readonly>
                </div>

                <div class="rd-section-title"><?php _e('Donor Information', 'royal-donation'); ?></div>
                <div class="rd-form-group" style="margin-bottom:15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:600;"><?php _e('Full Name', 'royal-donation'); ?> *</label>
                    <input type="text" name="rd_name" required class="rd-input" placeholder="<?php esc_attr_e('Enter your full name', 'royal-donation'); ?>">
                </div>
                <div class="rd-form-group" style="margin-bottom:15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:600;"><?php _e('Phone Number', 'royal-donation'); ?> *</label>
                    <input type="text" name="rd_phone" required class="rd-input" placeholder="<?php esc_attr_e('01xxxxxxxxx', 'royal-donation'); ?>">
                </div>
                <div class="rd-form-group" style="margin-bottom:15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:600;"><?php _e('Email (Optional)', 'royal-donation'); ?></label>
                    <input type="email" name="rd_email" class="rd-input" placeholder="<?php esc_attr_e('example@mail.com', 'royal-donation'); ?>">
                </div>

                <div class="rd-section-title"><?php _e('Payment Method', 'royal-donation'); ?></div>
                <?php if ($is_bkash_active): ?>
                    <label style="display:flex; border:2px solid #e9ecef; border-radius:10px; padding:15px; align-items:center; justify-content:center; cursor:pointer; background:#fff; border-color:var(--rd-primary); box-shadow:0 0 0 1px var(--rd-primary) inset;">
                        <input type="radio" name="payment_method" value="bkash" checked style="display:none;"> 
                        <span style="font-weight:bold; color:var(--rd-primary);"><?php _e('bKash Payment', 'royal-donation'); ?></span>
                    </label>
                    <button type="submit" name="rd_submit_donation" class="rd-submit-btn"><?php _e('Donate Now', 'royal-donation'); ?> <span id="rd-total-btn"></span></button>
                <?php else: ?>
                    <p style="color:red; text-align:center;"><?php _e('No payment method active.', 'royal-donation'); ?></p>
                <?php endif; ?>
            </form>
        </div>
        
        <script>
        jQuery(document).ready(function($){
            var $amountInput = $('#rd-amount');
            var currency = '<?php echo esc_js($currency); ?>';
            var minMsg = '<?php _e('Minimum amount is', 'royal-donation'); ?>';

            function updateTotalBtn() { var val = $amountInput.val(); $('#rd-total-btn').text(val ? '(' + currency + val + ')' : ''); }
            updateTotalBtn();
            $('.rd-preset-btn').click(function(){
                var type = $(this).data('amount');
                $('.rd-preset-btn').removeClass('active'); $(this).addClass('active');
                if (type === 'any') { $amountInput.prop('readonly', false).val('').focus(); } else { $amountInput.val(type).prop('readonly', true); }
                updateTotalBtn();
            });
            $amountInput.on('input change', updateTotalBtn);
            setTimeout(function(){ $('.rd-progress-fill').css('width', $('.rd-progress-fill').attr('style').split('width:')[1]); }, 500);
            
            $('#rd-form').on('submit', function(e){
                var val = parseFloat($amountInput.val());
                var min = <?php echo $min_amount; ?>;
                if(!val || val < min) { e.preventDefault(); alert(minMsg + ' ' + currency + min); }
            });
        });
        </script>
        <?php
        return ob_get_clean();
    }
}
new RD_Shortcode();