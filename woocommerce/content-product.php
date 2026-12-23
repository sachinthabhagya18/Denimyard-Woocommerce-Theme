<?php
/**
 * Denim Yard Full-Width Product Card Template (woocommerce/content-product.php)
 * Capitalize Titles & Labels, Full 3:4 Portrait Fill
 *
 * @package Denim_Yard
 * @version 9.4.0
 */

if (!defined('ABSPATH')) {
    exit;
}

global $product;

if (empty($product) || !$product->is_visible()) {
    return;
}

$product_id        = $product->get_id();
$is_in_stock       = $product->is_in_stock();
$is_on_sale        = $product->is_on_sale();
$gallery_image_ids = $product->get_gallery_image_ids();
$has_secondary_img = !empty($gallery_image_ids);

// Force Capitalize / Title Case even if product title was saved in ALL CAPS
$raw_title         = get_the_title();
$formatted_title   = function_exists('mb_convert_case')
    ? mb_convert_case(mb_strtolower($raw_title, 'UTF-8'), MB_CASE_TITLE, 'UTF-8')
    : ucwords(strtolower($raw_title));

$discount_percentage = 0;
if ($is_on_sale && $product->is_type('simple')) {
    $regular_price = (float) $product->get_regular_price();
    $sale_price    = (float) $product->get_sale_price();
    if ($regular_price > 0 && $sale_price > 0) {
        $discount_percentage = round((($regular_price - $sale_price) / $regular_price) * 100);
    }
}
?>

<div <?php wc_product_class('modern-product-card-wrapper', $product); ?>>
    <div class="modern-product-card">

        <!-- 1. THUMBNAIL & MEDIA CONTAINER (Full 3:4 Portrait Fill) -->
        <div class="product-media-wrap">

            <!-- Top Badges Row -->
            <div class="product-badges-wrap">
                <?php if (!$is_in_stock) : ?>
                    <span class="product-badge out-of-stock">Sold Out</span>
                <?php elseif ($is_on_sale) : ?>
                    <span class="product-badge sale-badge">
                        <?php echo ($discount_percentage > 0) ? '-' . esc_html($discount_percentage) . '%' : 'Sale'; ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- Product Image Link with Secondary Image Hover Swap -->
            <a href="<?php the_permalink(); ?>" class="product-image-link" title="<?php echo esc_attr($formatted_title); ?>">
                <div class="image-inner <?php echo $has_secondary_img ? 'has-hover-swap' : ''; ?>">
                    <?php
                    if (has_post_thumbnail()) {
                        echo wp_get_attachment_image(get_post_thumbnail_id($product_id), 'large', false, array(
                            'class'   => 'product-img primary-img',
                            'alt'     => esc_attr($formatted_title),
                            'loading' => 'lazy',
                        ));
                    } else {
                        echo '<img src="' . esc_url(wc_placeholder_img_src('large')) . '" class="product-img primary-img" alt="' . esc_attr($formatted_title) . '" loading="lazy" />';
                    }

                    if ($has_secondary_img) {
                        echo wp_get_attachment_image($gallery_image_ids[0], 'large', false, array(
                            'class'   => 'product-img secondary-img',
                            'alt'     => esc_attr($formatted_title),
                            'loading' => 'lazy',
                        ));
                    }
                    ?>
                </div>
            </a>

            <!-- Quick View Floating Icon -->
            <div class="product-quick-actions">
                <a href="<?php the_permalink(); ?>" class="action-icon-btn" title="View Denim Details" aria-label="View Denim Details">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </a>
            </div>

            <!-- Slide-Up Quick Action Bar -->
            <?php if ($is_in_stock) : ?>
                <div class="product-action-bar">
                    <?php if ($product->is_type('simple')) : ?>
                        <a href="<?php echo esc_url($product->add_to_cart_url()); ?>"
                           data-quantity="1"
                           data-product_id="<?php echo esc_attr($product_id); ?>"
                           data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
                           class="modern-quick-add-btn button product_type_simple add_to_cart_button ajax_add_to_cart"
                           aria-label="<?php echo esc_attr($product->add_to_cart_description()); ?>"
                           rel="nofollow">
                            <span>+ Add To Bag</span>
                        </a>
                    <?php else : ?>
                        <a href="<?php the_permalink(); ?>" class="modern-quick-add-btn select-options-btn">
                            <span>Select Waist Size</span>
                        </a>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <div class="product-action-bar sold-out-bar">
                    <span class="sold-out-notice">Out Of Stock</span>
                </div>
            <?php endif; ?>

        </div>

        <!-- 2. PRODUCT INFO -->
        <div class="product-info-wrap">
            <h3 class="product-card-title">
                <a href="<?php the_permalink(); ?>" title="<?php echo esc_attr($formatted_title); ?>">
                    <?php echo esc_html($formatted_title); ?>
                </a>
            </h3>

            <div class="product-price-row">
                <?php echo wp_kses_post($product->get_price_html()); ?>
            </div>
        </div>

    </div>
</div>
