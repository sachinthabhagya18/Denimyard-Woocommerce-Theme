<?php
/**
 * Denim Yard Dynamic Shop Filter Sidebar (woocommerce/sidebar-filters.php)
 * Pulls Categories & Sizes dynamically from WooCommerce Database
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}

$shop_page_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$current_url   = is_product_taxonomy() ? get_term_link(get_queried_object()) : $shop_page_url;
if (is_wp_error($current_url)) {
    $current_url = $shop_page_url;
}

$selected_cats  = isset($_GET['filter_cat']) ? array_map('sanitize_title', (array) $_GET['filter_cat']) : array();
$selected_sizes = isset($_GET['filter_size']) ? array_map('sanitize_title', (array) $_GET['filter_size']) : array();
$min_price      = isset($_GET['min_price']) ? esc_attr($_GET['min_price']) : '';
$max_price      = isset($_GET['max_price']) ? esc_attr($_GET['max_price']) : '';
$in_stock_only  = (!empty($_GET['in_stock']) && $_GET['in_stock'] === '1');
$orderby_val    = isset($_GET['orderby']) ? sanitize_text_field($_GET['orderby']) : '';
?>

<form method="get" action="<?php echo esc_url($current_url); ?>" class="dy-filter-form">

    <?php if ($orderby_val) : ?>
        <input type="hidden" name="orderby" value="<?php echo esc_attr($orderby_val); ?>">
    <?php endif; ?>

    <!-- 1. AVAILABILITY FILTER -->
    <div class="filter-group is-open">
        <button type="button" class="filter-group-toggle">
            <span>Availability</span>
            <span class="toggle-icon">&minus;</span>
        </button>
        <div class="filter-group-body">
            <label class="dy-checkbox-label">
                <input type="checkbox" name="in_stock" value="1" <?php checked($in_stock_only); ?> onchange="this.form.submit()">
                <span class="custom-check"></span>
                <span>In Stock Only</span>
            </label>
        </div>
    </div>

    <!-- 2. DYNAMIC WOOCOMMERCE CATEGORIES -->
    <?php
    $product_categories = get_terms(array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'exclude'    => array(get_option('default_product_cat')),
    ));
    if (!empty($product_categories) && !is_wp_error($product_categories)) :
    ?>
    <div class="filter-group is-open">
        <button type="button" class="filter-group-toggle">
            <span>Denim Fit &amp; Style</span>
            <span class="toggle-icon">&minus;</span>
        </button>
        <div class="filter-group-body">
            <?php foreach ($product_categories as $cat) :
                $is_checked = in_array($cat->slug, $selected_cats, true);
            ?>
                <label class="dy-checkbox-label">
                    <input type="checkbox" name="filter_cat[]" value="<?php echo esc_attr($cat->slug); ?>" <?php checked($is_checked); ?>>
                    <span class="custom-check"></span>
                    <span><?php echo esc_html($cat->name); ?></span>
                    <span class="count-pill">(<?php echo esc_html($cat->count); ?>)</span>
                </label>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- 3. DYNAMIC WAIST / PRODUCT SIZES (From pa_size Attribute Taxonomy) -->
    <?php
    $size_terms = taxonomy_exists('pa_size') ? get_terms(array('taxonomy' => 'pa_size', 'hide_empty' => true)) : array();
    if (!empty($size_terms) && !is_wp_error($size_terms)) :
    ?>
    <div class="filter-group is-open">
        <button type="button" class="filter-group-toggle">
            <span>Size</span>
            <span class="toggle-icon">&minus;</span>
        </button>
        <div class="filter-group-body">
            <div class="dy-size-swatch-grid">
                <?php foreach ($size_terms as $term) :
                    $active = in_array($term->slug, $selected_sizes, true);
                ?>
                    <label class="dy-size-filter-Chip <?php echo $active ? 'is-selected' : ''; ?>">
                        <input type="checkbox" name="filter_size[]" value="<?php echo esc_attr($term->slug); ?>" <?php checked($active); ?> class="d-none">
                        <span><?php echo esc_html($term->name); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 4. PRICE RANGE FILTER (LKR) -->
    <div class="filter-group is-open">
        <button type="button" class="filter-group-toggle">
            <span>Price Range (LKR)</span>
            <span class="toggle-icon">&minus;</span>
        </button>
        <div class="filter-group-body">
            <div class="dy-price-inputs">
                <div class="price-field">
                    <span class="currency-prefix">Rs</span>
                    <input type="number" name="min_price" value="<?php echo $min_price; ?>" placeholder="0" min="0" step="100">
                </div>
                <span class="price-sep">&ndash;</span>
                <div class="price-field">
                    <span class="currency-prefix">Rs</span>
                    <input type="number" name="max_price" value="<?php echo $max_price; ?>" placeholder="10000" min="0" step="100">
                </div>
            </div>
        </div>
    </div>

    <!-- 5. FILTER ACTION BUTTONS -->
    <div class="dy-filter-actions">
        <button type="submit" class="btn-dy-primary w-100">Apply Filters</button>
        <a href="<?php echo esc_url($shop_page_url); ?>" class="btn-dy-outline w-100 text-center">Clear All</a>
    </div>

</form>