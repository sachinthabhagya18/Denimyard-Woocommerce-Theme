<?php
/**
 * Denim Yard WooCommerce Functions, AJAX Cart Fragments & Product Filter Engine
 *
 * @package Denim_Yard
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. UNIFIED AJAX CART COUNT & MINI-CART DRAWER FRAGMENTS
 */
function denimyard_cart_fragments($fragments) {
    $count = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;

    // Update Header Cart Badge
    $fragments['span.header-cart-count'] = '<span class="cart-count-badge header-cart-count">' . esc_html($count) . '</span>';

    // Update Slide-Out Mini Cart Drawer Body
    ob_start();
    denimyard_render_mini_cart_body();
    $fragments['div#dyMiniCartBody'] = ob_get_clean();

    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'denimyard_cart_fragments');

/**
 * Helper to render the Slide-Out Mini-Cart Drawer content
 */
function denimyard_render_mini_cart_body() {
    ?>
    <div id="dyMiniCartBody" class="mini-cart-body-inner">
        <?php if (function_exists('WC') && WC()->cart && !WC()->cart->is_empty()) : ?>
            <div class="mini-cart-items-list">
                <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                    $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                    $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
                    if ($_product && $_product->exists() && $cart_item['quantity'] > 0) :
                        $product_name      = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);
                        $thumbnail         = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image('woocommerce_gallery_thumbnail'), $cart_item, $cart_item_key);
                        $product_price     = apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key);
                        $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
                        ?>
                        <div class="mini-cart-item">
                            <a href="<?php echo esc_url($product_permalink); ?>" class="mini-cart-thumb">
                                <?php echo wp_kses_post($thumbnail); ?>
                            </a>
                            <div class="mini-cart-info">
                                <a href="<?php echo esc_url($product_permalink); ?>" class="mini-cart-title">
                                    <?php echo esc_html($product_name); ?>
                                </a>
                                <div class="mini-cart-meta">
                                    <span>Qty: <?php echo esc_html($cart_item['quantity']); ?></span>
                                    <span class="mini-cart-price"><?php echo wp_kses_post($product_price); ?></span>
                                </div>
                            </div>
                            <?php
                            echo apply_filters(
                                'woocommerce_cart_item_remove_link',
                                sprintf(
                                    '<a href="%s" class="mini-cart-remove remove_from_cart_button" aria-label="%s" data-product_id="%s" data-cart_item_key="%s">&times;</a>',
                                    esc_url(wc_get_cart_remove_url($cart_item_key)),
                                    esc_attr__('Remove this item', 'denim-yard'),
                                    esc_attr($product_id),
                                    esc_attr($cart_item_key)
                                ),
                                $cart_item_key
                            );
                            ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div class="mini-cart-footer">
                <div class="mini-cart-subtotal">
                    <span>Subtotal</span>
                    <strong><?php echo wp_kses_post(WC()->cart->get_cart_subtotal()); ?></strong>
                </div>
                <p class="mini-cart-note">Shipping &amp; taxes calculated at checkout.</p>
                <div class="mini-cart-actions">
                    <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="btn-dy-outline w-100 text-center">View Bag</a>
                    <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="btn-dy-primary w-100 text-center">Checkout Now</a>
                </div>
            </div>
        <?php else : ?>
            <div class="mini-cart-empty">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <p>Your Denim Yard bag is currently empty.</p>
                <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>" class="btn-dy-primary">
                    Explore Women's Denim
                </a>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * 2. SHOP & ARCHIVE PRODUCT FILTER QUERY (Categories, Size Attributes, Price Range, In-Stock)
 */
function denimyard_filter_woocommerce_products($query) {
    if (!is_admin() && $query->is_main_query() && ((function_exists('is_shop') && is_shop()) || (function_exists('is_product_taxonomy') && is_product_taxonomy()))) {

        if (isset($_GET['max_price']) && trim($_GET['max_price']) === '') {
            unset($_GET['max_price']);
        }
        if (isset($_GET['min_price']) && trim($_GET['min_price']) === '') {
            unset($_GET['min_price']);
        }

        $tax_query  = (array) $query->get('tax_query');
        $meta_query = (array) $query->get('meta_query');

        // 1. Filter by Product Categories (product_cat[])
        if (!empty($_GET['filter_cat'])) {
            $raw_cats  = (array) $_GET['filter_cat'];
            $cat_slugs = array_map('sanitize_title', $raw_cats);
            $tax_query[] = array(
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => $cat_slugs,
                'operator' => 'IN',
            );
        }

        // 2. Filter by Waist Size (filter_size[] -> checks pa_size or product tag/keyword)
        if (!empty($_GET['filter_size'])) {
            $sizes = array_map('sanitize_title', (array) $_GET['filter_size']);
            if (taxonomy_exists('pa_size')) {
                $tax_query[] = array(
                    'taxonomy' => 'pa_size',
                    'field'    => 'slug',
                    'terms'    => $sizes,
                    'operator' => 'IN',
                );
            }
        }

        // 3. Dynamic WooCommerce Attribute Taxonomies (pa_fit, pa_color, pa_size, etc.)
        $attributes = function_exists('wc_get_attribute_taxonomies') ? wc_get_attribute_taxonomies() : array();
        if (!empty($attributes)) {
            foreach ($attributes as $attr) {
                $tax_name = wc_attribute_taxonomy_name($attr->attribute_name);
                if (!empty($_GET[$tax_name])) {
                    $terms = array_map('sanitize_title', (array) $_GET[$tax_name]);
                    $tax_query[] = array(
                        'taxonomy' => $tax_name,
                        'field'    => 'slug',
                        'terms'    => $terms,
                        'operator' => 'IN',
                    );
                }
            }
        }

        // 4. Filter by In-Stock Only
        if (!empty($_GET['in_stock']) && $_GET['in_stock'] === '1') {
            $meta_query[] = array(
                'key'     => '_stock_status',
                'value'   => 'instock',
                'compare' => '=',
            );
        }

        // 5. Filter by Price Range (min_price & max_price)
        if (!empty($_GET['min_price']) || !empty($_GET['max_price'])) {
            $min = (!empty($_GET['min_price']) && is_numeric($_GET['min_price'])) ? floatval($_GET['min_price']) : 0;
            $max = (!empty($_GET['max_price']) && is_numeric($_GET['max_price'])) ? floatval($_GET['max_price']) : 999999;

            if ($max >= $min) {
                $meta_query[] = array(
                    'key'     => '_price',
                    'value'   => array($min, $max),
                    'type'    => 'NUMERIC',
                    'compare' => 'BETWEEN',
                );
            }
        }

        if (!empty($tax_query)) {
            $tax_query['relation'] = 'AND';
            $query->set('tax_query', $tax_query);
        }
        if (!empty($meta_query)) {
            $query->set('meta_query', $meta_query);
        }
    }
}
add_action('woocommerce_product_query', 'denimyard_filter_woocommerce_products', 20);
