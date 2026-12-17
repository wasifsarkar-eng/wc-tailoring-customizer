<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class WCTC_Validation {

    public static function init() {
        add_filter(
            'woocommerce_add_to_cart_validation',
            [ __CLASS__, 'validate_measurements' ],
            10,
            3
        );
    }

    public static function validate_measurements( $passed, $product_id, $qty ) {

        if ( empty( $_POST['wctc_measurements'] ) ) {
            wc_add_notice(
                __( 'Please enter your measurements.', 'wc-tailoring-customizer' ),
                'error'
            );
            return false;
        }

        // Get product settings
        $product_settings = get_post_meta( $product_id, '_wctc_product_settings', true );
        $product_settings = is_array( $product_settings ) ? $product_settings : [];

        $required = [
            'neck_girth',
            'upper_bust',
            'medium_bust',
            'lower_bust',
            'waist',
            'height',
            'waist_to_floor'
        ];

        foreach ( $required as $key ) {
            if (
                empty( $_POST['wctc_measurements'][ $key ] ) ||
                ! is_numeric( $_POST['wctc_measurements'][ $key ] )
            ) {
                wc_add_notice(
                    sprintf(
                        __( '%s is required.', 'wc-tailoring-customizer' ),
                        ucwords( str_replace( '_', ' ', $key ) )
                    ),
                    'error'
                );
                return false;
            }

            // Validate min/max
            $value = floatval( $_POST['wctc_measurements'][ $key ] );
            $field_settings = $product_settings['fields'][ $key ] ?? [];

            if ( ! empty( $field_settings['min_value'] ) ) {
                $min = floatval( $field_settings['min_value'] );
                if ( $value < $min ) {
                    wc_add_notice(
                        sprintf(
                            __( '%s must be at least %s inches.', 'wc-tailoring-customizer' ),
                            ucwords( str_replace( '_', ' ', $key ) ),
                            $min
                        ),
                        'error'
                    );
                    return false;
                }
            }

            if ( ! empty( $field_settings['max_value'] ) ) {
                $max = floatval( $field_settings['max_value'] );
                if ( $value > $max ) {
                    wc_add_notice(
                        sprintf(
                            __( '%s cannot exceed %s inches.', 'wc-tailoring-customizer' ),
                            ucwords( str_replace( '_', ' ', $key ) ),
                            $max
                        ),
                        'error'
                    );
                    return false;
                }
            }
        }

        return $passed;
    }
}
