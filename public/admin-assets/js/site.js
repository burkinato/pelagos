/**
 * Biante Coffee - Site JavaScript
 * Extracted from inline scripts in app.blade.php for better caching & performance
 */

// ============================================================
// 1. Coupon Countdown Timer
// ============================================================
(function () {
    var countdownEl = document.getElementById('couponCountdown');
    if (!countdownEl) return;

    var expiresAt = new Date(countdownEl.dataset.expires);

    function updateCountdown() {
        var now = new Date();
        var diff = expiresAt - now;

        if (diff <= 0) {
            countdownEl.innerHTML = '<span class="text-warning fw-bold">Süre Doldu!</span>';
            return;
        }

        var days = Math.floor(diff / (1000 * 60 * 60 * 24));
        var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((diff % (1000 * 60)) / 1000);

        countdownEl.querySelector('.countdown-days').textContent = days;
        countdownEl.querySelector('.countdown-hours').textContent = hours;
        countdownEl.querySelector('.countdown-minutes').textContent = minutes;
        countdownEl.querySelector('.countdown-seconds').textContent = seconds;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
})();

// ============================================================
// 2. jQuery AJAX Cart / Wishlist Handlers
// ============================================================
$(document).ready(function () {
    // Global AJAX Cart Add
    $(document).on('submit', '.ajax-cart-form', function (e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        var originalText = btn.html();

        btn.html('<i class="ph ph-spinner ph-spin"></i> <span>Ekleniyor...</span>').prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function (response) {
                if (response.success) {
                    $('#header-cart-count').text(response.cart_count);
                    $('#header-cart-total').text('₺' + response.cart_total);

                    if (typeof updateMobileCartBadge === 'function') {
                        updateMobileCartBadge(response.cart_count);
                    }

                    btn.html('<i class="ph ph-check-circle"></i> <span>Sepette</span>').addClass('added').prop('disabled', false);

                    updateFreeShippingBar(response);

                    var quickAddModal = bootstrap.Modal.getInstance(document.getElementById('quickAddModal'));
                    if (quickAddModal) {
                        quickAddModal.hide();
                    }

                    // Open cart sidebar instead of toast
                    if (typeof window.openCartSidebar === 'function') {
                        window.openCartSidebar();
                    } else {
                        showToast(response.message, 'success');
                    }
                } else {
                    btn.html(originalText).prop('disabled', false);
                    showToast('Bir hata oluştu.', 'error');
                }
            },
            error: function (xhr) {
                btn.html(originalText).prop('disabled', false);
                showToast('İşlem başarısız.', 'error');
            }
        });
    });

    // Global AJAX Cart Remove
    $(document).on('submit', '.ajax-cart-remove-form', function (e) {
        e.preventDefault();
        var form = $(this);
        var row = form.closest('tr');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function (response) {
                if (response.success) {
                    $('#header-cart-count').text(response.cart_count);
                    $('#header-cart-total').text('₺' + response.cart_total);

                    if (typeof updateMobileCartBadge === 'function') {
                        updateMobileCartBadge(response.cart_count);
                    }

                    if (row.length > 0) {
                        row.fadeOut(300, function () { $(this).remove(); });
                    }

                    if ($('.cart-subtotal').length > 0) {
                        $('.cart-subtotal').text('₺' + response.sub_total);
                        $('.cart-shipping').html(response.shipping_cost);
                        $('.cart-grand-total').text('₺' + response.grand_total);

                        var freeShippingAlert = $('.free-shipping-alert');
                        if (response.is_free_shipping) {
                            freeShippingAlert.addClass('d-none');
                        } else {
                            freeShippingAlert.removeClass('d-none');
                            freeShippingAlert.find('.free-shipping-amount').text('₺' + response.free_shipping_remaining);
                        }
                    }

                    if (response.cart_count === 0) {
                        location.reload();
                    } else {
                        showToast(response.message, 'success');
                    }
                }
            },
            error: function () {
                showToast('Kaldırma işlemi başarısız.', 'error');
            }
        });
    });

    // Global AJAX Cart Clear
    $(document).on('submit', '.ajax-cart-clear-form', function (e) {
        e.preventDefault();
        var form = $(this);

        var modal = new bootstrap.Modal(document.getElementById('clearCartModal'));
        modal.show();

        $('#confirmClearCartBtn').off('click').on('click', function () {
            var btn = $(this);
            var originalText = btn.html();
            btn.html('<i class="ph ph-spinner ph-spin"></i>').prop('disabled', true);

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function (response) {
                    if (response.success) {
                        window.location.reload();
                    } else {
                        modal.hide();
                        btn.html(originalText).prop('disabled', false);
                        showToast('Bir hata oluştu.', 'error');
                    }
                },
                error: function () {
                    modal.hide();
                    btn.html(originalText).prop('disabled', false);
                    showToast('Temizleme işlemi başarısız.', 'error');
                }
            });
        });
    });

    // Global AJAX Wishlist Toggle
    $(document).on('submit', '.ajax-wishlist-form', function (e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button');
        var icon = btn.find('i');

        btn.prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function (response) {
                btn.prop('disabled', false);
                if (response.success) {
                    showToast(response.message, 'success');

                    if (response.added) {
                        btn.addClass('bg-danger-600 text-white').removeClass('bg-main-50 text-main-600');
                        icon.addClass('ph-fill');
                    } else {
                        btn.removeClass('bg-danger-600 text-white').addClass('bg-main-50 text-main-600');
                        icon.removeClass('ph-fill');
                    }

                    $('#wishlist-count').text(response.count);
                }
            },
            error: function (xhr) {
                btn.prop('disabled', false);
                if (xhr.status === 401) {
                    showToast('Favorilere eklemek için giriş yapmalısınız.', 'error');
                    // Login URL is set via meta tag in layout
                    var loginUrl = document.querySelector('meta[name="login-url"]');
                    if (loginUrl) {
                        window.location.href = loginUrl.content;
                    }
                } else {
                    showToast('Bir hata oluştu.', 'error');
                }
            }
        });
    });
});

