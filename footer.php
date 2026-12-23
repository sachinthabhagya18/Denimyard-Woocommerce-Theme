<?php

/**
 * Denimyard Full-Width Light Editorial Footer Template
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<footer id="site-footer" class="site-footer">

    <!-- 1. FULL-WIDTH LIGHT BLUE NEWSLETTER BANNER -->
    <div class="footer-newsletter-wrapper">
        <div class="container-fluid px-3 px-lg-5">
            <div class="newsletter-inner">
                <div class="newsletter-headline">
                    <span class="newsletter-tag">The Denimyard Club</span>
                    <h3 class="newsletter-title">Get 10% Off Your First Denim Order</h3>
                    <p class="newsletter-subtitle mb-0">Be the first to know about new wide-leg drops, restocks, and private member sales.</p>
                </div>

                <form class="dy-newsletter-form" action="#" method="post" onsubmit="event.preventDefault(); this.querySelector('.newsletter-success').style.display='block'; this.querySelector('.newsletter-input-group').style.display='none';">
                    <div class="newsletter-input-group">
                        <input type="email" name="email" class="dy-newsletter-input" placeholder="Enter your email address" required autocomplete="email">
                        <button type="submit" class="dy-newsletter-submit" aria-label="Subscribe">
                            <span>Join Now</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>
                    </div>
                    <div class="newsletter-success" style="display: none; color: #0f1e36; font-size: 14px; margin-top: 10px; font-weight: 700;">
                        ✓ Welcome to Denimyard! Use code <strong>DENIM10</strong> at checkout.
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 2. MAIN 4-COLUMN FULL-WIDTH LIGHT FOOTER -->
    <div class="footer-main-grid-wrapper">
        <div class="container-fluid px-3 px-lg-5">
            <div class="dy-footer-grid">

                <!-- Column 1: Brand Identity & Contact -->
                <div class="footer-column brand-column">
                    <div class="footer-brand-logo mb-3">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="text-decoration-none">
                            <?php
                            if (has_custom_logo()) :
                                $custom_logo_id = get_theme_mod('custom_logo');
                                $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
                                if ($logo) :
                            ?>
                                <img src="<?php echo esc_url($logo[0]); ?>" alt="Denimyard" class="logo-img">
                            <?php endif;
                            else : ?>
                                <span class="dy-logo-text">Denimyard</span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <p class="brand-tagline">
                        Engineered exclusively for women. Sculpting high-rise waists, architectural wide-leg drapes, and authentic washes crafted to flatter every curve.
                    </p>
                    <div class="brand-contact-info">
                        <div class="contact-line">
                            <span class="contact-label">Location:</span>
                            <span class="contact-val">4/19B, Seethagama Avissawella Sri Lanka</span>
                        </div>
                        <div class="contact-line">
                            <span class="contact-label">Hotline:</span>
                            <a href="tel:+94770000000" class="contact-val">+94 77 484 6302</a>
                        </div>
                        <div class="contact-line">
                            <span class="contact-label">Email:</span>
                            <a href="mailto:support@denimyard.lk" class="contact-val">support@denimyard.lk</a>
                        </div>
                        <div class="contact-line">
                            <span class="contact-label">Hours:</span>
                            <span class="contact-val">Mon – Sat: 9:00 AM – 6:00 PM</span>
                        </div>
                    </div>
                </div>

                <!-- Column 2: Explore -->
                <div class="footer-column">
                    <h4 class="column-title">Explore</h4>
                    <?php
                    if (has_nav_menu('footer')) {
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'dy-footer-links',
                            'container'      => false,
                        ));
                    } else {
                    ?>
                        <ul class="dy-footer-links">
                            <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                            <li><a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>">Shop All Denim</a></li>
                            <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">Our Story</a></li>
                            <li><a href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/')); ?>">Shopping Bag</a></li>
                            <li><a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/my-account/')); ?>">My Account</a></li>
                        </ul>
                    <?php
                    }
                    ?>
                </div>

                <!-- Column 3: Dynamic WooCommerce Denim Categories -->
                <div class="footer-column">
                    <h4 class="column-title">Denim Fits</h4>
                    <ul class="dy-footer-links">
                        <?php
                        $categories = get_terms(array(
                            'taxonomy'   => 'product_cat',
                            'hide_empty' => false,
                            'number'     => 6,
                            'exclude'    => array(get_option('default_product_cat')),
                        ));
                        if (!empty($categories) && !is_wp_error($categories)) :
                            foreach ($categories as $cat) : ?>
                                <li><a href="<?php echo esc_url(get_term_link($cat)); ?>"><?php echo esc_html($cat->name); ?></a></li>
                            <?php endforeach;
                        else : ?>
                            <li><a href="<?php echo esc_url(home_url('/product-category/wide-leg/')); ?>">Wide Leg &amp; Baggy</a></li>
                            <li><a href="<?php echo esc_url(home_url('/product-category/flared-bootcut/')); ?>">Flared &amp; Bootcut</a></li>
                            <li><a href="<?php echo esc_url(home_url('/product-category/high-waist-skinny/')); ?>">High-Waist Skinny</a></li>
                            <li><a href="<?php echo esc_url(home_url('/product-category/mom-fit/')); ?>">90s Mom Fit</a></li>
                            <li><a href="<?php echo esc_url(home_url('/product-category/denim-jackets/')); ?>">Jackets &amp; Skirts</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Column 4: Customer Care & Policies -->
                <div class="footer-column">
                    <h4 class="column-title">Customer Care</h4>
                    <ul class="dy-footer-links">
                        <li><a href="<?php echo esc_url(home_url('/faqs/')); ?>">FAQs &amp; Size Help</a></li>
                        <!-- <li><a href="<?php echo esc_url(home_url('/delivery-exchange-policy/')); ?>">Delivery &amp; 7-Day Exchange</a></li> -->
                        <li><a href="<?php echo esc_url(home_url('/refund-returns/')); ?>">Refund &amp; Returns Policy</a></li>
                        <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a></li>
                        <li><a href="<?php echo esc_url(home_url('/terms-conditions/')); ?>">Terms &amp; Conditions</a></li>
                        <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact Us</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <!-- 3. SUB-FOOTER -->
    <div class="footer-bottom-bar">
        <div class="container-fluid px-3 px-lg-5">
            <div class="dy-bottom-flex">
                <div class="copyright-info">
                    <p class="mb-0">&copy; <?php echo esc_html(date('Y')); ?> <strong>Denimyard</strong>. All Rights Reserved.</p>
                </div>
                <div class="payment-partners">
                    <span class="footer-location-tag">Colombo, Sri Lanka &bull; Islandwide Delivery</span>
                </div>
            </div>
        </div>
    </div>

</footer>

</div><!-- /.site-wrapper -->

<?php wp_footer(); ?>
</body>

</html>