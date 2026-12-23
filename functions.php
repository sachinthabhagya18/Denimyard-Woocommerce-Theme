<?php
/**
 * Denim Yard Theme Functions & Conditional Asset Management
 * Optimized for Ultra-Fast Page Speed, High Security & Full-Width WooCommerce
 *
 * @package Denim_Yard
 */

if (!defined('ABSPATH')) {
    exit;
}

// =========================================================================
// 1. THEME SETUP, MENUS & WOOCOMMERCE SUPPORT
// =========================================================================
function denimyard_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 90,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array(
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'
    ));

    // Full WooCommerce Support
    add_theme_support('woocommerce', array(
        'thumbnail_image_width' => 700,
        'single_image_width'    => 1100,
        'product_grid'          => array(
            'default_rows'    => 3,
            'min_rows'        => 1,
            'max_rows'        => 10,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 4,
        ),
    ));
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    // Register WP Admin Dashboard Menus (Appearance -> Menus)
    register_nav_menus(array(
        'primary' => __('Primary Header Menu (Denim Yard)', 'denim-yard'),
        'mobile'  => __('Mobile Drawer Menu (Optional - falls back to Primary)', 'denim-yard'),
        'footer'  => __('Footer Explore Menu', 'denim-yard'),
    ));
}
add_action('after_setup_theme', 'denimyard_theme_setup');

// =========================================================================
// 2. GLOBAL & CONDITIONAL PAGE ASSETS (Bootstrap 5 + Modular CSS/JS)
// =========================================================================
function denimyard_enqueue_assets() {
    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();

    // Helper closure for automatic cache-busting via filemtime
    $ver = function($rel_path) use ($theme_dir) {
        $full = $theme_dir . $rel_path;
        return file_exists($full) ? filemtime($full) : '2.0.1';
    };

    // Google Fonts (Open Sans)
    wp_enqueue_style(
        'denimyard-google-fonts',
        'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    // Bootstrap 5.3.3 CSS
    wp_enqueue_style(
        'bootstrap-5-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        array(),
        '5.3.3'
    );

    // Global Base, Header, Footer & Product Card CSS (Auto Cache-Busting)
    wp_enqueue_style('denimyard-main', $theme_uri . '/assets/css/main.css', array('bootstrap-5-css'), $ver('/assets/css/main.css'));
    wp_enqueue_style('denimyard-header', $theme_uri . '/assets/css/header.css', array('denimyard-main'), $ver('/assets/css/header.css'));
    wp_enqueue_style('denimyard-footer', $theme_uri . '/assets/css/footer.css', array('denimyard-main'), $ver('/assets/css/footer.css'));
    wp_enqueue_style('denimyard-product-card', $theme_uri . '/assets/css/product-card.css', array('denimyard-main'), $ver('/assets/css/product-card.css'));

    // Conditional Front Page Assets
    if (is_front_page()) {
        wp_enqueue_style('denimyard-front-page', $theme_uri . '/assets/css/front-page.css', array('denimyard-product-card'), $ver('/assets/css/front-page.css'));
        wp_enqueue_script('denimyard-front-page-js', $theme_uri . '/assets/js/front-page.js', array(), $ver('/assets/js/front-page.js'), array('in_footer' => true, 'strategy' => 'defer'));
    }

    // Conditional Shop & Category Archive Assets + Filters
    if ((function_exists('is_shop') && is_shop()) || (function_exists('is_product_taxonomy') && is_product_taxonomy())) {
        wp_enqueue_style('denimyard-shop-archive', $theme_uri . '/assets/css/shop-archive.css', array('denimyard-product-card'), $ver('/assets/css/shop-archive.css'));
        wp_enqueue_style('denimyard-sidebar-filters', $theme_uri . '/assets/css/sidebar-filters.css', array('denimyard-shop-archive'), $ver('/assets/css/sidebar-filters.css'));
        wp_enqueue_script('denimyard-shop-archive-js', $theme_uri . '/assets/js/shop-archive.js', array(), $ver('/assets/js/shop-archive.js'), array('in_footer' => true, 'strategy' => 'defer'));
        wp_enqueue_script('denimyard-sidebar-filters-js', $theme_uri . '/assets/js/sidebar-filters.js', array(), $ver('/assets/js/sidebar-filters.js'), array('in_footer' => true, 'strategy' => 'defer'));
    }

    // Conditional Single Product Assets
    if (function_exists('is_product') && is_product()) {
        wp_enqueue_style('denimyard-single-product', $theme_uri . '/assets/css/single-product.css', array('denimyard-product-card'), $ver('/assets/css/single-product.css'));
    }

    // Conditional Cart, Checkout & My Account Page Styles
    if (function_exists('is_cart') && is_cart()) {
        wp_enqueue_style('denimyard-cart', $theme_uri . '/assets/css/cart.css', array('denimyard-main'), $ver('/assets/css/cart.css'));
    }
    if (function_exists('is_checkout') && is_checkout()) {
        wp_enqueue_style('denimyard-checkout', $theme_uri . '/assets/css/checkout.css', array('denimyard-main'), $ver('/assets/css/checkout.css'));
    }
    if (function_exists('is_account_page') && is_account_page()) {
        wp_enqueue_style('denimyard-my-account', $theme_uri . '/assets/css/my-account.css', array('denimyard-main'), $ver('/assets/css/my-account.css'));
    }

    // Bootstrap 5.3.3 Bundle JS & Header JS
    wp_enqueue_script('bootstrap-5-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', array('in_footer' => true, 'strategy' => 'defer'));
    wp_enqueue_script('denimyard-header-js', $theme_uri . '/assets/js/header.js', array('bootstrap-5-js'), $ver('/assets/js/header.js'), array('in_footer' => true, 'strategy' => 'defer'));
}
add_action('wp_enqueue_scripts', 'denimyard_enqueue_assets');

// =========================================================================
// 3. SPEED, LAZY LOADING & SECURITY OPTIMIZATIONS
// =========================================================================
add_filter('wp_lazy_loading_enabled', '__return_true');

function denimyard_optimize_image_attributes($attr, $attachment, $size) {
    if (!is_admin()) {
        $attr['loading']  = 'lazy';
        $attr['decoding'] = 'async';
    }
    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'denimyard_optimize_image_attributes', 10, 3);

function denimyard_performance_And_security_init() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    remove_action('wp_head', 'wp_generator');
}
add_action('init', 'denimyard_performance_And_security_init');