// ============================================================
// 3. Toast Notification System
// ============================================================
function showToast(message, type) {
    type = type || 'success';
    if (typeof Toast !== 'undefined') {
        Toast.show(message, type);
    }
}

const Toast = {
    show(message, type, duration) {
        type = type || 'success';
        duration = duration || 3000;

        var existingToasts = document.querySelectorAll('.toast-notification');
        existingToasts.forEach(function(toast) { toast.remove(); });

        var toast = document.createElement('div');
        toast.className = 'toast-notification toast-' + type;
        toast.innerHTML =
            '<div class="toast-content">' +
                '<div class="toast-icon">' + this.getIcon(type) + '</div>' +
                '<div class="toast-message">' + message + '</div>' +
                '<button class="toast-close" onclick="this.parentElement.parentElement.remove()">' +
                    '<i class="ph ph-x"></i>' +
                '</button>' +
            '</div>' +
            '<div class="toast-progress"><div class="toast-progress-bar"></div></div>';

        document.body.appendChild(toast);

        // Trigger animation
        requestAnimationFrame(function() {
            toast.classList.add('show');
        });

        var progressBar = toast.querySelector('.toast-progress-bar');
        if (progressBar) {
            progressBar.style.transition = 'width ' + duration + 'ms linear';
            requestAnimationFrame(function() {
                progressBar.style.width = '0%';
            });
        }

        setTimeout(function() {
            toast.classList.add('hiding');
            setTimeout(function() {
                if (toast.parentElement) toast.remove();
            }, 300);
        }, duration);
    },

    getIcon(type) {
        var icons = {
            success: '<i class="ph-fill ph-check-circle"></i>',
            error: '<i class="ph-fill ph-x-circle"></i>',
            warning: '<i class="ph-fill ph-warning"></i>',
            info: '<i class="ph-fill ph-info"></i>'
        };
        return icons[type] || icons.info;
    }
};

