<?php
/**
 * Template Name: Contact Us
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>

<!-- Page Header Banner -->
<section class="dy-page-banner">
    <div class="container-fluid px-3 px-lg-5">
        <span class="dy-page-eyebrow">Customer Support &amp; Sizing Help</span>
        <h1 class="dy-page-title"><?php the_title(); ?></h1>
        <div class="dy-page-breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <span><?php the_title(); ?></span>
        </div>
    </div>
</section>

<main class="py-5">
    <div class="container-fluid px-3 px-lg-5">
        <div class="row g-4">

            <!-- Left Column: Direct Contact Details -->
            <div class="col-lg-4">
                <aside class="dy-policy-sidebar h-100">
                    <h2 class="dy-policy-nav-title">Get In Touch With Denimyard</h2>
                    <p class="small text-muted mb-4">
                        Need help picking the right waist size, checking inseam length, or tracking your delivery? Our team is happy to help.
                    </p>

                    <div class="dy-policy-contact-box mb-3">
                        <p class="small mb-2">
                            <strong>WhatsApp / Hotline:</strong><br>
                            <a href="tel:+94774846302" class="text-dark text-decoration-none">+94 77 484 6302</a>
                        </p>
                        <p class="small mb-2">
                            <strong>Email:</strong><br>
                            <a href="mailto:support@denimyard.com" class="text-dark text-decoration-none">support@denimyard.com</a>
                        </p>
                        <p class="small mb-2">
                            <strong>Studio Location:</strong><br>
                            Colombo, Sri Lanka (Online Store)
                        </p>
                        <p class="small mb-2">
                            <strong>Address:</strong><br>
                            4/19B, Seethagama, Avissawella, Sri Lanka
                        </p>
                        <p class="small mb-0">
                            <strong>Working Hours:</strong><br>
                            Mon – Sat: 9:00 AM – 6:00 PM
                        </p>
                    </div>

                    <div class="small text-muted">
                        For size exchanges, please include your <strong>Order Number</strong> so we can assist you faster.
                    </div>
                </aside>
            </div>

            <!-- Right Column: Contact Form 7 Container -->
            <div class="col-lg-8">
                <div class="dy-policy-card h-100">
                    <h2 class="h4 fw-bold mb-1" style="color: var(--dy-indigo);">Send Us A Message</h2>
                    <p class="small text-muted mb-4">We typically respond within a few hours during business hours.</p>

                    <div class="dy-cf7-wrapper">
                        <?php
                        while (have_posts()) : the_post();
                            if (trim(get_the_content()) !== '') {
                                // If you pasted the [contact-form-7 ...] shortcode inside the WP Page Editor
                                the_content();
                            } elseif (shortcode_exists('contact-form-7')) {
                                // Auto-loads CF7 form titled "Denimyard Contact Form"
                                echo do_shortcode('[contact-form-7 title="Denimyard Contact Form"]');
                            } else {
                                echo '<p class="text-muted small">Please install Contact Form 7 and paste your form shortcode in this page.</p>';
                            }
                        endwhile;
                        ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>