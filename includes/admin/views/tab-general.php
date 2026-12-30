<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="rssdd-card">
    <h3><?php esc_html_e('Link Masking & Anti-Piracy Security', 'rs-secure-digital-downloads-for-woocommerce'); ?></h3>
    <table class="form-table">
        <tr>
            <th scope="row"><?php esc_html_e('Enable Secure Link Masking', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
            <td>
                <label class="rssdd-switch">
                    <input type="checkbox" name="enable_secure_masking" value="1" <?php checked($opts['enable_secure_masking'], 'yes'); ?>>
                    <span class="rssdd-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Converts direct file URLs into signed, cryptographic tokens to prevent direct linking and hotlinking.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="link_expiry_hours"><?php esc_html_e('Link Expiration (Hours)', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
            <td>
                <input type="number" name="link_expiry_hours" id="link_expiry_hours" value="<?php echo esc_attr($opts['link_expiry_hours']); ?>" min="1" max="720" /> <?php esc_html_e('hours', 'rs-secure-digital-downloads-for-woocommerce'); ?>
                <p class="description"><?php esc_html_e('Generated signed download links will expire after this duration. Customers can generate a fresh link anytime from their My Account vault.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('IP Device Restriction', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
            <td>
                <label class="rssdd-switch">
                    <input type="checkbox" name="ip_restriction" value="1" <?php checked($opts['ip_restriction'], 'yes'); ?>>
                    <span class="rssdd-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Lock download links to the specific IP address that placed the order or opened the link.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Digital Checkout Optimizer', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
            <td>
                <label class="rssdd-switch">
                    <input type="checkbox" name="enable_checkout_optimizer" value="1" <?php checked($opts['enable_checkout_optimizer'], 'yes'); ?>>
                    <span class="rssdd-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Automatically unrequires physical shipping & billing address lines when carts contain only digital/downloadable items.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
            </td>
        </tr>
    </table>
</div>