// ============================================================
// 4. Cart UI Update & Free Shipping Bar
// ============================================================
function updateCartUI(data) {
    if (data.cart_count !== undefined) {
        var cartCountEl = document.getElementById('header-cart-count');
        if (cartCountEl) cartCountEl.textContent = data.cart_count;
    }
    if (data.cart_total !== undefined) {
        var cartTotalEl = document.getElementById('header-cart-total');
        if (cartTotalEl) cartTotalEl.textContent = '₺' + data.cart_total;
    }

    if (typeof updateMobileCartBadge === 'function' && data.cart_count !== undefined) {
        updateMobileCartBadge(data.cart_count);
    }

    updateFreeShippingBar(data);
}

function updateFreeShippingBar(data) {
    var progressBar = document.querySelector('.free-shipping-progress-bar');
    var remainingEl = document.querySelector('.free-shipping-remaining');
    var messageEl = document.querySelector('.free-shipping-message');

    if (!progressBar) return;

    if (data.is_free_shipping) {
        progressBar.style.width = '100%';
        if (messageEl) messageEl.textContent = 'Ücretsiz kargo kazandınız!';
        if (remainingEl) remainingEl.textContent = '';
    } else if (data.free_shipping_remaining !== undefined) {
        var progress = data.shipping_progress || 0;
        progressBar.style.width = progress + '%';
        if (remainingEl) remainingEl.textContent = '₺' + data.free_shipping_remaining;
    }
}

// ============================================================
// 5. Quantity Controls & Cart Update/Remove (Vanilla JS)
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    // Quantity Plus
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.quantity-plus');
        if (!btn) return;
        e.preventDefault();
        var input = btn.closest('.quantity-controls, .d-flex, .input-group')
                      .querySelector('input[type="number"], input.quantity-input');
        if (input) {
            var max = parseInt(input.getAttribute('max')) || 99;
            var current = parseInt(input.value) || 1;
            if (current < max) {
                input.value = current + 1;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
    });

    // Quantity Minus
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.quantity-minus');
        if (!btn) return;
        e.preventDefault();
        var input = btn.closest('.quantity-controls, .d-flex, .input-group')
                      .querySelector('input[type="number"], input.quantity-input');
        if (input) {
            var min = parseInt(input.getAttribute('min')) || 1;
            var current = parseInt(input.value) || 1;
            if (current > min) {
                input.value = current - 1;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
    });

    // Quantity Change -> Update Cart
    document.addEventListener('change', function(e) {
        var input = e.target.closest('.cart-quantity-input');
        if (!input) return;

        var cartKey = input.dataset.cartId || input.dataset.cartKey;
        if (!cartKey) return;

        var quantity = parseInt(input.value) || 1;

        updateCartQuantity(cartKey, quantity);
    });

    // Remove from cart buttons
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.ajax-cart-remove, .cart-remove-btn');
        if (!btn) return;
        e.preventDefault();

        var cartKey = btn.dataset.cartId || btn.dataset.cartKey;
        if (!cartKey) return;

        showConfirmModal(
            'Ürünü Kaldır',
            'Bu ürünü sepetten kaldırmak istediğinize emin misiniz?',
            function() { removeFromCart(cartKey); }
        );
    });
});

