<?php
class RD_Mailer {

    public static function admin_notice($fund_id) {

        if ($fund_id) {
            $fund_email = get_post_meta($fund_id, '_rd_fund_email', true);
        }

        $to = !empty($fund_email) ? $fund_email : get_option('admin_email');

        wp_mail(
            $to,
            'New Donation Received',
            'A new donation has been submitted and awaiting verification.'
        );
    }
}
