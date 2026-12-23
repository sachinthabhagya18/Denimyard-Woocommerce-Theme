<?php
/**
 * Template Name: Full Width Hero Image Page
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) exit;
get_header();
?>
<section class="shop-archive-header-banner">
    <div class="container-fluid px-3 px-lg-5">
        <div class="archive-header-inner">
            <span class="dy-section-eyebrow text-danger">DENIM YARD LOOKBOOK</span>
            <h1 class="shop-page-title mt-1"><?php the_title(); ?></h1>
        </div>
    </div>
</section>
<main class="py-5">
    <div class="container-fluid px-3 px-lg-5">
        <div class="bg-white p-4 p-lg-5" style="border: 1px solid #e5e7eb;">
            <?php
            while (have_posts()) : the_post();
                if (trim(get_the_content()) !== '') {
                    the_content();
                } else {
                    ?>
                    
                    <?php
                }
            endwhile;
            ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>
