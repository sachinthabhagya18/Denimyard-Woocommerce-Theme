/**
 * Denim Yard - Front Page Interactive Hero Slider & Product Tab Switcher
 */
document.addEventListener('DOMContentLoaded', function () {
    // 1. Hero Slider Controls & Auto-Rotation
    var slides = document.querySelectorAll('.dy-hero-slide');
    var dots = document.querySelectorAll('.dy-hero-dot');
    var currentSlide = 0;
    var slideTimer = null;

    function goToSlide(index) {
        if (!slides.length) return;
        slides.forEach(function (s, i) {
            s.classList.toggle('is-active', i === index);
        });
        dots.forEach(function (d, i) {
            d.classList.toggle('is-active', i === index);
        });
        currentSlide = index;
    }

    if (slides.length > 1) {
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                var idx = parseInt(this.getAttribute('data-slide'), 10) || 0;
                goToSlide(idx);
                resetTimer();
            });
        });

        function resetTimer() {
            if (slideTimer) clearInterval(slideTimer);
            slideTimer = setInterval(function () {
                var next = (currentSlide + 1) % slides.length;
                goToSlide(next);
            }, 5500);
        }
        resetTimer();
    }

    // 2. Interactive Product Tabs (New Arrivals / Best Sellers / Wide Leg & Flare)
    var tabBtns = document.querySelectorAll('.dy-tab-btn');
    var tabPanes = document.querySelectorAll('.dy-tab-pane');

    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = this.getAttribute('data-tab');
            tabBtns.forEach(function (b) { b.classList.remove('is-active'); });
            tabPanes.forEach(function (p) { p.classList.remove('is-active'); });

            this.classList.add('is-active');
            var targetPane = document.getElementById(targetId);
            if (targetPane) {
                targetPane.classList.add('is-active');
            }
        });
    });

    // 3. Smooth Scroll for Anchor Links
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var targetId = this.getAttribute('href');
            if (targetId && targetId.length > 1) {
                var el = document.querySelector(targetId);
                if (el) {
                    e.preventDefault();
                    el.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });
});
