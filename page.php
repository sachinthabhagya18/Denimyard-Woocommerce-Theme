<?php
/**
 * Default Full-Width Page Template (Handles Cart, Checkout, My Account & Standard Pages)
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<section class="shop-archive-header-banner">
    <div class="container-fluid px-3 px-lg-5">
        <div class="archive-header-inner">
            <h1 class="shop-page-title mb-0"><?php the_title(); ?></h1>
        </div>
    </div>
</section>

<main class="py-5">
    <div class="container-fluid px-3 px-lg-5">
        <?php
        while (have_posts()) :
            the_post();
            the_content();
        endwhile;
        ?>
    </div>
</main>
<?php get_footer(); ?>
