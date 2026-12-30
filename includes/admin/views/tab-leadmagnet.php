<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="rssdd-card">
    <h3>🎁 <?php esc_html_e('1-Click Fast Lead Magnet Download Modal', 'rs-secure-digital-downloads-for-woocommerce'); ?></h3>
    <p class="description"><?php esc_html_e('Capture buyer leads at 80%+ conversion rates by skipping the multi-step checkout for $0 digital downloads. Simply insert shortcode [rssdd_lead_magnet id="123"] anywhere.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>

    <table class="form-table">
        <tr>
            <th scope="row"><?php esc_html_e('Enable Lead Magnet Modals', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
            <td>
                <label class="rssdd-switch">
                    <input type="checkbox" name="enable_lead_magnets" value="1" <?php checked($opts['enable_lead_magnets'], 'yes'); ?>>
                    <span class="rssdd-slider"></span>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="lead_magnet_button_text"><?php esc_html_e('Default Button Text', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
            <td>
                <input type="text" name="lead_magnet_button_text" id="lead_magnet_button_text" value="<?php echo esc_attr($opts['lead_magnet_button_text']); ?>" class="regular-text" />
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="lead_magnet_heading"><?php esc_html_e('Modal Heading', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
            <td>
                <input type="text" name="lead_magnet_heading" id="lead_magnet_heading" value="<?php echo esc_attr($opts['lead_magnet_heading']); ?>" class="regular-text" />
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="lead_magnet_subheading"><?php esc_html_e('Modal Subheading', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
            <td>
                <input type="text" name="lead_magnet_subheading" id="lead_magnet_subheading" value="<?php echo esc_attr($opts['lead_magnet_subheading']); ?>" class="large-text" />
            </td>
        </tr>
    </table>
</div>
