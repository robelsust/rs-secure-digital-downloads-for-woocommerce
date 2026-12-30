<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div id="rssdd-leadmagnet-modal" class="rssdd-modal-root" style="display:none;" aria-hidden="true">
    <div class="rssdd-modal-overlay"></div>
    <div class="rssdd-modal-card" role="dialog" aria-modal="true">
        <button type="button" class="rssdd-modal-close-btn" id="rssdd-close-leadmagnet" aria-label="<?php esc_attr_e('Close Modal', 'rs-secure-digital-downloads-for-woocommerce'); ?>">&times;</button>
        
        <div class="rssdd-modal-inner">
            <div class="rssdd-modal-icon">🎁</div>
            <h3 id="rssdd-leadmagnet-heading"><?php echo esc_html($heading); ?></h3>
            <p id="rssdd-leadmagnet-subheading"><?php echo esc_html($subheading); ?></p>

            <form id="rssdd-leadmagnet-form" class="rssdd-leadmagnet-form">
                <input type="hidden" id="rssdd-product-id" name="product_id" value="" />
                
                <div class="rssdd-form-group">
                    <label for="rssdd-lead-name"><?php esc_html_e('Your Full Name', 'rs-secure-digital-downloads-for-woocommerce'); ?></label>
                    <input type="text" id="rssdd-lead-name" name="name" required placeholder="<?php esc_attr_e('e.g. Alex Smith', 'rs-secure-digital-downloads-for-woocommerce'); ?>" />
                </div>

                <div class="rssdd-form-group">
                    <label for="rssdd-lead-email"><?php esc_html_e('Email Address', 'rs-secure-digital-downloads-for-woocommerce'); ?></label>
                    <input type="email" id="rssdd-lead-email" name="email" required placeholder="<?php esc_attr_e('alex@example.com', 'rs-secure-digital-downloads-for-woocommerce'); ?>" />
                </div>

                <button type="submit" class="button rssdd-leadmagnet-submit-btn" id="rssdd-leadmagnet-submit">
                    ⚡ <?php esc_html_e('Get Instant Download &rarr;', 'rs-secure-digital-downloads-for-woocommerce'); ?>
                </button>
            </form>

            <div id="rssdd-leadmagnet-result" class="rssdd-result-box" style="display:none;"></div>
        </div>
    </div>
</div>
