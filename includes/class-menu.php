<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RD_Menu {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'register_menus' ] );
        // মেনু রি-অর্ডার করার জন্য হাই প্রায়োরিটি হুক
        add_action( 'admin_menu', [ $this, 'reorder_menus' ], 99 );
    }

    public function register_menus() {
        // 1. Main Menu (Dashboard)
        add_menu_page(
            'Royal Donation', 
            'Royal Donation', 
            'manage_options', 
            'royal-donation', 
            [ 'RD_Dashboard', 'render' ], 
            'dashicons-heart', 
            6
        );

        // 2. Dashboard Submenu (Default)
        add_submenu_page(
            'royal-donation',
            'Donation Dashboard',
            'Dashboard',
            'manage_options',
            'royal-donation',
            [ 'RD_Dashboard', 'render' ]
        );

        // 3. Donation History
        add_submenu_page(
            'royal-donation',
            'Donation History',
            'Donation History',
            'manage_options',
            'royal-donation-donations',
            [ 'RD_Admin_Donations', 'render' ]
        );

        // 4. Settings
        add_submenu_page(
            'royal-donation',
            'Settings',
            'Settings',
            'manage_options',
            'royal-donation-settings',
            [ 'RD_Settings', 'render' ]
        );
    }

    /**
     * Reorder Submenus
     * Desired Order: Dashboard, Donation History, Funds (CPT), Settings
     */
    public function reorder_menus() {
        global $submenu;
        $parent_slug = 'royal-donation';

        if ( isset( $submenu[$parent_slug] ) ) {
            $sorted_menu = [];
            $items = $submenu[$parent_slug];

            // আমাদের কাঙ্ক্ষিত ক্রম অনুযায়ী আইটেমগুলো খুঁজবো
            $dashboard = null;
            $history = null;
            $funds = null;
            $settings = null;
            $others = [];

            foreach ($items as $key => $item) {
                if ($item[2] === 'royal-donation') {
                    $dashboard = $item;
                } elseif ($item[2] === 'royal-donation-donations') {
                    $history = $item;
                } elseif ($item[2] === 'edit.php?post_type=royal_fund') {
                    $funds = $item;
                    $funds[0] = 'Funds'; // নাম পরিবর্তন (Optional)
                } elseif ($item[2] === 'royal-donation-settings') {
                    $settings = $item;
                } else {
                    $others[] = $item;
                }
            }

            // নতুন করে সাজানো
            if ($dashboard) $sorted_menu[] = $dashboard;
            if ($history)   $sorted_menu[] = $history;
            if ($funds)     $sorted_menu[] = $funds; // CPT Menu moved here
            if ($settings)  $sorted_menu[] = $settings;

            // বাকি যদি কিছু থাকে (যেমন Add New Fund)
            foreach ($others as $other) {
                $sorted_menu[] = $other;
            }

            $submenu[$parent_slug] = $sorted_menu;
        }
    }
}