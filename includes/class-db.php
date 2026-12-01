<?php
class RD_DB {

    public static function create() {
        global $wpdb;
        $table = $wpdb->prefix . 'royal_donations';
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            fund_id BIGINT UNSIGNED DEFAULT 0,
            invoice_no VARCHAR(50) NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            payment_method VARCHAR(20),
            trx_id VARCHAR(100),
            donor_name VARCHAR(100),
            phone VARCHAR(30),
            email VARCHAR(100),
            status VARCHAR(20) DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) $charset;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }
}