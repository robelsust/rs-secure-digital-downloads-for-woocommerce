<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_Feedback {

    public static function init() {
        if (!is_admin()) {
            return;
        }

        // Checklist dismissal AJAX
        add_action('wp_ajax_rssdd_dismiss_checklist', array(__CLASS__, 'handle_dismiss_checklist'));

        // Deactivation modal on plugins page
        add_action('current_screen', function($screen) {
            if ($screen && $screen->id === 'plugins') {
                add_action('admin_footer', array(__CLASS__, 'render_deactivation_modal'));
                add_action('wp_ajax_rssdd_deactivation_feedback', array(__CLASS__, 'handle_deactivation_feedback'));
            }
        });
    }

    public static function handle_dismiss_checklist() {
        check_ajax_referer('rssdd_admin_nonce', 'nonce');
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error();
        }

        update_user_meta(get_current_user_id(), 'rssdd_checklist_dismissed', 'yes');
        wp_send_json_success();
    }

    public static function handle_deactivation_feedback() {
        check_ajax_referer('rssdd_admin_nonce', 'nonce');
        if (!current_user_can('activate_plugins')) {
            wp_send_json_error();
        }

        $reason = isset($_POST['reason']) ? sanitize_text_field(wp_unslash($_POST['reason'])) : 'no_reason';
        $details = isset($_POST['details']) ? sanitize_textarea_field(wp_unslash($_POST['details'])) : '';

        $feedback_log = get_option('rssdd_deactivation_log', array());
        $feedback_log[] = array(
            'time'    => current_time('mysql'),
            'reason'  => $reason,
            'details' => $details,
            'version' => RSSDD_VERSION
        );
        update_option('rssdd_deactivation_log', array_slice($feedback_log, -50));

        wp_send_json_success();
    }

    public static function render_deactivation_modal() {
        ?>
        <div id="rssdd-deactivate-modal" class="rssdd-modal-backdrop" style="display:none;">
            <div class="rssdd-modal-dialog">
                <div class="rssdd-modal-header">
                    <h3>🛡️ <?php esc_html_e('Quick Feedback: RS Secure Digital Downloads for WooCommerce', 'rs-secure-digital-downloads-for-woocommerce'); ?></h3>
                    <button type="button" class="rssdd-modal-close" id="rssdd-modal-close-btn">&times;</button>
                </div>
                <div class="rssdd-modal-body">
                    <p><strong><?php esc_html_e('May we ask why you are deactivating RS Secure Digital Downloads?', 'rs-secure-digital-downloads-for-woocommerce'); ?></strong></p>
                    <p class="description"><?php esc_html_e('Your feedback helps us make the plugin better for creators.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>

                    <div class="rssdd-reasons-list">
                        <label class="rssdd-reason-item">
                            <input type="radio" name="rssdd_reason" value="setup_help" />
                            <span>🔧 <?php esc_html_e('I need help setting up downloads or watermarking', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
                        </label>
                        <div id="rssdd-support-box" class="rssdd-support-box" style="display:none;">
                            <p><?php esc_html_e('Our support team is happy to help you configure your digital downloads for free:', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
                            <a href="https://wordpress.org/support/plugin/rs-secure-digital-downloads-for-woocommerce/" target="_blank" class="button button-secondary">💬 <?php esc_html_e('Contact Free Support', 'rs-secure-digital-downloads-for-woocommerce'); ?></a>
                        </div>

                        <label class="rssdd-reason-item">
                            <input type="radio" name="rssdd_reason" value="missing_feature" />
                            <span>💡 <?php esc_html_e('Missing a specific digital product feature', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
                        </label>
                        <div id="rssdd-feature-box" class="rssdd-support-box" style="display:none;">
                            <textarea id="rssdd-feature-text" placeholder="<?php esc_attr_e('What feature would you like to see?', 'rs-secure-digital-downloads-for-woocommerce'); ?>" rows="2" class="widefat"></textarea>
                        </div>

                        <label class="rssdd-reason-item">
                            <input type="radio" name="rssdd_reason" value="temporary" />
                            <span>⏱️ <?php esc_html_e('Temporary debugging / testing another plugin', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
                        </label>

                        <label class="rssdd-reason-item">
                            <input type="radio" name="rssdd_reason" value="other" />
                            <span>❓ <?php esc_html_e('Other reason', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
                        </label>
                    </div>
                </div>
                <div class="rssdd-modal-footer">
                    <button type="button" class="button" id="rssdd-skip-deactivate"><?php esc_html_e('Skip & Deactivate', 'rs-secure-digital-downloads-for-woocommerce'); ?></button>
                    <button type="button" class="button button-primary" id="rssdd-submit-deactivate"><?php esc_html_e('Submit & Deactivate', 'rs-secure-digital-downloads-for-woocommerce'); ?></button>
                </div>
            </div>
        </div>
        <?php
    }
}
