<?php
/**
 * Custom Full-Width WooCommerce Cart Page Template (woocommerce/cart/cart.php)
 * Sharp 0px Border-Radius, 2-Column Split Layout (Items Table Left + Sticky Order Summary Right)
 *
 * @package Denim_Yard
 * @version 7.9.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_cart');
?>

<div class="dy-cart-layout-grid">

    <!-- LEFT COLUMN: CART ITEMS & COUPON -->
    <div class="dy-cart-items-col">
        <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
            <?php do_action('woocommerce_before_cart_table'); ?>

            <div class="dy-cart-table-wrap">
                <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="product-thumbnail">Product</th>
                            <th class="product-name">Details</th>
                            <th class="product-price">Price</th>
                            <th class="product-quantity">Quantity</th>
                            <th class="product-subtotal">Total</th>
                            <th class="product-remove">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php do_action('woocommerce_before_cart_contents'); ?>

                        <?php
                        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                            $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                            $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

                            if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
                                $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
                                ?>
                                <tr class="woocommerce-cart-form__cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">

                                    <td class="product-thumbnail">
                                        <?php
                                        $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image('woocommerce_gallery_thumbnail'), $cart_item, $cart_item_key);
                                        if (!$product_permalink) {
                                            echo wp_kses_post($thumbnail);
                                        } else {
                                            printf('<a href="%s" class="dy-cart-thumb">%s</a>', esc_url($product_permalink), wp_kses_post($thumbnail));
                                        }
                                        ?>
                                    </td>

                                    <td class="product-name" data-title="<?php esc_attr_e('Product', 'denim-yard'); ?>">
                                        <?php
                                        if (!$product_permalink) {
                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key) . '&nbsp;');
                                        } else {
                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s" class="dy-cart-item-title">%s</a>', esc_url($product_permalink), $_product->get_name()), $cart_item, $cart_item_key));
                                        }
                                        echo wc_get_formatted_cart_item_data($cart_item);
                                        ?>
                                    </td>

                                    <td class="product-price" data-title="<?php esc_attr_e('Price', 'denim-yard'); ?>">
                                        <?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); ?>
                                    </td>

                                    <td class="product-quantity" data-title="<?php esc_attr_e('Quantity', 'denim-yard'); ?>">
                                        <?php
                                        if ($_product->is_sold_individually()) {
                                            $min_quantity = 1;
                                            $max_quantity = 1;
                                        } else {
                                            $min_quantity = 0;
                                            $max_quantity = $_product->get_max_purchase_quantity();
                                        }
                                        echo apply_filters('woocommerce_cart_item_quantity', woocommerce_quantity_input(array(
                                            'input_name'   => "cart[{$cart_item_key}][qty]",
                                            'input_value'  => $cart_item['quantity'],
                                            'max_value'    => $max_quantity,
                                            'min_value'    => $min_quantity,
                                            'product_name' => $_product->get_name(),
                                        ), $_product, false), $cart_item_key, $cart_item);
                                        ?>
                                    </td>

                                    <td class="product-subtotal fw-bold" data-title="<?php esc_attr_e('Subtotal', 'denim-yard'); ?>">
                                        <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?>
                                    </td>

                                    <td class="product-remove">
                                        <?php
                                        echo apply_filters('woocommerce_cart_item_remove_link', sprintf(
                                            '<a href="%s" class="remove dy-cart-remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
                                            esc_url(wc_get_cart_remove_url($cart_item_key)),
                                            esc_html__('Remove this item', 'denim-yard'),
                                            esc_attr($product_id),
                                            esc_attr($_product->get_sku())
                                        ), $cart_item_key);
                                        ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>

                        <?php do_action('woocommerce_cart_contents'); ?>

                        <tr>
                            <td colspan="6" class="actions pt-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <?php if (wc_coupons_enabled()) : ?>
                                        <div class="coupon d-flex gap-0">
                                            <input type="text" name="coupon_code" class="input-text form-control" id="coupon_code" value="" placeholder="<?php esc_attr_e('Promo code (e.g. DENIM10)', 'denim-yard'); ?>" />
                                            <button type="submit" class="btn-dy-primary px-4" name="apply_coupon" value="<?php esc_attr_e('Apply coupon', 'denim-yard'); ?>"><?php esc_html_e('APPLY', 'denim-yard'); ?></button>
                                        </div>
                                    <?php endif; ?>

                                    <button type="submit" class="btn-dy-outline" name="update_cart" value="<?php esc_attr_e('Update cart', 'denim-yard'); ?>"><?php esc_html_e('UPDATE BAG', 'denim-yard'); ?></button>
                                </div>
                                <?php do_action('woocommerce_cart_actions'); ?>
                                <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
                            </td>
                        </tr>

                        <?php do_action('woocommerce_after_cart_contents'); ?>
                    </tbody>
                </table>
            </div>
            <?php do_action('woocommerce_after_cart_table'); ?>
        </form>
    </div>

    <!-- RIGHT COLUMN: STICKY CART TOTALS SUMMARY -->
    <div class="dy-cart-summary-col">
        <div class="dy-cart-summary-card">
            <?php woocommerce_cart_totals(); ?>
        </div>
    </div>

</div>

<?php do_action('woocommerce_after_cart'); ?>
