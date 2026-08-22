<?php
/**
 * Product data panel.
 *
 * @package WooCommerce_View_In_Room
 */

defined( 'ABSPATH' ) || exit;

class WCVIR_Product_Settings {
	private WCVIR_Settings $settings;

	public function __construct( WCVIR_Settings $settings ) {
		$this->settings = $settings;
		add_filter( 'woocommerce_product_data_tabs', array( $this, 'add_tab' ) );
		add_action( 'woocommerce_product_data_panels', array( $this, 'render_panel' ) );
		add_action( 'woocommerce_process_product_meta', array( $this, 'save_panel' ) );
	}

	public function add_tab( array $tabs ): array {
		$tabs['wcvir_view_in_room'] = array(
			'label'    => __( 'View in Room', 'woocommerce-view-in-room' ),
			'target'   => 'wcvir_view_in_room_data',
			'class'    => array(),
			'priority' => 75,
		);
		return $tabs;
	}

	public function render_panel(): void {
		global $post;
		$product_id = $post ? (int) $post->ID : 0;
		wp_nonce_field( 'wcvir_save_product_settings', 'wcvir_product_nonce' );
		?>
		<div id="wcvir_view_in_room_data" class="panel woocommerce_options_panel hidden">
			<div class="options_group">
				<?php
				woocommerce_wp_checkbox(
					array(
						'id'          => '_wcvir_enabled',
						'label'       => __( 'Enable View in Room', 'woocommerce-view-in-room' ),
						'description' => __( 'Display the room preview card for this product when a room background is configured.', 'woocommerce-view-in-room' ),
						'value'       => get_post_meta( $product_id, '_wcvir_enabled', true ),
					)
				);
				$this->render_media_field( $product_id );
				woocommerce_wp_text_input( array( 'id' => '_wcvir_art_x', 'label' => __( 'Artwork left position (%)', 'woocommerce-view-in-room' ), 'type' => 'number', 'custom_attributes' => array( 'min' => 0, 'max' => 100, 'step' => 0.1 ) ) );
				woocommerce_wp_text_input( array( 'id' => '_wcvir_art_y', 'label' => __( 'Artwork top position (%)', 'woocommerce-view-in-room' ), 'type' => 'number', 'custom_attributes' => array( 'min' => 0, 'max' => 100, 'step' => 0.1 ) ) );
				woocommerce_wp_text_input( array( 'id' => '_wcvir_art_width', 'label' => __( 'Artwork display width (%)', 'woocommerce-view-in-room' ), 'type' => 'number', 'custom_attributes' => array( 'min' => 5, 'max' => 95, 'step' => 0.1 ) ) );
				woocommerce_wp_text_input( array( 'id' => '_wcvir_art_height', 'label' => __( 'Artwork frame height (%)', 'woocommerce-view-in-room' ), 'type' => 'number', 'custom_attributes' => array( 'min' => 5, 'max' => 95, 'step' => 0.1 ) ) );
				woocommerce_wp_select(
					array(
						'id'          => '_wcvir_art_fit',
						'label'       => __( 'Artwork fit inside frame', 'woocommerce-view-in-room' ),
						'options'     => array(
							''        => __( 'Use global default', 'woocommerce-view-in-room' ),
							'cover'   => __( 'Cover frame area', 'woocommerce-view-in-room' ),
							'contain' => __( 'Contain full image', 'woocommerce-view-in-room' ),
						),
					)
				);
				woocommerce_wp_text_input( array( 'id' => '_wcvir_frame_color', 'label' => __( 'Frame colour', 'woocommerce-view-in-room' ), 'type' => 'text', 'class' => 'wcvir-color-field', 'placeholder' => (string) $this->settings->get( 'frame_color' ) ) );
				woocommerce_wp_text_input( array( 'id' => '_wcvir_frame_thickness', 'label' => __( 'Frame thickness (px)', 'woocommerce-view-in-room' ), 'type' => 'number', 'custom_attributes' => array( 'min' => 0, 'max' => 20, 'step' => 1 ) ) );
				woocommerce_wp_text_input( array( 'id' => '_wcvir_heading', 'label' => __( 'Card heading override', 'woocommerce-view-in-room' ), 'type' => 'text' ) );
				woocommerce_wp_textarea_input( array( 'id' => '_wcvir_description', 'label' => __( 'Card description override', 'woocommerce-view-in-room' ) ) );
				woocommerce_wp_text_input( array( 'id' => '_wcvir_button_label', 'label' => __( 'Button label override', 'woocommerce-view-in-room' ), 'type' => 'text' ) );
				?>
			</div>
		</div>
		<?php
	}

