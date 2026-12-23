<?php

/**
 * Template Name: About Us / Our Story
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();

$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$hero_bg  = get_template_directory_uri() . '/assets/images/denim-hero-bg.webp';
?>

<!-- Page Header Banner -->
<section class="dy-page-banner">
    <div class="container-fluid px-3 px-lg-5">
        <span class="dy-page-eyebrow">Our Story</span>
        <h1 class="dy-page-title"><?php the_title(); ?></h1>
        <div class="dy-page-breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <span><?php the_title(); ?></span>
        </div>
    </div>
</section>

<main class="py-5">
    <div class="container-fluid px-3 px-lg-5">

        <!-- 1. Brand Story Split Section -->
        <div class="dy-policy-card mb-4">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <span class="dy-section-eyebrow" style="color: var(--dy-indigo);">Engineered For Women's Curves</span>
                    <h2 class="h2 fw-bold text-capitalize mb-3" style="color: var(--dy-indigo);">Why We Started Denimyard</h2>
                    <?php
                    while (have_posts()) : the_post();
                        if (trim(get_the_content()) !== '') {
                            the_content();
                        } else {
                    ?>
                            <p>
                                <strong>Denimyard</strong> was founded in Sri Lanka to solve one of the biggest frustrations in women's fashion: finding jeans that truly fit your waist without gaping at the back, pinching at the hips, or falling short at the ankles.
                            </p>
                            <p>
                                From floor-grazing wide-leg silhouettes and structured 100% cotton vintage flares to high-recovery stretch denims, every pair at Denimyard is graded in <strong>true waist inches (24" to 38")</strong> and offered in extended petite and tall lengths (<strong>37" to 46.5"</strong>).
                            </p>
                            <p class="mb-4">
                                Operating as an online-first women's denim specialist allows us to bring imported, heavyweight denim quality straight to your doorstep anywhere in Sri Lanka—with <strong>Card Payments, Bank Transfer, and Cash on Delivery</strong>, backed by our <strong>7-Day Easy Size Exchange</strong>.
                            </p>
                    <?php
                        }
                    endwhile;
                    ?>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo esc_url($shop_url); ?>" class="btn-dy-primary">Explore Women's Denim &rarr;</a>
                        <a href="<?php echo esc_url(home_url('/faqs/')); ?>" class="btn-dy-outline">Sizing &amp; FAQs</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-light overflow-hidden" style="aspect-ratio: 16 / 10;">
                        <img src="<?php echo esc_url($hero_bg); ?>" alt="Denimyard Women's Denim Craftsmanship" class="w-100 h-100 object-fit-cover" loading="lazy">
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Three Core Pillars -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="dy-policy-card h-100" style="border-top: 3px solid var(--dy-accent);">
                    <h3 class="h5 fw-bold mb-2" style="color: var(--dy-indigo);">01. True-To-Inch Sizing</h3>
                    <p class="small text-muted mb-0">No confusing label numbers. Every pair is measured by exact natural waist and outseam length in inches so you can order with confidence.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dy-policy-card h-100" style="border-top: 3px solid var(--dy-indigo);">
                    <h3 class="h5 fw-bold mb-2" style="color: var(--dy-indigo);">02. Zero-Gap High Rise</h3>
                    <p class="small text-muted mb-0">Pattern-graded specifically for women's waist-to-hip ratios, keeping your waistband snug and comfortable all day.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dy-policy-card h-100" style="border-top: 3px solid var(--dy-accent);">
                    <h3 class="h5 fw-bold mb-2" style="color: var(--dy-indigo);">03. 7-Day Size Exchange</h3>
                    <p class="small text-muted mb-0">Need a different waist or length? Swap your unworn denim with tags attached within 7 days of delivery.</p>
                </div>
            </div>
        </div>

        <!-- 3. Quick Contact Strip on Our Story Page -->
        <div class="p-4 p-lg-5" style="background-color: var(--dy-indigo); color: #ffffff; border-left: 4px solid var(--dy-accent);">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <span class="dy-page-eyebrow">Talk To Our Fit Team</span>
                    <h2 class="h3 fw-bold text-white mb-2">Have A Question About Sizing Or Orders?</h2>
                    <p class="text-white-50 mb-0">Reach out to our Colombo support team Monday to Saturday (9:00 AM – 6:00 PM) for instant waist and length recommendations.</p>
                </div>
                <div class="col-lg-5">
                    <div class="p-3" style="background: rgba(255,255,255,0.08);">
                        <p class="small mb-1"><strong>WhatsApp / Hotline:</strong> +94 77 484 6302</p>
                        <p class="small mb-1"><strong>Email:</strong> support@denimyard.com</p>
                        <p class="small mb-3"><strong>Address:</strong> 4/19B, Seethagama Avissawella Sri Lanka</p>

                        <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="btn-dy-red w-100 justify-content-center">Contact Us &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<?php get_footer(); ?>