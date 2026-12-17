<?php
/**
 * Plugin Name: WC Tailoring Customizer
 * Description: Advanced SVG-based tailoring measurements for WooCommerce products.
 * Version: 3.1.3
 * Author: Muhammad Wasif
 * Text Domain: wc-tailoring-customizer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Plugin constants
define( 'WCTC_PATH', plugin_dir_path( __FILE__ ) );
define( 'WCTC_URL', plugin_dir_url( __FILE__ ) );

// Load required files
require_once WCTC_PATH . 'includes/class-shortcode.php';

// Init shortcode
add_action( 'init', function () {
    WCTC_Shortcode::init();
});

// Load cart meta class
require_once WCTC_PATH . 'includes/class-cart-meta.php';

add_action( 'init', function () {
    WCTC_Cart_Meta::init();
});
// Load validation class
require_once WCTC_PATH . 'includes/class-validation.php';

add_action( 'init', function () {
    WCTC_Validation::init();
});

// Load admin settings class
require_once WCTC_PATH . 'includes/class-admin-settings.php';

add_action( 'init', function () {
    if ( is_admin() ) {
        WCTC_Admin_Settings::init();
    }
});


// Load product fields class
require_once WCTC_PATH . 'includes/class-product-fields.php';

add_action( 'init', function () {
    if ( is_admin() ) {
        WCTC_Product_Fields::init();
    }
});

// Load pricing class
// require_once WCTC_PATH . 'includes/class-pricing.php';

// add_action( 'init', function () {
//     WCTC_Pricing::init();
// });


// Ensure Add to Cart is in the normal product summary on single product pages
add_action( 'wp', function () {

    if ( ! is_product() ) return;

    $product_id = get_the_ID();
    $settings = get_post_meta( $product_id, '_wctc_product_settings', true );

    if ( empty( $settings['enabled'] ) ) return;

    // Ensure Add to Cart appears in summary (default priority 30).
    // If some hook moved it elsewhere, restore it here.
    remove_action(
        'woocommerce_single_product_summary',
        'woocommerce_template_single_add_to_cart',
        30
    );

    add_action(
        'woocommerce_single_product_summary',
        'woocommerce_template_single_add_to_cart',
        30
    );
});
