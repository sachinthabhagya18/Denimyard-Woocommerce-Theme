<?php
/**
 * Template Name: Refund & Returns Policy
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
        <span class="dy-page-eyebrow">Customer Protection</span>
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
                    <h2 class="dy-policy-nav-title">Return Sections</h2>
                    <ul class="dy-policy-nav">
                        <li><a href="#return-window">1. Return Window &amp; Condition</a></li>
                        <li><a href="#damaged-items">2. Damaged Or Incorrect Items</a></li>
                        <li><a href="#refund-method">3. Refund Processing</a></li>
                        <li><a href="#non-returnable">4. Non-Returnable Items</a></li>
                        <li><a href="#contact-returns">5. Contact Returns Team</a></li>
                    </ul>
                </aside>
            </div>

            <div class="col-lg-9">
                <div class="dy-policy-card">

                    <div id="return-window" class="dy-policy-section">
                        <h2>1. Return Window &amp; Item Condition</h2>
                        <p class="mb-0">You may request a return or exchange within <strong>7 days</strong> of delivery. Returned denim must be completely unworn, unwashed, unaltered, odor-free, and in original packaging with all tags attached.</p>
                    </div>

                    <div id="damaged-items" class="dy-policy-section">
                        <h2>2. Damaged, Defective, Or Wrong Items</h2>
                        <p class="mb-0">Please inspect your parcel upon delivery. If you receive a defective item, wrong wash, or incorrect waist size, contact us within <strong>48 hours</strong> with clear photos. Denimyard will cover 100% of the return courier fee and dispatch a replacement or issue a full refund immediately.</p>
                    </div>

                    <div id="refund-method" class="dy-policy-section">
                        <h2>3. Refund Processing (Card, Bank Transfer &amp; COD)</h2>
                        <ul>
                            <li><strong>Card Payments (Visa / MasterCard):</strong> Approved refunds are processed back to your original payment card within <strong>5–10 business days</strong> depending on your bank.</li>
                            <li><strong>Bank Transfer &amp; Cash on Delivery (COD):</strong> Refunds for COD or Bank Transfer orders are deposited directly to your nominated Sri Lankan bank account within <strong>3–5 business days</strong> after we receive and inspect the returned item.</li>
                        </ul>
                    </div>

                    <div id="non-returnable" class="dy-policy-section">
                        <h2>4. Non-Returnable Items</h2>
                        <p class="mb-0">Clearance/sale items, custom-altered lengths, and items returned without original tags or showing signs of wear cannot be refunded.</p>
                    </div>

                    <div id="contact-returns" class="dy-policy-section">
                        <h2>5. Contact Us For Returns</h2>
                        <div class="dy-policy-contact-box">
                            <p class="mb-1"><strong>WhatsApp / Hotline:</strong> +94 77 484 6302</p>
                            <p class="mb-0"><strong>Email:</strong> support@denimyard.com</p>
                            <p class="mb-0"><strong>Address:</strong> 4/19B, Seethagama Avissawella Sri Lanka</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>