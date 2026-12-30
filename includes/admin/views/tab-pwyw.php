<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="rssdd-card">
    <h3>💸 <?php esc_html_e('Pay-What-You-Want (PWYW) / Name Your Price', 'rs-secure-digital-downloads-for-woocommerce'); ?></h3>
    <p class="description"><?php esc_html_e('Gumroad-style open pricing engine. Allows customers to optionally tip or enter any amount above the minimum price on digital downloads.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>

    <table class="form-table">
        <tr>
            <th scope="row"><?php esc_html_e('Enable Pay-What-You-Want', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
            <td>
                <label class="rssdd-switch">
                    <input type="checkbox" name="enable_pwyw" value="1" <?php checked($opts['enable_pwyw'], 'yes'); ?>>
                    <span class="rssdd-slider"></span>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="pwyw_minimum_price"><?php esc_html_e('Default Minimum Price ($)', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
            <td>
                <input type="number" step="0.01" min="0" name="pwyw_minimum_price" id="pwyw_minimum_price" value="<?php echo esc_attr($opts['pwyw_minimum_price']); ?>" />
                <p class="description"><?php esc_html_e('Set to 0 to allow 100% free downloads with optional tips.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="pwyw_suggested_price"><?php esc_html_e('Default Suggested Price ($)', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
            <td>
                <input type="number" step="0.01" min="0" name="pwyw_suggested_price" id="pwyw_suggested_price" value="<?php echo esc_attr($opts['pwyw_suggested_price']); ?>" />
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="pwyw_preset_buttons"><?php esc_html_e('Preset Tip Buttons ($)', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
            <td>
                <input type="text" name="pwyw_preset_buttons" id="pwyw_preset_buttons" value="<?php echo esc_attr($opts['pwyw_preset_buttons']); ?>" class="regular-text" />
                <p class="description"><?php esc_html_e('Comma-separated preset values (e.g. 5, 10, 25, 50) rendered as 1-click tip chips.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
            </td>
        </tr>
    </table>
</div>
