<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class WCTC_Admin_Settings {

    public static function init() {
        add_action( 'admin_menu', [ __CLASS__, 'menu' ] );
        add_action( 'admin_init', [ __CLASS__, 'register_settings' ] );
    }

    public static function menu() {
        add_submenu_page(
            'woocommerce',
            'Tailoring Customizer',
            'Tailoring Customizer',
            'manage_woocommerce',
            'wc-tailoring-customizer',
            [ __CLASS__, 'render' ]
        );
    }

    public static function register_settings() {
        register_setting(
            'wctc_settings',
            'wc_tailoring_measurements'
        );
    }

    public static function render() {
        $fields = get_option( 'wc_tailoring_measurements', self::defaults() );
        ?>
        <div class="wrap">
          <h1>Tailoring Measurements</h1>

          <form method="post" action="options.php">
            <?php settings_fields( 'wctc_settings' ); ?>

            <table class="widefat striped">
              <thead>
                <tr>
                  <th>Measurement</th>
                  <th>Label</th>
                  <th>Enabled</th>
                  <th>Required</th>
                  <th>Side</th>
                </tr>
              </thead>
              <tbody>

              <?php foreach ( $fields as $key => $field ) : ?>
                <tr>
                  <td><?php echo esc_html( $key ); ?></td>
                  <td>
                    <input type="text"
                      name="wc_tailoring_measurements[<?php echo esc_attr($key); ?>][label]"
                      value="<?php echo esc_attr($field['label']); ?>">
                  </td>
                  <td>
                    <input type="checkbox"
                      name="wc_tailoring_measurements[<?php echo esc_attr($key); ?>][enabled]"
                      value="1" <?php checked( ! empty( $field['enabled'] ) ); ?>>
                  </td>
                  <td>
                    <input type="checkbox"
                      name="wc_tailoring_measurements[<?php echo esc_attr($key); ?>][required]"
                      value="1" <?php checked( ! empty( $field['required'] ) ); ?>>
                  </td>
                  <td>
                    <select
                      name="wc_tailoring_measurements[<?php echo esc_attr($key); ?>][side]">
                      <option value="front" <?php selected($field['side'], 'front'); ?>>Front</option>
                      <option value="back" <?php selected($field['side'], 'back'); ?>>Back</option>
                    </select>
                  </td>
                </tr>
              <?php endforeach; ?>

              </tbody>
            </table>

            <?php submit_button(); ?>
          </form>
        </div>
        <?php
    }

    public static function defaults()   {
    return [

        // FRONT
        'neck_girth' => [
            'label' => 'Neck Girth',
            'enabled' => true,
            'required' => true,
            'side' => 'front',
        ],
        'upper_bust' => [
            'label' => 'Upper Bust',
            'enabled' => true,
            'required' => true,
            'side' => 'front',
        ],
        'medium_bust' => [
            'label' => 'Medium Bust',
            'enabled' => true,
            'required' => true,
            'side' => 'front',
        ],
        'lower_bust' => [
            'label' => 'Lower Bust',
            'enabled' => true,
            'required' => true,
            'side' => 'front',
        ],
        'waist' => [
            'label' => 'Waist',
            'enabled' => true,
            'required' => true,
            'side' => 'front',
        ],
        'height' => [
            'label' => 'Height',
            'enabled' => true,
            'required' => true,
            'side' => 'front',
        ],
        'waist_to_floor' => [
            'label' => 'Waist to Floor',
            'enabled' => true,
            'required' => true,
            'side' => 'front',
        ],
        'waist_to_knee' => [
            'label' => 'Waist to Knee',
            'enabled' => true,
            'required' => true,
            'side' => 'front',
        ],
        'front_corset_height' => [
            'label' => 'Front Corset Height',
            'enabled' => true,
            'required' => true,
            'side' => 'front',
        ],
        'bust_height' => [
            'label' => 'Bust Height',
            'enabled' => true,
            'required' => true,
            'side' => 'front',
        ],

        // BACK
        'shoulder_span' => [
            'label' => 'Shoulder Span',
            'enabled' => true,
            'required' => true,
            'side' => 'back',
        ],
        'hips' => [
            'label' => 'Hips',
            'enabled' => true,
            'required' => true,
            'side' => 'back',
        ],
        'corset_back_height' => [
            'label' => 'Corset Back Height',
            'enabled' => true,
            'required' => false,
            'side' => 'back',
        ],
        'corset_side' => [
            'label' => 'Corset Side',
            'enabled' => true,
            'required' => false,
            'side' => 'back',
        ],
        'arm_girth' => [
            'label' => 'Arm Girth',
            'enabled' => true,
            'required' => false,
            'side' => 'back',
        ],
        'sleeve_length' => [
            'label' => 'Sleeve Length',
            'enabled' => true,
            'required' => false,
            'side' => 'back',
        ],
        'wrist_girth' => [
            'label' => 'Wrist Girth',
            'enabled' => true,
            'required' => false,
            'side' => 'back',
        ],
    ];
    }
}
