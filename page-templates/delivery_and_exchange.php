<?php
/**
 * Template Name: Delivery & Exchange Policy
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
        <span class="dy-page-eyebrow">Shipping &amp; Sizing Guarantee</span>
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
                    <h2 class="dy-policy-nav-title">Quick Navigation</h2>
                    <ul class="dy-policy-nav">
                        <li><a href="#processing-time">1. Order Processing Time</a></li>
                        <li><a href="#delivery-estimates">2. Delivery Estimates</a></li>
                        <li><a href="#order-tracking">3. Order Tracking</a></li>
                        <li><a href="#exchange-eligibility">4. Exchange Eligibility</a></li>
                        <li><a href="#non-exchangeable">5. Non-Exchangeable Items</a></li>
                        <li><a href="#exchange-process">6. How To Request Exchange</a></li>
                    </ul>
                </aside>
            </div>

            <div class="col-lg-9">
                <div class="dy-policy-card">

                    <div id="processing-time" class="dy-policy-section">
                        <h2>1. Order Processing Time</h2>
                        <p class="mb-0">All Denimyard orders are processed within <strong>1–2 business days</strong> (excluding weekends and public holidays) after receiving your order confirmation. You will receive a dispatch notification once your parcel has been handed over to the courier.</p>
                    </div>

                    <div id="delivery-estimates" class="dy-policy-section">
                        <h2>2. Shipping Rates &amp; Delivery Estimates</h2>
                        <p>Shipping charges for your order are calculated and displayed clearly at checkout. Estimated delivery timeframes across Sri Lanka:</p>
                        <ul class="mb-0">
                            <li><strong>Colombo &amp; Suburbs:</strong> 2–3 business days</li>
                            <li><strong>Outstation Areas:</strong> 3–5 business days</li>
                        </ul>
                        <p class="mt-2 mb-0 text-muted small">Note: Occasional delivery delays may occur due to weather, holidays, or peak seasonal demand.</p>
                    </div>

                    <div id="order-tracking" class="dy-policy-section">
                        <h2>3. Order Tracking</h2>
                        <p class="mb-0">Once your order ships, you will receive an email or SMS confirmation containing your tracking number so you can monitor your delivery status online.</p>
                    </div>

                    <div id="exchange-eligibility" class="dy-policy-section">
                        <h2>4. Eligibility For Size Exchange</h2>
                        <p>We offer size exchanges within <strong>7 to 14 days</strong> of receiving your order if the waist or length fit is not quite right. To be eligible for an exchange, your denim item must be:</p>
                        <ul class="mb-0">
                            <li>Unworn, unwashed, and in the exact original condition you received it.</li>
                            <li>In its original packaging with all tags and labels still attached.</li>
                            <li>Accompanied by your order number, receipt, or proof of purchase.</li>
                        </ul>
                    </div>

                    <div id="non-exchangeable" class="dy-policy-section">
                        <h2>5. Non-Exchangeable Items</h2>
                        <p class="mb-0">Items that have been washed, altered/hemmed, stained, or purchased during final clearance sales cannot be exchanged.</p>
                    </div>

                    <div id="exchange-process" class="dy-policy-section">
                        <h2>6. How To Initiate An Exchange</h2>
                        <p>To request a size exchange, please contact our support team with your <strong>Order Number</strong> and the new waist size you require. Customers are responsible for return courier costs unless the item received was defective or an incorrect size/style was sent by us.</p>
                        <div class="dy-policy-contact-box">
                            <p class="mb-1"><strong>WhatsApp:</strong> +94 77 484 6302</p>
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