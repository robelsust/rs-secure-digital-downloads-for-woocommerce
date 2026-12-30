/**
 * RS Secure Digital Downloads Frontend JavaScript Engine
 * Pure Vanilla JS (Sub-15ms execution time)
 */

(function() {
    'use strict';

    var RSSDD = {
        init: function() {
            var self = this;
            document.addEventListener('DOMContentLoaded', function() {
                self.bindPWYW();
                self.bindLeadMagnet();
                self.bindLicenseCopy();
            });
        },

        bindPWYW: function() {
            // Preset Tip Buttons
            document.addEventListener('click', function(e) {
                var presetBtn = e.target.closest('.rssdd-preset-btn');
                if (presetBtn) {
                    e.preventDefault();
                    var val = parseFloat(presetBtn.dataset.val);
                    var input = document.getElementById('rssdd-pwyw-input');
                    if (input && !isNaN(val)) {
                        input.value = val.toFixed(2);
                        input.dispatchEvent(new Event('change'));
                    }
                }
            });
        },

        bindLeadMagnet: function() {
            var modal = document.getElementById('rssdd-leadmagnet-modal');
            var closeBtn = document.getElementById('rssdd-close-leadmagnet');
            var form = document.getElementById('rssdd-leadmagnet-form');
            var resultBox = document.getElementById('rssdd-leadmagnet-result');
            var submitBtn = document.getElementById('rssdd-leadmagnet-submit');

            // Open Modal Trigger
            document.addEventListener('click', function(e) {
                var openBtn = e.target.closest('.rssdd-open-lead-magnet');
                if (openBtn) {
                    e.preventDefault();
                    var productId = openBtn.dataset.productId;
                    var productName = openBtn.dataset.productName || '';

                    if (modal) {
                        var hiddenInput = document.getElementById('rssdd-product-id');
                        if (hiddenInput) hiddenInput.value = productId;

                        var heading = document.getElementById('rssdd-leadmagnet-heading');
                        if (heading && productName) {
                            heading.textContent = productName;
                        }

                        if (resultBox) {
                            resultBox.style.display = 'none';
                            resultBox.innerHTML = '';
                        }

                        if (form) {
                            form.style.display = 'block';
                        }

                        modal.style.display = 'flex';
                        modal.setAttribute('aria-hidden', 'false');
                    }
                }
            });

            // Close Modal
            var closeModal = function() {
                if (modal) {
                    modal.style.display = 'none';
                    modal.setAttribute('aria-hidden', 'true');
                }
            };

            if (closeBtn) {
                closeBtn.addEventListener('click', closeModal);
            }

            if (modal) {
                var overlay = modal.querySelector('.rssdd-modal-overlay');
                if (overlay) {
                    overlay.addEventListener('click', closeModal);
                }
            }

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal && modal.style.display !== 'none') {
                    closeModal();
                }
            });

            // Submit Lead Magnet Form via Fetch
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (!submitBtn) return;

                    submitBtn.disabled = true;
                    submitBtn.textContent = rssdd_params.i18n.submitting || 'Processing...';

                    var formData = new FormData(form);
                    formData.append('action', 'rssdd_submit_lead_magnet');
                    formData.append('nonce', rssdd_params.nonce);

                    fetch(rssdd_params.ajax_url, {
                        method: 'POST',
                        body: formData
                    })
                    .then(function(res) { return res.json(); })
                    .then(function(res) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = '⚡ Get Instant Download';

                        if (res.success && res.data) {
                            form.style.display = 'none';
                            if (resultBox) {
                                var html = '<p><strong>🎉 ' + (res.data.message || 'Ready!') + '</strong></p>';
                                if (res.data.downloads && res.data.downloads.length) {
                                    html += '<div style="margin-top:12px; display:flex; flex-direction:column; gap:8px;">';
                                    res.data.downloads.forEach(function(dl) {
                                        html += '<a href="' + dl.url + '" class="button button-primary" download style="display:block; padding:10px 14px; font-weight:bold;">⬇️ Download ' + dl.name + '</a>';
                                    });
                                    html += '</div>';
                                }
                                resultBox.innerHTML = html;
                                resultBox.style.display = 'block';
                            }
                        } else {
                            alert((res.data && res.data.message) || rssdd_params.i18n.error_generic);
                        }
                    })
                    .catch(function() {
                        submitBtn.disabled = false;
                        submitBtn.textContent = '⚡ Get Instant Download';
                        alert(rssdd_params.i18n.error_generic);
                    });
                });
            }
        },

        bindLicenseCopy: function() {
            document.addEventListener('click', function(e) {
                var btn = e.target.closest('.rssdd-copy-license-btn');
                if (btn && btn.dataset.key) {
                    e.preventDefault();
                    var key = btn.dataset.key;
                    var onCopied = function() {
                        var originalText = btn.textContent;
                        btn.textContent = rssdd_params.i18n.copied || 'Copied! ✓';
                        setTimeout(function() {
                            btn.textContent = originalText;
                        }, 2000);
                    };

                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(key).then(onCopied);
                    } else {
                        var textarea = document.createElement('textarea');
                        textarea.value = key;
                        textarea.style.position = 'fixed';
                        textarea.style.opacity = '0';
                        document.body.appendChild(textarea);
                        textarea.focus();
                        textarea.select();
                        try {
                            document.execCommand('copy');
                            onCopied();
                        } catch (err) {}
                        document.body.removeChild(textarea);
                    }
                }
            });
        }
    };

    RS Secure Digital Downloads.init();
    window.RSSDD = RS Secure Digital Downloads;
})();
