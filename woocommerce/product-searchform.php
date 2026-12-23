<?php
/**
 * Custom Product Search Form
 *
 * @package Denim_Yard
 * @version 7.0.1
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<form role="search" method="get" class="woocommerce-product-search d-flex gap-0" action="<?php echo esc_url(home_url('/')); ?>">
    <input type="search" id="woocommerce-product-search-field-<?php echo isset($index) ? absint($index) : 0; ?>" class="search-field form-control" placeholder="<?php echo esc_attr__('Search womens denim...', 'denim-yard'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
    <button type="submit" value="<?php echo esc_attr_x('Search', 'submit button', 'denim-yard'); ?>" class="btn-dy-primary px-3"><?php echo esc_html_x('Search', 'submit button', 'denim-yard'); ?></button>
    <input type="hidden" name="post_type" value="product" />
</form>
