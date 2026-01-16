<?php
/**
 * Plugin Settings
 */

if (!defined('ABSPATH')) {
    exit;
}

class WMS_Settings
{

    public static function render_page()
    {
        if (isset($_POST['wms_save_settings'])) {
            check_admin_referer('wms_settings_nonce');
            self::save_settings();
        }

        $settings = get_option('wms_settings', array());

        ?>
        <div class="wrap">
            <h1>
                <?php echo esc_html(get_admin_page_title()); ?>
            </h1>

            <form method="post">
                <?php wp_nonce_field('wms_settings_nonce'); ?>

                <table class="form-table">
                    <tr>
                        <th colspan="2">
                            <h2>WhatsApp Integration</h2>
                        </th>
                    </tr>
                    <tr>
                        <th>Enable WhatsApp Notifications</th>
                        <td>
                            <label>
                                <input type="checkbox" name="whatsapp_enabled" value="1" <?php checked(!empty($settings['whatsapp_enabled'])); ?>>
                                Send automated WhatsApp messages
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th>WhatsApp Provider</th>
                        <td>
                            <select name="whatsapp_provider">
                                <option value="twilio" <?php selected($settings['whatsapp_provider'] ?? '', 'twilio'); ?>
                                    >Twilio</option>
                                <option value="meta" <?php selected($settings['whatsapp_provider'] ?? '', 'meta'); ?>>Meta
                                    WhatsApp Cloud API</option>
                                <option value="custom" <?php selected($settings['whatsapp_provider'] ?? '', 'custom'); ?>
                                    >Custom Webhook</option>
                            </select>
                        </td>
                    </tr>

                    <!-- Twilio Settings -->
                    <tr class="whatsapp-provider twilio-settings">
                        <th colspan="2">
                            <h3>Twilio Configuration</h3>
                        </th>
                    </tr>
                    <tr class="whatsapp-provider twilio-settings">
                        <th>Account SID</th>
                        <td>
                            <input type="text" name="twilio_account_sid"
                                value="<?php echo esc_attr($settings['twilio_account_sid'] ?? ''); ?>" class="regular-text">
                        </td>
                    </tr>
                    <tr class="whatsapp-provider twilio-settings">
                        <th>Auth Token</th>
                        <td>
                            <input type="password" name="twilio_auth_token"
                                value="<?php echo esc_attr($settings['twilio_auth_token'] ?? ''); ?>" class="regular-text">
                        </td>
                    </tr>
                    <tr class="whatsapp-provider twilio-settings">
                        <th>From Number</th>
                        <td>
                            <input type="text" name="twilio_from_number"
                                value="<?php echo esc_attr($settings['twilio_from_number'] ?? ''); ?>" class="regular-text"
                                placeholder="+14155238886">
                            <p class="description">Your Twilio WhatsApp number</p>
                        </td>
                    </tr>

                    <!-- Meta Settings -->
                    <tr class="whatsapp-provider meta-settings" style="display: none;">
                        <th colspan="2">
                            <h3>Meta WhatsApp Cloud API Configuration</h3>
                        </th>
                    </tr>
                    <tr class="whatsapp-provider meta-settings" style="display: none;">
                        <th>Access Token</th>
                        <td>
                            <input type="password" name="meta_access_token"
                                value="<?php echo esc_attr($settings['meta_access_token'] ?? ''); ?>" class="regular-text">
                        </td>
                    </tr>
                    <tr class="whatsapp-provider meta-settings" style="display: none;">
                        <th>Phone Number ID</th>
                        <td>
                            <input type="text" name="meta_phone_number_id"
                                value="<?php echo esc_attr($settings['meta_phone_number_id'] ?? ''); ?>" class="regular-text">
                        </td>
                    </tr>

                    <!-- Custom Webhook -->
                    <tr class="whatsapp-provider custom-settings" style="display: none;">
                        <th colspan="2">
                            <h3>Custom Webhook Configuration</h3>
                        </th>
                    </tr>
                    <tr class="whatsapp-provider custom-settings" style="display: none;">
                        <th>Webhook URL</th>
                        <td>
                            <input type="url" name="custom_webhook_url"
                                value="<?php echo esc_attr($settings['custom_webhook_url'] ?? ''); ?>" class="regular-text">
                            <p class="description">POST request will be sent with JSON: {"mobile": "...", "message": "..."}</p>
                        </td>
                    </tr>

                    <tr>
                        <th colspan="2">
                            <h2>Video Upload Settings</h2>
                        </th>
                    </tr>
                    <tr>
                        <th>Maximum Video Size (MB)</th>
                        <td>
                            <input type="number" name="max_video_size"
                                value="<?php echo esc_attr($settings['max_video_size'] ?? 50); ?>" min="1" max="500">
                            <p class="description">Maximum file size for video uploads</p>
                        </td>
                    </tr>
                    <tr>
                        <th>Allowed Video Formats</th>
                        <td>
                            <label><input type="checkbox" name="allowed_formats[]" value="mp4" <?php checked(in_array('mp4', $settings['allowed_formats'] ?? array('mp4', 'mov', 'avi', 'webm'))); ?>> MP4</label><br>
                            <label><input type="checkbox" name="allowed_formats[]" value="mov" <?php checked(in_array('mov', $settings['allowed_formats'] ?? array('mp4', 'mov', 'avi', 'webm'))); ?>> MOV</label><br>
                            <label><input type="checkbox" name="allowed_formats[]" value="avi" <?php checked(in_array('avi', $settings['allowed_formats'] ?? array('mp4', 'mov', 'avi', 'webm'))); ?>> AVI</label><br>
                            <label><input type="checkbox" name="allowed_formats[]" value="webm" <?php checked(in_array('webm', $settings['allowed_formats'] ?? array('mp4', 'mov', 'avi', 'webm'))); ?>> WebM</label>
                        </td>
                    </tr>

                    <tr>
                        <th colspan="2">
                            <h2>Warranty Settings</h2>
                        </th>
                    </tr>
                    <tr>
                        <th>Default Warranty Duration (Years)</th>
                        <td>
                            <input type="number" name="warranty_duration"
                                value="<?php echo esc_attr($settings['warranty_duration'] ?? 2); ?>" min="1" max="10">
                        </td>
                    </tr>
                </table>

                <?php submit_button('Save Settings', 'primary', 'wms_save_settings'); ?>
            </form>
        </div>

        <script>
            jQuery(document).ready(function ($) {
                function toggleProviderSettings() {
                    var provider = $('select[name="whatsapp_provider"]').val();
                    $('.whatsapp-provider').hide();
                    $('.' + provider + '-settings').show();
                }

                $('select[name="whatsapp_provider"]').on('change', toggleProviderSettings);
                toggleProviderSettings();
            });
        </script>
        <?php
    }

    private static function save_settings()
    {
        $settings = array(
            'whatsapp_enabled' => !empty($_POST['whatsapp_enabled']),
            'whatsapp_provider' => sanitize_text_field($_POST['whatsapp_provider']),
            'twilio_account_sid' => sanitize_text_field($_POST['twilio_account_sid'] ?? ''),
            'twilio_auth_token' => sanitize_text_field($_POST['twilio_auth_token'] ?? ''),
            'twilio_from_number' => sanitize_text_field($_POST['twilio_from_number'] ?? ''),
            'meta_access_token' => sanitize_text_field($_POST['meta_access_token'] ?? ''),
            'meta_phone_number_id' => sanitize_text_field($_POST['meta_phone_number_id'] ?? ''),
            'custom_webhook_url' => esc_url_raw($_POST['custom_webhook_url'] ?? ''),
            'max_video_size' => absint($_POST['max_video_size']),
            'allowed_formats' => array_map('sanitize_text_field', $_POST['allowed_formats'] ?? array()),
            'warranty_duration' => absint($_POST['warranty_duration'])
        );

        update_option('wms_settings', $settings);

        echo '<div class="notice notice-success"><p>Settings saved successfully!</p></div>';
    }
}
