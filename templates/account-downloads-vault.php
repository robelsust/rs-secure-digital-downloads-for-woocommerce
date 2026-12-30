<?php
if (!defined('ABSPATH')) {
    exit;
}

$rssdd_downloads     = isset($downloads) ? $downloads : WC()->customer->get_downloadable_products();
$rssdd_has_downloads = (bool) $rssdd_downloads;
$rssdd_options       = RSSDD_Settings::get_options();
$rssdd_layout        = $rssdd_options['vault_layout'] ?? 'grid';

do_action('rssdd_before_account_downloads', $rssdd_has_downloads);
?>

<div class="rssdd-account-vault-wrap">
    <div class="rssdd-vault-header">
        <div>
            <h3 class="rssdd-vault-title">🗂️ <?php esc_html_e('My Digital Asset Vault', 'rs-secure-digital-downloads-for-woocommerce'); ?></h3>
            <p class="rssdd-vault-subtitle"><?php esc_html_e('Access, stream, and download your purchased digital files securely.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
        </div>
        <div class="rssdd-vault-count">
            <span><?php echo count($rssdd_downloads); ?> <?php esc_html_e('Files Available', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
        </div>
    </div>

    <?php if ($rssdd_has_downloads): ?>
        <div class="rssdd-items-<?php echo esc_attr($rssdd_layout); ?>">
            <?php foreach ($rssdd_downloads as $rssdd_item):
                $rssdd_file_ext  = strtolower(pathinfo(wp_parse_url($rssdd_item['file']['file'] ?? '', PHP_URL_PATH), PATHINFO_EXTENSION)) ?: 'file';
                $rssdd_product   = wc_get_product($rssdd_item['product_id']);
                $rssdd_thumb_url = $rssdd_product && $rssdd_product->get_image_id() ? wp_get_attachment_image_url($rssdd_product->get_image_id(), 'medium') : '';
            ?>
                <div class="rssdd-asset-card" data-download-id="<?php echo esc_attr($rssdd_item['download_id']); ?>">
                    <?php if ($rssdd_thumb_url): ?>
                        <div class="rssdd-card-thumb">
                            <img src="<?php echo esc_url($rssdd_thumb_url); ?>" alt="<?php echo esc_attr($rssdd_item['product_name']); ?>" loading="lazy" />
                            <span class="rssdd-file-type-badge"><?php echo esc_html(strtoupper($rssdd_file_ext)); ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="rssdd-card-body">
                        <h4 class="rssdd-card-title"><?php echo esc_html($rssdd_item['product_name']); ?></h4>
                        <div class="rssdd-file-name">📁 <?php echo esc_html($rssdd_item['download_name']); ?></div>

                        <div class="rssdd-card-meta">
                            <?php if (!empty($rssdd_item['downloads_remaining'])): ?>
                                <span class="rssdd-meta-pill">
                                    🔄 <?php
                                    /* translators: %s: number of downloads remaining */
                                    printf(esc_html__('%s downloads left', 'rs-secure-digital-downloads-for-woocommerce'), esc_html($rssdd_item['downloads_remaining']));
                                    ?>
                                </span>
                            <?php else: ?>
                                <span class="rssdd-meta-pill is-unlimited">♾️ <?php esc_html_e('Unlimited Access', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
                            <?php endif; ?>

                            <?php if (!empty($rssdd_item['access_expires'])): ?>
                                <span class="rssdd-meta-pill is-expiry">
                                    ⏳ <?php
                                    /* translators: %s: formatted expiration date */
                                    printf(esc_html__('Expires %s', 'rs-secure-digital-downloads-for-woocommerce'), esc_html(date_i18n(get_option('date_format'), strtotime($rssdd_item['access_expires']))));
                                    ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="rssdd-card-actions">
                            <a href="<?php echo esc_url($rssdd_item['download_url']); ?>" class="button rssdd-download-btn" download>
                                ⬇️ <?php esc_html_e('Download File', 'rs-secure-digital-downloads-for-woocommerce'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="rssdd-empty-vault">
            <div class="rssdd-empty-icon">📁</div>
            <h4><?php esc_html_e('No digital downloads found', 'rs-secure-digital-downloads-for-woocommerce'); ?></h4>
            <p><?php esc_html_e('You haven\'t purchased any digital files yet.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="button"><?php esc_html_e('Browse Shop', 'rs-secure-digital-downloads-for-woocommerce'); ?> &rarr;</a>
        </div>
    <?php endif; ?>
</div>

<?php do_action('rssdd_after_account_downloads', $rssdd_has_downloads); ?>
