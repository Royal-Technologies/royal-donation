<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RD_Assets {

    public function __construct() {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
    }

    public function enqueue_frontend_assets() {
        $ver = defined( 'RD_VERSION' ) ? RD_VERSION : '26.12.01';
        wp_enqueue_style( 'rd-style', RD_URL . 'assets/css/style.css', [], $ver );
        wp_enqueue_script( 'rd-script', RD_URL . 'assets/js/donation.js', ['jquery'], $ver, true );
        
        // SweetAlert for Frontend
        wp_enqueue_style( 'rd-sweetalert', RD_URL . 'lib/sweetalert2/sweetalert2.min.css' );
        wp_enqueue_script( 'rd-sweetalert', RD_URL . 'lib/sweetalert2/sweetalert2.all.min.js', [], '1.0', true );

        wp_localize_script( 'rd-script', 'rd_ajax', [
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'rd_donation_nonce' )
        ]);
    }

    public function enqueue_admin_assets( $hook ) {
        $ver = defined( 'RD_VERSION' ) ? RD_VERSION : '26.12.01';
        // Global Admin CSS if needed
        wp_enqueue_style( 'rd-admin', RD_URL . 'assets/css/admin.css', [], $ver );

        // Only load on plugin pages
        if ( isset($_GET['page']) && strpos($_GET['page'], 'royal-donation') !== false ) {
            
            // SweetAlert for Admin
            wp_enqueue_style( 'rd-sweetalert', RD_URL . 'lib/sweetalert2/sweetalert2.min.css' );
            wp_enqueue_script( 'rd-sweetalert', RD_URL . 'lib/sweetalert2/sweetalert2.all.min.js', [], '1.0', true );

            // DataTables
            wp_enqueue_style( 'rd-datatables', RD_URL . 'lib/datatables/dataTables.min.css' );
            wp_enqueue_script( 'rd-datatables', RD_URL . 'lib/datatables/jquery.dataTables.min.js', ['jquery'], '1.0', true );
            
            // [NEW] Chart.js Load (Only for Dashboard)
            if ($_GET['page'] === 'royal-donation') {
                wp_enqueue_script( 'rd-chart-js', RD_URL . 'lib/chart/chart.js', [], '1.0', true );
            }
        }
    }
}