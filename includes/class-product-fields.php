<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class WCTC_Product_Fields {

    public static function init() {
        add_filter( 'woocommerce_product_data_tabs', [ __CLASS__, 'add_tab' ] );
        add_action( 'woocommerce_product_data_panels', [ __CLASS__, 'render_panel' ] );
        add_action( 'woocommerce_admin_process_product_object', [ __CLASS__, 'save' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_admin_styles' ] );
    }

    public static function enqueue_admin_styles() {
        wp_enqueue_style(
            'wctc-admin',
            WCTC_URL . 'assets/css/admin.css',
            [],
            '1.0.0'
        );
    }

    public static function add_tab( $tabs ) {
        $tabs['wctc_tailoring'] = [
            'label'    => 'Tailoring',
            'target'   => 'wctc_tailoring_panel',
            'priority' => 60,
        ];
        return $tabs;
    }

    public static function render_panel() {
        global $post;

        $settings = get_post_meta( $post->ID, '_wctc_product_settings', true );
        $settings = is_array( $settings ) ? $settings : [];

        $global = get_option( 'wc_tailoring_measurements', [] );
        ?>
        <div id="wctc_tailoring_panel" class="panel woocommerce_options_panel wctc-panel">
            <div class="wctc-header">
                <h3 style="margin-top: 0;">Tailoring Customizer Settings</h3>
                <label class="wctc-enable-toggle">
                    <input type="checkbox"
                           name="wctc_enable_tailoring"
                           value="1"
                           <?php checked( ! empty( $settings['enabled'] ) ); ?>>
                    <span class="toggle-label">Enable tailoring for this product</span>
                </label>
            </div>

            <div class="wctc-measurements">
                <?php foreach ( $global as $key => $field ) : ?>
                    <div class="wctc-measurement-card">
                        <div class="wctc-measurement-header">
                            <span class="wctc-measurement-name"><?php echo esc_html( $field['label'] ); ?></span>
                            <div class="wctc-checkboxes">
                                <label class="wctc-checkbox">
                                    <input type="checkbox"
                                        name="wctc_fields[<?php echo esc_attr($key); ?>][enabled]"
                                        value="1"
                                        <?php checked( $settings['fields'][ $key ]['enabled'] ?? false ); ?>>
                                    <span>Enable</span>
                                </label>

                                <label class="wctc-checkbox">
                                    <input type="checkbox"
                                        name="wctc_fields[<?php echo esc_attr($key); ?>][required]"
                                        value="1"
                                        <?php checked( $settings['fields'][ $key ]['required'] ?? false ); ?>>
                                    <span>Required</span>
                                </label>
                            </div>
                        </div>

                        <div class="wctc-measurement-inputs">
                            <div class="wctc-input-group">
                                <label class="wctc-input-label">Min (inches)</label>
                                <input type="number"
                                    name="wctc_fields[<?php echo esc_attr($key); ?>][min_value]"
                                    value="<?php echo esc_attr( $settings['fields'][ $key ]['min_value'] ?? '' ); ?>"
                                    step="0.1"
                                    class="wctc-input-field"
                                    placeholder="—">
                            </div>

                            <div class="wctc-input-group">
                                <label class="wctc-input-label">Max (inches)</label>
                                <input type="number"
                                    name="wctc_fields[<?php echo esc_attr($key); ?>][max_value]"
                                    value="<?php echo esc_attr( $settings['fields'][ $key ]['max_value'] ?? '' ); ?>"
                                    step="0.1"
                                    class="wctc-input-field"
                                    placeholder="—">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }

    public static function save( $product ) {

        if ( isset( $_POST['wctc_enable_tailoring'] ) ) {
            $settings['enabled'] = true;
        } else {
            $settings['enabled'] = false;
        }

        $settings['fields'] = [];

        if ( ! empty( $_POST['wctc_fields'] ) ) {
            foreach ( $_POST['wctc_fields'] as $key => $data ) {
                $settings['fields'][ sanitize_key( $key ) ] = [
                    'enabled'   => isset( $data['enabled'] ),
                    'required'  => isset( $data['required'] ),
                    'min_value' => isset( $data['min_value'] ) && $data['min_value'] !== '' ? floatval( $data['min_value'] ) : '',
                    'max_value' => isset( $data['max_value'] ) && $data['max_value'] !== '' ? floatval( $data['max_value'] ) : '',
                ];
            }
        }

        $product->update_meta_data( '_wctc_product_settings', $settings );
    }
}
