<?php
/**
 * Denim Yard Full-Width Shop & Category Archive Template (woocommerce/archive-product.php)
 * Capitalize Labels, Global Theme Variables & 100% Dynamic WooCommerce Data
 *
 * @package Denim_Yard
 * @version 8.6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="shop-archive-main">

    <!-- 1. FULL-WIDTH ARCHIVE HEADER BANNER -->
    <section class="shop-archive-header-banner">
        <div class="container-fluid px-3 px-lg-5">
            <div class="archive-header-inner">
                <?php if (function_exists('woocommerce_breadcrumb')) : ?>
                    <div class="shop-breadcrumb-wrap">
                        <?php woocommerce_breadcrumb(array(
                            'delimiter'   => '<span class="crumb-sep">/</span>',
                            'wrap_before' => '<nav class="modern-breadcrumb" aria-label="Breadcrumb">',
                            'wrap_after'  => '</nav>',
                            'before'      => '<span class="crumb-item">',
                            'after'       => '</span>',
                        )); ?>
                    </div>
                <?php endif; ?>

                <?php if (apply_filters('woocommerce_show_page_title', true)) : ?>
                    <h1 class="shop-page-title"><?php woocommerce_page_title(); ?></h1>
                <?php endif; ?>

                <?php do_action('woocommerce_archive_description'); ?>
            </div>
        </div>
    </section>

    <!-- 2. FULL-WIDTH TOP FILTER & SORT UTILITY BAR -->
    <div class="shop-utility-bar">
        <div class="container-fluid px-3 px-lg-5">
            <div class="utility-bar-flex">

                <!-- Left: Filter Drawer Trigger & Dynamic Result Count -->
                <div class="utility-left-group">
                    <button type="button" class="modern-filter-btn" id="openFilterDrawerBtn" aria-label="Open Filters" aria-controls="filterDrawer">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <line x1="4" y1="21" x2="4" y2="14"></line>
                            <line x1="4" y1="10" x2="4" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12" y2="3"></line>
                            <line x1="20" y1="21" x2="20" y2="16"></line>
                            <line x1="20" y1="12" x2="20" y2="3"></line>
                            <line x1="1" y1="14" x2="7" y2="14"></line>
                            <line x1="9" y1="8" x2="15" y2="8"></line>
                            <line x1="17" y1="16" x2="23" y2="16"></line>
                        </svg>
                        <span>Filter &amp; Size</span>
                    </button>

                    <div class="shop-result-count-wrap">
                        <?php woocommerce_result_count(); ?>
                    </div>
                </div>

                <!-- Right: Dynamic Sorting Dropdown -->
                <div class="utility-right-group">
                    <div class="modern-catalog-ordering-wrap">
                        <?php woocommerce_catalog_ordering(); ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- 3. OFF-CANVAS FILTER DRAWER -->
    <div class="filter-drawer-backdrop" id="filterDrawerBackdrop" aria-hidden="true"></div>
    <aside class="modern-filter-drawer" id="filterDrawer" aria-label="Product Filters" aria-hidden="true">
        <div class="drawer-header">
            <span class="drawer-title">Refine Women's Denim</span>
            <button type="button" class="drawer-close-btn" id="closeFilterDrawerBtn" aria-label="Close Filters">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="drawer-body">
            <?php include __DIR__ . '/sidebar-filters.php'; ?>
        </div>
    </aside>

    <!-- 4. FULL-WIDTH MAIN SHOP LAYOUT (Desktop Sticky Sidebar + 4-Col Product Grid) -->
    <div class="shop-main-content-section">
        <div class="container-fluid px-3 px-lg-5">

            <div class="shop-notices-wrapper mb-3">
                <?php if (function_exists('woocommerce_output_all_notices')) { woocommerce_output_all_notices(); } ?>
            </div>

            <div class="shop-layout-grid">

                <!-- Desktop Left Sticky Filter Sidebar -->
                <aside class="shop-desktop-sidebar" id="shopDesktopSidebar">
                    <div class="sidebar-sticky-inner">
                        <div class="sidebar-header">
                            <h3 class="sidebar-title">Filters</h3>
                            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="sidebar-reset-link">Reset</a>
                        </div>
                        <div class="sidebar-widgets-body">
                            <?php include __DIR__ . '/sidebar-filters.php'; ?>
                        </div>
                    </div>
                </aside>

                <!-- Right Dynamic Products Grid Column -->
                <div class="shop-products-column">
                    <div class="shop-products-grid" id="shopProductsGrid">
                        <?php
                        if (have_posts()) :
                            while (have_posts()) : the_post();
                                wc_get_template_part('content', 'product');
                            endwhile;
                        else : ?>
                            <div class="no-products-found-card">
                                <h3 class="no-products-title">No Matching Denim Found</h3>
                                <p class="no-products-desc">No items match your selected waist size, category, or price filter. Clear filters to view all available styles.</p>
                                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn-dy-primary">
                                    Reset All Filters
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Dynamic Pagination -->
                    <?php if (wc_get_loop_prop('total_pages') > 1 || (isset($GLOBALS['wp_query']) && $GLOBALS['wp_query']->max_num_pages > 1)) : ?>
                        <nav class="modern-shop-pagination" aria-label="Product Pagination">
                            <?php
                            global $wp_query;
                            $total_pages = wc_get_loop_prop('total_pages') ? wc_get_loop_prop('total_pages') : $wp_query->max_num_pages;
                            echo paginate_links(array(
                                'base'      => esc_url_raw(str_replace(999999999, '%#%', remove_query_arg('add-to-cart', get_pagenum_link(999999999, false)))),
                                'format'    => '',
                                'add_args'  => false,
                                'current'   => max(1, get_query_var('paged')),
                                'total'     => $total_pages,
                                'prev_text' => '&larr; Prev',
                                'next_text' => 'Next &rarr;',
                                'type'      => 'list',
                            ));
                            ?>
                        </nav>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

</main>

<?php get_footer(); ?>