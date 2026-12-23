/**
 * Denim Yard - Shop Archive Off-Canvas Filter Drawer Script
 */
document.addEventListener('DOMContentLoaded', function () {
    var openBtn = document.getElementById('openFilterDrawerBtn');
    var closeBtn = document.getElementById('closeFilterDrawerBtn');
    var drawer = document.getElementById('filterDrawer');
    var backdrop = document.getElementById('filterDrawerBackdrop');

    function toggleFilterDrawer(open) {
        if (!drawer || !backdrop) return;
        drawer.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-active', open);
        document.body.style.overflow = open ? 'hidden' : '';
    }

    if (openBtn) openBtn.addEventListener('click', function () { toggleFilterDrawer(true); });
    if (closeBtn) closeBtn.addEventListener('click', function () { toggleFilterDrawer(false); });
    if (backdrop) backdrop.addEventListener('click', function () { toggleFilterDrawer(false); });
});
