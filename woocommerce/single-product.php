<?php

/**
 * Denim Yard Full-Width Single Product Template (woocommerce/single-product.php)
 * Tags-Only Variations, Size Chart Plugin Hooks, Delivery Boxes, Reviews, Clean Out-Of-Stock UI & Full-Image Hover Zoom
 *
 * @package Denim_Yard
 * @version 1.7.0
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) : the_post();
    global $product;
    if (!is_a($product, 'WC_Product')) {
        $product = wc_get_product(get_the_ID());
    }
    if (!is_a($product, 'WC_Product')) {
        continue;
    }

    $main_image_id = $product->get_image_id();
    $gallery_ids   = $product->get_gallery_image_ids();
    $all_image_ids = array_values(array_filter(array_merge(array($main_image_id), is_array($gallery_ids) ? $gallery_ids : array())));
    $categories    = wp_get_post_terms($product->get_id(), 'product_cat');
    $primary_cat   = (!empty($categories) && !is_wp_error($categories)) ? $categories[0] : null;

    // Capitalize Product Title cleanly even if saved in ALL CAPS
    $raw_title       = get_the_title();
    $formatted_title = function_exists('mb_convert_case')
        ? mb_convert_case(mb_strtolower($raw_title, 'UTF-8'), MB_CASE_TITLE, 'UTF-8')
        : ucwords(strtolower($raw_title));

    $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
?>

    <main id="main-content" class="single-product-main">
        <div class="container-fluid px-3 px-lg-5">

            <?php do_action('woocommerce_before_single_product'); ?>

            <div id="product-<?php the_ID(); ?>" <?php wc_product_class('modern-product-layout-wrap', $product); ?>>

                <!-- 1. TOP BREADCRUMB BAR -->
                <nav class="product-top-nav-bar" aria-label="Breadcrumb">
                    <a href="javascript:history.back()" class="product-back-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                        <span>Back</span>
                    </a>
                    <div class="product-breadcrumbs">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                        <span class="crumb-sep">/</span>
                        <a href="<?php echo esc_url($shop_url); ?>">Women's Denim</a>
                        <?php if ($primary_cat) :
                            $cat_link = get_term_link($primary_cat);
                            if (!is_wp_error($cat_link)) : ?>
                                <span class="crumb-sep">/</span>
                                <a href="<?php echo esc_url($cat_link); ?>"><?php echo esc_html($primary_cat->name); ?></a>
                        <?php endif;
                        endif; ?>
                        <span class="crumb-sep">/</span>
                        <span class="crumb-current"><?php echo esc_html($formatted_title); ?></span>
                    </div>
                </nav>

                <!-- 2. MAIN FULL-WIDTH PRODUCT HERO GRID -->
                <div class="product-hero-grid">

                    <!-- LEFT: GALLERY WITH VERTICAL THUMBNAIL TRACK -->
                    <div class="product-gallery-column">
                        <div class="product-gallery-sticky">
                            <?php if (count($all_image_ids) > 1) : ?>
                                <div class="product-thumbnails-track" id="productThumbnailsTrack">
                                    <?php foreach ($all_image_ids as $index => $img_id) :
                                        $thumb_url = wp_get_attachment_image_url($img_id, 'woocommerce_gallery_thumbnail') ?: wp_get_attachment_image_url($img_id, 'thumbnail');
                                        $full_url  = wp_get_attachment_image_url($img_id, 'full');
                                        if (!$full_url) {
                                            continue;
                                        }
                                        $is_active = ($index === 0) ? 'is-active' : '';
                                    ?>
                                        <button type="button" class="gallery-thumb-btn <?php echo esc_attr($is_active); ?>" data-image="<?php echo esc_url($full_url); ?>" aria-label="View image <?php echo esc_attr($index + 1); ?>">
                                            <img src="<?php echo esc_url($thumb_url ?: $full_url); ?>" alt="<?php echo esc_attr($formatted_title); ?>" loading="lazy">
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="product-main-image-stage" id="productMainStage">
                                <div class="product-stage-badges">
                                    <?php if (!$product->is_in_stock()) : ?>
                                        <span class="product-pill-badge out-stock-badge">Out Of Stock</span>
                                    <?php elseif ($product->is_on_sale()) : ?>
                                        <span class="product-pill-badge sale-badge">Sale</span>
                                    <?php else : ?>
                                        <span class="product-pill-badge stock-badge">In Stock</span>
                                    <?php endif; ?>
                                </div>

                                <?php $main_img_url = wp_get_attachment_image_url($main_image_id, 'full') ?: wc_placeholder_img_src('full'); ?>
                                <div class="main-image-viewport" id="productImageViewport">
                                    <img id="productActiveImage" src="<?php echo esc_url($main_img_url); ?>" alt="<?php echo esc_attr($formatted_title); ?>" fetchpriority="high" decoding="async">
                                </div>

                                <?php if (count($all_image_ids) > 1) : ?>
                                    <button type="button" class="dy-gallery-arrow dy-gallery-prev" id="dyGalleryPrev" aria-label="Previous Image">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                            <polyline points="15 18 9 12 15 6"></polyline>
                                        </svg>
                                    </button>
                                    <button type="button" class="dy-gallery-arrow dy-gallery-next" id="dyGalleryNext" aria-label="Next Image">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT: FULL-WIDTH STICKY SUMMARY & PURCHASE COLUMN -->
                    <div class="product-summary-column">
                        <div class="product-summary-sticky">

                            <?php if ($primary_cat) :
                                $cat_link = get_term_link($primary_cat);
                                if (!is_wp_error($cat_link)) : ?>
                                    <div class="product-category-tag">
                                        <a href="<?php echo esc_url($cat_link); ?>">
                                            <?php echo esc_html($primary_cat->name); ?>
                                        </a>
                                    </div>
                            <?php endif;
                            endif; ?>

                            <h1 class="product-main-title"><?php echo esc_html($formatted_title); ?></h1>

                            <!-- Star Rating Summary (Links to Reviews Section) -->
                            <?php if (function_exists('wc_review_ratings_enabled') && wc_review_ratings_enabled()) : ?>
                                <div class="dy-single-rating-wrap mb-2">
                                    <?php woocommerce_template_single_rating(); ?>
                                </div>
                            <?php endif; ?>

                            <div class="product-sub-meta">
                                <span>SKU: <strong><?php echo esc_html($product->get_sku() ?: 'DY-' . $product->get_id()); ?></strong></span>
                                <span class="meta-dot">&bull;</span>
                                <span class="meta-stock-status <?php echo $product->is_in_stock() ? 'instock' : 'outofstock'; ?>">
                                    <?php echo $product->is_in_stock() ? 'In Stock — Ready To Ship' : 'Currently Out Of Stock'; ?>
                                </span>
                            </div>

                            <div class="product-price-box" id="productDynamicPrice">
                                <span class="price-amount-wrap"><?php echo wp_kses_post($product->get_price_html()); ?></span>
                            </div>

                            <?php if (has_excerpt()) : ?>
                                <div class="product-short-description">
                                    <?php the_excerpt(); ?>
                                </div>
                            <?php endif; ?>

                            <!-- Size Header -->
                            <div class="product-options-utility">
                                <span class="utility-label">Select Waist Size</span>
                            </div>

                            <!-- Clickable Size Tags (Populated automatically from WooCommerce Variations, Dropdown hidden) -->
                            <div id="dyDynamicSizeSwatches" class="dy-single-swatch-row mb-3"></div>

                            <!-- Native WooCommerce Add to Cart / Variations Form (Also fires Size Chart plugin hooks) -->
                            <div class="product-purchase-form-wrap">
                                <?php woocommerce_template_single_add_to_cart(); ?>
                            </div>

                            <!-- Size Chart & Third-Party Plugin Hook Area (Removes duplicate WC defaults first) -->
                            <div class="dy-plugin-hooks-area mb-4">
                                <?php
                                remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
                                remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
                                remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
                                remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
                                remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
                                remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
                                remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50);
                                if (function_exists('WC') && isset(WC()->structured_data)) {
                                    remove_action('woocommerce_single_product_summary', array(WC()->structured_data, 'generate_product_data'), 60);
                                }
                                do_action('woocommerce_single_product_summary');
                                ?>
                            </div>

                            <!-- Delivery & Trust Instruction Boxes -->
                            <div class="product-trust-badges-grid mb-4">
                                <div class="trust-badge-item">
                                    <strong>Islandwide Delivery</strong>
                                    <span>Colombo 1–2 days • Outstation 2–4 days</span>
                                </div>
                                <!-- <div class="trust-badge-item">
                                    <strong>7-Day Size Exchange</strong>
                                    <span>Easy waist or length swap</span>
                                </div> -->
                                <div class="trust-badge-item">
                                    <strong>Cash On Delivery</strong>
                                    <span>Pay via Card, or COD</span>
                                </div>
                            </div>

                            <!-- Dynamic Product Description Accordion -->
                            <?php if (trim(get_the_content()) !== '') : ?>
                                <div class="product-accordion-section">
                                    <div class="product-accordion-card is-open">
                                        <button type="button" class="product-accordion-trigger">
                                            <span>Product Details</span>
                                            <span class="acc-chevron">&minus;</span>
                                        </button>
                                        <div class="product-accordion-content">
                                            <?php the_content(); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>

                </div>

                <!-- 3. CUSTOMER REVIEWS SECTION (Styled cleanly for Denimyard) -->
                <?php if (comments_open() || get_comments_number()) : ?>
                    <section id="reviews" class="dy-product-reviews-section mt-5 pt-5">
                        <div class="mb-4">
                            <span class="dy-section-eyebrow">Verified Feedback</span>
                            <h2 class="dy-section-title mb-0">Customer Reviews (<?php echo esc_html($product->get_review_count()); ?>)</h2>
                        </div>
                        <div class="dy-reviews-container">
                            <?php comments_template(); ?>
                        </div>
                    </section>
                <?php endif; ?>

            </div>

            <!-- 4. RELATED PRODUCTS -->
            <section class="related-products-section">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <span class="dy-section-eyebrow">Complete Your Rotation</span>
                        <h2 class="dy-section-title mb-0">You May Also Like</h2>
                    </div>
                </div>
                <div class="shop-products-grid">
                    <?php
                    $related_ids = wc_get_related_products($product->get_id(), 4);
                    if (!empty($related_ids)) :
                        foreach ($related_ids as $rel_id) :
                            $rel_post = get_post($rel_id);
                            if (!$rel_post) {
                                continue;
                            }
                            setup_postdata($GLOBALS['post'] = $rel_post);
                            wc_get_template_part('content', 'product');
                        endforeach;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </section>

        </div>
    </main>

    <script>
        (function() {
            'use strict';

            function initSingleProductUI() {
                // 1. Thumbnail, Arrow, Mobile Touch-Swipe & Full-Image Hover Zoom
                var activeImg = document.getElementById('productActiveImage');
                var thumbBtns = Array.prototype.slice.call(document.querySelectorAll('.gallery-thumb-btn'));
                var prevArrow = document.getElementById('dyGalleryPrev');
                var nextArrow = document.getElementById('dyGalleryNext');
                var mainStage = document.getElementById('productMainStage');
                var viewport = document.getElementById('productImageViewport');
                var currentImgIdx = 0;

                // Full-Image Hover Zoom Level (change to 2.5 or 3.0 if you want deeper zoom)
                var zoomScale = 2.2;

                function resetZoom() {
                    if (!activeImg) return;
                    activeImg.classList.remove('is-zoomed');
                    activeImg.style.transform = '';
                    activeImg.style.transformOrigin = 'center center';
                }

                function setGalleryImage(idx) {
                    if (!thumbBtns.length || !activeImg) return;
                    currentImgIdx = (idx + thumbBtns.length) % thumbBtns.length;
                    thumbBtns.forEach(function(b, i) {
                        b.classList.toggle('is-active', i === currentImgIdx);
                    });
                    var targetSrc = thumbBtns[currentImgIdx].getAttribute('data-image');
                    if (targetSrc) {
                        resetZoom();
                        activeImg.src = targetSrc;
                    }
                }

                thumbBtns.forEach(function(btn, index) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        setGalleryImage(index);
                    });
                });

                if (prevArrow) {
                    prevArrow.addEventListener('click', function(e) {
                        e.preventDefault();
                        setGalleryImage(currentImgIdx - 1);
                    });
                    prevArrow.addEventListener('mouseenter', resetZoom);
                }
                if (nextArrow) {
                    nextArrow.addEventListener('click', function(e) {
                        e.preventDefault();
                        setGalleryImage(currentImgIdx + 1);
                    });
                    nextArrow.addEventListener('mouseenter', resetZoom);
                }

                // Full-Image Smooth Hover Zoom (Desktop Only)
                if (viewport && activeImg) {
                    viewport.addEventListener('mousemove', function(e) {
                        if (window.matchMedia && window.matchMedia('(max-width: 991px), (hover: none)').matches) {
                            return;
                        }

                        var rect = viewport.getBoundingClientRect();
                        if (!rect.width || !rect.height) return;

                        var xPercent = ((e.clientX - rect.left) / rect.width) * 100;
                        var yPercent = ((e.clientY - rect.top) / rect.height) * 100;

                        // Clamp between 0% and 100%
                        xPercent = Math.max(0, Math.min(100, xPercent));
                        yPercent = Math.max(0, Math.min(100, yPercent));

                        activeImg.style.transformOrigin = xPercent + '% ' + yPercent + '%';
                        activeImg.style.transform = 'scale(' + zoomScale + ')';
                        activeImg.classList.add('is-zoomed');
                    });

                    viewport.addEventListener('mouseleave', resetZoom);
                }

                // Touch Swipe Support for Mobile Phones
                if (mainStage && thumbBtns.length > 1) {
                    var touchStartX = 0;
                    mainStage.addEventListener('touchstart', function(e) {
                        if (e.changedTouches && e.changedTouches.length) {
                            touchStartX = e.changedTouches[0].screenX;
                        }
                    }, {
                        passive: true
                    });
                    mainStage.addEventListener('touchend', function(e) {
                        if (e.changedTouches && e.changedTouches.length) {
                            var touchEndX = e.changedTouches[0].screenX;
                            if (touchStartX - touchEndX > 40) {
                                setGalleryImage(currentImgIdx + 1);
                            } else if (touchEndX - touchStartX > 40) {
                                setGalleryImage(currentImgIdx - 1);
                            }
                        }
                    }, {
                        passive: true
                    });
                }

                // 2. Convert Variation Select Dropdown into Clickable Size Tags ONLY
                var swatchContainer = document.getElementById('dyDynamicSizeSwatches');
                var variationSelect = document.querySelector('.variations select');
                if (swatchContainer && variationSelect && swatchContainer.children.length === 0) {
                    Array.prototype.slice.call(variationSelect.options).forEach(function(opt) {
                        if (!opt.value) return;
                        var pill = document.createElement('button');
                        pill.type = 'button';
                        pill.className = 'dy-swatch-pill' + (variationSelect.value === opt.value ? ' is-active' : '');
                        pill.textContent = opt.text.trim();
                        pill.setAttribute('data-val', opt.value);
                        pill.onclick = function() {
                            swatchContainer.querySelectorAll('.dy-swatch-pill').forEach(function(p) {
                                p.classList.remove('is-active');
                            });
                            this.classList.add('is-active');
                            variationSelect.value = opt.value;
                            variationSelect.dispatchEvent(new Event('change', {
                                bubbles: true
                            }));
                            if (typeof jQuery !== 'undefined') {
                                jQuery(variationSelect).trigger('change');
                            }
                        };
                        swatchContainer.appendChild(pill);
                    });

                    variationSelect.addEventListener('change', function() {
                        var val = this.value;
                        swatchContainer.querySelectorAll('.dy-swatch-pill').forEach(function(p) {
                            p.classList.toggle('is-active', p.getAttribute('data-val') === val);
                        });
                    });
                }

                // 3. Quantity +/- Stepper
                document.querySelectorAll('.quantity').forEach(function(box) {
                    box.querySelectorAll('.dy-qty-btn').forEach(function(b) {
                        b.remove();
                    });
                    var input = box.querySelector('input.qty');
                    if (!input) return;
                    var minus = document.createElement('button');
                    minus.type = 'button';
                    minus.className = 'dy-qty-btn minus';
                    minus.innerHTML = '&minus;';
                    var plus = document.createElement('button');
                    plus.type = 'button';
                    plus.className = 'dy-qty-btn plus';
                    plus.innerHTML = '&plus;';
                    box.insertBefore(minus, input);
                    box.appendChild(plus);
                    minus.onclick = function() {
                        var v = parseInt(input.value, 10) || 1;
                        if (v > 1) {
                            input.value = v - 1;
                            input.dispatchEvent(new Event('change', {
                                bubbles: true
                            }));
                        }
                    };
                    plus.onclick = function() {
                        var v = parseInt(input.value, 10) || 1;
                        input.value = v + 1;
                        input.dispatchEvent(new Event('change', {
                            bubbles: true
                        }));
                    };
                });

                // 4. Accordion Toggle
                document.querySelectorAll('.product-accordion-trigger').forEach(function(btn) {
                    btn.onclick = function() {
                        var card = this.closest('.product-accordion-card');
                        if (card) {
                            card.classList.toggle('is-open');
                            var icon = this.querySelector('.acc-chevron');
                            if (icon) icon.innerHTML = card.classList.contains('is-open') ? '&minus;' : '&plus;';
                        }
                    };
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSingleProductUI);
            } else {
                initSingleProductUI();
            }
        })();
    </script>

<?php
endwhile;
get_footer();
?>