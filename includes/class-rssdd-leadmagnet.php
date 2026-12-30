<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_LeadMagnet {

    public static function init() {
        // Register shortcode [rssdd_lead_magnet id="123"]
        add_shortcode('rssdd_lead_magnet', array(__CLASS__, 'render_lead_magnet_shortcode'));

        // Render modal container in footer
        add_action('wp_footer', array(__CLASS__, 'render_modal_container'));
    }

    public static function render_lead_magnet_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id'    => 0,
            'title' => '',
            'btn'   => ''
        ), $atts);

        $product_id = absint($atts['id']);
        if (!$product_id) {
            return '';
        }

        $product = wc_get_product($product_id);
        if (!$product || !$product->is_downloadable()) {
            return '';
        }

        $options = RSSDD_Settings::get_options();
        $btn_text = !empty($atts['btn']) ? $atts['btn'] : $options['lead_magnet_button_text'];

        ob_start();
        ?>
        <div class="rssdd-lead-magnet-card" data-product-id="<?php echo esc_attr($product_id); ?>">
            <h4><?php echo esc_html(!empty($atts['title']) ? $atts['title'] : $product->get_name()); ?></h4>
            <p><?php echo esc_html($product->get_short_description() ?: __('Get your instant free copy today.', 'rs-secure-digital-downloads-for-woocommerce')); ?></p>
            <button type="button" class="button rssdd-lead-magnet-btn rssdd-open-lead-magnet" data-product-id="<?php echo esc_attr($product_id); ?>" data-product-name="<?php echo esc_attr($product->get_name()); ?>">
                🎁 <?php echo esc_html($btn_text); ?>
            </button>
        </div>
        <?php
        return ob_get_clean();
    }

    public static function render_modal_container() {
        $options = RSSDD_Settings::get_options();
        if ($options['enable_lead_magnets'] !== 'yes') {
            return;
        }

        rssdd_get_template('lead-magnet-modal.php', array(
            'heading'    => $options['lead_magnet_heading'],
            'subheading' => $options['lead_magnet_subheading']
        ));
    }
}
