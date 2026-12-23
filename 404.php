<?php
/**
 * 404 Error Page Template
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="py-5 my-5 text-center">
    <div class="container-fluid px-3 px-lg-5">
        <span class="dy-section-eyebrow text-danger">ERROR 404</span>
        <h1 class="display-3 fw-bold text-uppercase mt-2 mb-3">STYLE NOT FOUND</h1>
        <p class="text-muted mb-4">The women's denim piece or page you are looking for has moved or sold out.</p>
        <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/')); ?>" class="btn-dy-primary">
            BACK TO WOMEN'S DENIM
        </a>
    </div>
</main>
<?php get_footer(); ?>
