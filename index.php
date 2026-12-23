<?php
/**
 * Main Fallback Template
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="py-5">
    <div class="container-fluid px-3 px-lg-5">
        <?php if (have_posts()) : ?>
            <div class="row g-4">
                <?php while (have_posts()) : the_post(); ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="p-4 bg-light h-100">
                            <h2 class="h5 fw-bold text-uppercase"><a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none"><?php the_title(); ?></a></h2>
                            <div class="small text-muted mt-2"><?php the_excerpt(); ?></div>
                        </article>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <?php get_template_part('template-parts/content', 'none'); ?>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
