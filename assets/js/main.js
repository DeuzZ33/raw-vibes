// =============================================
// RAW VIBES - Main JavaScript
// =============================================

document.addEventListener('DOMContentLoaded', function() {

    // Mobile Menu Toggle
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');

    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            
            // Cambiar ícono (hamburguesa ↔ cerrar)
            if (navMenu.classList.contains('active')) {
                mobileToggle.innerHTML = '✕';
            } else {
                mobileToggle.innerHTML = '☰';
            }
        });
    }

    // =============================================
    // WooCommerce Cart Count Update
    // =============================================
    
    /**
     * Update cart count via AJAX
     */
    function updateCartCount() {
        if (!window.rawVibes || !window.rawVibes.ajaxUrl) {
            return;
        }

        fetch(window.rawVibes.ajaxUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'get_cart_count',
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                const cartCountElement = document.querySelector('.cart-count');
                if (cartCountElement) {
                    cartCountElement.textContent = data.data.count;
                }
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
    }

    // Listen for WooCommerce cart updates
    if (typeof jQuery !== 'undefined' && jQuery.fn.on) {
        // WooCommerce uses jQuery events for cart updates
        jQuery(document).on('wc_fragments_loaded', updateCartCount);
        jQuery(document).on('added_to_cart', updateCartCount);
    } else {
        // Fallback: Update cart count every 2 seconds
        setInterval(updateCartCount, 2000);
    }

    console.log('✅ Raw Vibes JS cargado correctamente');
});