<?php
/**
 * Warranty Enrolment Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class WMS_Enrolment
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
        add_action('wp_ajax_wms_submit_enrolment', array($this, 'handle_enrolment'));
        add_action('wp_ajax_nopriv_wms_submit_enrolment', array($this, 'handle_enrolment'));
    }

    /**
     * Handle enrolment submission
     */
    public function handle_enrolment()
    {
        // Verify nonce
        if (!check_ajax_referer('wms_enrolment_nonce', 'nonce', false)) {
            wp_send_json_error(array('message' => 'Security verification failed'), 403);
        }

        // Validate input
        $validation = $this->validate_enrolment_data($_POST);
        if (is_wp_error($validation)) {
            wp_send_json_error(array('message' => $validation->get_error_message()), 400);
        }

        global $wpdb;
        $table = $wpdb->prefix . 'warranty_enrolments';

        // Generate allot number
        $allot_number = WMS_Database::generate_allot_number();

        // Prepare data
        $data = array(
            'allot_number' => $allot_number,
            'product_model' => sanitize_text_field($_POST['product_model']),
            'serial_number' => sanitize_text_field($_POST['serial_number']),
            'purchase_date' => sanitize_text_field($_POST['purchase_date']),
            'user_name' => sanitize_text_field($_POST['user_name']),
            'user_mobile' => sanitize_text_field($_POST['user_mobile']),
            'user_email' => sanitize_email($_POST['user_email']),
            'user_address' => sanitize_textarea_field($_POST['user_address']),
            'warranty_status' => 'ACTIVE'
        );

        // Insert into database
        $inserted = $wpdb->insert($table, $data);

        if ($inserted) {
            // Log activity
            WMS_Database::log_activity(null, 'Enrolment Created', 'system', "Allot Number: {$allot_number}");

            // Send WhatsApp notification
            WMS_WhatsApp::send_enrolment_confirmation($data['user_mobile'], $allot_number);

            wp_send_json_success(array(
                'message' => 'Warranty enrolment successful',
                'allot_number' => $allot_number
            ));
        } else {
            wp_send_json_error(array('message' => 'Failed to save enrolment'), 500);
        }
    }

    /**
     * Validate enrolment data
     */
    private function validate_enrolment_data($data)
    {
        $required_fields = array(
            'product_model',
            'serial_number',
            'purchase_date',
            'user_name',
            'user_mobile',
            'user_email',
            'user_address'
        );

        foreach ($required_fields as $field) {
            if (empty($data[$field])) {
                return new WP_Error('missing_field', "Missing required field: {$field}");
            }
        }

        // Validate email
        if (!is_email($data['user_email'])) {
            return new WP_Error('invalid_email', 'Invalid email address');
        }

        // Validate mobile (10 digits)
        if (!preg_match('/^[0-9]{10}$/', $data['user_mobile'])) {
            return new WP_Error('invalid_mobile', 'Mobile number must be 10 digits');
        }

        // Validate date
        if (!strtotime($data['purchase_date'])) {
            return new WP_Error('invalid_date', 'Invalid purchase date');
        }

        return true;
    }

    /**
     * Get enrolment by allot number
     */
    public static function get_by_allot_number($allot_number)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'warranty_enrolments';

        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE allot_number = %s",
            $allot_number
        ));
    }

    /**
     * Check if warranty is active
     */
    public static function is_warranty_active($allot_number)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'warranty_enrolments';

        $status = $wpdb->get_var($wpdb->prepare(
            "SELECT warranty_status FROM $table WHERE allot_number = %s",
            $allot_number
        ));

        return $status === 'ACTIVE';
    }
}
