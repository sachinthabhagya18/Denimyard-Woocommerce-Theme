<?php
/**
 * WooCommerce Product Category Thumbnail Card
 *
 * @package Denim_Yard
 * @version 4.7.0
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<div <?php wc_product_cat_class('col-6 col-md-4 col-lg-3', $category); ?>>
    <a href="<?php echo esc_url(get_term_link($category, 'product_cat')); ?>" class="dy-fit-tile d-block text-decoration-none">
        <?php do_action('woocommerce_before_subcategory_title', $category); ?>
        <div class="dy-fit-tile-content">
            <h3 class="dy-fit-name"><?php echo esc_html($category->name); ?> (<?php echo esc_html($category->count); ?>)</h3>
        </div>
    </a>
</div>
