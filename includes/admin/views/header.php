<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="rssdd-header-banner">
    <div class="rssdd-logo-area">
        <h1>🛡️ RS Secure Digital Downloads <span>v<?php echo esc_html(RSSDD_VERSION); ?></span></h1>
        <p><?php esc_html_e('All-In-One Digital Asset Engine: Modern Customer Vault, Anti-Piracy PDF Stamping, Secure Link Masking & PWYW Pricing.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
    </div>
    <div class="rssdd-header-actions">
        <span class="rssdd-badge-hpos">✓ HPOS Ready</span>
        <span class="rssdd-badge-blocks">✓ Blocks Ready</span>
        <span class="rssdd-badge-pro-active">✓ 100% Free Edition</span>
    </div>
</div>

<!-- Quick-Start Onboarding Checklist -->
<?php include RSSDD_PATH . 'includes/admin/views/checklist.php'; ?>

<?php
$rssdd_leads_count = absint(get_option('rssdd_leads_count', 0));
$rssdd_pwyw_revenue = floatval(get_option('rssdd_pwyw_total_revenue', 0));
$rssdd_dl_stats = RSSDD_Protection::get_download_summary(30);
$rssdd_total_downloads = $rssdd_dl_stats['total_downloads'];
?>
<!-- Asset Protection & Live ROI Metric Bar -->
<div class="rssdd-metric-bar">
    <div class="rssdd-metric-item">
        <span class="rssdd-metric-icon">📈</span>
        <div>
            <strong><?php esc_html_e('Store Asset Performance (30 Days)', 'rs-secure-digital-downloads-for-woocommerce'); ?>:</strong>
            <span><strong><?php echo esc_html($rssdd_total_downloads); ?></strong> <?php esc_html_e('Secure Downloads', 'rs-secure-digital-downloads-for-woocommerce'); ?> | <strong><?php echo esc_html($rssdd_leads_count); ?></strong> <?php esc_html_e('Leads Captured', 'rs-secure-digital-downloads-for-woocommerce'); ?> | <strong><?php echo wp_kses_post(wc_price($rssdd_pwyw_revenue)); ?></strong> <?php esc_html_e('PWYW Tips Earned', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
        </div>
    </div>
</div>

<h2 class="nav-tab-wrapper rssdd-tabs">
    <a href="?page=rssdd-settings&tab=general" class="nav-tab <?php echo $active_tab === 'general' ? 'nav-tab-active' : ''; ?>">⚙️ <?php esc_html_e('General & Protection', 'rs-secure-digital-downloads-for-woocommerce'); ?></a>
    <a href="?page=rssdd-settings&tab=vault" class="nav-tab <?php echo $active_tab === 'vault' ? 'nav-tab-active' : ''; ?>">🗂️ <?php esc_html_e('Customer Vault', 'rs-secure-digital-downloads-for-woocommerce'); ?></a>
    <a href="?page=rssdd-settings&tab=watermark" class="nav-tab <?php echo $active_tab === 'watermark' ? 'nav-tab-active' : ''; ?>">🛡️ <?php esc_html_e('PDF Watermark', 'rs-secure-digital-downloads-for-woocommerce'); ?></a>
    <a href="?page=rssdd-settings&tab=pwyw" class="nav-tab <?php echo $active_tab === 'pwyw' ? 'nav-tab-active' : ''; ?>">💸 <?php esc_html_e('Pay-What-You-Want', 'rs-secure-digital-downloads-for-woocommerce'); ?></a>
    <a href="?page=rssdd-settings&tab=leadmagnet" class="nav-tab <?php echo $active_tab === 'leadmagnet' ? 'nav-tab-active' : ''; ?>">🎁 <?php esc_html_e('1-Click Lead Magnets', 'rs-secure-digital-downloads-for-woocommerce'); ?></a>
    <a href="?page=rssdd-settings&tab=logs" class="nav-tab <?php echo $active_tab === 'logs' ? 'nav-tab-active' : ''; ?>">📊 <?php esc_html_e('Download Logs', 'rs-secure-digital-downloads-for-woocommerce'); ?></a>
</h2>
