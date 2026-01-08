<?php
/*
Plugin Name: Smart Subscriber Discount
Description: Gives a 30% discount to subscribers in WooCommerce.
Version: 1.0
Author: Ekta Mishra
*/

add_action('woocommerce_cart_calculate_fees', 'ssd_apply_subscriber_discount');

function ssd_apply_subscriber_discount() {
    if ( is_user_logged_in() ) {
        $user = wp_get_current_user();

        // Let's assume users have the role 'subscriber'
        if ( in_array('subscriber', (array) $user->roles) ) {
            $discount = WC()->cart->subtotal * 0.30;
            WC()->cart->add_fee('🎓 Subscriber Discount', -$discount);
        }
    }
}