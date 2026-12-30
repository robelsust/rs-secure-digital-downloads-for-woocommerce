<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="rssdd-card">
    <h3><?php esc_html_e('Customer Asset Vault & My Account Display', 'rs-secure-digital-downloads-for-woocommerce'); ?></h3>
    <table class="form-table">
        <tr>
            <th scope="row"><?php esc_html_e('Enable Modern Card-Based Vault', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
            <td>
                <label class="rssdd-switch">
                    <input type="checkbox" name="enable_modern_vault" value="1" <?php checked($opts['enable_modern_vault'], 'yes'); ?>>
                    <span class="rssdd-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Replaces standard WooCommerce My Account downloads table with an elegant, searchable asset vault.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="vault_layout"><?php esc_html_e('Vault Display Layout', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
            <td>
                <select name="vault_layout" id="vault_layout">
                    <option value="grid" <?php selected($opts['vault_layout'], 'grid'); ?>><?php esc_html_e('Modern Responsive Grid (Recommended)', 'rs-secure-digital-downloads-for-woocommerce'); ?></option>
                    <option value="list" <?php selected($opts['vault_layout'], 'list'); ?>><?php esc_html_e('Detailed Compact List', 'rs-secure-digital-downloads-for-woocommerce'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Show File Size Badges', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
            <td>
                <label class="rssdd-switch">
                    <input type="checkbox" name="show_file_sizes" value="1" <?php checked($opts['show_file_sizes'], 'yes'); ?>>
                    <span class="rssdd-slider"></span>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Show Download Counter', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
            <td>
                <label class="rssdd-switch">
                    <input type="checkbox" name="show_download_counter" value="1" <?php checked($opts['show_download_counter'], 'yes'); ?>>
                    <span class="rssdd-slider"></span>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Show Expiration Date Pill', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
            <td>
                <label class="rssdd-switch">
                    <input type="checkbox" name="show_expiry_date" value="1" <?php checked($opts['show_expiry_date'], 'yes'); ?>>
                    <span class="rssdd-slider"></span>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Thank-You Page Instant Download Card', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
            <td>
                <label class="rssdd-switch">
                    <input type="checkbox" name="enable_thankyou_downloads" value="1" <?php checked($opts['enable_thankyou_downloads'], 'yes'); ?>>
                    <span class="rssdd-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Display instant 1-click download buttons on the Order Received / Thank You page without requiring customers to check email.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
            </td>
        </tr>
    </table>
</div>
