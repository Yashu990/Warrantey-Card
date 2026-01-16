<?php
/**
 * Admin Claims Management
 */

if (!defined('ABSPATH')) {
    exit;
}

class WMS_Admin_Claims
{

    /**
     * Render claims page
     */
    public static function render_page()
    {
        // Handle actions
        if (isset($_GET['action']) && isset($_GET['ticket_id'])) {
            self::handle_action();
            return;
        }

        self::render_claims_list();
    }

    /**
     * Render claims list table
     */
    private static function render_claims_list()
    {
        global $wpdb;

        $claims_table = $wpdb->prefix . 'warranty_claims';
        $enrolments_table = $wpdb->prefix . 'warranty_enrolments';

        // Handle filters
        $status_filter = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

        // Build query
        $where = array('1=1');

        if ($status_filter) {
            $where[] = $wpdb->prepare("c.status = %s", $status_filter);
        }

        if ($search) {
            $where[] = $wpdb->prepare(
                "(c.ticket_id LIKE %s OR c.allot_number LIKE %s OR e.user_name LIKE %s)",
                '%' . $wpdb->esc_like($search) . '%',
                '%' . $wpdb->esc_like($search) . '%',
                '%' . $wpdb->esc_like($search) . '%'
            );
        }

        $where_clause = implode(' AND ', $where);

        $claims = $wpdb->get_results("
            SELECT c.*, e.user_name, e.user_mobile, e.user_email, e.product_model
            FROM $claims_table c
            LEFT JOIN $enrolments_table e ON c.allot_number = e.allot_number
            WHERE $where_clause
            ORDER BY c.created_at DESC
        ");

        ?>
        <div class="wrap">
            <h1>
                <?php echo esc_html(get_admin_page_title()); ?>
            </h1>

            <!-- Filters -->
            <div class="tablenav top">
                <div class="alignleft actions">
                    <form method="get">
                        <input type="hidden" name="page" value="wms-claims">

                        <select name="status">
                            <option value="">All Statuses</option>
                            <option value="OPEN" <?php selected($status_filter, 'OPEN'); ?>>Open</option>
                            <option value="RESUBMITTED" <?php selected($status_filter, 'RESUBMITTED'); ?>>Resubmitted</option>
                            <option value="APPROVED" <?php selected($status_filter, 'APPROVED'); ?>>Approved</option>
                            <option value="REJECTED" <?php selected($status_filter, 'REJECTED'); ?>>Rejected</option>
                        </select>

                        <input type="submit" class="button" value="Filter">
                    </form>
                </div>

                <div class="alignright">
                    <form method="get">
                        <input type="hidden" name="page" value="wms-claims">
                        <input type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Search...">
                        <input type="submit" class="button" value="Search">
                    </form>
                </div>
            </div>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Allot Number</th>
                        <th>User Details</th>
                        <th>Product</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($claims)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px;">
                                No claims found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($claims as $claim): ?>
                            <tr>
                                <td><strong>
                                        <?php echo esc_html($claim->ticket_id); ?>
                                    </strong></td>
                                <td>
                                    <?php echo esc_html($claim->allot_number); ?>
                                </td>
                                <td>
                                    <strong>
                                        <?php echo esc_html($claim->user_name); ?>
                                    </strong><br>
                                    <?php echo esc_html($claim->user_mobile); ?><br>
                                    <small>
                                        <?php echo esc_html($claim->user_email); ?>
                                    </small>
                                </td>
                                <td>
                                    <?php echo esc_html($claim->product_model); ?>
                                </td>
                                <td>
                                    <?php
                                    $badge_colors = array(
                                        'OPEN' => '#f59e0b',
                                        'APPROVED' => '#10b981',
                                        'REJECTED' => '#ef4444',
                                        'RESUBMITTED' => '#3b82f6'
                                    );
                                    $color = $badge_colors[$claim->status] ?? '#64748b';
                                    ?>
                                    <span
                                        style="background: <?php echo $color; ?>; color: white; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        <?php echo esc_html($claim->status); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo date('Y-m-d H:i', strtotime($claim->created_at)); ?>
                                </td>
                                <td>
                                    <a href="?page=wms-claims&action=view&ticket_id=<?php echo urlencode($claim->ticket_id); ?>"
                                        class="button button-primary button-small">
                                        View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    /**
     * Handle claim actions (view/approve/reject)
     */
    private static function handle_action()
    {
        $action = sanitize_text_field($_GET['action']);
        $ticket_id = sanitize_text_field($_GET['ticket_id']);

        if ($action === 'view') {
            self::render_claim_detail($ticket_id);
        } elseif ($action === 'approve' && check_admin_referer('approve_claim_' . $ticket_id)) {
            self::approve_claim($ticket_id);
        } elseif ($action === 'reject' && check_admin_referer('reject_claim_' . $ticket_id)) {
            self::reject_claim($ticket_id);
        }
    }

    /**
     * Render claim detail page
     */
    private static function render_claim_detail($ticket_id)
    {
        global $wpdb;

        $claims_table = $wpdb->prefix . 'warranty_claims';
        $enrolments_table = $wpdb->prefix . 'warranty_enrolments';
        $logs_table = $wpdb->prefix . 'warranty_logs';

        $claim = $wpdb->get_row($wpdb->prepare("
            SELECT c.*, e.*
            FROM $claims_table c
            LEFT JOIN $enrolments_table e ON c.allot_number = e.allot_number
            WHERE c.ticket_id = %s
        ", $ticket_id));

        if (!$claim) {
            wp_die('Claim not found');
        }

        $logs = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM $logs_table
            WHERE ticket_id = %s
            ORDER BY timestamp DESC
        ", $ticket_id));

        ?>
        <div class="wrap" style="max-width: 1200px;">
            <h1>Claim Details -
                <?php echo esc_html($ticket_id); ?>
            </h1>

            <a href="?page=wms-claims" class="button" style="margin-bottom: 20px;">← Back to Claims</a>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-top: 24px;">

                <!-- Main Content -->
                <div>
                    <!-- Video Player -->
                    <div style="background: white; padding: 24px; border-radius: 8px; margin-bottom: 24px;">
                        <h2>Issue Video</h2>
                        <?php if ($claim->video_url): ?>
                            <video controls style="width: 100%; max-height: 500px; border-radius: 8px;">
                                <source src="<?php echo esc_url($claim->video_url); ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                            <p style="margin-top: 12px;">
                                <a href="<?php echo esc_url($claim->video_url); ?>" target="_blank" class="button">Download
                                    Video</a>
                            </p>
                        <?php else: ?>
                            <p>No video uploaded.</p>
                        <?php endif; ?>
                    </div>

                    <!-- Issue Description -->
                    <div style="background: white; padding: 24px; border-radius: 8px; margin-bottom: 24px;">
                        <h2>Issue Description</h2>
                        <p>
                            <?php echo nl2br(esc_html($claim->issue_description)); ?>
                        </p>
                    </div>

                    <!-- Activity Log -->
                    <div style="background: white; padding: 24px; border-radius: 8px;">
                        <h2>Activity Log</h2>
                        <?php if ($logs): ?>
                            <table class="widefat">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Actor</th>
                                        <th>Details</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($logs as $log): ?>
                                        <tr>
                                            <td>
                                                <?php echo esc_html($log->action); ?>
                                            </td>
                                            <td>
                                                <?php echo esc_html($log->actor); ?>
                                            </td>
                                            <td>
                                                <?php echo esc_html($log->details); ?>
                                            </td>
                                            <td>
                                                <?php echo date('Y-m-d H:i:s', strtotime($log->timestamp)); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p>No activity recorded.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Sidebar -->
                <div>
                    <!-- Status Card -->
                    <div style="background: white; padding: 24px; border-radius: 8px; margin-bottom: 24px;">
                        <h3>Current Status</h3>
                        <p style="font-size: 24px; font-weight: 700; color: #3b82f6;">
                            <?php echo esc_html($claim->status); ?>
                        </p>

                        <?php if ($claim->admin_remark): ?>
                            <div style="background: #fef3c7; padding: 12px; border-radius: 6px; margin-top: 12px;">
                                <strong>Admin Remark:</strong><br>
                                <?php echo nl2br(esc_html($claim->admin_remark)); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- User Details -->
                    <div style="background: white; padding: 24px; border-radius: 8px; margin-bottom: 24px;">
                        <h3>User Details</h3>
                        <table style="width: 100%; font-size: 14px;">
                            <tr>
                                <td><strong>Name:</strong></td>
                                <td>
                                    <?php echo esc_html($claim->user_name); ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Mobile:</strong></td>
                                <td>
                                    <?php echo esc_html($claim->user_mobile); ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>
                                    <?php echo esc_html($claim->user_email); ?>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- Product Details -->
                    <div style="background: white; padding: 24px; border-radius: 8px; margin-bottom: 24px;">
                        <h3>Product Details</h3>
                        <table style="width: 100%; font-size: 14px;">
                            <tr>
                                <td><strong>Model:</strong></td>
                                <td>
                                    <?php echo esc_html($claim->product_model); ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Serial:</strong></td>
                                <td>
                                    <?php echo esc_html($claim->serial_number); ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Purchase:</strong></td>
                                <td>
                                    <?php echo date('Y-m-d', strtotime($claim->purchase_date)); ?>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- Actions -->
                    <?php if (in_array($claim->status, array('OPEN', 'RESUBMITTED'))): ?>
                        <div style="background: white; padding: 24px; border-radius: 8px;">
                            <h3>Admin Actions</h3>

                            <!-- Approve -->
                            <form method="post"
                                action="?page=wms-claims&action=approve&ticket_id=<?php echo urlencode($ticket_id); ?>"
                                style="margin-bottom: 12px;">
                                <?php wp_nonce_field('approve_claim_' . $ticket_id); ?>
                                <button type="submit" class="button button-primary"
                                    style="width: 100%; background: #10b981; border-color: #10b981;">
                                    ✓ Approve Claim
                                </button>
                            </form>

                            <!-- Reject -->
                            <button
                                onclick="document.getElementById('reject-form').style.display='block'; this.style.display='none';"
                                class="button" style="width: 100%; background: #ef4444; color: white; border-color: #ef4444;">
                                ✗ Reject Claim
                            </button>

                            <form id="reject-form" method="post"
                                action="?page=wms-claims&action=reject&ticket_id=<?php echo urlencode($ticket_id); ?>"
                                style="display: none; margin-top: 12px;">
                                <?php wp_nonce_field('reject_claim_' . $ticket_id); ?>
                                <textarea name="admin_remark" placeholder="Enter rejection reason (will be sent via WhatsApp)"
                                    required style="width: 100%; margin-bottom: 8px;"></textarea>
                                <button type="submit" class="button"
                                    style="width: 100%; background: #ef4444; color: white; border-color: #ef4444;">
                                    Confirm Rejection
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
        <?php
    }

    /**
     * Approve claim
     */
    private static function approve_claim($ticket_id)
    {
        $claim = WMS_Claim::get_claim_by_ticket_id($ticket_id);

        if ($claim) {
            WMS_Claim::update_claim_status($ticket_id, 'APPROVED');

            $enrolment = WMS_Enrolment::get_by_allot_number($claim->allot_number);
            WMS_WhatsApp::send_claim_approved($enrolment->user_mobile, $ticket_id);

            wp_redirect(admin_url('admin.php?page=wms-claims&message=approved'));
            exit;
        }
    }

    /**
     * Reject claim
     */
    private static function reject_claim($ticket_id)
    {
        $claim = WMS_Claim::get_claim_by_ticket_id($ticket_id);
        $remark = sanitize_textarea_field($_POST['admin_remark']);

        if ($claim && $remark) {
            WMS_Claim::update_claim_status($ticket_id, 'REJECTED', $remark);

            $enrolment = WMS_Enrolment::get_by_allot_number($claim->allot_number);
            WMS_WhatsApp::send_claim_rejected($enrolment->user_mobile, $ticket_id, $remark);

            wp_redirect(admin_url('admin.php?page=wms-claims&message=rejected'));
            exit;
        }
    }
}
