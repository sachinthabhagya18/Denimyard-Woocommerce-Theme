<?php
/**
 * Custom Full-Width WooCommerce Checkout Template (woocommerce/checkout/form-checkout.php)
 * Sharp 0px Border-Radius, 2-Column Split Layout (Billing/Shipping Left + Sticky Order Summary Right)
 *
 * @package Denim_Yard
 * @version 9.4.0
 */

if (!defined('ABSPATH')) {
    exit;
}

do_action('woocommerce_before_checkout_form', $checkout);

if (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in()) {
    echo esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', __('You must be logged in to checkout.', 'denim-yard')));
    return;
}
?>

<form name="checkout" method="post" class="checkout woocommerce-checkout dy-checkout-form" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__('Checkout', 'denim-yard'); ?>">

    <div class="dy-checkout-grid">

        <!-- LEFT COLUMN: CUSTOMER BILLING & DELIVERY DETAILS -->
        <div class="dy-checkout-customer-col">
            <?php if ($checkout->get_checkout_fields()) : ?>
                <?php do_action('woocommerce_checkout_before_customer_details'); ?>

                <div id="customer_details">
                    <div class="dy-checkout-box mb-4">
                        <?php do_action('woocommerce_checkout_billing'); ?>
                    </div>
                    <div class="dy-checkout-box">
                        <?php do_action('woocommerce_checkout_shipping'); ?>
                    </div>
                </div>

                <?php do_action('woocommerce_checkout_after_customer_details'); ?>
            <?php endif; ?>
        </div>

        <!-- RIGHT COLUMN: STICKY ORDER SUMMARY & PAYMENT METHODS -->
        <div class="dy-checkout-order-col">
            <div class="dy-checkout-order-card">
                <h3 id="order_review_heading" class="dy-checkout-heading"><?php esc_html_e('YOUR DENIM ORDER SUMMARY', 'denim-yard'); ?></h3>

                <?php do_action('woocommerce_checkout_before_order_review'); ?>

                <div id="order_review" class="woocommerce-checkout-review-order">
                    <?php do_action('woocommerce_checkout_order_review'); ?>
                </div>

                <?php do_action('woocommerce_checkout_after_order_review'); ?>
            </div>
        </div>

    </div>

</form>

<?php do_action('woocommerce_after_checkout_form', $checkout); ?>
