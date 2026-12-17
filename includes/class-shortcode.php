<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WCTC_Shortcode {

    public static function init() {

        // Shortcode (for manual placement / testing)
        add_shortcode( 'wc_tailoring_customizer', [ __CLASS__, 'render' ] );

        // Auto-inject into product page after summary
        add_action(
            'woocommerce_after_single_product_summary',
            [ __CLASS__, 'output' ],
            5
        );

        // Assets
        add_action(
            'wp_enqueue_scripts',
            [ __CLASS__, 'enqueue_assets' ]
        );
    }

    /**
     * Enqueue frontend assets
     */
    public static function enqueue_assets() {

        if ( ! is_product() ) {
            return;
        }

        wp_enqueue_style(
            'wctc-frontend',
            WCTC_URL . 'assets/css/frontend.css',
            [],
            '1.0.0'
        );

        wp_enqueue_script(
            'wctc-frontend',
            WCTC_URL . 'assets/js/frontend.js',
            [],
            '1.0.0',
            true
        );
    }

    /**
     * Output tailoring UI
     */
    public static function output() {
        if ( ! is_product() ) {
            return;
        }

        include WCTC_PATH . 'templates/customizer.php';
    }

    /**
     * Shortcode renderer
     */
    public static function render() {
        ob_start();
        self::output();
        return ob_get_clean();
    }
}