<?php
/**
 * Shortcode support.
 *
 * @package WooCommerce_View_In_Room
 */

defined( 'ABSPATH' ) || exit;

class WCVIR_Shortcode {
	private WCVIR_Frontend $frontend;

	public function __construct( WCVIR_Frontend $frontend ) {
		$this->frontend = $frontend;
		add_shortcode( 'woocommerce_view_in_room', array( $this, 'render' ) );
	}

	public function render( array $atts = array() ): string {
		$atts = shortcode_atts(
			array(
				'product_id' => 0,
			),
			$atts,
			'woocommerce_view_in_room'
		);

		$product_id = absint( $atts['product_id'] );
		$product_id = $product_id ?: $this->resolve_current_product_id();

		if ( ! $product_id ) {
			return '';
		}

		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			return '';
		}

		$this->frontend->mark_rendered( $product_id );
		return $this->frontend->render( $product, false );
	}

	private function resolve_current_product_id(): int {
		global $product, $post;

		if ( $product instanceof WC_Product ) {
			return $product->get_id();
		}

		if ( is_product() ) {
			return absint( get_the_ID() );
		}

		$queried_id = function_exists( 'get_queried_object_id' ) ? absint( get_queried_object_id() ) : 0;
		if ( $queried_id && 'product' === get_post_type( $queried_id ) ) {
			return $queried_id;
		}

		if ( $post instanceof WP_Post && 'product' === $post->post_type ) {
			return absint( $post->ID );
		}

		$elementor_post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
		if ( $elementor_post_id && 'product' === get_post_type( $elementor_post_id ) ) {
			return $elementor_post_id;
		}

		return 0;
	}
}
