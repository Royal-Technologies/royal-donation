<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RD_Dashboard {

    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'royal_donations';

        if($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
             echo '<div class="wrap"><div class="error"><p>' . __('Database table not found.', 'royal-donation') . '</p></div></div>';
             return;
        }

        $opt = get_option('rd_settings', []);
        $currency = !empty($opt['currency_symbol']) ? $opt['currency_symbol'] : '৳';
        $company_name = !empty($opt['company_name']) ? $opt['company_name'] : get_bloginfo('name');

        // Stats
        $total_amount    = $wpdb->get_var("SELECT SUM(amount) FROM $table_name WHERE status='completed'");
        $total_donations = $wpdb->get_var("SELECT COUNT(id) FROM $table_name WHERE status='completed'");
        $today_amount    = $wpdb->get_var("SELECT SUM(amount) FROM $table_name WHERE status='completed' AND DATE(created_at) = CURDATE()");
        $month_amount    = $wpdb->get_var("SELECT SUM(amount) FROM $table_name WHERE status='completed' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");

        // Charts Data
        $dates = []; $amounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $sum = $wpdb->get_var($wpdb->prepare("SELECT SUM(amount) FROM $table_name WHERE status='completed' AND DATE(created_at) = %s", $date));
            $dates[] = date('M j', strtotime($date));
            $amounts[] = $sum ? $sum : 0;
        }
        
        $fund_stats = $wpdb->get_results("SELECT fund_id, SUM(amount) as total, COUNT(id) as count FROM $table_name WHERE status='completed' GROUP BY fund_id ORDER BY total DESC LIMIT 10");
        $fund_labels = []; $fund_data = []; 
        if($fund_stats){
            foreach ($fund_stats as $stat) {
                if ($stat->fund_id == 0) { $fund_labels[] = __('General', 'royal-donation'); } 
                else { $title = get_the_title($stat->fund_id); $fund_labels[] = $title ? mb_strimwidth($title, 0, 20, '...') : __('Deleted', 'royal-donation'); }
                $fund_data[] = $stat->total;
            }
        }
        ?>
        <div class="wrap rd-dashboard">
            <h1 class="wp-heading-inline" style="margin-bottom: 20px;"><?php _e('Donation Dashboard', 'royal-donation'); ?></h1>

            <style>
                /* General Dashboard Styles */
                .rd-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
                .rd-card { background: #fff; padding: 25px; border-radius: 8px; border-left: 5px solid #e2136e; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
                .rd-card h3 { margin: 0 0 10px 0; color: #888; font-size: 13px; text-transform: uppercase; font-weight: 700; }
                .rd-card .rd-stat { font-size: 24px; font-weight: 800; color: #333; }
                
                .rd-charts-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
                .rd-chart-box { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); height: 350px; }
                .rd-chart-title { font-size: 16px; font-weight: 700; color: #555; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
                .rd-canvas-container { height: 310px; position: relative; width: 100%; }
                
                .rd-table-box { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 50px; }
                .dataTables_length select { width: 60px !important; }

                /* Header for Table Box */
                .rd-box-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
                .rd-box-header h3 { margin: 0; font-size: 16px; font-weight: 700; color: #555; }
                
                /* Hidden Print Header (Visible only on print) */
                .rd-print-header { display: none; text-align: center; margin-bottom: 30px; }
                .rd-print-header h2 { margin: 0; font-size: 24px; text-transform: uppercase; }
                .rd-print-header h4 { margin: 5px 0; color: #555; }
                .rd-print-header p { margin: 5px 0; font-size: 12px; color: #888; }

                /* ================= PRINT CSS ================= */
                @media print {
                    /* Reset & Hide Unwanted Elements */
                    body * { visibility: hidden; }
                    #wpadminbar, #adminmenumain, #wpfooter, .notice, .update-nag, .rd-dashboard > h1, .rd-grid, .rd-charts-row { display: none !important; }
                    
                    /* Show Table Box & Print Header */
                    .rd-table-box, .rd-table-box * { visibility: visible; }
                    .rd-print-header, .rd-print-header * { display: block !important; visibility: visible; }
                    
                    /* Layout Adjustments */
                    .rd-table-box { 
                        position: absolute; 
                        top: 0; 
                        left: 0; 
                        width: 100%; 
                        padding: 0; 
                        margin: 0; 
                        box-shadow: none; 
                        border: none;
                    }

                    /* Hide Web Controls inside Table Box */
                    .rd-box-header { display: none !important; } /* Hides title & print button */
                    .dataTables_filter, .dataTables_length, .dataTables_paginate, .dataTables_info { display: none !important; }

                    /* Professional Table Styling */
                    table.dataTable { 
                        width: 100% !important; 
                        border-collapse: collapse !important; 
                        border: 1px solid #000 !important;
                        font-size: 12pt;
                    }
                    table.dataTable thead th { 
                        background-color: #f0f0f0 !important; 
                        color: #000 !important; 
                        border: 1px solid #000 !important;
                        -webkit-print-color-adjust: exact; 
                        padding: 10px !important;
                    }
                    table.dataTable tbody td { 
                        border: 1px solid #000 !important; 
                        padding: 8px !important;
                        color: #000 !important;
                    }
                }
                
                @media (max-width: 1000px) { .rd-grid { grid-template-columns: repeat(2, 1fr); } .rd-charts-row { grid-template-columns: 1fr; } }
            </style>

            <div class="rd-grid">
                <div class="rd-card" style="border-left-color: #4e73df;">
                    <h3><?php _e('Total Collected', 'royal-donation'); ?></h3>
                    <div class="rd-stat"><?php echo number_format((float)$total_amount, 2) . ' ' . esc_html($currency); ?></div>
                </div>
                <div class="rd-card" style="border-left-color: #1cc88a;">
                    <h3><?php _e('Total Donations', 'royal-donation'); ?></h3>
                    <div class="rd-stat"><?php echo number_format((float)$total_donations); ?></div>
                </div>
                <div class="rd-card" style="border-left-color: #36b9cc;">
                    <h3><?php _e("Today's Collection", 'royal-donation'); ?></h3>
                    <div class="rd-stat"><?php echo number_format((float)$today_amount, 2) . ' ' . esc_html($currency); ?></div>
                </div>
                <div class="rd-card" style="border-left-color: #f6c23e;">
                    <h3><?php _e('This Month', 'royal-donation'); ?></h3>
                    <div class="rd-stat"><?php echo number_format((float)$month_amount, 2) . ' ' . esc_html($currency); ?></div>
                </div>
            </div>

            <div class="rd-charts-row">
                <div class="rd-chart-box">
                    <div class="rd-chart-title"><?php _e('Last 7 Days', 'royal-donation'); ?></div>
                    <div class="rd-canvas-container"><canvas id="rdIncomeChart"></canvas></div>
                </div>
                <div class="rd-chart-box">
                    <div class="rd-chart-title"><?php _e('Top Funds', 'royal-donation'); ?></div>
                    <div class="rd-canvas-container"><canvas id="rdFundChart"></canvas></div>
                </div>
            </div>

            <div class="rd-table-box">
                
                <div class="rd-print-header">
                    <h2><?php echo esc_html($company_name); ?></h2>
                    <h4><?php _e('Fund Wise Summary Report', 'royal-donation'); ?></h4>
                    <p><?php _e('Generated on:', 'royal-donation'); ?> <?php echo date('F j, Y, g:i a'); ?></p>
                </div>

                <div class="rd-box-header">
                    <h3><?php _e('Fund Wise Summary Report', 'royal-donation'); ?></h3>
                    <button onclick="window.print()" class="button button-secondary rd-print-btn">
                        <span class="dashicons dashicons-printer" style="line-height: 1.3;"></span> <?php _e('Print Report', 'royal-donation'); ?>
                    </button>
                </div>

                <table id="rd-summary-table" class="widefat striped">
                    <thead>
                        <tr>
                            <th><?php _e('Fund / Purpose', 'royal-donation'); ?></th>
                            <th><?php _e('Target', 'royal-donation'); ?> (<?php echo esc_html($currency); ?>)</th>
                            <th><?php _e('Donors', 'royal-donation'); ?></th>
                            <th style="text-align: right;"><?php _e('Collected', 'royal-donation'); ?> (<?php echo esc_html($currency); ?>)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $all_stats = $wpdb->get_results("SELECT fund_id, SUM(amount) as total, COUNT(id) as count FROM $table_name WHERE status='completed' GROUP BY fund_id ORDER BY total DESC");
                        
                        if($all_stats): foreach($all_stats as $row): 
                            $target_display = '-';
                            if ($row->fund_id > 0) {
                                $target = get_post_meta($row->fund_id, '_rd_fund_target', true);
                                $target_display = $target ? number_format((float)$target, 2) : 'N/A';
                            }
                        ?>
                        <tr>
                            <td><?php echo ($row->fund_id == 0) ? '<strong style="color:#4e73df">' . __('General Donation', 'royal-donation') . '</strong>' : '<strong>' . esc_html(get_the_title($row->fund_id)) . '</strong>'; ?></td>
                            <td><?php echo $target_display; ?></td>
                            <td><?php echo $row->count; ?></td>
                            <td style="text-align: right; font-weight:bold;"><?php echo number_format($row->total, 2); ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var currencyLabel = '<?php echo esc_js($currency); ?>';
            
            if(jQuery.fn.DataTable) {
                jQuery('#rd-summary-table').DataTable({
                    "order": [[ 3, "desc" ]],
                    "pageLength": 10
                });
            }

            const ctx1 = document.getElementById('rdIncomeChart');
            if(ctx1) {
                new Chart(ctx1.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode($dates); ?>,
                        datasets: [{ label: 'Amount', data: <?php echo json_encode($amounts); ?>, backgroundColor: '#4e73df', borderRadius: 4 }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }
            const ctx2 = document.getElementById('rdFundChart');
            if(ctx2) {
                new Chart(ctx2.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode($fund_labels); ?>,
                        datasets: [{ label: 'Collected', data: <?php echo json_encode($fund_data); ?>, backgroundColor: '#1cc88a', borderRadius: 4 }]
                    },
                    options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false }
                });
            }
        });
        </script>
        <?php
    }
}