<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class WCTC_Pricing {

    public static function init() {
        add_action(
            'woocommerce_before_calculate_totals',
            [ __CLASS__, 'apply_pricing' ],
            20,
            1
        );
    }

    public static function apply_pricing( $cart ) {

        if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
            return;
        }

        foreach ( $cart->get_cart() as $cart_item ) {

            if ( empty( $cart_item['wctc_measurements'] ) ) {
                continue;
            }

            $product_id = $cart_item['product_id'];
            $settings = get_post_meta( $product_id, '_wctc_product_settings', true );

            if ( empty( $settings['enabled'] ) ) {
                continue;
            }

            $price = $cart_item['data']->get_price();

            // Base tailoring fee
            if ( ! empty( $settings['pricing']['base_fee'] ) ) {
                $price += floatval( $settings['pricing']['base_fee'] );
            }

            // Height-based surcharge
            if (
                ! empty( $settings['pricing']['height_threshold'] ) &&
                ! empty( $settings['pricing']['height_fee'] )
            ) {
                $height = floatval( $cart_item['wctc_measurements']['height'] ?? 0 );

                if ( $height > floatval( $settings['pricing']['height_threshold'] ) ) {
                    $price += floatval( $settings['pricing']['height_fee'] );
                }
            }

            $cart_item['data']->set_price( $price );
        }
    }
}
