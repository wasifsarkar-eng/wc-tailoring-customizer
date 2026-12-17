<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class WCTC_Cart_Meta {

    public static function init() {
        add_filter( 'woocommerce_add_cart_item_data', [ __CLASS__, 'add_cart_item_data' ], 10, 2 );
        add_filter( 'woocommerce_get_item_data', [ __CLASS__, 'display_cart_data' ], 10, 2 );
        add_action( 'woocommerce_checkout_create_order_line_item', [ __CLASS__, 'add_order_meta' ], 10, 4 );
    }

    public static function add_cart_item_data( $cart_item_data, $product_id ) {
        if ( ! empty( $_POST['wctc_measurements'] ) ) {
            $clean = [];

            foreach ( $_POST['wctc_measurements'] as $key => $value ) {
                $clean[ sanitize_key( $key ) ] = floatval( $value );
            }

            $cart_item_data['wctc_measurements'] = $clean;
        }

        if ( ! empty( $_POST['wctc_customization_note'] ) ) {
            $cart_item_data['wctc_customization_note'] = sanitize_textarea_field( wp_unslash( $_POST['wctc_customization_note'] ) );
        }

        if ( isset( $_FILES['wctc_customization_photo'] ) && ! empty( $_FILES['wctc_customization_photo']['tmp_name'] ) ) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
            $uploaded_file = wp_handle_upload( $_FILES['wctc_customization_photo'], [ 'test_form' => false ] );

            if ( ! empty( $uploaded_file['url'] ) ) {
                $cart_item_data['wctc_customization_photo'] = esc_url_raw( $uploaded_file['url'] );
            } elseif ( ! empty( $uploaded_file['error'] ) ) {
                wc_add_notice( sprintf( __( 'Customization photo upload failed: %s', 'wc-tailoring-customizer' ), esc_html( $uploaded_file['error'] ) ), 'error' );
            }
        }

        return $cart_item_data;
    }

    public static function display_cart_data( $item_data, $cart_item ) {
        if ( ! empty( $cart_item['wctc_measurements'] ) ) {
            foreach ( $cart_item['wctc_measurements'] as $key => $value ) {
                $item_data[] = [
                    'key'   => ucwords( str_replace( '_', ' ', $key ) ),
                    'value' => esc_html( $value . ' in"' ),
                ];
            }
        }

        if ( ! empty( $cart_item['wctc_customization_note'] ) ) {
            $item_data[] = [
                'key'   => __( 'Customization Note', 'wc-tailoring-customizer' ),
                'value' => esc_html( $cart_item['wctc_customization_note'] ),
            ];
        }

        if ( ! empty( $cart_item['wctc_customization_photo'] ) ) {
            $item_data[] = [
                'key'   => __( 'Customization Photo', 'wc-tailoring-customizer' ),
                'value' => sprintf( '<a href="%s" target="_blank">%s</a>', esc_url( $cart_item['wctc_customization_photo'] ), esc_html__( 'View uploaded file', 'wc-tailoring-customizer' ) ),
            ];
        }

        return $item_data;
    }

    public static function add_order_meta( $item, $cart_item_key, $values, $order ) {
        if ( ! empty( $values['wctc_measurements'] ) ) {
            foreach ( $values['wctc_measurements'] as $key => $value ) {
                $item->add_meta_data(
                    ucwords( str_replace( '_', ' ', $key ) ),
                    $value . ' in"',
                    true
                );
            }
        }

        if ( ! empty( $values['wctc_customization_note'] ) ) {
            $item->add_meta_data(
                __( 'Customization Note', 'wc-tailoring-customizer' ),
                $values['wctc_customization_note'],
                true
            );
        }

        if ( ! empty( $values['wctc_customization_photo'] ) ) {
            $item->add_meta_data(
                __( 'Customization Photo', 'wc-tailoring-customizer' ),
                $values['wctc_customization_photo'],
                true
            );
        }
    }
}