function updateCartQuantity(cartKey, quantity) {
    // Use data-update-url from the input element if available,
    // otherwise fall back to constructing the URL
    var input = document.querySelector('[data-cart-id="' + cartKey + '"].cart-quantity-input');
    var url = (input && input.dataset.updateUrl) ? input.dataset.updateUrl : '/sepet/guncelle/' + encodeURIComponent(cartKey);

    fetch(url, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ quantity: quantity })
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            Toast.show(data.message || 'Sepet güncellendi', 'success');

            updateCartUI(data);

            // Update line total (try data-line-total, then find by cart row)
            var lineTotal = document.querySelector('[data-line-total="' + cartKey + '"]');
            if (!lineTotal) {
                var row = document.querySelector('[data-cart-id="' + cartKey + '"]');
                if (row) {
                    var tr = row.closest('tr, .cart-item-row');
                    if (tr) lineTotal = tr.querySelector('.cart-item-total');
                }
            }
            if (lineTotal) lineTotal.textContent = '₺' + (data.item_total || data.line_total);

            // Update cart summary
            var summaryContainer = document.querySelector('.cart-summary-container');
            if (summaryContainer && data.cart_summary_html) {
                summaryContainer.innerHTML = data.cart_summary_html;
            }
        } else {
            Toast.show(data.message || 'Güncelleme başarısız', 'error');
        }
    })
    .catch(function(error) {
        console.error('Cart update error:', error);
        Toast.show('Bir hata oluştu', 'error');
    });
}

function removeFromCart(cartKey) {
    fetch('/sepet/sil/' + encodeURIComponent(cartKey), {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            Toast.show(data.message || 'Ürün kaldırıldı', 'success');

            updateCartUI(data);

            // Remove row from DOM
            var el = document.querySelector('[data-cart-id="' + cartKey + '"]');
            var row = el ? el.closest('tr, .cart-item-row') : document.querySelector('[data-cart-row="' + cartKey + '"]');
            if (row) {
                row.style.transition = 'opacity 0.3s ease';
                row.style.opacity = '0';
                setTimeout(function() {
                    row.remove();
                    // If cart is empty, reload
                    if (data.cart_count === 0) {
                        location.reload();
                    }
                }, 300);
            }

            // Update cart summary
            var summaryContainer = document.querySelector('.cart-summary-container');
            if (summaryContainer && data.cart_summary_html) {
                summaryContainer.innerHTML = data.cart_summary_html;
            }
        } else {
            Toast.show(data.message || 'Bir hata oluştu', 'error');
        }
    })
    .catch(function(error) {
        console.error('Remove from cart error:', error);
        Toast.show('Bir hata oluştu', 'error');
    });
}

// ============================================================
// 6. Coupon Apply / Remove
// ============================================================
function applyCoupon() {
    var couponInput = document.getElementById('coupon-code-input') || document.querySelector('input[name="coupon_code"]');
    var code = couponInput ? couponInput.value.trim() : '';
    var applyButton = document.querySelector('.apply-coupon-btn');

    if (!code) {
        Toast.show('Lütfen bir kupon kodu giriniz', 'warning');
        return;
    }

    if (applyButton) {
        applyButton.disabled = true;
        applyButton.innerHTML = '<i class="ph ph-spinner ph-spin"></i>';
    }

    fetch('/sepet/kupon', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ coupon_code: code })
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            Toast.show(data.message || 'Kupon uygulandı', 'success');

            var summaryContainer = document.querySelector('.cart-summary-container');
            if (summaryContainer && data.cart_summary_html) {
                summaryContainer.innerHTML = data.cart_summary_html;
            }

            if (couponInput) couponInput.value = '';
        } else {
            Toast.show(data.message || 'Kupon geçersiz', 'error');
        }
    })
    .catch(function(error) {
        console.error('Coupon error:', error);
        Toast.show('Bir hata oluştu', 'error');
    })
    .finally(function() {
        if (applyButton) {
            applyButton.disabled = false;
            applyButton.innerHTML = 'Uygula';
        }
    });
}

function removeCoupon() {
    fetch('/sepet/kupon', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            Toast.show(data.message || 'Kupon kaldırıldı', 'success');

            var summaryContainer = document.querySelector('.cart-summary-container');
            if (summaryContainer && data.cart_summary_html) {
                summaryContainer.innerHTML = data.cart_summary_html;
            }
        } else {
            Toast.show(data.message || 'Bir hata oluştu', 'error');
        }
    })
    .catch(function(error) {
        console.error('Remove coupon error:', error);
        Toast.show('Bir hata oluştu', 'error');
    });
}

