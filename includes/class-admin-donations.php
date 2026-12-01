<?php
class RD_Admin_Donations {

    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'royal_donations';
        
        if($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
             echo '<div class="wrap"><div class="error"><p>' . __('Database table not found. Please reactivate the plugin.', 'royal-donation') . '</p></div></div>';
             return;
        }

        $opt = get_option('rd_settings', []);
        $currency = !empty($opt['currency_symbol']) ? $opt['currency_symbol'] : '৳';

        $rows = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC");
        ?>
        <div class="wrap">
        <h1 class="wp-heading-inline"><?php _e('Donation History', 'royal-donation'); ?></h1>
        <br><br>

        <style>.dataTables_length select { width: 60px !important; }</style>

        <table id="rd-table" class="widefat striped table-view-list posts">
            <thead>
                <tr>
                    <th><?php _e('ID', 'royal-donation'); ?></th>
                    <th><?php _e('Date', 'royal-donation'); ?></th>
                    <th><?php _e('Donor', 'royal-donation'); ?></th>
                    <th><?php _e('Phone', 'royal-donation'); ?></th>
                    <th><?php _e('Amount', 'royal-donation'); ?></th>
                    <th><?php _e('Method', 'royal-donation'); ?></th>
                    <th><?php _e('TrxID', 'royal-donation'); ?></th>
                    <th><?php _e('Fund For', 'royal-donation'); ?></th>
                    <th><?php _e('Status', 'royal-donation'); ?></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($rows as $r): ?>
                <?php 
                    $fund_display = '<span style="color:#888">' . __('General Donation', 'royal-donation') . '</span>';
                    if ( !empty($r->fund_id) && $r->fund_id > 0 ) {
                        $fund = get_post($r->fund_id);
                        $fund_display = $fund ? '<a href="' . esc_url(get_permalink($fund->ID)) . '" target="_blank" style="font-weight:600;">' . esc_html($fund->post_title) . '</a>' : '<span style="color:red">' . __('Deleted', 'royal-donation') . '</span>';
                    }
                ?>
                <tr>
                    <td data-order="<?= esc_attr($r->id) ?>">#<?= esc_html($r->id) ?></td>
                    <td data-order="<?= strtotime($r->created_at) ?>"><?= esc_html(date('M j, Y g:i A', strtotime($r->created_at))) ?></td>
                    <td><strong><?= esc_html($r->donor_name) ?></strong><br><small><?= esc_html($r->email) ?></small></td>
                    <td><?= esc_html($r->phone) ?></td>
                    <td><strong><?= esc_html($r->amount . ' ' . $currency) ?></strong></td>
                    <td><span style="text-transform: capitalize; font-weight: 500;"><?= esc_html($r->payment_method) ?></span></td>
                    <td><code><?= esc_html($r->trx_id) ?></code></td>
                    <td><?= $fund_display ?></td>
                    <td>
                        <?php 
                            $status_color = '#ffb900';
                            if($r->status == 'completed') $status_color = '#46b450';
                            elseif($r->status == 'cancelled' || $r->status == 'failed') $status_color = '#dc3232';
                        ?>
                        <span style="padding: 3px 8px; border-radius: 4px; color: #fff; background: <?php echo $status_color; ?>; font-size: 11px; font-weight: bold;">
                            <?= esc_html(ucfirst($r->status)) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <script>
            jQuery(document).ready(function($) {
                if($.fn.DataTable) {
                    $('#rd-table').DataTable({ "order": [[ 0, "desc" ]], "pageLength": 25 });
                }
            });
        </script>
        <?php
    }
}