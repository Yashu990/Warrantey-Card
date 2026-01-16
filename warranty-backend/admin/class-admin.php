<?php
/**
 * Admin Main Class
 */

if (!defined('ABSPATH')) {
    exit;
}

class WMS_Admin
{

    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu()
    {
        add_menu_page(
            __('Warranty Dashboard', 'warranty-management'),
            __('Warranty', 'warranty-management'),
            'manage_options',
            'wms-dashboard',
            array($this, 'render_dashboard'),
            'dashicons-shield-alt',
            30
        );

        add_submenu_page(
            'wms-dashboard',
            __('Enrolments', 'warranty-management'),
            __('Enrolments', 'warranty-management'),
            'manage_options',
            'wms-enrolments',
            array('WMS_Admin_Enrolments', 'render_page')
        );

        add_submenu_page(
            'wms-dashboard',
            __('Claims', 'warranty-management'),
            __('Claims', 'warranty-management'),
            'manage_options',
            'wms-claims',
            array('WMS_Admin_Claims', 'render_page')
        );

        add_submenu_page(
            'wms-dashboard',
            __('Settings', 'warranty-management'),
            __('Settings', 'warranty-management'),
            'manage_options',
            'wms-settings',
            array('WMS_Settings', 'render_page')
        );
    }

    /**
     * Render dashboard page
     */
    public function render_dashboard()
    {
        global $wpdb;

        $enrolments_table = $wpdb->prefix . 'warranty_enrolments';
        $claims_table = $wpdb->prefix . 'warranty_claims';

        // Get statistics
        $total_enrolments = $wpdb->get_var("SELECT COUNT(*) FROM $enrolments_table");
        $active_warranties = $wpdb->get_var("SELECT COUNT(*) FROM $enrolments_table WHERE warranty_status = 'ACTIVE'");
        $total_claims = $wpdb->get_var("SELECT COUNT(*) FROM $claims_table");
        $open_claims = $wpdb->get_var("SELECT COUNT(*) FROM $claims_table WHERE status = 'OPEN'");
        $pending_review = $wpdb->get_var("SELECT COUNT(*) FROM $claims_table WHERE status IN ('OPEN', 'RESUBMITTED')");

        ?>
        <div class="wrap">
            <h1>
                <?php echo esc_html(get_admin_page_title()); ?>
            </h1>

            <div class="wms-dashboard-stats"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0;">

                <div class="wms-stat-card"
                    style="background: white; padding: 24px; border-radius: 8px; border-left: 4px solid #3b82f6;">
                    <h3 style="margin: 0 0 8px; color: #64748b; font-size: 14px;">Total Enrolments</h3>
                    <p style="margin: 0; font-size: 32px; font-weight: 700; color: #0f172a;">
                        <?php echo number_format($total_enrolments); ?>
                    </p>
                </div>

                <div class="wms-stat-card"
                    style="background: white; padding: 24px; border-radius: 8px; border-left: 4px solid #10b981;">
                    <h3 style="margin: 0 0 8px; color: #64748b; font-size: 14px;">Active Warranties</h3>
                    <p style="margin: 0; font-size: 32px; font-weight: 700; color: #0f172a;">
                        <?php echo number_format($active_warranties); ?>
                    </p>
                </div>

                <div class="wms-stat-card"
                    style="background: white; padding: 24px; border-radius: 8px; border-left: 4px solid #f59e0b;">
                    <h3 style="margin: 0 0 8px; color: #64748b; font-size: 14px;">Total Claims</h3>
                    <p style="margin: 0; font-size: 32px; font-weight: 700; color: #0f172a;">
                        <?php echo number_format($total_claims); ?>
                    </p>
                </div>

                <div class="wms-stat-card"
                    style="background: white; padding: 24px; border-radius: 8px; border-left: 4px solid #ef4444;">
                    <h3 style="margin: 0 0 8px; color: #64748b; font-size: 14px;">Pending Review</h3>
                    <p style="margin: 0; font-size: 32px; font-weight: 700; color: #0f172a;">
                        <?php echo number_format($pending_review); ?>
                    </p>
                </div>

            </div>

            <div class="wms-quick-actions" style="margin-top: 40px;">
                <h2>Quick Actions</h2>
                <p>
                    <a href="<?php echo admin_url('admin.php?page=wms-claims&status=OPEN'); ?>"
                        class="button button-primary button-large">
                        Review Open Claims
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=wms-enrolments'); ?>" class="button button-large">
                        View All Enrolments
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=wms-settings'); ?>" class="button button-large">
                        Configure Settings
                    </a>
                </p>
            </div>

            <?php
            // Recent claims
            $recent_claims = $wpdb->get_results("
                SELECT c.*, e.user_name, e.user_mobile
                FROM $claims_table c
                LEFT JOIN $enrolments_table e ON c.allot_number = e.allot_number
                ORDER BY c.created_at DESC
                LIMIT 10
            ");

            if ($recent_claims):
                ?>
                <div class="wms-recent-claims" style="margin-top: 40px; background: white; padding: 20px; border-radius: 8px;">
                    <h2>Recent Claims</h2>
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th>Ticket ID</th>
                                <th>User</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_claims as $claim): ?>
                                <tr>
                                    <td><strong>
                                            <?php echo esc_html($claim->ticket_id); ?>
                                        </strong></td>
                                    <td>
                                        <?php echo esc_html($claim->user_name); ?><br>
                                        <small>
                                            <?php echo esc_html($claim->user_mobile); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php
                                        $badge_color = array(
                                            'OPEN' => '#f59e0b',
                                            'APPROVED' => '#10b981',
                                            'REJECTED' => '#ef4444',
                                            'RESUBMITTED' => '#3b82f6'
                                        );
                                        $color = $badge_color[$claim->status] ?? '#64748b';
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
                                        <a href="<?php echo admin_url('admin.php?page=wms-claims&action=view&ticket_id=' . urlencode($claim->ticket_id)); ?>"
                                            class="button button-small">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Enqueue admin scripts
     */
    public function enqueue_admin_scripts($hook)
    {
        if (strpos($hook, 'wms-') === false) {
            return;
        }

        wp_enqueue_style('wms-admin', WMS_PLUGIN_URL . 'admin/css/admin.css', array(), WMS_VERSION);
        wp_enqueue_script('wms-admin', WMS_PLUGIN_URL . 'admin/js/admin.js', array('jquery'), WMS_VERSION, true);

        wp_localize_script('wms-admin', 'wmsAdmin', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wms_admin_nonce')
        ));
    }
}
