<?php
/**
 * Frontend rendering and automatic placement.
 *
 * @package WooCommerce_View_In_Room
 */

defined( 'ABSPATH' ) || exit;

class WCVIR_Frontend {
	private WCVIR_Settings $settings;
	private WCVIR_Assets $assets;
	private array $rendered_products = array();

	public function __construct( WCVIR_Settings $settings, WCVIR_Assets $assets ) {
		$this->settings = $settings;
		$this->assets   = $assets;
		add_action( 'wp', array( $this, 'register_automatic_hook' ) );
		add_action( 'admin_notices', array( $this, 'maybe_background_admin_notice' ) );
	}

	public function register_automatic_hook(): void {
		if ( 'yes' !== $this->settings->get( 'automatic_enabled' ) ) {
			return;
		}

		switch ( $this->settings->get( 'automatic_position' ) ) {
			case 'before_add_to_cart':
				add_action( 'woocommerce_before_add_to_cart_form', array( $this, 'render_current_product' ), 15 );
				break;
			case 'after_add_to_cart':
				add_action( 'woocommerce_after_add_to_cart_form', array( $this, 'render_current_product' ), 15 );
				break;
			case 'end_summary':
				add_action( 'woocommerce_single_product_summary', array( $this, 'render_current_product' ), 55 );
				break;
		}
	}

	public function render_current_product(): void {
		global $product;
		if ( $product instanceof WC_Product ) {
			echo $this->render( $product, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	public function render( WC_Product $product, bool $automatic = false ): string {
		$product_id = $product->get_id();
		if ( $automatic && isset( $this->rendered_products[ $product_id ] ) ) {
			return '';
		}
		if ( ! $this->should_render_product( $product, $automatic ) ) {
			return '';
		}

		$config = $this->get_product_config( $product );
		if ( empty( $config['background']['src'] ) || empty( $config['artwork']['src'] ) ) {
			return $this->admin_fallback( $config );
		}

		$this->assets->enqueue_frontend();
		$this->rendered_products[ $product_id ] = true;

		ob_start();
		$template = WCVIR_PATH . 'templates/room-card.php';
		include $template;
		return (string) ob_get_clean();
	}

	public function mark_rendered( int $product_id ): void {
		$this->rendered_products[ $product_id ] = true;
	}

	private function should_render_product( WC_Product $product, bool $automatic ): bool {
		$enabled = (string) $product->get_meta( '_wcvir_enabled', true );

		if ( 'yes' === $enabled ) {
			return true;
		}

		if ( $automatic && 'no' === $enabled ) {
			return false;
		}

		return $this->product_has_preview_image( $product );
	}

	private function product_has_preview_image( WC_Product $product ): bool {
		if ( (int) $product->get_image_id() ) {
			return true;
		}

		$gallery_ids = $product->get_gallery_image_ids();
		if ( ! empty( $gallery_ids ) ) {
			return true;
		}

		if ( $product->is_type( 'variable' ) ) {
			foreach ( $product->get_children() as $variation_id ) {
				$variation = wc_get_product( $variation_id );
				if ( $variation instanceof WC_Product && (int) $variation->get_image_id() ) {
					return true;
				}
			}
		}

		return false;
	}

	private function get_product_config( WC_Product $product ): array {
		$global = $this->settings->get_all();
		$meta = array(
			'background_id'   => (int) $product->get_meta( '_wcvir_background_id', true ),
			'heading'         => (string) $product->get_meta( '_wcvir_heading', true ),
			'description'     => (string) $product->get_meta( '_wcvir_description', true ),
			'button_label'    => (string) $product->get_meta( '_wcvir_button_label', true ),
			'art_x'           => $product->get_meta( '_wcvir_art_x', true ),
			'art_y'           => $product->get_meta( '_wcvir_art_y', true ),
			'art_width'       => $product->get_meta( '_wcvir_art_width', true ),
			'art_height'      => $product->get_meta( '_wcvir_art_height', true ),
			'art_fit'         => (string) $product->get_meta( '_wcvir_art_fit', true ),
			'frame_color'     => (string) $product->get_meta( '_wcvir_frame_color', true ),
			'frame_thickness' => $product->get_meta( '_wcvir_frame_thickness', true ),
		);

		$background_id = $meta['background_id'] ?: (int) $global['background_id'];
		$config = array(
			'product_id'      => $product->get_id(),
			'heading'         => '' !== $meta['heading'] ? $meta['heading'] : $global['heading'],
			'description'     => '' !== $meta['description'] ? $meta['description'] : $global['description'],
			'button_label'    => '' !== $meta['button_label'] ? $meta['button_label'] : $global['button_label'],
			'art_x'           => '' !== (string) $meta['art_x'] ? wcvir_clamp_float( $meta['art_x'], 0, 100 ) : (float) $global['art_x'],
			'art_y'           => '' !== (string) $meta['art_y'] ? wcvir_clamp_float( $meta['art_y'], 0, 100 ) : (float) $global['art_y'],
			'art_width'       => '' !== (string) $meta['art_width'] ? wcvir_clamp_float( $meta['art_width'], 5, 95 ) : (float) $global['art_width'],
			'art_height'      => '' !== (string) $meta['art_height'] ? wcvir_clamp_float( $meta['art_height'], 5, 95 ) : (float) $global['art_height'],
			'art_fit'         => in_array( $meta['art_fit'], array( 'cover', 'contain' ), true ) ? $meta['art_fit'] : $global['art_fit'],
			'frame_color'     => '' !== $meta['frame_color'] ? $meta['frame_color'] : $global['frame_color'],
			'frame_thickness' => '' !== (string) $meta['frame_thickness'] ? wcvir_clamp_float( $meta['frame_thickness'], 0, 20 ) : (float) $global['frame_thickness'],
			'background'      => WCVIR_Gallery_Data::background_image( $background_id ),
			'artwork'         => WCVIR_Gallery_Data::initial_image( $product ),
		);

		return $config;
	}

	private function admin_fallback( array $config ): string {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return '';
		}

		$message = empty( $config['background']['src'] )
			? __( 'View in Room is enabled, but no room-background image is configured.', 'woocommerce-view-in-room' )
			: __( 'View in Room is enabled, but this product does not have a usable product image.', 'woocommerce-view-in-room' );

		return '<div class="wcvir-admin-fallback">' . esc_html( $message ) . '</div>';
	}

	public function maybe_background_admin_notice(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) || (int) $this->settings->get( 'background_id' ) ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'product' !== $screen->id ) {
			return;
		}

		echo '<div class="notice notice-info is-dismissible"><p>' . esc_html__( 'WooCommerce View in Room needs a global or product-specific room-background image before frontend cards can display.', 'woocommerce-view-in-room' ) . '</p></div>';
	}
}
