<?php
/**
 * Template Name: Terms & Conditions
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
        <span class="dy-page-eyebrow">Legal &amp; Store Guidelines</span>
        <h1 class="dy-page-title"><?php the_title(); ?></h1>
        <div class="dy-page-breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <span><?php the_title(); ?></span>
        </div>
    </div>
</section>

<main class="py-5">
    <div class="container-fluid px-3 px-lg-5">
        <div class="row g-4">

            <div class="col-lg-3">
                <aside class="dy-policy-sidebar">
                    <h2 class="dy-policy-nav-title">Terms Index</h2>
                    <ul class="dy-policy-nav">
                        <li><a href="#intro">1. Introduction</a></li>
                        <li><a href="#website-use">2. Use Of Our Website</a></li>
                        <li><a href="#products-pricing">3. Products, Pricing &amp; Payments</a></li>
                        <li><a href="#ip-rights">4. Intellectual Property</a></li>
                        <li><a href="#liability">5. Limitation Of Liability</a></li>
                        <li><a href="#governing-law">6. Governing Law</a></li>
                        <li><a href="#changes-terms">7. Changes To Terms</a></li>
                    </ul>
                </aside>
            </div>

            <div class="col-lg-9">
                <div class="dy-policy-card">

                    <div id="intro" class="dy-policy-section">
                        <h2>1. Introduction</h2>
                        <p class="mb-0">Welcome to <strong>Denimyard</strong> (`https://denimyard.com`). By visiting our website and/or purchasing products from us, you engage in our service and agree to be bound by the following Terms and Conditions.</p>
                    </div>

                    <div id="website-use" class="dy-policy-section">
                        <h2>2. Use Of Our Website</h2>
                        <p class="mb-0">By agreeing to these Terms, you represent that you are at least the age of majority in your jurisdiction. You may not use our products or website for any illegal or unauthorized purpose. If you create an account on Denimyard, you are responsible for maintaining the confidentiality of your account and password and for all activities under your account.</p>
                    </div>

                    <div id="products-pricing" class="dy-policy-section">
                        <h2>3. Products, Pricing &amp; Payment Methods</h2>
                        <p>All prices are listed in Sri Lankan Rupees (LKR) and are subject to change without notice. We reserve the right to modify or discontinue any product or service at any time without prior notice.</p>
                        <p>We currently accept <strong>Card Payments (Visa / MasterCard)</strong>, <strong>Bank Transfers</strong>, and <strong>Cash on Delivery (COD)</strong>. We make every effort to display denim washes and product colors accurately, though we cannot guarantee that your device screen's display of any color will be 100% exact.</p>
                    </div>

                    <div id="ip-rights" class="dy-policy-section">
                        <h2>4. Intellectual Property</h2>
                        <p class="mb-0">All content included on this site—such as text, graphics, the Denimyard logo, product photography, and layout design—is the exclusive property of Denimyard and is protected by applicable copyright and intellectual property laws.</p>
                    </div>

                    <div id="liability" class="dy-policy-section">
                        <h2>5. Limitation Of Liability</h2>
                        <p class="mb-0">Denimyard, its directors, employees, affiliates, and partners shall not be liable for any direct, indirect, incidental, punitive, special, or consequential damages arising from your use of our website or products purchased through the store.</p>
                    </div>

                    <div id="governing-law" class="dy-policy-section">
                        <h2>6. Governing Law</h2>
                        <p class="mb-0">These Terms and Conditions and any separate agreements whereby we provide you services shall be governed by and construed in accordance with the <strong>laws of Sri Lanka</strong>.</p>
                    </div>

                    <div id="changes-terms" class="dy-policy-section">
                        <h2>7. Changes To Terms &amp; Conditions</h2>
                        <p>We reserve the right to update, change, or replace any part of these Terms and Conditions at our sole discretion by posting updates to this page. It is your responsibility to check this page periodically for changes.</p>
                        <div class="dy-policy-contact-box">
                            <p class="mb-1"><strong>WhatsApp / Hotline:</strong> +94 77 484 6302</p>
                            <p class="mb-1"><strong>Email:</strong> support@denimyard.com</p>
                            <p class="mb-1"><strong>Address:</strong> 4/19B, Seethagama Avissawella Sri Lanka</p>
                            <p class="mb-0"><strong>Hours:</strong> Monday to Saturday, 9:00 AM – 6:00 PM</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>