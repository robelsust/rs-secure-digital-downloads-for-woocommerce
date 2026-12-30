<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_Admin_Product {

    public static function init() {
        if (!is_admin()) {
            return;
        }

        // Add Meta Box to WooCommerce Product edit screen
        add_action('add_meta_boxes', array(__CLASS__, 'add_product_meta_box'));

        // Save Meta Box data
        add_action('woocommerce_process_product_meta', array(__CLASS__, 'save_product_meta'));
    }

    public static function add_product_meta_box() {
        add_meta_box(
            'rssdd_product_settings',
            '🛡️ ' . __('RS Secure Digital Downloads Digital Settings', 'rs-secure-digital-downloads-for-woocommerce'),
            array(__CLASS__, 'render_product_meta_box'),
            'product',
            'side',
            'high'
        );
    }

    public static function render_product_meta_box($post) {
        wp_nonce_field('rssdd_save_product_meta_nonce', 'rssdd_product_nonce');

        $product = wc_get_product($post->ID);
        $shortcode = '[rssdd_lead_magnet id="' . $post->ID . '"]';
        
        $pwyw_enabled = $product ? $product->get_meta('_rssdd_enable_pwyw') : 'no';
        $suggested = $product ? $product->get_meta('_rssdd_pwyw_suggested') : '';
        $minimum = $product ? $product->get_meta('_rssdd_pwyw_minimum') : '';
        $is_lead_magnet = $product ? $product->get_meta('_rssdd_is_lead_magnet') : 'no';
        ?>
        <div class="rssdd-admin-meta-wrap">
            <!-- 1-Click Shortcode Copier & Permission -->
            <div class="rssdd-meta-field">
                <label>
                    <input type="checkbox" name="_rssdd_is_lead_magnet" value="yes" <?php checked($is_lead_magnet, 'yes'); ?> />
                    <strong>🎁 <?php esc_html_e('Allow 1-Click Free Lead Magnet', 'rs-secure-digital-downloads-for-woocommerce'); ?></strong>
                </label>
                <div style="display:flex; gap:6px; margin-top:8px;">
                    <input type="text" readonly value="<?php echo esc_attr($shortcode); ?>" id="dv-shortcode-field" style="width:100%; font-size:11px; background:#f8fafc;" />
                    <button type="button" class="button button-small rssdd-copy-license-btn" data-key="<?php echo esc_attr($shortcode); ?>">
                        <?php esc_html_e('Copy', 'rs-secure-digital-downloads-for-woocommerce'); ?>
                    </button>
                </div>
                <p class="description" style="font-size:11px; margin-top:3px;"><?php esc_html_e('Enable above to allow visitors to claim this free download via 1-click modal popup shortcode.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
            </div>

            <hr style="border:0; border-top:1px solid #e2e8f0; margin:12px 0;" />

            <!-- PWYW Override -->
            <div class="rssdd-meta-field">
                <label>
                    <input type="checkbox" name="_rssdd_enable_pwyw" value="yes" <?php checked($pwyw_enabled, 'yes'); ?> />
                    <strong>💸 <?php esc_html_e('Enable Pay-What-You-Want', 'rs-secure-digital-downloads-for-woocommerce'); ?></strong>
                </label>
            </div>

            <div class="rssdd-meta-field" style="margin-top:8px;">
                <label style="font-size:12px;"><?php esc_html_e('Suggested Price ($):', 'rs-secure-digital-downloads-for-woocommerce'); ?></label>
                <input type="number" step="0.01" min="0" name="_rssdd_pwyw_suggested" value="<?php echo esc_attr($suggested); ?>" placeholder="10.00" style="width:100%; margin-top:2px;" />
            </div>

            <div class="rssdd-meta-field" style="margin-top:6px;">
                <label style="font-size:12px;"><?php esc_html_e('Minimum Price ($):', 'rs-secure-digital-downloads-for-woocommerce'); ?></label>
                <input type="number" step="0.01" min="0" name="_rssdd_pwyw_minimum" value="<?php echo esc_attr($minimum); ?>" placeholder="0.00" style="width:100%; margin-top:2px;" />
            </div>
        </div>
        <?php
    }

    public static function save_product_meta($post_id) {
        if (!isset($_POST['rssdd_product_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rssdd_product_nonce'])), 'rssdd_save_product_meta_nonce')) {
            return;
        }

        $product = wc_get_product($post_id);
        if (!$product) {
            return;
        }

        $pwyw_enabled = isset($_POST['_rssdd_enable_pwyw']) ? 'yes' : 'no';
        $suggested = isset($_POST['_rssdd_pwyw_suggested']) ? sanitize_text_field(wp_unslash($_POST['_rssdd_pwyw_suggested'])) : '';
        $minimum = isset($_POST['_rssdd_pwyw_minimum']) ? sanitize_text_field(wp_unslash($_POST['_rssdd_pwyw_minimum'])) : '';
        $is_lead_magnet = isset($_POST['_rssdd_is_lead_magnet']) ? 'yes' : 'no';

        $product->update_meta_data('_rssdd_enable_pwyw', $pwyw_enabled);
        $product->update_meta_data('_rssdd_pwyw_suggested', $suggested);
        $product->update_meta_data('_rssdd_pwyw_minimum', $minimum);
        $product->update_meta_data('_rssdd_is_lead_magnet', $is_lead_magnet);

        $product->save();
    }
}
