/**
 * RS Secure Digital Downloads Admin Scripts
 */

jQuery(document).ready(function($) {
    'use strict';

    // 1. Dismiss Onboarding Checklist
    $('#rssdd-dismiss-checklist').on('click', function(e) {
        e.preventDefault();
        $('#rssdd-checklist-box').slideUp(250);

        if (typeof rssdd_admin !== 'undefined') {
            $.post(rssdd_admin.ajax_url, {
                action: 'rssdd_dismiss_checklist',
                nonce: rssdd_admin.nonce
            });
        }
    });

    // 2. Deactivation Feedback Modal on plugins.php
    var deactivateLink = $('tr[data-slug="rssdd-for-woocommerce"] .deactivate a, tr[data-plugin="rssdd-for-woocommerce/rssdd-for-woocommerce.php"] .deactivate a');
    var modal = $('#rssdd-deactivate-modal');
    var targetHref = '';

    if (deactivateLink.length && modal.length) {
        deactivateLink.on('click', function(e) {
            e.preventDefault();
            targetHref = $(this).attr('href');
            modal.fadeIn(200);
        });

        $('#rssdd-modal-close-btn').on('click', function() {
            modal.fadeOut(200);
        });

        $('input[name="rssdd_reason"]').on('change', function() {
            var val = $(this).val();
            if (val === 'setup_help') {
                $('#rssdd-support-box').slideDown(150);
                $('#rssdd-feature-box').slideUp(150);
            } else if (val === 'missing_feature') {
                $('#rssdd-feature-box').slideDown(150);
                $('#rssdd-support-box').slideUp(150);
            } else {
                $('#rssdd-support-box').slideUp(150);
                $('#rssdd-feature-box').slideUp(150);
            }
        });

        $('#rssdd-skip-deactivate').on('click', function() {
            if (targetHref) {
                window.location.href = targetHref;
            }
        });

        $('#rssdd-submit-deactivate').on('click', function() {
            var reason = $('input[name="rssdd_reason"]:checked').val() || 'not_specified';
            var details = $('#rssdd-feature-text').val() || '';

            $(this).prop('disabled', true).text('Deactivating...');

            if (typeof rssdd_admin !== 'undefined') {
                $.post(rssdd_admin.ajax_url, {
                    action: 'rssdd_deactivation_feedback',
                    nonce: rssdd_admin.nonce,
                    reason: reason,
                    details: details
                }).always(function() {
                    if (targetHref) {
                        window.location.href = targetHref;
                    }
                });
            } else if (targetHref) {
                window.location.href = targetHref;
            }
        });
    }

    // 3. Live PDF Watermark Visual Canvas Synchronizer
    var updateWatermarkPreview = function() {
        var stamp = $('#rssdd-live-watermark-stamp');
        if (!stamp.length) return;

        var text = $('input[name="watermark_text"]').val() || '';
        var position = $('select[name="watermark_position"]').val() || 'bottom_center';
        var fontSize = $('input[name="watermark_font_size"]').val() || '10';
        var opacity = $('input[name="watermark_opacity"]').val() || '45';
        var color = $('input[name="watermark_color"]').val() || '#64748b';

        var compiledText = text
            .replace('{customer_name}', 'Sarah Connor')
            .replace('{customer_email}', 'sarah@example.com')
            .replace('{order_id}', '94021')
            .replace('{date}', new Date().toISOString().slice(0, 10))
            .replace('{ip}', '192.168.1.1');

        stamp.text(compiledText);
        stamp.removeClass('position-bottom_center position-top_center position-diagonal_center');
        stamp.addClass('position-' + position);
        stamp.css({
            'font-size': Math.max(7, parseInt(fontSize, 10) * 0.85) + 'px',
            'opacity': (parseInt(opacity, 10) / 100),
            'color': color
        });
    };

    $('input[name="watermark_text"], select[name="watermark_position"], input[name="watermark_font_size"], input[name="watermark_opacity"], input[name="watermark_color"]').on('input change', updateWatermarkPreview);

    // 4. Shortcode copy in Product Meta Box
    $('.rssdd-admin-meta-wrap .rssdd-copy-license-btn').on('click', function(e) {
        e.preventDefault();
        var key = $(this).data('key');
        var btn = $(this);
        if (navigator.clipboard) {
            navigator.clipboard.writeText(key).then(function() {
                var originalText = btn.text();
                btn.text('Copied! ✓');
                setTimeout(function() { btn.text(originalText); }, 2000);
            });
        }
    });
});
