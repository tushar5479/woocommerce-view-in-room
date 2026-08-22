<?php
/**
 * Product image data helpers.
 *
 * @package WooCommerce_View_In_Room
 */

defined( 'ABSPATH' ) || exit;

class WCVIR_Gallery_Data {
	public static function initial_image( WC_Product $product ): array {
		$attachment_id = (int) $product->get_image_id();
		if ( ! $attachment_id ) {
			$gallery = $product->get_gallery_image_ids();
			$attachment_id = $gallery ? (int) reset( $gallery ) : 0;
		}
		return self::image_from_attachment( $attachment_id, $product->get_name() );
	}

	public static function background_image( int $attachment_id ): array {
		return self::image_from_attachment( $attachment_id, __( 'Room scene background', 'woocommerce-view-in-room' ) );
	}

	public static function image_from_attachment( int $attachment_id, string $fallback_alt ): array {
		if ( ! $attachment_id ) {
			return array();
		}

		$src = wp_get_attachment_image_src( $attachment_id, 'large' );
		if ( ! $src ) {
			$src = wp_get_attachment_image_src( $attachment_id, 'full' );
		}
		if ( ! $src ) {
			return array();
		}

		$full = wp_get_attachment_image_src( $attachment_id, 'full' );
		$alt  = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );

		return array(
			'id'     => $attachment_id,
			'src'    => esc_url_raw( $src[0] ),
			'full'   => esc_url_raw( $full ? $full[0] : $src[0] ),
			'width'  => (int) $src[1],
			'height' => (int) $src[2],
			'alt'    => $alt ? $alt : $fallback_alt,
			'srcset' => wp_get_attachment_image_srcset( $attachment_id, 'large' ),
			'sizes'  => wp_get_attachment_image_sizes( $attachment_id, 'large' ),
		);
	}
}
