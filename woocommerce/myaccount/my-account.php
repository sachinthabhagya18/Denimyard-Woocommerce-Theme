<?php
/**
 * Custom Full-Width My Account Dashboard Template (woocommerce/myaccount/my-account.php)
 *
 * @package Denim_Yard
 * @version 3.5.0
 */

defined('ABSPATH') || exit;
?>

<div class="dy-myaccount-wrapper">
    <!-- Left Vertical Navigation Sidebar -->
    <aside class="dy-myaccount-sidebar">
        <div class="dy-account-user-card">
            <?php
            $current_user = wp_get_current_user();
            ?>
            <span class="account-greeting">WELCOME BACK</span>
            <h4 class="account-username"><?php echo esc_html($current_user->display_name ?: $current_user->user_login); ?></h4>
            <span class="account-email"><?php echo esc_html($current_user->user_email); ?></span>
        </div>
        <?php do_action('woocommerce_account_navigation'); ?>
    </aside>

    <!-- Right Main Account Content -->
    <div class="woocommerce-MyAccount-content dy-myaccount-content">
        <?php do_action('woocommerce_account_content'); ?>
    </div>
</div>
