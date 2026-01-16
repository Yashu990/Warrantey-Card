<?php
/**
 * WhatsApp Integration Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class WMS_WhatsApp
{

    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Send enrolment confirmation via WhatsApp
     */
    public static function send_enrolment_confirmation($mobile, $allot_number)
    {
        $message = "✅ Your warranty has been activated!\n\n";
        $message .= "🔢 Allot Number: *{$allot_number}*\n\n";
        $message .= "Keep this number safe for future warranty claims.\n\n";
        $message .= "Thank you for choosing PowerCharge! ⚡";

        return self::send_message($mobile, $message);
    }

    /**
     * Send claim received confirmation
     */
    public static function send_claim_received($mobile, $ticket_id)
    {
        $message = "📋 Warranty claim received!\n\n";
        $message .= "🎫 Ticket ID: *{$ticket_id}*\n\n";
        $message .= "Our team will review your claim and get back to you soon.\n\n";
        $message .= "PowerCharge Support Team";

        return self::send_message($mobile, $message);
    }

    /**
     * Send claim approved notification
     */
    public static function send_claim_approved($mobile, $ticket_id)
    {
        $message = "✅ Great news! Your warranty claim has been *APPROVED*.\n\n";
        $message .= "🎫 Ticket ID: *{$ticket_id}*\n\n";
        $message .= "Our team will contact you shortly for next steps.\n\n";
        $message .= "Thank you for your patience! 🙏";

        return self::send_message($mobile, $message);
    }

    /**
     * Send claim rejected notification
     */
    public static function send_claim_rejected($mobile, $ticket_id, $remark)
    {
        $message = "❌ Your warranty claim requires attention.\n\n";
        $message .= "🎫 Ticket ID: *{$ticket_id}*\n\n";
        $message .= "📝 Reason: {$remark}\n\n";
        $message .= "Please re-upload the video with the required information.\n\n";
        $message .= "PowerCharge Support Team";

        return self::send_message($mobile, $message);
    }

    /**
     * Core WhatsApp sending function
     */
    private static function send_message($mobile, $message)
    {
        $settings = get_option('wms_settings', array());

        // Check if WhatsApp is enabled
        if (empty($settings['whatsapp_enabled'])) {
            return false;
        }

        $provider = $settings['whatsapp_provider'] ?? 'twilio';

        switch ($provider) {
            case 'twilio':
                return self::send_via_twilio($mobile, $message, $settings);

            case 'meta':
                return self::send_via_meta($mobile, $message, $settings);

            case 'custom':
                return self::send_via_custom_gateway($mobile, $message, $settings);

            default:
                return false;
        }
    }

    /**
     * Send via Twilio WhatsApp API
     */
    private static function send_via_twilio($mobile, $message, $settings)
    {
        $account_sid = $settings['twilio_account_sid'] ?? '';
        $auth_token = $settings['twilio_auth_token'] ?? '';
        $from_number = $settings['twilio_from_number'] ?? '';

        if (empty($account_sid) || empty($auth_token) || empty($from_number)) {
            return false;
        }

        $url = "https://api.twilio.com/2010-04-01/Accounts/{$account_sid}/Messages.json";

        $args = array(
            'headers' => array(
                'Authorization' => 'Basic ' . base64_encode("{$account_sid}:{$auth_token}")
            ),
            'body' => array(
                'From' => "whatsapp:{$from_number}",
                'To' => "whatsapp:+91{$mobile}",
                'Body' => $message
            )
        );

        $response = wp_remote_post($url, $args);

        if (is_wp_error($response)) {
            error_log('WhatsApp Twilio Error: ' . $response->get_error_message());
            return false;
        }

        $status_code = wp_remote_retrieve_response_code($response);
        return $status_code >= 200 && $status_code < 300;
    }

    /**
     * Send via Meta WhatsApp Cloud API
     */
    private static function send_via_meta($mobile, $message, $settings)
    {
        $access_token = $settings['meta_access_token'] ?? '';
        $phone_number_id = $settings['meta_phone_number_id'] ?? '';

        if (empty($access_token) || empty($phone_number_id)) {
            return false;
        }

        $url = "https://graph.facebook.com/v17.0/{$phone_number_id}/messages";

        $body = array(
            'messaging_product' => 'whatsapp',
            'to' => "91{$mobile}",
            'type' => 'text',
            'text' => array(
                'body' => $message
            )
        );

        $args = array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $access_token,
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode($body)
        );

        $response = wp_remote_post($url, $args);

        if (is_wp_error($response)) {
            error_log('WhatsApp Meta Error: ' . $response->get_error_message());
            return false;
        }

        $status_code = wp_remote_retrieve_response_code($response);
        return $status_code >= 200 && $status_code < 300;
    }

    /**
     * Send via custom webhook
     */
    private static function send_via_custom_gateway($mobile, $message, $settings)
    {
        $webhook_url = $settings['custom_webhook_url'] ?? '';

        if (empty($webhook_url)) {
            return false;
        }

        $body = array(
            'mobile' => $mobile,
            'message' => $message
        );

        $args = array(
            'body' => json_encode($body),
            'headers' => array(
                'Content-Type' => 'application/json'
            )
        );

        $response = wp_remote_post($webhook_url, $args);

        if (is_wp_error($response)) {
            error_log('WhatsApp Custom Gateway Error: ' . $response->get_error_message());
            return false;
        }

        $status_code = wp_remote_retrieve_response_code($response);
        return $status_code >= 200 && $status_code < 300;
    }
}
