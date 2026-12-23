<?php
/**
 * Denim Yard WooCommerce Helper Utilities
 *
 * @package Denim_Yard
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Calculate 3x installment slice for Koko / Mintpay
 */
function denimyard_get_installment_slice($price) {
    $val = (float) $price;
    if ($val <= 0) {
        return '0.00';
    }
    return number_format($val / 3, 2);
}
