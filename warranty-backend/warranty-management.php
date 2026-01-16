<?php
/**
 * Plugin Name: Warranty Management System
 * Plugin URI: https://powercharge.com
 * Description: Complete warranty enrolment, claims management, and WhatsApp notification system
 * Version: 1.0.0
 * Author: PowerCharge
 * Author URI: https://powercharge.com
 * License: GPL v2 or later
 * Text Domain: warranty-management
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WMS_VERSION', '1.0.0');
define('WMS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WMS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WMS_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main Warranty Management System Class
 */
class Warranty_Management_System {
    
    /**
     * Instance of this class
     */
    private static $instance = null;
    
    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }
    
    /**
     * Load required dependencies
     */
    private function load_dependencies() {
        // Database
        require_once WMS_PLUGIN_DIR . 'includes/class-database.php';
        
        // Core functionality
        require_once WMS_PLUGIN_DIR . 'includes/class-enrolment.php';
        require_once WMS_PLUGIN_DIR . 'includes/class-claim.php';
        require_once WMS_PLUGIN_DIR . 'includes/class-whatsapp.php';
        require_once WMS_PLUGIN_DIR . 'includes/class-ajax-handler.php';
        
        // Admin
        if (is_admin()) {
            require_once WMS_PLUGIN_DIR . 'admin/class-admin.php';
            require_once WMS_PLUGIN_DIR . 'admin/class-admin-enrolments.php';
            require_once WMS_PLUGIN_DIR . 'admin/class-admin-claims.php';
            require_once WMS_PLUGIN_DIR . 'admin/class-settings.php';
        }
    }
    
    /**
     * Initialize WordPress hooks
     */
    private function init_hooks() {
        // Activation/Deactivation
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        // Initialize components
        add_action('plugins_loaded', array($this, 'init'));
        add_action('init', array($this, 'load_textdomain'));
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        WMS_Database::create_tables();
        WMS_Database::create_upload_directory();
        flush_rewrite_rules();
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        flush_rewrite_rules();
    }
    
    /**
     * Initialize plugin components
     */
    public function init() {
        // Initialize core classes
        WMS_Enrolment::get_instance();
        WMS_Claim::get_instance();
        WMS_WhatsApp::get_instance();
        WMS_Ajax_Handler::get_instance();
        
        // Initialize admin
        if (is_admin()) {
            WMS_Admin::get_instance();
        }
    }
    
    /**
     * Load plugin textdomain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'warranty-management',
            false,
            dirname(WMS_PLUGIN_BASENAME) . '/languages'
        );
    }
}

/**
 * Initialize the plugin
 */
function wms_run() {
    return Warranty_Management_System::get_instance();
}

// Kick off the plugin
wms_run();
