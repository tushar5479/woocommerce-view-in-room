<?php
/**
 * Global WooCommerce settings.
 *
 * @package WooCommerce_View_In_Room
 */

defined( 'ABSPATH' ) || exit;

class WCVIR_Settings {
	public const OPTION = 'wcvir_settings';

	public function __construct() {
		add_filter( 'woocommerce_get_sections_products', array( $this, 'add_section' ) );
		add_filter( 'woocommerce_get_settings_products', array( $this, 'add_settings' ), 10, 2 );
		add_action( 'woocommerce_admin_field_wcvir_media', array( $this, 'render_media_field' ) );
		add_filter( 'woocommerce_admin_settings_sanitize_option_' . self::OPTION, array( $this, 'sanitize_settings' ), 10, 3 );
		add_action( 'woocommerce_update_options_products_view_in_room', array( $this, 'save_settings' ), 5 );
		add_action( 'woocommerce_update_options_products_view_in_room', array( $this, 'validate_background_notice' ), 20 );
	}

	public function defaults(): array {
		return array(
			'background_id'      => 0,
			'heading'            => __( 'SEE IT IN YOUR SPACE', 'woocommerce-view-in-room' ),
			'description'        => __( 'Visualize this artwork in your space.', 'woocommerce-view-in-room' ),
			'button_label'       => __( 'View in Room', 'woocommerce-view-in-room' ),
			'art_x'              => 14.7,
			'art_y'              => 11.2,
			'art_width'          => 64.3,
			'art_height'         => 34.6,
			'art_fit'            => 'cover',
			'frame_color'        => '#2d2924',
			'frame_thickness'    => 0,
			'automatic_enabled'  => 'yes',
			'automatic_position' => 'end_summary',
			'delete_on_uninstall'=> 'no',
		);
	}

