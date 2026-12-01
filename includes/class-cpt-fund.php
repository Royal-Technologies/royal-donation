<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RD_Fund_CPT {

    public function __construct() {
        add_action( 'init', [ $this, 'register_fund_cpt' ] );
        add_action( 'add_meta_boxes', [ $this, 'add_meta_boxes' ] );
        add_action( 'save_post', [ $this, 'save_meta_data' ] );
        
        // Custom Columns Hooks
        add_filter( 'manage_royal_fund_posts_columns', [ $this, 'add_custom_columns' ] );
        add_action( 'manage_royal_fund_posts_custom_column', [ $this, 'render_custom_columns' ], 10, 2 );
    }

    public function register_fund_cpt() {
        $labels = [
            'name'               => __('Funds', 'royal-donation'),
            'singular_name'      => __('Fund', 'royal-donation'),
            'add_new'            => __('Add New Fund', 'royal-donation'),
            'add_new_item'       => __('Add New Fund', 'royal-donation'),
            'edit_item'          => __('Edit Fund', 'royal-donation'),
            'new_item'           => __('New Fund', 'royal-donation'),
            'all_items'          => __('All Funds', 'royal-donation'),
            'search_items'       => __('Search Funds', 'royal-donation'),
            'not_found'          => __('No funds found', 'royal-donation'),
        ];

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'show_ui'            => true,
            'show_in_menu'       => 'royal-donation',
            'rewrite'            => [ 'slug' => 'fund' ],
            'capability_type'    => 'post',
            'has_archive'        => true,
            'supports'           => [ 'title', 'editor', 'thumbnail' ],
        ];

        register_post_type( 'royal_fund', $args );
    }

    // [UPDATED] Add Columns (Shortcode & Raised Amount)
    public function add_custom_columns($columns) {
        $new_columns = [];
        foreach($columns as $key => $title) {
            $new_columns[$key] = $title;
            // Add Shortcode after Title/Date
            if ($key == 'title') {
                $new_columns['shortcode'] = __('Shortcode', 'royal-donation');
            }
        }
        // Add Raised Amount at the end
        $new_columns['raised_amount'] = __('Raised Amount', 'royal-donation');
        
        return $new_columns;
    }

    // [UPDATED] Render Columns
    public function render_custom_columns($column, $post_id) {
        
        // Get Currency for display
        $opt = get_option('rd_settings', []);
        $currency = !empty($opt['currency_symbol']) ? $opt['currency_symbol'] : '৳';

        switch ($column) {
            case 'shortcode':
                $code = '[royal_donation_form fund_id="' . $post_id . '"]';
                // "Click to copy" text removed to reduce height
                echo '<input type="text" value="' . esc_attr($code) . '" readonly style="width:100%; max-width:220px; background:#f9f9f9; border:1px solid #ddd; padding:5px 8px; font-size:12px;" onclick="this.select()">';
                break;

            case 'raised_amount':
                $raised = get_post_meta($post_id, '_rd_fund_raised', true);
                $amount = $raised ? $raised : 0;
                echo '<strong>' . number_format((float)$amount, 2) . ' ' . esc_html($currency) . '</strong>';
                break;
        }
    }

    public function add_meta_boxes() {
        add_meta_box('rd_fund_options', __('Fund Settings', 'royal-donation'), [$this, 'render_meta_box'], 'royal_fund', 'normal', 'high');
    }

    public function render_meta_box($post) {
        $enabled = get_post_meta($post->ID, '_rd_fund_enabled', true);
        $target = get_post_meta($post->ID, '_rd_fund_target', true);
        $raised = get_post_meta($post->ID, '_rd_fund_raised', true);
        $presets = get_post_meta($post->ID, '_rd_fund_presets', true);
        $email = get_post_meta($post->ID, '_rd_fund_notification_email', true);
        ?>
        <p>
            <label>
                <input type="checkbox" name="rd_fund_enabled" value="1" <?php checked($enabled, '1'); ?>>
                <?php _e('Enable Fund Raising (Progress Bar)', 'royal-donation'); ?>
            </label>
        </p>
        <p>
            <label><?php _e('Target Amount:', 'royal-donation'); ?></label><br>
            <input type="number" name="rd_fund_target" value="<?php echo esc_attr($target); ?>" style="width:100%">
        </p>
        <p>
            <label><?php _e('Raised Amount (Auto Updated):', 'royal-donation'); ?></label><br>
            <input type="number" name="rd_fund_raised" value="<?php echo esc_attr($raised); ?>" style="width:100%">
        </p>
        <p>
            <label><?php _e('Custom Presets (comma separated):', 'royal-donation'); ?></label><br>
            <input type="text" name="rd_fund_presets" value="<?php echo esc_attr($presets); ?>" style="width:100%">
        </p>
        <p>
            <label><?php _e('Notification Email:', 'royal-donation'); ?></label><br>
            <input type="email" name="rd_fund_notification_email" value="<?php echo esc_attr($email); ?>" style="width:100%">
        </p>
        <?php
    }

    public function save_meta_data($post_id) {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        
        $enabled = isset($_POST['rd_fund_enabled']) ? '1' : '0';
        update_post_meta($post_id, '_rd_fund_enabled', $enabled);

        if(isset($_POST['rd_fund_target'])) update_post_meta($post_id, '_rd_fund_target', sanitize_text_field($_POST['rd_fund_target']));
        if(isset($_POST['rd_fund_raised'])) update_post_meta($post_id, '_rd_fund_raised', sanitize_text_field($_POST['rd_fund_raised']));
        if(isset($_POST['rd_fund_presets'])) update_post_meta($post_id, '_rd_fund_presets', sanitize_text_field($_POST['rd_fund_presets']));
        if(isset($_POST['rd_fund_notification_email'])) update_post_meta($post_id, '_rd_fund_notification_email', sanitize_email($_POST['rd_fund_notification_email']));
    }
}