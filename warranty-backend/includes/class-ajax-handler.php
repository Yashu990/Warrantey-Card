<?php
/**
 * AJAX Handler for Frontend Integration
 */

if (!defined('ABSPATH')) {
    exit;
}

class WMS_Ajax_Handler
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
        // Enqueue scripts
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    /**
     * Enqueue frontend scripts
     */
    public function enqueue_scripts()
    {
        // Only enqueue on warranty pages
        if (!is_page(array('warranty', 'enrolment', 'claim'))) {
            return;
        }

        wp_enqueue_script(
            'wms-ajax',
            WMS_PLUGIN_URL . 'public/js/ajax-handler.js',
            array('jquery'),
            WMS_VERSION,
            true
        );

        // Localize script with AJAX URL and nonces
        wp_localize_script('wms-ajax', 'wmsAjax', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'enrolmentNonce' => wp_create_nonce('wms_enrolment_nonce'),
            'claimNonce' => wp_create_nonce('wms_claim_nonce'),
            'reuploadNonce' => wp_create_nonce('wms_reupload_nonce')
        ));
    }
}