add_filter('the_generator', '__return_empty_string');
add_filter('xmlrpc_enabled', '__return_false');

function denimyard_security_headers($headers) {
    if (!is_admin()) {
        $headers['X-Content-Type-Options'] = 'nosniff';
        $headers['X-Frame-Options']        = 'SAMEORIGIN';
        $headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
    }
    return $headers;
}
add_filter('wp_headers', 'denimyard_security_headers');

// =========================================================================
// 4. CUSTOM MEGA / DROPDOWN MENU WALKER (Works with WP Admin -> Menus)
// =========================================================================
class DenimYard_Mega_Menu_Walker extends Walker_Nav_Menu {
    public function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        if ($depth === 0) {
            $output .= "\n" . $indent . '<div class="sub-menu dropdown-menu rounded-0 border-0 shadow-sm">' . "\n" . $indent . '<ul class="menu-level-1 list-unstyled mb-0">' . "\n";
        } else {
            $output .= "\n" . $indent . '<ul class="menu-level-' . ($depth + 1) . ' list-unstyled mb-0">' . "\n";
        }
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        if ($depth === 0) {
            $output .= $indent . "</ul>\n" . $indent . "</div>\n";
        } else {
            $output .= $indent . "</ul>\n";
        }
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent  = ($depth) ? str_repeat("\t", $depth) : '';
        $classes = empty($item->classes) ? array() : (array) $item->classes;

        if ($depth === 0) {
            $classes[] = 'level1 nav-item';
            if (in_array('menu-item-has-children', $classes, true)) {
                $classes[] = 'has-dropdown';
            }
        } else {
            $classes[] = 'level2';
        }

        if (in_array('current-menu-item', $classes, true) || in_array('current-menu-ancestor', $classes, true)) {
            $classes[] = 'active';
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $output .= $indent . '<li' . $class_names . '>';

        $atts           = array();
        $atts['title']  = !empty($item->attr_title) ? $item->attr_title : '';
        $atts['target'] = !empty($item->target)     ? $item->target     : '';
        $atts['rel']    = !empty($item->xfn)        ? $item->xfn        : '';
        $atts['href']   = !empty($item->url)        ? $item->url        : '';
        $atts['class']  = ($depth === 0) ? 'nav-menu-link' : 'sub-menu-link';

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value       = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters('the_title', $item->title, $item->ID);
        $chevron = ($depth === 0 && in_array('menu-item-has-children', $classes, true))
            ? '<svg class="menu-chevron ms-1" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>'
            : '';

        $item_output  = isset($args->before) ? $args->before : '';
        $item_output .= '<a' . $attributes . '>';
        $item_output .= (isset($args->link_before) ? $args->link_before : '') . esc_html($title) . $chevron . (isset($args->link_after) ? $args->link_after : '');
        $item_output .= '</a>';
        $item_output .= isset($args->after) ? $args->after : '';

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

// =========================================================================
// 5. LOAD WOOCOMMERCE CUSTOM FUNCTIONS & FILTERS
// =========================================================================
$wc_functions_file = get_template_directory() . '/woocommerce/wc-functions.php';
if (file_exists($wc_functions_file)) {
    require_once $wc_functions_file;
}


