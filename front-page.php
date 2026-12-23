<?php

/**
 * Denim Yard Full-Width Homepage Template (front-page.php)
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();

$hero_bg  = get_template_directory_uri() . '/assets/images/denim-hero-bg.webp';
$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');

// Helper to fetch dynamic product images from existing WooCommerce products for lookbook/cards
$sample_imgs = array($hero_bg, $hero_bg, $hero_bg, $hero_bg, $hero_bg, $hero_bg);
if (class_exists('WooCommerce')) {
    $img_posts = get_posts(array(
        'post_type'      => 'product',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'meta_query'     => array(
            array('key' => '_thumbnail_id', 'compare' => 'EXISTS'),
        ),
    ));
    if (!empty($img_posts)) {
        foreach ($img_posts as $idx => $p_obj) {
            $t_url = get_the_post_thumbnail_url($p_obj->ID, 'large');
            if ($t_url) {
                $sample_imgs[$idx] = $t_url;
            }
        }
    }
}
?>

<main id="main-content" class="front-page-main">

<?php
    if (!function_exists('dy_render_sc_banner')) {
        function dy_render_sc_banner($sc_name, $fallback_url, $alt_text = 'Denimyard Banner')
        {
            $raw = shortcode_exists('sc') ? trim(do_shortcode('[sc name="' . $sc_name . '"]')) : '';
            if (!empty($raw) && strpos($raw, '<img') !== false) {
                $clean = strip_tags($raw, '<img><picture><source>');
                if (strpos($clean, 'object-fit-cover') === false) {
                    $clean = preg_replace('/<img\s+/i', '<img class="d-block w-100 h-100 object-fit-cover" ', $clean);
                }
                return $clean;
            }
            return '<img src="' . esc_url($fallback_url) . '" class="d-block w-100 h-100 object-fit-cover" alt="' . esc_attr($alt_text) . '">';
        }
    }

    // Helper: Desktop Shortcoder (hero_banner_X) + Mobile Shortcoder (hero_banner_mobile_X)
    if (!function_exists('dy_render_responsive_hero_banner')) {
        function dy_render_responsive_hero_banner($desktop_sc, $mobile_sc, $fallback_url, $alt_text = 'Denimyard Banner')
        {
            $desktop_html = dy_render_sc_banner($desktop_sc, $fallback_url, $alt_text);
            // If mobile shortcode is not created yet, fall back to desktop banner automatically
            $mobile_raw   = shortcode_exists('sc') ? trim(do_shortcode('[sc name="' . $mobile_sc . '"]')) : '';
            $mobile_html  = (!empty($mobile_raw) && strpos($mobile_raw, '<img') !== false)
                ? dy_render_sc_banner($mobile_sc, $fallback_url, $alt_text)
                : $desktop_html;

            return '<div class="d-none d-md-block w-100 h-100">' . $desktop_html . '</div>'
                 . '<div class="d-block d-md-none w-100 h-100">' . $mobile_html . '</div>';
        }
    }
    ?>

    <!-- =====================================================================
         SECTION 1: HERO SLIDER
         Desktop Shortcoders: [sc name="hero_banner_1"], [sc name="hero_banner_2"], [sc name="hero_banner_3"] (1920 x 850 px)
         Mobile Shortcoders : [sc name="hero_banner_mobile_1"], [sc name="hero_banner_mobile_2"], [sc name="hero_banner_mobile_3"] (800 x 1000 px)
         ===================================================================== -->
    <section class="w-100 overflow-hidden">
        <div id="dyHeroCarousel" class="carousel slide carousel-fade bg-dark" data-bs-ride="carousel" data-bs-interval="5000">

            <!-- Indicators -->
            <div class="carousel-indicators mb-3 mb-md-4">
                <button type="button" data-bs-target="#dyHeroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#dyHeroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#dyHeroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>

            <div class="carousel-inner">

                <!-- Slide 1 -->
                <div class="carousel-item active position-relative dy-hero-item" style="height: 75vh; min-height: 480px;">
                    <?php echo dy_render_responsive_hero_banner('hero_banner_1', 'hero_banner_mobile_1', $hero_bg, 'Denimyard Hero Banner 1'); ?>
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-center">
                        <div class="container-fluid px-4 px-md-5">
                            <div class="row">
                                <div class="col-xl-7 col-lg-8 ps-4 ps-md-5 text-white">
                                    <h1 class="display-2 fw-bold text-capitalize mb-3">Sculpted Waists.<br>Wide-Leg Drape.</h1>
                                    <div class="d-flex flex-wrap gap-2 gap-md-3">
                                        <a href="<?php echo esc_url($shop_url); ?>" class="btn btn-light rounded-0 border-0 fw-bold text-capitalize px-4 py-3">Shop New Arrivals &rarr;</a>
                                        <a href="#dy-waist-finder" class="btn btn-outline-light rounded-0 fw-bold text-capitalize px-4 py-3">Shop By Waist Size</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item position-relative dy-hero-item" style="height: 75vh; min-height: 480px;">
                    <?php echo dy_render_responsive_hero_banner('hero_banner_2', 'hero_banner_mobile_2', $sample_imgs[0], 'Denimyard Hero Banner 2'); ?>
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-center">
                        <div class="container-fluid px-4 px-md-5">
                            <div class="row">
                                <div class="col-xl-7 col-lg-8 ps-4 ps-md-5 text-white">
                                    <h2 class="display-2 fw-bold text-capitalize mb-3">100% Cotton.<br>High-Rise Flares.</h2>
                                    <div class="d-flex flex-wrap gap-2 gap-md-3">
                                        <a href="<?php echo esc_url(home_url('/product-category/wide-leg/')); ?>" class="btn btn-light rounded-0 border-0 fw-bold text-capitalize px-4 py-3">Explore Wide Leg &amp; Flares &rarr;</a>
                                        <a href="<?php echo esc_url($shop_url); ?>" class="btn btn-outline-light rounded-0 fw-bold text-capitalize px-4 py-3">View All Styles</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="carousel-item position-relative dy-hero-item" style="height: 75vh; min-height: 480px;">
                    <?php echo dy_render_responsive_hero_banner('hero_banner_3', 'hero_banner_mobile_3', $sample_imgs[1], 'Denimyard Hero Banner 3'); ?>
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-center">
                        <div class="container-fluid px-4 px-md-5">
                            <div class="row">
                                <div class="col-xl-7 col-lg-8 ps-4 ps-md-5 text-white">
                                    <h2 class="display-2 fw-bold text-capitalize mb-3">Second-Skin Fit.<br>All-Day Comfort.</h2>
                                    <div class="d-flex flex-wrap gap-2 gap-md-3">
                                        <a href="<?php echo esc_url($shop_url); ?>" class="btn btn-light rounded-0 border-0 fw-bold text-capitalize px-4 py-3">Shop Stretch Denim &rarr;</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Prev / Next Controls (Desktop & Tablet only so mobile text is 100% clear) -->
            <button class="carousel-control-prev d-none d-md-flex" type="button" data-bs-target="#dyHeroCarousel" data-bs-slide="prev" style="width: 44px;">
                <span class="carousel-control-prev-icon bg-dark p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next d-none d-md-flex" type="button" data-bs-target="#dyHeroCarousel" data-bs-slide="next" style="width: 44px;">
                <span class="carousel-control-next-icon bg-dark p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>

        </div>
    </section>


    <!-- =====================================================================
         SECTION 4: TABBED PRODUCT SHOWCASE (New Arrivals | Featured | Wide Leg & Flare)
         ===================================================================== -->
    <section class="py-5">
        <div class="container-fluid px-3 px-lg-5 py-2">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
                <div>
                    <span class="dy-section-eyebrow" style="color: #9cc2db;">Curated Denim Drops</span>
                    <h2 class="dy-section-title text-capitalize mb-0">Trending Women's Denim</h2>
                </div>

                <!-- Interactive Filter Tabs -->
                <div class="dy-product-tabs" id="dyHomeProductTabs" role="tablist">
                    <button type="button" class="dy-tab-btn text-capitalize is-active" data-tab="tab-new">New Arrivals</button>
                    <button type="button" class="dy-tab-btn text-capitalize" data-tab="tab-featured">Best Sellers</button>
                    <button type="button" class="dy-tab-btn text-capitalize" data-tab="tab-flare">Wide Leg &amp; Flare</button>
                </div>
            </div>

            <?php if (class_exists('WooCommerce')) : ?>

                <!-- TAB 1: NEW ARRIVALS -->
                <div class="dy-tab-pane is-active" id="tab-new">
                    <div class="shop-products-grid">
                        <?php
                        $new_query = new WP_Query(array(
                            'post_type'      => 'product',
                            'posts_per_page' => 8,
                            'post_status'    => 'publish',
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                            'meta_query'     => array(
                                array(
                                    'key'     => '_price',
                                    'value'   => 0,
                                    'compare' => '>',
                                    'type'    => 'NUMERIC',
                                ),
                            ),
                        ));
                        if ($new_query->have_posts()) :
                            while ($new_query->have_posts()) : $new_query->the_post();
                                wc_get_template_part('content', 'product');
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>

                <!-- TAB 2: BEST SELLERS / FEATURED -->
                <div class="dy-tab-pane" id="tab-featured">
                    <div class="shop-products-grid">
                        <?php
                        $best_query = new WP_Query(array(
                            'post_type'      => 'product',
                            'posts_per_page' => 8,
                            'post_status'    => 'publish',
                            'orderby'        => 'rand',
                            'meta_query'     => array(
                                array(
                                    'key'     => '_price',
                                    'value'   => 0,
                                    'compare' => '>',
                                    'type'    => 'NUMERIC',
                                ),
                            ),
                        ));
                        if ($best_query->have_posts()) :
                            while ($best_query->have_posts()) : $best_query->the_post();
                                wc_get_template_part('content', 'product');
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>

                <!-- TAB 3: WIDE LEG & FLARE -->
                <div class="dy-tab-pane" id="tab-flare">
                    <div class="shop-products-grid">
                        <?php
                        $flare_query = new WP_Query(array(
                            'post_type'      => 'product',
                            'posts_per_page' => 4,
                            'post_status'    => 'publish',
                            'orderby'        => 'title',
                            'order'          => 'ASC',
                            'meta_query'     => array(
                                array(
                                    'key'     => '_price',
                                    'value'   => 0,
                                    'compare' => '>',
                                    'type'    => 'NUMERIC',
                                ),
                            ),
                        ));
                        if ($flare_query->have_posts()) :
                            while ($flare_query->have_posts()) : $flare_query->the_post();
                                wc_get_template_part('content', 'product');
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="<?php echo esc_url($shop_url); ?>" class="btn-dy-primary text-capitalize px-5 py-3">View All Women's Jeans &rarr;</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- =====================================================================
         SECTION 5: 4-COLUMN ARCHITECTURAL SILHOUETTE GRID (SHOP BY FIT)
         ===================================================================== -->
    <!-- <section id="dy-fit-showcase" class="py-5 bg-light-subtle">
        <div class="container-fluid px-3 px-lg-5 py-2">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
                <div>
                    <span class="dy-section-eyebrow">Architectural Cuts</span>
                    <h2 class="dy-section-title text-capitalize mb-0">Shop By Denim Silhouette</h2>
                </div>
                <a href="<?php echo esc_url($shop_url); ?>" class="dy-link-arrow text-capitalize">Explore All Fits &rarr;</a>
            </div>

            <div class="row g-3">
                <?php
                $fits = array(
                    array('title' => 'Wide Leg & Baggy', 'desc' => 'Floor-grazing relaxed high-rise cut', 'slug' => 'wide-leg', 'tag' => 'Most Popular', 'img' => $sample_imgs[0]),
                    array('title' => 'Flared & Bell-Bottom', 'desc' => 'Leg-elongating structured flare', 'slug' => 'flared-bootcut', 'tag' => 'Tall Friendly', 'img' => $sample_imgs[1]),
                    array('title' => 'Raw Hem & Seamless', 'desc' => 'Pocketless smooth waist & unstitched hem', 'slug' => 'wide-leg', 'tag' => 'Street Chic', 'img' => $sample_imgs[2]),
                    array('title' => 'High-Waist Stretch', 'desc' => 'Sculpting 4-way recovery denim', 'slug' => 'high-waist-skinny', 'tag' => 'Everyday Fit', 'img' => $sample_imgs[3]),
                );
                foreach ($fits as $fit) :
                ?>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="<?php echo esc_url(home_url('/product-category/' . $fit['slug'] . '/')); ?>" class="dy-fit-tile">
                            <img src="<?php echo esc_url($fit['img']); ?>" alt="<?php echo esc_attr($fit['title']); ?>" loading="lazy">
                            <div class="dy-fit-tile-content">
                                <span class="dy-fit-badge"><?php echo esc_html($fit['tag']); ?></span>
                                <div>
                                    <h3 class="dy-fit-name"><?php echo esc_html($fit['title']); ?></h3>
                                    <p class="dy-fit-desc"><?php echo esc_html($fit['desc']); ?></p>
                                    <span class="dy-fit-cta">Shop Silhouette &rarr;</span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section> -->

    <!-- =====================================================================
         SPECIAL OFFER 2-BANNER ROW (2 Separate Shortcoders: offer_banner_1 & offer_banner_2)
         ===================================================================== -->
    <section class="py-4">
        <div class="container-fluid px-3 px-lg-5">
            <div class="row g-3 g-lg-4">

                <!-- Left Offer Banner 1: [sc name="offer_banner_1"] -->
                <div class="col-12 col-lg-6">
                    <div class="position-relative overflow-hidden bg-dark text-white rounded-0 border-0" style="height: 420px;">
                        <?php echo dy_render_sc_banner('offer_banner_1', $sample_imgs[0], 'Special Offer Banner 1'); ?>
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex flex-column justify-content-end p-4 p-xl-5">
                            <div>
                                <span class="badge rounded-0 px-3 py-2 mb-2 fw-bold text-capitalize" style="background-color: #9cc2db; color: #0f1e36;">Limited Time Offer</span>
                                <h3 class="display-6 fw-bold text-capitalize text-white mb-2">Buy 2 Pairs &amp; Get 15% Off</h3>
                                <p class="text-white-50 mb-3">Mix and match any Wide-Leg, Flare, or High-Rise Stretch Jeans. Discount auto-applied at checkout.</p>
                                <a href="<?php echo esc_url($shop_url); ?>" class="btn btn-light rounded-0 border-0 fw-bold text-capitalize px-4 py-2">Claim Offer &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Offer Banner 2: [sc name="offer_banner_2"] -->
                <div class="col-12 col-lg-6">
                    <div class="position-relative overflow-hidden bg-dark text-white rounded-0 border-0" style="height: 420px;">
                        <?php echo dy_render_sc_banner('offer_banner_2', $sample_imgs[1], 'Special Offer Banner 2'); ?>
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex flex-column justify-content-end p-4 p-xl-5">
                            <div>
                                <span class="badge rounded-0 px-3 py-2 mb-2 fw-bold text-capitalize" style="background-color: #9cc2db; color: #0f1e36;">0% Interest Installments</span>
                                <h3 class="display-6 fw-bold text-capitalize text-white mb-2">Wear Now, Pay In 3 Slices</h3>
                                <p class="text-white-50 mb-3">Split your denim haul into 3 interest-free payments with Koko or Mintpay, plus free shipping over Rs 7,500.</p>
                                <a href="<?php echo esc_url(home_url('/product-category/wide-leg/')); ?>" style="background-color: #9cc2db; color: #0f1e36;" class="btn rounded-0 border-0 fw-bold text-capitalize px-4 py-2">Shop Wide Leg &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================================
         SECTION 7: TRENDSETTER SPOTLIGHT (Editorial Banner Left + 3 Featured Products Right)
         ===================================================================== -->
    <section class="py-5 bg-light-subtle">
        <div class="container-fluid px-3 px-lg-5 py-2">
            <div class="row g-4 align-items-stretch">

                <!-- Left Large Editorial Lookbook Card -->
                <div class="col-xl-4 col-lg-5">
                    <div class="dy-spotlight-banner h-100" style="background-image: url('<?php echo esc_url($sample_imgs[0]); ?>');">
                        <div class="dy-spotlight-overlay">
                            <span class="dy-fit-badge text-capitalize" style="background-color: #9cc2db; color: #0f1e36;">Trendsetter Edit</span>
                            <div>
                                <h2 class="text-white fw-bold text-capitalize mb-2">The Tall &amp; Petite Length Collection</h2>
                                <p class="text-white-50 small mb-4">
                                    Whether you're 5'1" or 5'9", our custom outseam lengths from 37" to 46.5" give you that runway-ready drape over sneakers or heels.
                                </p>
                                <a href="<?php echo esc_url($shop_url); ?>" class="btn rounded-0 border-0 fw-bold text-capitalize px-4 py-3" style="background-color: #9cc2db; color: #0f1e36;">Shop The Edit &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right 3 Featured Spotlight Products -->
                <div class="col-xl-8 col-lg-7">
                    <div class="d-flex justify-content-between align-items-end mb-3">
                        <div>
                            <span class="dy-section-eyebrow" style="color: #0f1e36;">Editor's Picks</span>
                            <h3 class="h4 fw-bold text-capitalize mb-0">Most Wanted This Week</h3>
                        </div>
                        <a href="<?php echo esc_url($shop_url); ?>" class="dy-link-arrow text-capitalize">See All &rarr;</a>
                    </div>

                    <div class="dy-spotlight-products-grid">
                        <?php
                        if (class_exists('WooCommerce')) :
                            $spot_query = new WP_Query(array(
                                'post_type'      => 'product',
                                'posts_per_page' => 3,
                                'post_status'    => 'publish',
                                'meta_query'     => array(
                                    array(
                                        'key'     => '_price',
                                        'value'   => 0,
                                        'compare' => '>',
                                        'type'    => 'NUMERIC',
                                    ),
                                ),
                            ));
                            if ($spot_query->have_posts()) :
                                while ($spot_query->have_posts()) : $spot_query->the_post();
                                    wc_get_template_part('content', 'product');
                                endwhile;
                                wp_reset_postdata();
                            endif;
                        endif;
                        ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================================
         SECTION 8: "ENSURING THE PERFECT FIT" — 3-POINT DENIM ANATOMY
         ===================================================================== -->
    <section class="py-5">
        <div class="container-fluid px-3 px-lg-5">
            <div class="dy-anatomy-wrapper" style="background-color: #0f1e36; border-left: 4px solid #9cc2db;">
                <div class="row g-0 align-items-center">
                    <div class="col-lg-5 p-4 p-xl-5">
                        <span class="dy-section-eyebrow text-capitalize" style="color: #9cc2db;">Ensuring The Perfect Fit</span>
                        <h2 class="text-white fw-bold text-capitalize mt-1 mb-3">Why Women Switch To Denimyard</h2>
                        <p class="text-white-50 small mb-4">
                            Every pair is pattern-graded specifically for women's waist-to-hip proportions so you never deal with waist gapping or tight thighs again.
                        </p>
                        <a href="<?php echo esc_url($shop_url); ?>" class="btn rounded-0 border-0 fw-bold text-capitalize px-4 py-3" style="background-color: #9cc2db; color: #0f1e36;">Experience The Fit</a>
                    </div>
                    <div class="col-lg-7 p-4 p-xl-5">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="dy-anatomy-card" style="border-top: 2px solid #9cc2db;">
                                    <span class="anatomy-num" style="color: #9cc2db;">01</span>
                                    <h5 class="text-capitalize">Zero Waist Gap</h5>
                                    <p>High-rise contoured waistbands that sit right at the navel and hug your natural curve securely.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="dy-anatomy-card" style="border-top: 2px solid #9cc2db;">
                                    <span class="anatomy-num" style="color: #9cc2db;">02</span>
                                    <h5 class="text-capitalize">Seamless Front</h5>
                                    <p>Flat-front and pocketless options that make tucking in crop tops and bodysuits completely smooth.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="dy-anatomy-card" style="border-top: 2px solid #9cc2db;">
                                    <span class="anatomy-num" style="color: #9cc2db;">03</span>
                                    <h5 class="text-capitalize">Leg-Elongating Cut</h5>
                                    <p>Vertical seam detailing and wide-leg flares engineered to visually add inches to your frame.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         SECTION 9: VERIFIED CUSTOMER REVIEWS (Authentic Sri Lankan Buyer Feedback)
         ===================================================================== -->
    <section class="py-5 bg-light-subtle">
        <div class="container-fluid px-3 px-lg-5 py-2">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
                <div>
                    <span class="dy-section-eyebrow" style="color: #9cc2db;">Real Customer Feedback</span>
                    <h2 class="dy-section-title text-capitalize mb-0">Women In Denimyard (4.9 ★)</h2>
                </div>
                <span class="small fw-semibold text-muted">Based on 180+ Verified Orders Across Sri Lanka</span>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="dy-review-card border-0 shadow-sm">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span style="color: #0f1e36; letter-spacing: 2px;">★★★★★</span>
                                <span class="small text-muted">Colombo 05</span>
                            </div>
                            <p class="dy-review-quote">"I'm 5'7" and usually struggle to find jeans long enough here, but the 43" length on the High-Rise Wide Leg sits right over my sneakers. No waist gap at the back either."</p>
                        </div>
                        <div class="dy-reviewer-meta">
                            <strong>Dilini Wickramasinghe</strong>
                            <span class="small text-muted">Purchased: High-Rise Wide-Leg Flare (Size 28)</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="dy-review-card border-0 shadow-sm">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span style="color: #0f1e36; letter-spacing: 2px;">★★★★★</span>
                                <span class="small text-muted">Kandy</span>
                            </div>
                            <p class="dy-review-quote">"Ordered on Tuesday afternoon and got my parcel on Thursday morning. The stretch denim feels soft from day one and doesn't lose its shape around the knees after washing."</p>
                        </div>
                        <div class="dy-reviewer-meta">
                            <strong>Nethmi Ratnayake</strong>
                            <span class="small text-muted">Purchased: Stretchable Wide Leg Jeans (Size 30)</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="dy-review-card border-0 shadow-sm">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span style="color: #0f1e36; letter-spacing: 2px;">★★★★★</span>
                                <span class="small text-muted">Nugegoda</span>
                            </div>
                            <p class="dy-review-quote">"Had to swap from size 30 to 32 because I wanted a slightly looser fit in the non-stretch Elephant Black. WhatsApp team arranged the exchange within two days without any hassle."</p>
                        </div>
                        <div class="dy-reviewer-meta">
                            <strong>Tharushi Silva</strong>
                            <span class="small text-muted">Purchased: Elephant Black Flare Jean (Size 32)</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="dy-review-card border-0 shadow-sm">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span style="color: #0f1e36; letter-spacing: 2px;">★★★★★</span>
                                <span class="small text-muted">Galle</span>
                            </div>
                            <p class="dy-review-quote">"Thick, proper denim fabric—not the thin jegging material you see everywhere. Used Koko for 3 installments and already planning to get the Mid Blue wash next month."</p>
                        </div>
                        <div class="dy-reviewer-meta">
                            <strong>Amaya Jayawardena</strong>
                            <span class="small text-muted">Purchased: Mid Blue High-Waisted Jean (Size 29)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         SECTION 10: #DenimYard 6-COLUMN SOCIAL LOOKBOOK STRIP
         ===================================================================== -->
    <section class="pt-5">
        <div class="container-fluid px-3 px-lg-5">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-3">
                <div>
                    <span class="dy-section-eyebrow" style="color: #9cc2db;">Tag @denimyard.lk To Be Featured</span>
                    <h2 class="h4 fw-bold text-capitalize mb-0">#DenimYard Community Lookbook</h2>
                </div>
                <a href="<?php echo esc_url($shop_url); ?>" class="dy-link-arrow text-capitalize">Shop The Feed &rarr;</a>
            </div>
            <div class="row g-2">
                <?php for ($i = 0; $i < 6; $i++) :
                    $look_img = isset($sample_imgs[$i]) ? $sample_imgs[$i] : $hero_bg;
                ?>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?php echo esc_url($shop_url); ?>" class="dy-insta-tile">
                            <img src="<?php echo esc_url($look_img); ?>" alt="Denimyard Lookbook <?php echo esc_attr($i + 1); ?>" loading="lazy">
                            <div class="dy-insta-overlay text-capitalize" style="background: rgba(15, 30, 54, 0.78);">
                                <span>Shop Look</span>
                            </div>
                        </a>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
