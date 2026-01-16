<?php
/**
 * Admin Enrolments List
 */

if (!defined('ABSPATH')) {
    exit;
}

class WMS_Admin_Enrolments
{

    public static function render_page()
    {
        global $wpdb;
        $table = $wpdb->prefix . 'warranty_enrolments';

        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

        $where = '1=1';
        if ($search) {
            $where = $wpdb->prepare(
                "(allot_number LIKE %s OR user_name LIKE %s OR user_mobile LIKE %s OR product_model LIKE %s)",
                '%' . $wpdb->esc_like($search) . '%',
                '%' . $wpdb->esc_like($search) . '%',
                '%' . $wpdb->esc_like($search) . '%',
                '%' . $wpdb->esc_like($search) . '%'
            );
        }

        $enrolments = $wpdb->get_results("SELECT * FROM $table WHERE $where ORDER BY created_at DESC");

        ?>
        <div class="wrap">
            <h1>
                <?php echo esc_html(get_admin_page_title()); ?>
            </h1>

            <div class="tablenav top">
                <form method="get">
                    <input type="hidden" name="page" value="wms-enrolments">
                    <input type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Search enrolments...">
                    <input type="submit" class="button" value="Search">
                </form>
            </div>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Allot Number</th>
                        <th>User Details</th>
                        <th>Product</th>
                        <th>Purchase Date</th>
                        <th>Status</th>
                        <th>Enrolled</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($enrolments)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px;">No enrolments found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($enrolments as $enrol): ?>
                            <tr>
                                <td><strong>
                                        <?php echo esc_html($enrol->allot_number); ?>
                                    </strong></td>
                                <td>
                                    <strong>
                                        <?php echo esc_html($enrol->user_name); ?>
                                    </strong><br>
                                    <?php echo esc_html($enrol->user_mobile); ?><br>
                                    <small>
                                        <?php echo esc_html($enrol->user_email); ?>
                                    </small>
                                </td>
                                <td>
                                    <?php echo esc_html($enrol->product_model); ?><br>
                                    <small>SN:
                                        <?php echo esc_html($enrol->serial_number); ?>
                                    </small>
                                </td>
                                <td>
                                    <?php echo date('Y-m-d', strtotime($enrol->purchase_date)); ?>
                                </td>
                                <td>
                                    <span
                                        style="background: <?php echo $enrol->warranty_status === 'ACTIVE' ? '#10b981' : '#64748b'; ?>; color: white; padding: 4px 12px; border-radius: 12px; font-size: 12px;">
                                        <?php echo esc_html($enrol->warranty_status); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo date('Y-m-d', strtotime($enrol->created_at)); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}