	private function render_media_field( int $product_id ): void {
		$background_id = (int) get_post_meta( $product_id, '_wcvir_background_id', true );
		$image         = $background_id ? wp_get_attachment_image( $background_id, array( 120, 80 ), false, array( 'style' => 'display:block;margin-bottom:8px;max-width:120px;height:auto;' ) ) : '';
		?>
		<p class="form-field wcvir-product-media-field">
			<label for="_wcvir_background_id"><?php esc_html_e( 'Room-background override', 'woocommerce-view-in-room' ); ?></label>
			<span class="wcvir-media-preview"><?php echo wp_kses_post( $image ); ?></span>
			<input type="hidden" id="_wcvir_background_id" name="_wcvir_background_id" value="<?php echo esc_attr( (string) $background_id ); ?>">
			<button type="button" class="button wcvir-select-media"><?php esc_html_e( 'Select image', 'woocommerce-view-in-room' ); ?></button>
			<button type="button" class="button wcvir-clear-media"><?php esc_html_e( 'Clear', 'woocommerce-view-in-room' ); ?></button>
			<span class="description"><?php esc_html_e( 'Overrides the global room background for this product.', 'woocommerce-view-in-room' ); ?></span>
		</p>
		<?php
	}

	public function save_panel( int $product_id ): void {
		if ( ! current_user_can( 'edit_product', $product_id ) ) {
			return;
		}
		if ( empty( $_POST['wcvir_product_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wcvir_product_nonce'] ) ), 'wcvir_save_product_settings' ) ) {
			return;
		}

		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			return;
		}

		$product->update_meta_data( '_wcvir_enabled', isset( $_POST['_wcvir_enabled'] ) ? 'yes' : 'no' );
		$product->update_meta_data( '_wcvir_background_id', absint( $_POST['_wcvir_background_id'] ?? 0 ) );
		$this->save_optional_number( $product, '_wcvir_art_x', 0, 100 );
		$this->save_optional_number( $product, '_wcvir_art_y', 0, 100 );
		$this->save_optional_number( $product, '_wcvir_art_width', 5, 95 );
		$this->save_optional_number( $product, '_wcvir_art_height', 5, 95 );
		$this->save_optional_number( $product, '_wcvir_frame_thickness', 0, 20 );
		$this->save_optional_select( $product, '_wcvir_art_fit', array( 'cover', 'contain' ) );
		$this->save_optional_text( $product, '_wcvir_heading' );
		$this->save_optional_textarea( $product, '_wcvir_description' );
		$this->save_optional_text( $product, '_wcvir_button_label' );

		$color = isset( $_POST['_wcvir_frame_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['_wcvir_frame_color'] ) ) : '';
		'' === (string) $color ? $product->delete_meta_data( '_wcvir_frame_color' ) : $product->update_meta_data( '_wcvir_frame_color', $color );
		$product->save();
	}

	private function save_optional_number( WC_Product $product, string $key, float $min, float $max ): void {
		$value = isset( $_POST[ $key ] ) ? trim( (string) wp_unslash( $_POST[ $key ] ) ) : '';
		'' === $value ? $product->delete_meta_data( $key ) : $product->update_meta_data( $key, wcvir_clamp_float( $value, $min, $max ) );
	}

	private function save_optional_text( WC_Product $product, string $key ): void {
		$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		'' === $value ? $product->delete_meta_data( $key ) : $product->update_meta_data( $key, $value );
	}

	private function save_optional_select( WC_Product $product, string $key, array $allowed ): void {
		$value = isset( $_POST[ $key ] ) ? sanitize_key( wp_unslash( $_POST[ $key ] ) ) : '';
		'' === $value || ! in_array( $value, $allowed, true ) ? $product->delete_meta_data( $key ) : $product->update_meta_data( $key, $value );
	}

	private function save_optional_textarea( WC_Product $product, string $key ): void {
		$value = isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '';
		'' === $value ? $product->delete_meta_data( $key ) : $product->update_meta_data( $key, $value );
	}
}
