/**
 * Denim Yard - Header Interactions (Mobile Drawer, Mini-Cart Drawer, Search Modal)
 */
document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Navigation Drawer
    var mobOpen = document.getElementById('mobileMenuOpenBtn');
    var mobClose = document.getElementById('mobileMenuCloseBtn');
    var mobDrawer = document.getElementById('mobileDrawer');
    var mobBack = document.getElementById('mobileDrawerBackdrop');

    function toggleMobileDrawer(open) {
        if (!mobDrawer || !mobBack) return;
        mobDrawer.classList.toggle('is-open', open);
        mobBack.classList.toggle('is-active', open);
        document.body.style.overflow = open ? 'hidden' : '';
    }
    if (mobOpen) mobOpen.addEventListener('click', function () { toggleMobileDrawer(true); });
    if (mobClose) mobClose.addEventListener('click', function () { toggleMobileDrawer(false); });
    if (mobBack) mobBack.addEventListener('click', function () { toggleMobileDrawer(false); });

    // 2. Slide-Out Mini-Cart Drawer
    var cartOpen = document.getElementById('miniCartOpenBtn');
    var cartClose = document.getElementById('miniCartCloseBtn');
    var cartDrawer = document.getElementById('miniCartDrawer');
    var cartBack = document.getElementById('miniCartBackdrop');

    function toggleMiniCart(open) {
        if (!cartDrawer || !cartBack) return;
        cartDrawer.classList.toggle('is-open', open);
        cartBack.classList.toggle('is-active', open);
        document.body.style.overflow = open ? 'hidden' : '';
    }
    if (cartOpen) cartOpen.addEventListener('click', function () { toggleMiniCart(true); });
    if (cartClose) cartClose.addEventListener('click', function () { toggleMiniCart(false); });
    if (cartBack) cartBack.addEventListener('click', function () { toggleMiniCart(false); });

    // Auto-open Mini-Cart when a product is added via AJAX on Shop/Archive/Home
    if (typeof jQuery !== 'undefined') {
        jQuery(document.body).on('added_to_cart', function () {
            toggleMiniCart(true);
        });
    }

    // 3. Slide-Down Search Modal
    var searchOpen = document.getElementById('searchModalOpenBtn');
    var searchClose = document.getElementById('searchModalCloseBtn');
    var searchOverlay = document.getElementById('searchModalOverlay');
    var searchInput = document.getElementById('headerSearchInput');

    function toggleSearchModal(open) {
        if (!searchOverlay) return;
        searchOverlay.classList.toggle('is-active', open);
        if (open && searchInput) {
            setTimeout(function () { searchInput.focus(); }, 100);
        }
    }
    if (searchOpen) searchOpen.addEventListener('click', function () { toggleSearchModal(true); });
    if (searchClose) searchClose.addEventListener('click', function () { toggleSearchModal(false); });
    if (searchOverlay) {
        searchOverlay.addEventListener('click', function (e) {
            if (e.target === searchOverlay) toggleSearchModal(false);
        });
    }
});
