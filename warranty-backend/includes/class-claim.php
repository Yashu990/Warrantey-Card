<?php
/**
 * Warranty Claim Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class WMS_Claim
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
        add_action('wp_ajax_wms_submit_claim', array($this, 'handle_claim_submission'));
        add_action('wp_ajax_nopriv_wms_submit_claim', array($this, 'handle_claim_submission'));

        add_action('wp_ajax_wms_reupload_video', array($this, 'handle_video_reupload'));
        add_action('wp_ajax_nopriv_wms_reupload_video', array($this, 'handle_video_reupload'));
    }

    /**
     * Handle claim submission
     */
    public function handle_claim_submission()
    {
        // Verify nonce
        if (!check_ajax_referer('wms_claim_nonce', 'nonce', false)) {
            wp_send_json_error(array('message' => 'Security verification failed'), 403);
        }

        // Validate allot number exists
        $allot_number = sanitize_text_field($_POST['allot_number']);
        $enrolment = WMS_Enrolment::get_by_allot_number($allot_number);

        if (!$enrolment) {
            wp_send_json_error(array('message' => 'Invalid Allot Number'), 404);
        }

        if (!WMS_Enrolment::is_warranty_active($allot_number)) {
            wp_send_json_error(array('message' => 'Warranty is not active'), 400);
        }

        // Handle video upload
        $video_result = $this->handle_video_upload();
        if (is_wp_error($video_result)) {
            wp_send_json_error(array('message' => $video_result->get_error_message()), 400);
        }

        global $wpdb;
        $table = $wpdb->prefix . 'warranty_claims';

        // Generate ticket ID
        $ticket_id = WMS_Database::generate_ticket_id();

        // Prepare data
        $data = array(
            'ticket_id' => $ticket_id,
            'allot_number' => $allot_number,
            'issue_description' => sanitize_textarea_field($_POST['issue_description']),
            'video_url' => $video_result['url'],
            'status' => 'OPEN'
        );

        $inserted = $wpdb->insert($table, $data);

        if ($inserted) {
            // Log activity
            WMS_Database::log_activity($ticket_id, 'Claim Submitted', 'user', "Video: {$video_result['filename']}");

            // Send WhatsApp notification
            WMS_WhatsApp::send_claim_received($enrolment->user_mobile, $ticket_id);

            wp_send_json_success(array(
                'message' => 'Claim submitted successfully',
                'ticket_id' => $ticket_id
            ));
        } else {
            wp_send_json_error(array('message' => 'Failed to submit claim'), 500);
        }
    }

    /**
     * Handle video reupload for rejected claims
     */
    public function handle_video_reupload()
    {
        if (!check_ajax_referer('wms_reupload_nonce', 'nonce', false)) {
            wp_send_json_error(array('message' => 'Security verification failed'), 403);
        }

        $ticket_id = sanitize_text_field($_POST['ticket_id']);

        // Verify claim exists and is rejected
        $claim = $this->get_claim_by_ticket_id($ticket_id);

        if (!$claim) {
            wp_send_json_error(array('message' => 'Invalid Ticket ID'), 404);
        }

        if ($claim->status !== 'REJECTED') {
            wp_send_json_error(array('message' => 'Only rejected claims can be reuploaded'), 400);
        }

        // Handle new video upload
        $video_result = $this->handle_video_upload();
        if (is_wp_error($video_result)) {
            wp_send_json_error(array('message' => $video_result->get_error_message()), 400);
        }

        // Delete old video
        if (!empty($claim->video_url)) {
            $this->delete_video($claim->video_url);
        }

        global $wpdb;
        $table = $wpdb->prefix . 'warranty_claims';

        // Update claim
        $updated = $wpdb->update(
            $table,
            array(
                'video_url' => $video_result['url'],
                'status' => 'RESUBMITTED',
                'admin_remark' => null
            ),
            array('ticket_id' => $ticket_id),
            array('%s', '%s', '%s'),
            array('%s')
        );

        if ($updated !== false) {
            WMS_Database::log_activity($ticket_id, 'Video Reuploaded', 'user', "New video: {$video_result['filename']}");

            wp_send_json_success(array('message' => 'Video reuploaded successfully'));
        } else {
            wp_send_json_error(array('message' => 'Failed to update claim'), 500);
        }
    }

    /**
     * Handle video file upload
     */
    private function handle_video_upload()
    {
        if (empty($_FILES['video'])) {
            return new WP_Error('no_file', 'No video file uploaded');
        }

        $file = $_FILES['video'];

        // Validate file type
        $allowed_types = array('video/mp4', 'video/quicktime', 'video/x-msvideo', 'video/webm');
        $file_type = wp_check_filetype($file['name']);

        if (!in_array($file['type'], $allowed_types) && !in_array($file_type['type'], $allowed_types)) {
            return new WP_Error('invalid_type', 'Only MP4, MOV, AVI, and WebM video files are allowed');
        }

        // Validate file size (50MB max)
        $max_size = apply_filters('wms_max_video_size', 50 * 1024 * 1024); // 50MB
        if ($file['size'] > $max_size) {
            return new WP_Error('file_too_large', 'Video file size exceeds 50MB limit');
        }

        // Setup upload directory
        $upload_dir = wp_upload_dir();
        $warranty_dir = $upload_dir['basedir'] . '/warranty-videos';
        $warranty_url = $upload_dir['baseurl'] . '/warranty-videos';

        // Generate unique filename
        $filename = 'claim-' . time() . '-' . wp_generate_password(8, false) . '.' . $file_type['ext'];
        $filepath = $warranty_dir . '/' . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return array(
                'url' => $warranty_url . '/' . $filename,
                'filename' => $filename
            );
        }

        return new WP_Error('upload_failed', 'Failed to upload video file');
    }

    /**
     * Delete video file
     */
    private function delete_video($video_url)
    {
        $upload_dir = wp_upload_dir();
        $warranty_url = $upload_dir['baseurl'] . '/warranty-videos/';

        $filename = str_replace($warranty_url, '', $video_url);
        $filepath = $upload_dir['basedir'] . '/warranty-videos/' . $filename;

        if (file_exists($filepath)) {
            unlink($filepath);
        }
    }

    /**
     * Get claim by ticket ID
     */
    public static function get_claim_by_ticket_id($ticket_id)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'warranty_claims';

        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE ticket_id = %s",
            $ticket_id
        ));
    }

    /**
     * Update claim status (Admin action)
     */
    public static function update_claim_status($ticket_id, $status, $admin_remark = '')
    {
        global $wpdb;
        $table = $wpdb->prefix . 'warranty_claims';

        $data = array(
            'status' => $status,
            'admin_remark' => $admin_remark
        );

        $updated = $wpdb->update(
            $table,
            $data,
            array('ticket_id' => $ticket_id),
            array('%s', '%s'),
            array('%s')
        );

        if ($updated !== false) {
            WMS_Database::log_activity($ticket_id, "Status changed to {$status}", 'admin', $admin_remark);
            return true;
        }

        return false;
    }
}