// Event delegation for remove coupon button
document.addEventListener('click', function(e) {
    var removeCouponBtn = e.target.closest('.remove-coupon-btn');
    if (removeCouponBtn) {
        e.preventDefault();
        showConfirmModal(
            'Kuponu Kaldır',
            'Bu kuponu kaldırmak istediğinize emin misiniz?',
            removeCoupon
        );
    }
});

// ============================================================
// 7. Confirm Modal System
// ============================================================
var confirmCallback = null;

function showConfirmModal(title, message, onConfirm) {
    confirmCallback = onConfirm;

    var modal = document.getElementById('confirmModal');
    var modalTitle = document.getElementById('confirmModalTitle');
    var modalMessage = document.getElementById('confirmModalMessage');

    if (modalTitle) modalTitle.textContent = title;
    if (modalMessage) modalMessage.textContent = message;

    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function hideConfirmModal() {
    var modal = document.getElementById('confirmModal');
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }
    confirmCallback = null;
}

function confirmModalAction() {
    if (confirmCallback) {
        confirmCallback();
    }
    hideConfirmModal();
}

// ============================================================
// 8. Live Search Implementation
// ============================================================
(function() {
    var searchInput = document.getElementById('live-search-input');
    var searchResults = document.getElementById('live-search-results');

    if (!searchInput || !searchResults) return;

    var loadingEl = searchResults.querySelector('.live-search-loading');
    var contentEl = searchResults.querySelector('.live-search-content');

    if (!loadingEl || !contentEl) return;

    var debounceTimer;
    var activeIndex = -1;
    var currentQuery = '';

    function performSearch(query) {
        if (query.length < 2) {
            hideResults();
            return;
        }

        currentQuery = query;
        showLoading();

        fetch('/arama/canli?q=' + encodeURIComponent(query), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (query !== currentQuery) return;

            hideLoading();

            if (data.success && data.total > 0) {
                renderResults(data);
            } else {
                renderEmpty();
            }
        })
        .catch(function(error) {
            console.error('Live search error:', error);
            hideLoading();
            hideResults();
        });
    }

    function showLoading() {
        searchResults.classList.add('show');
        loadingEl.classList.add('show');
        contentEl.innerHTML = '';
    }

    function hideLoading() {
        loadingEl.classList.remove('show');
    }

    function hideResults() {
        searchResults.classList.remove('show');
        contentEl.innerHTML = '';
        activeIndex = -1;
    }

    function renderResults(data) {
        var html = '';

        // Products
        if (data.products && data.products.length > 0) {
            html += '<div class="live-search-section">' +
                '<div class="live-search-section-title">' +
                    '<i class="ph ph-package"></i> Ürünler' +
                '</div>';

            data.products.forEach(function(product, index) {
                html += '<a href="' + product.url + '" class="live-search-item" data-index="' + index + '">' +
                    '<img src="' + product.image + '" alt="' + product.name + '" class="live-search-item-image" loading="lazy">' +
                    '<div class="live-search-item-info">' +
                        '<div class="live-search-item-name">' + highlightMatch(product.name, currentQuery) + '</div>' +
                        '<div class="live-search-item-meta">' + (product.category || '') + '</div>' +
                    '</div>' +
                    '<div>' +
                        '<span class="live-search-item-price">' + product.formatted_price + '</span>' +
                        (product.formatted_compare_price ? '<span class="live-search-item-old-price">' + product.formatted_compare_price + '</span>' : '') +
                        (product.discount_rate > 0 ? '<span class="live-search-item-badge">%' + product.discount_rate + '</span>' : '') +
                    '</div>' +
                '</a>';
            });

            html += '</div>';
        }

        // Categories
        if (data.categories && data.categories.length > 0) {
            html += '<div class="live-search-section">' +
                '<div class="live-search-section-title">' +
                    '<i class="ph ph-squares-four"></i> Kategoriler' +
                '</div>';

            data.categories.forEach(function(category) {
                html += '<a href="' + category.url + '" class="live-search-item">' +
                    '<div class="live-search-category-icon">' +
                        (category.icon ? '<img src="' + category.icon + '" alt="' + category.name + '" style="width: 20px; height: 20px;">' : '<i class="ph ph-coffee"></i>') +
                    '</div>' +
                    '<div class="live-search-item-info">' +
                        '<div class="live-search-item-name">' + highlightMatch(category.name, currentQuery) + '</div>' +
                        '<div class="live-search-item-meta">' + category.product_count + ' ürün</div>' +
                    '</div>' +
                '</a>';
            });

            html += '</div>';
        }

        // Blog Posts
        if (data.posts && data.posts.length > 0) {
            html += '<div class="live-search-section">' +
                '<div class="live-search-section-title">' +
                    '<i class="ph ph-article"></i> Blog Yazıları' +
                '</div>';

            data.posts.forEach(function(post) {
                html += '<a href="' + post.url + '" class="live-search-item">' +
                    (post.image ? '<img src="' + post.image + '" alt="' + post.title + '" class="live-search-item-image" loading="lazy">' : '<div class="live-search-category-icon"><i class="ph ph-article"></i></div>') +
                    '<div class="live-search-item-info">' +
                        '<div class="live-search-item-name">' + highlightMatch(post.title, currentQuery) + '</div>' +
                    '</div>' +
                '</a>';
            });

            html += '</div>';
        }

        // View all link
        html += '<a href="' + data.search_url + '" class="live-search-view-all">' +
            '<i class="ph ph-magnifying-glass me-8"></i> Tüm sonuçları gör (' + data.total + ' sonuç)' +
        '</a>';

        contentEl.innerHTML = html;
        searchResults.classList.add('show');
    }

    function renderEmpty() {
        contentEl.innerHTML =
            '<div class="live-search-empty">' +
                '<i class="ph ph-magnifying-glass"></i>' +
                '<div>Sonuç bulunamadı</div>' +
                '<small>Farklı bir arama terimi deneyin</small>' +
            '</div>';
        searchResults.classList.add('show');
    }

    function highlightMatch(text, query) {
        if (!query) return text;
        var regex = new RegExp('(' + query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'gi');
        return text.replace(regex, '<strong>$1</strong>');
    }

    // Event Listeners
    searchInput.addEventListener('input', function(e) {
        clearTimeout(debounceTimer);
        var query = e.target.value.trim();

        debounceTimer = setTimeout(function() {
            performSearch(query);
        }, 300);
    });

    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 2) {
            performSearch(this.value.trim());
        }
    });

    // Keyboard navigation
    searchInput.addEventListener('keydown', function(e) {
        var items = contentEl.querySelectorAll('.live-search-item');

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeIndex = Math.min(activeIndex + 1, items.length - 1);
            updateActiveItem(items);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeIndex = Math.max(activeIndex - 1, -1);
            updateActiveItem(items);
        } else if (e.key === 'Enter' && activeIndex >= 0) {
            e.preventDefault();
            if (items[activeIndex]) items[activeIndex].click();
        } else if (e.key === 'Escape') {
            hideResults();
            searchInput.blur();
        }
    });

    function updateActiveItem(items) {
        items.forEach(function(item, index) {
            item.classList.toggle('active', index === activeIndex);
        });

        if (activeIndex >= 0 && items[activeIndex]) {
            items[activeIndex].scrollIntoView({ block: 'nearest' });
        }
    }

    // Click outside to close
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            hideResults();
        }
    });
})();

// ============================================================
// 9. Expose globals
// ============================================================
window.Toast = Toast;
window.updateCartUI = updateCartUI;
window.applyCoupon = applyCoupon;
window.removeCoupon = removeCoupon;
window.showConfirmModal = showConfirmModal;
window.hideConfirmModal = hideConfirmModal;
window.confirmModalAction = confirmModalAction;
