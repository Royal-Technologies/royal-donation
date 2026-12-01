<?php
/*
Plugin Name: Royal Donation
Plugin URI: https://github.com/Royal-Technologies/royal-donation
Description: Royal Donation plugin for WordPress with campaign funds, bKash tokenized checkout, analytics dashboard, and automated donor emails.
Version: 26.12.01.1
Author: Royal Technologies
Author URI: https://www.royaltechbd.com
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Text Domain: royal-donation
Domain Path: /languages
*/

if (!defined('ABSPATH')) exit;

if ( ! defined( 'RD_VERSION' ) ) {
    $rd_plugin_data = get_file_data(
        __FILE__,
        array(
            'version' => 'Version',
        )
    );
    if ( ! empty( $rd_plugin_data['version'] ) ) {
        define( 'RD_VERSION', $rd_plugin_data['version'] );
    } else {
        define( 'RD_VERSION', '26.12.01.1' );
    }
}

define('RD_FILE', __FILE__);
define('RD_PATH', plugin_dir_path(__FILE__));
define('RD_URL', plugin_dir_url(__FILE__));
define('RD_SLUG', 'royal-donation');

add_action('plugins_loaded', function () {
    load_plugin_textdomain('royal-donation', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

// 1. Include Files
require_once RD_PATH.'includes/updater.php';
require_once RD_PATH.'includes/class-dashboard.php';
require_once RD_PATH.'includes/class-db.php';
require_once RD_PATH.'includes/class-cpt-fund.php';
require_once RD_PATH.'includes/class-menu.php';
require_once RD_PATH.'includes/class-settings.php';
require_once RD_PATH.'includes/class-assets.php';
require_once RD_PATH.'includes/class-shortcode.php';
require_once RD_PATH.'includes/class-admin-donations.php';
require_once RD_PATH.'includes/class-ajax.php';
require_once RD_PATH.'includes/class-mailer.php';

// Payment Class Include
require_once RD_PATH.'includes/class-bkash-payment.php';

// Activation Hook
register_activation_hook(__FILE__, ['RD_DB','create']);

// 2. Initialize GitHub Auto-Updater
add_action('init', function () {
    if ( class_exists( 'Royal_Donation_Updater' ) ) {
        $update_url = 'https://raw.githubusercontent.com/Royal-Technologies/royal-donation/main/royal-donation.json';
        new Royal_Donation_Updater( RD_FILE, $update_url );
    }
});

// 3. Instantiate Classes (Run the plugin)
new RD_Fund_CPT();
new RD_Menu();
new RD_Settings();
new RD_Assets();
new RD_Shortcode();
new RD_Admin_Donations();
new RD_Ajax();
new RD_Bkash_Payment();