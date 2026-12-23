<?php

/**
 * Denimyard Full-Width Header Template
 * Permanent Mobile Responsive Fix + Single-Word Denimyard Branding
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div class="site-wrapper">

        <!-- 1. TOP SELVEDGE ANNOUNCEMENT BAR (Full-Width) -->
        <aside class="top-announcement-bar" aria-label="Store Announcement">
            <div class="container-fluid px-3 px-lg-5">
                <div class="announcement-flex">
                    <p class="announcement-text mb-0">
                        Free Islandwide Delivery Over <strong>LKR 7,500</strong>
                    </p>
                </div>
            </div>
        </aside>

        <!-- 2. MAIN FULL-WIDTH STICKY HEADER -->
        <header id="site-header" class="site-header">
            <div class="container-fluid px-3 px-lg-5">
                <div class="header-container">

                    <!-- Mobile Hamburger Button (Mobile & Tablet) -->
                    <button class="mobile-menu-trigger d-lg-none" id="mobileMenuOpenBtn" type="button" aria-label="Open Navigation Menu" aria-expanded="false" aria-controls="mobileDrawer">
                        <svg class="header-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>

                    <!-- Brand Logo -->
                    <div class="header-logo-wrapper">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="brand-logo" rel="home" title="<?php bloginfo('name'); ?>">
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

                    <!-- Desktop Navigation Menu (Editable via WP Admin -> Appearance -> Menus) -->
                    <nav class="desktop-navigation d-none d-lg-flex" aria-label="Primary Navigation">
                        <?php
                        if (has_nav_menu('primary')) {
                            wp_nav_menu(array(
                                'theme_location' => 'primary',
                                'menu_class'     => 'primary-menu-list',
                                'menu_id'        => 'primary-nav',
                                'container'      => false,
                                'fallback_cb'    => false,
                                'depth'          => 3,
                                'walker'         => new DenimYard_Mega_Menu_Walker(),
                            ));
                        } else {
                            $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
                        ?>
                            <ul id="primary-nav" class="primary-menu-list">
                                <li class="level1 nav-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="nav-menu-link">Home</a></li>
                                <li class="level1 nav-item"><a href="<?php echo esc_url($shop_url); ?>" class="nav-menu-link">Shop All Denim</a></li>
                                <li class="level1 nav-item"><a href="<?php echo esc_url(home_url('/product-category/wide-leg/')); ?>" class="nav-menu-link">Wide Leg</a></li>
                                <li class="level1 nav-item"><a href="<?php echo esc_url(home_url('/product-category/flared-bootcut/')); ?>" class="nav-menu-link">Flared &amp; Bootcut</a></li>
                                <li class="level1 nav-item"><a href="<?php echo esc_url(home_url('/product-category/high-waist-skinny/')); ?>" class="nav-menu-link">High-Rise Skinny</a></li>
                                <li class="level1 nav-item"><a href="<?php echo esc_url(home_url('/product-category/mom-fit/')); ?>" class="nav-menu-link">Mom Jeans</a></li>
                                <li class="level1 nav-item"><a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="nav-menu-link">Contact</a></li>
                            </ul>
                        <?php
                        }
                        ?>
                    </nav>

                    <!-- Action Icons (Search, Account, Shopping Bag) -->
                    <div class="header-actions">

                        <!-- Search Trigger -->
                        <button type="button" class="action-btn search-trigger-btn" id="searchModalOpenBtn" aria-label="Search Products" title="Search">
                            <svg class="header-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </button>

                        <!-- My Account -->
                        <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : wp_login_url()); ?>" class="action-btn account-btn" aria-label="My Account" title="My Account">
                            <svg class="header-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </a>

                        <!-- Shopping Bag -->
                        <button type="button" class="action-btn cart-btn" id="miniCartOpenBtn" aria-label="Shopping Bag" title="Shopping Bag">
                            <svg class="header-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                            </svg>
                            <span class="cart-count-badge header-cart-count">
                                <?php echo (function_exists('WC') && WC()->cart) ? esc_html(WC()->cart->get_cart_contents_count()) : '0'; ?>
                            </span>
                        </button>

                    </div>

                </div>
            </div>
        </header>

        <!-- 3. OFF-CANVAS MOBILE NAVIGATION DRAWER -->
        <div class="mobile-drawer-backdrop" id="mobileDrawerBackdrop" aria-hidden="true"></div>
        <aside class="mobile-navigation-drawer" id="mobileDrawer" aria-label="Mobile Navigation" aria-hidden="true">
            <div class="drawer-header">
                <span class="dy-logo-text text-white" style="font-size: 1.25rem;">Denimyard</span>
                <button type="button" class="drawer-close-btn" id="mobileMenuCloseBtn" aria-label="Close Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <div class="drawer-body">
                <nav class="mobile-nav-menu">
                    <?php
                    $mobile_loc = has_nav_menu('mobile') ? 'mobile' : (has_nav_menu('primary') ? 'primary' : '');
                    if ($mobile_loc) {
                        wp_nav_menu(array(
                            'theme_location' => $mobile_loc,
                            'menu_class'     => 'mobile-menu-list',
                            'menu_id'        => 'mobile-nav-list',
                            'container'      => false,
                            'fallback_cb'    => false,
                        ));
                    } else {
                        $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
                    ?>
                        <ul class="mobile-menu-list">
                            <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                            <li><a href="<?php echo esc_url($shop_url); ?>">Shop All Denim</a></li>
                            <li><a href="<?php echo esc_url(home_url('/product-category/wide-leg/')); ?>">Wide Leg Jeans</a></li>
                            <li><a href="<?php echo esc_url(home_url('/product-category/flared-bootcut/')); ?>">Flared &amp; Bootcut</a></li>
                            <li><a href="<?php echo esc_url(home_url('/product-category/high-waist-skinny/')); ?>">High-Rise Skinny</a></li>
                            <li><a href="<?php echo esc_url(home_url('/product-category/mom-fit/')); ?>">Mom Jeans</a></li>
                            <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact Us</a></li>
                        </ul>
                    <?php
                    }
                    ?>
                </nav>
            </div>

            <div class="drawer-footer">
                <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : wp_login_url()); ?>" class="drawer-footer-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>My Account / Track Order</span>
                </a>
            </div>
        </aside>

        <!-- 4. SLIDE-OUT MINI-CART DRAWER -->
        <div class="mini-cart-backdrop" id="miniCartBackdrop" aria-hidden="true"></div>
        <aside class="mini-cart-drawer" id="miniCartDrawer" aria-label="Shopping Bag Drawer" aria-hidden="true">
            <div class="drawer-header">
                <span class="drawer-title">Your Denim Bag</span>
                <button type="button" class="drawer-close-btn" id="miniCartCloseBtn" aria-label="Close Bag">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <?php
            if (function_exists('denimyard_render_mini_cart_body')) {
                denimyard_render_mini_cart_body();
            }
            ?>
        </aside>

        <!-- 5. SLIDE-DOWN FULL-WIDTH SEARCH MODAL -->
        <div class="search-modal-overlay" id="searchModalOverlay" aria-hidden="true">
            <div class="search-modal-card" role="dialog" aria-modal="true" aria-label="Search Store">
                <button type="button" class="search-modal-close" id="searchModalCloseBtn" aria-label="Close search modal">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>

                <div class="search-form-container">
                    <span class="search-subtitle">Search Denimyard Collection</span>
                    <form role="search" method="get" class="modern-search-form" action="<?php echo esc_url(home_url('/')); ?>">
                        <div class="search-input-group">
                            <input type="search" id="headerSearchInput" class="search-field" placeholder="Search by fit, wash, or size (e.g. Wide Leg, High Rise, Elephant Black)..." value="<?php echo get_search_query(); ?>" name="s" autocomplete="off" required>
                            <input type="hidden" name="post_type" value="product">
                            <button type="submit" class="search-submit-btn" aria-label="Search">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>