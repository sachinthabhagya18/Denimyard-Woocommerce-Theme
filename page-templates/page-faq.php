<?php
/**
 * Template Name: FAQs & Sizing Help
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>

<section class="dy-page-banner">
    <div class="container-fluid px-3 px-lg-5">
        <span class="dy-page-eyebrow">Customer Help Center</span>
        <h1 class="dy-page-title"><?php the_title(); ?></h1>
        <div class="dy-page-breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <span><?php the_title(); ?></span>
        </div>
    </div>
</section>

<main class="py-5">
    <div class="container-fluid px-3 px-lg-5">
        <div class="row g-4">

            <!-- Left Help Box -->
            <div class="col-lg-4">
                <div class="dy-policy-sidebar">
                    <h2 class="dy-policy-nav-title">Need Sizing Advice?</h2>
                    <p class="small text-muted mb-3">
                        Not sure whether to pick Stretch or Non-Stretch denim, or confused between two waist sizes? Message our fit team directly.
                    </p>
                    <p class="small mb-1"><strong>WhatsApp:</strong> +94 77 484 6302</p>
                    <p class="small mb-1"><strong>Email:</strong> support@denimyard.com</p>
                    <p class="small mb-3"><strong>Address:</strong> 4/19B, Seethagama Avissawella Sri Lanka</p>

                    <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="btn-dy-primary w-100 text-center">Contact Support</a>
                </div>
            </div>

            <!-- Right Interactive Bootstrap 5 Accordion -->
            <div class="col-lg-8">
                <div class="accordion dy-faq-accordion" id="dyFaqAccordion">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                                1. How Long Does Shipping Take Within Sri Lanka?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#dyFaqAccordion">
                            <div class="accordion-body">
                                Orders are processed and handed over to our courier partner within <strong>1–2 business days</strong>. Standard islandwide delivery takes <strong>2–3 business days for Colombo &amp; Suburbs</strong> and <strong>3–5 working days for Outstation areas</strong>. You will receive a tracking link via SMS or email once dispatched.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                2. What Payment Methods Do You Accept?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#dyFaqAccordion">
                            <div class="accordion-body">
                                Denimyard currently accepts <strong>Card Payments (Visa / MasterCard)</strong>, <strong>Direct Bank Transfer</strong>, and <strong>Cash on Delivery (COD)</strong> islandwide. For COD orders, please keep the exact amount ready for the courier rider upon delivery.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                3. What Is Your Size Exchange &amp; Return Policy?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#dyFaqAccordion">
                            <div class="accordion-body">
                                We accept size exchanges within <strong>7 days</strong> of receiving your order (and full policy eligibility up to 14 days for unworn items), provided the jeans are unwashed, unworn, and have all original tags intact. Contact us via WhatsApp at <strong>+94 77 484 6302</strong> with your order number to initiate an exchange.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                4. How Can I Track My Order?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#dyFaqAccordion">
                            <div class="accordion-body">
                                Once your Denimyard parcel is shipped, a tracking number is sent to you via SMS and email. You can also view your live order status anytime in the <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/my-account/')); ?>">My Account</a> dashboard.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                5. Do You Have A Physical Store I Can Visit?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#dyFaqAccordion">
                            <div class="accordion-body">
                                Currently, Denimyard operates exclusively online so we can bring you premium imported women's denim at the best possible value across Sri Lanka. Our support team is always available via WhatsApp at <strong>+94 77 484 6302</strong> to help with waist measurements, length checks, and fit recommendations before you order.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>