	public function get_all(): array {
		$saved = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $saved ) ? $saved : array(), $this->defaults() );
	}

	public function get( string $key ) {
		$settings = $this->get_all();
		return $settings[ $key ] ?? null;
	}

	public function add_section( array $sections ): array {
		$sections['view_in_room'] = __( 'View in Room', 'woocommerce-view-in-room' );
		return $sections;
	}

	public function add_settings( array $settings, string $current_section ): array {
		if ( 'view_in_room' !== $current_section ) {
			return $settings;
		}

		$defaults = $this->defaults();
		$current  = $this->get_all();
		return array(
			array(
				'title' => __( 'View in Room', 'woocommerce-view-in-room' ),
				'type'  => 'title',
				'id'    => 'wcvir_options',
				'desc'  => __( 'Set defaults for the room preview card. Products can override each value.', 'woocommerce-view-in-room' ),
			),
			array(
				'title'    => __( 'Global default room background', 'woocommerce-view-in-room' ),
				'id'       => self::OPTION . '[background_id]',
				'type'     => 'wcvir_media',
				'default'  => $defaults['background_id'],
				'value'    => $current['background_id'],
			),
			array( 'title' => __( 'Default card heading', 'woocommerce-view-in-room' ), 'id' => self::OPTION . '[heading]', 'type' => 'text', 'default' => $defaults['heading'], 'value' => $current['heading'] ),
			array( 'title' => __( 'Default card description', 'woocommerce-view-in-room' ), 'id' => self::OPTION . '[description]', 'type' => 'textarea', 'css' => 'min-width:360px;height:70px;', 'default' => $defaults['description'], 'value' => $current['description'] ),
			array( 'title' => __( 'Default button label', 'woocommerce-view-in-room' ), 'id' => self::OPTION . '[button_label]', 'type' => 'text', 'default' => $defaults['button_label'], 'value' => $current['button_label'] ),
			array( 'title' => __( 'Default artwork left position (%)', 'woocommerce-view-in-room' ), 'id' => self::OPTION . '[art_x]', 'type' => 'number', 'custom_attributes' => array( 'min' => 0, 'max' => 100, 'step' => 0.1 ), 'default' => $defaults['art_x'], 'value' => $current['art_x'] ),
			array( 'title' => __( 'Default artwork top position (%)', 'woocommerce-view-in-room' ), 'id' => self::OPTION . '[art_y]', 'type' => 'number', 'custom_attributes' => array( 'min' => 0, 'max' => 100, 'step' => 0.1 ), 'default' => $defaults['art_y'], 'value' => $current['art_y'] ),
			array( 'title' => __( 'Default artwork width (%)', 'woocommerce-view-in-room' ), 'id' => self::OPTION . '[art_width]', 'type' => 'number', 'custom_attributes' => array( 'min' => 5, 'max' => 95, 'step' => 0.1 ), 'default' => $defaults['art_width'], 'value' => $current['art_width'] ),
			array( 'title' => __( 'Default artwork frame height (%)', 'woocommerce-view-in-room' ), 'id' => self::OPTION . '[art_height]', 'type' => 'number', 'custom_attributes' => array( 'min' => 5, 'max' => 95, 'step' => 0.1 ), 'default' => $defaults['art_height'], 'value' => $current['art_height'] ),
			array(
				'title'   => __( 'Default artwork fit inside frame', 'woocommerce-view-in-room' ),
				'id'      => self::OPTION . '[art_fit]',
				'type'    => 'select',
				'default' => $defaults['art_fit'],
				'value'   => $current['art_fit'],
				'options' => array(
					'cover'   => __( 'Cover frame area', 'woocommerce-view-in-room' ),
					'contain' => __( 'Contain full image', 'woocommerce-view-in-room' ),
				),
			),
			array( 'title' => __( 'Default frame colour', 'woocommerce-view-in-room' ), 'id' => self::OPTION . '[frame_color]', 'type' => 'color', 'default' => $defaults['frame_color'], 'value' => $current['frame_color'] ),
			array( 'title' => __( 'Default frame thickness (px)', 'woocommerce-view-in-room' ), 'id' => self::OPTION . '[frame_thickness]', 'type' => 'number', 'custom_attributes' => array( 'min' => 0, 'max' => 20, 'step' => 1 ), 'default' => $defaults['frame_thickness'], 'value' => $current['frame_thickness'] ),
			array(
				'title'   => __( 'Automatic placement', 'woocommerce-view-in-room' ),
				'id'      => self::OPTION . '[automatic_enabled]',
				'type'    => 'checkbox',
				'default' => $defaults['automatic_enabled'],
				'value'   => $current['automatic_enabled'],
				'desc'    => __( 'Show the card automatically on enabled product pages.', 'woocommerce-view-in-room' ),
			),
			array(
				'title'   => __( 'Automatic hook position', 'woocommerce-view-in-room' ),
				'id'      => self::OPTION . '[automatic_position]',
				'type'    => 'select',
				'default' => $defaults['automatic_position'],
				'value'   => $current['automatic_position'],
				'options' => array(
					'before_add_to_cart' => __( 'Before add to cart', 'woocommerce-view-in-room' ),
					'after_add_to_cart'  => __( 'After add to cart', 'woocommerce-view-in-room' ),
					'end_summary'        => __( 'End of product summary', 'woocommerce-view-in-room' ),
					'disabled'           => __( 'Disabled/manual placement', 'woocommerce-view-in-room' ),
				),
			),
			array(
				'title'   => __( 'Delete plugin data on uninstall', 'woocommerce-view-in-room' ),
				'id'      => self::OPTION . '[delete_on_uninstall]',
				'type'    => 'checkbox',
				'default' => $defaults['delete_on_uninstall'],
				'value'   => $current['delete_on_uninstall'],
				'desc'    => __( 'Remove plugin settings and product metadata during uninstall. Media Library images are never deleted.', 'woocommerce-view-in-room' ),
			),
			array( 'type' => 'sectionend', 'id' => 'wcvir_options' ),
		);
	}

	public function render_media_field( array $value ): void {
		$option_value = $this->get_all()['background_id'];
		$image = $option_value ? wp_get_attachment_image( (int) $option_value, array( 120, 80 ), false, array( 'style' => 'display:block;margin-bottom:8px;max-width:120px;height:auto;' ) ) : '';
		?>
		<tr valign="top">
			<th scope="row" class="titledesc"><label for="wcvir-background-id"><?php echo esc_html( $value['title'] ); ?></label></th>
			<td class="forminp">
				<div class="wcvir-media-field">
					<div class="wcvir-media-preview"><?php echo wp_kses_post( $image ); ?></div>
					<input type="hidden" id="wcvir-background-id" name="<?php echo esc_attr( $value['id'] ); ?>" value="<?php echo esc_attr( (string) $option_value ); ?>">
					<button type="button" class="button wcvir-select-media"><?php esc_html_e( 'Select image', 'woocommerce-view-in-room' ); ?></button>
					<button type="button" class="button wcvir-clear-media"><?php esc_html_e( 'Clear', 'woocommerce-view-in-room' ); ?></button>
				</div>
			</td>
		</tr>
		<?php
	}

	public function sanitize_settings( $value, $option, $raw_value ): array {
		$raw = is_array( $raw_value ) ? $raw_value : array();
		return $this->sanitize_values( $raw );
	}

	public function sanitize_values( array $raw ): array {
		$defaults = $this->defaults();
		return array(
			'background_id'       => absint( $raw['background_id'] ?? $defaults['background_id'] ),
			'heading'             => sanitize_text_field( $raw['heading'] ?? $defaults['heading'] ),
			'description'         => sanitize_textarea_field( $raw['description'] ?? $defaults['description'] ),
			'button_label'        => sanitize_text_field( $raw['button_label'] ?? $defaults['button_label'] ),
			'art_x'               => wcvir_clamp_float( $raw['art_x'] ?? $defaults['art_x'], 0, 100 ),
			'art_y'               => wcvir_clamp_float( $raw['art_y'] ?? $defaults['art_y'], 0, 100 ),
			'art_width'           => wcvir_clamp_float( $raw['art_width'] ?? $defaults['art_width'], 5, 95 ),
			'art_height'          => wcvir_clamp_float( $raw['art_height'] ?? $defaults['art_height'], 5, 95 ),
			'art_fit'             => in_array( $raw['art_fit'] ?? '', array( 'cover', 'contain' ), true ) ? sanitize_key( $raw['art_fit'] ) : $defaults['art_fit'],
			'frame_color'         => sanitize_hex_color( $raw['frame_color'] ?? $defaults['frame_color'] ) ?: $defaults['frame_color'],
			'frame_thickness'     => wcvir_clamp_float( $raw['frame_thickness'] ?? $defaults['frame_thickness'], 0, 20 ),
			'automatic_enabled'   => ! empty( $raw['automatic_enabled'] ) && 'no' !== $raw['automatic_enabled'] ? 'yes' : 'no',
			'automatic_position'  => in_array( $raw['automatic_position'] ?? '', array( 'before_add_to_cart', 'after_add_to_cart', 'end_summary', 'disabled' ), true ) ? sanitize_key( $raw['automatic_position'] ) : $defaults['automatic_position'],
			'delete_on_uninstall' => ! empty( $raw['delete_on_uninstall'] ) && 'no' !== $raw['delete_on_uninstall'] ? 'yes' : 'no',
		);
	}

	public function save_settings(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		$raw = isset( $_POST[ self::OPTION ] ) && is_array( $_POST[ self::OPTION ] ) ? wp_unslash( $_POST[ self::OPTION ] ) : array();
		update_option( self::OPTION, $this->sanitize_values( $raw ) );
	}

	public function validate_background_notice(): void {
		if ( ! (int) $this->get( 'background_id' ) ) {
			WC_Admin_Settings::add_message( __( 'View in Room is ready, but frontend cards need a global or product room-background image.', 'woocommerce-view-in-room' ) );
		}
	}
}

function wcvir_clamp_float( $value, float $min, float $max ): float {
	$value = is_numeric( $value ) ? (float) $value : $min;
	return max( $min, min( $max, $value ) );
}
