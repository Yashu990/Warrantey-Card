<?php
/**
 * Database Management Class
 * Handles table creation and database operations
 */

if (!defined('ABSPATH')) {
    exit;
}

class WMS_Database {
    
    /**
     * Create custom database tables
     */
    public static function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        
        // Enrolments table
        $table_enrolments = $wpdb->prefix . 'warranty_enrolments';
        $sql_enrolments = "CREATE TABLE IF NOT EXISTS $table_enrolments (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            allot_number varchar(50) NOT NULL UNIQUE,
            product_model varchar(255) NOT NULL,
            serial_number varchar(255) NOT NULL,
            purchase_date date NOT NULL,
            user_name varchar(255) NOT NULL,
            user_mobile varchar(20) NOT NULL,
            user_email varchar(255) NOT NULL,
            user_address text NOT NULL,
            warranty_status varchar(20) DEFAULT 'ACTIVE',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY allot_number (allot_number),
            KEY warranty_status (warranty_status)
        ) $charset_collate;";
        
        dbDelta($sql_enrolments);
        
        // Claims table
        $table_claims = $wpdb->prefix . 'warranty_claims';
        $sql_claims = "CREATE TABLE IF NOT EXISTS $table_claims (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            ticket_id varchar(50) NOT NULL UNIQUE,
            allot_number varchar(50) NOT NULL,
            issue_description text NOT NULL,
            video_url varchar(500) DEFAULT NULL,
            status varchar(20) DEFAULT 'OPEN',
            admin_remark text DEFAULT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY ticket_id (ticket_id),
            KEY allot_number (allot_number),
            KEY status (status),
            FOREIGN KEY (allot_number) REFERENCES $table_enrolments(allot_number) ON DELETE CASCADE
        ) $charset_collate;";
        
        dbDelta($sql_claims);
        
        // Activity logs table
        $table_logs = $wpdb->prefix . 'warranty_logs';
        $sql_logs = "CREATE TABLE IF NOT EXISTS $table_logs (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            ticket_id varchar(50) DEFAULT NULL,
            action varchar(255) NOT NULL,
            actor varchar(50) NOT NULL,
            details text DEFAULT NULL,
            timestamp datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY ticket_id (ticket_id),
            KEY timestamp (timestamp)
        ) $charset_collate;";
        
        dbDelta($sql_logs);
        
        // Store version
        update_option('wms_db_version', WMS_VERSION);
    }
    
    /**
     * Create upload directory for videos
     */
    public static function create_upload_directory() {
        $upload_dir = wp_upload_dir();
        $warranty_dir = $upload_dir['basedir'] . '/warranty-videos';
        
        if (!file_exists($warranty_dir)) {
            wp_mkdir_p($warranty_dir);
            
            // Create .htaccess for security
            $htaccess_content = "Options -Indexes\n";
            $htaccess_content .= "<Files *.php>\n";
            $htaccess_content .= "deny from all\n";
            $htaccess_content .= "</Files>";
            
            file_put_contents($warranty_dir . '/.htaccess', $htaccess_content);
        }
    }
    
    /**
     * Generate unique Allot Number
     */
    public static function generate_allot_number() {
        global $wpdb;
        
        $table = $wpdb->prefix . 'warranty_enrolments';
        $year = date('Y');
        
        do {
            $random = str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
            $allot_number = "WAR-{$year}-{$random}";
            
            $exists = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table WHERE allot_number = %s",
                $allot_number
            ));
        } while ($exists > 0);
        
        return $allot_number;
    }
    
    /**
     * Generate unique Ticket ID
     */
    public static function generate_ticket_id() {
        global $wpdb;
        
        $table = $wpdb->prefix . 'warranty_claims';
        $year = date('Y');
        
        do {
            $random = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $ticket_id = "TKT-{$year}-{$random}";
            
            $exists = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table WHERE ticket_id = %s",
                $ticket_id
            ));
        } while ($exists > 0);
        
        return $ticket_id;
    }
    
    /**
     * Log activity
     */
    public static function log_activity($ticket_id, $action, $actor, $details = '') {
        global $wpdb;
        
        $table = $wpdb->prefix . 'warranty_logs';
        
        $wpdb->insert(
            $table,
            array(
                'ticket_id' => $ticket_id,
                'action' => sanitize_text_field($action),
                'actor' => sanitize_text_field($actor),
                'details' => sanitize_textarea_field($details)
            ),
            array('%s', '%s', '%s', '%s')
        );
    }
}
