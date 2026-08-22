<?php
/**
 * Room preview card template.
 *
 * @package WooCommerce_View_In_Room
 *
 * @var array $config Render configuration.
 */

defined( 'ABSPATH' ) || exit;

$uid   = 'wcvir-' . (int) $config['product_id'] . '-' . wp_rand( 1000, 9999 );
$style = sprintf(
	'--wcvir-art-x:%s%%;--wcvir-art-y:%s%%;--wcvir-art-width:%s%%;--wcvir-art-height:%s%%;--wcvir-art-fit:%s;--wcvir-frame-color:%s;--wcvir-frame-thickness:%spx;',
	esc_attr( (string) $config['art_x'] ),
	esc_attr( (string) $config['art_y'] ),
	esc_attr( (string) $config['art_width'] ),
	esc_attr( (string) $config['art_height'] ),
	esc_attr( $config['art_fit'] ),
	esc_attr( $config['frame_color'] ),
	esc_attr( (string) $config['frame_thickness'] )
);
?>
<section id="<?php echo esc_attr( $uid ); ?>" class="wcvir-room-card" style="<?php echo esc_attr( $style ); ?>" data-wcvir-root data-product-id="<?php echo esc_attr( (string) $config['product_id'] ); ?>" data-wcvir-current-image-id="<?php echo esc_attr( (string) $config['artwork']['id'] ); ?>" data-wcvir-current-image-url="<?php echo esc_url( $config['artwork']['full'] ); ?>" data-wcvir-current-image-link="<?php echo esc_url( $config['artwork']['full'] ); ?>">
	<h4 class="wcvir-room-card-title"><?php echo esc_html( $config['heading'] ); ?></h4>
	<div class="wcvir-room-scene" aria-label="<?php esc_attr_e( 'Room preview', 'woocommerce-view-in-room' ); ?>">
		<img class="wcvir-room-background" src="<?php echo esc_url( $config['background']['src'] ); ?>" <?php echo $config['background']['srcset'] ? 'srcset="' . esc_attr( $config['background']['srcset'] ) . '"' : ''; ?> <?php echo $config['background']['sizes'] ? 'sizes="' . esc_attr( $config['background']['sizes'] ) . '"' : ''; ?> alt="<?php echo esc_attr( $config['background']['alt'] ); ?>" loading="lazy">
		<img class="wcvir-room-artwork" src="<?php echo esc_url( $config['artwork']['src'] ); ?>" data-wcvir-artwork data-wcvir-image-id="<?php echo esc_attr( (string) $config['artwork']['id'] ); ?>" data-wcvir-full-src="<?php echo esc_url( $config['artwork']['full'] ); ?>" <?php echo $config['artwork']['srcset'] ? 'srcset="' . esc_attr( $config['artwork']['srcset'] ) . '"' : ''; ?> <?php echo $config['artwork']['sizes'] ? 'sizes="' . esc_attr( $config['artwork']['sizes'] ) . '"' : ''; ?> alt="<?php echo esc_attr( $config['artwork']['alt'] ); ?>" loading="eager">
		<a class="wcvir-room-artwork-link" href="<?php echo esc_url( $config['artwork']['full'] ); ?>" data-wcvir-artwork-link tabindex="-1" aria-hidden="true"></a>
	</div>
	<p class="wcvir-card-description"><?php echo esc_html( $config['description'] ); ?></p>
	<button type="button" class="wcvir-button" data-wcvir-open data-image-id="<?php echo esc_attr( (string) $config['artwork']['id'] ); ?>" data-image-url="<?php echo esc_url( $config['artwork']['full'] ); ?>" data-wcvir-current-image-link="<?php echo esc_url( $config['artwork']['full'] ); ?>" aria-haspopup="dialog">
		<span><?php echo esc_html( $config['button_label'] ); ?></span>
		<span class="wcvir-button-icon" aria-hidden="true">&nearr;</span>
	</button>
	<div class="wcvir-modal" data-wcvir-modal hidden>
		<div class="wcvir-modal-overlay" data-wcvir-close></div>
		<div class="wcvir-dialog" role="dialog" aria-modal="true" aria-labelledby="<?php echo esc_attr( $uid ); ?>-title" tabindex="-1">
			<div class="wcvir-dialog-header">
				<h2 id="<?php echo esc_attr( $uid ); ?>-title"><?php echo esc_html( $config['button_label'] ); ?></h2>
				<button type="button" class="wcvir-close" data-wcvir-close aria-label="<?php esc_attr_e( 'Close room preview', 'woocommerce-view-in-room' ); ?>">&times;</button>
			</div>
			<div class="wcvir-room-scene wcvir-room-scene-large">
				<img class="wcvir-room-background" src="<?php echo esc_url( $config['background']['src'] ); ?>" <?php echo $config['background']['srcset'] ? 'srcset="' . esc_attr( $config['background']['srcset'] ) . '"' : ''; ?> <?php echo $config['background']['sizes'] ? 'sizes="' . esc_attr( $config['background']['sizes'] ) . '"' : ''; ?> alt="<?php echo esc_attr( $config['background']['alt'] ); ?>">
				<img class="wcvir-room-artwork" src="<?php echo esc_url( $config['artwork']['src'] ); ?>" data-wcvir-artwork data-wcvir-image-id="<?php echo esc_attr( (string) $config['artwork']['id'] ); ?>" data-wcvir-full-src="<?php echo esc_url( $config['artwork']['full'] ); ?>" <?php echo $config['artwork']['srcset'] ? 'srcset="' . esc_attr( $config['artwork']['srcset'] ) . '"' : ''; ?> <?php echo $config['artwork']['sizes'] ? 'sizes="' . esc_attr( $config['artwork']['sizes'] ) . '"' : ''; ?> alt="<?php echo esc_attr( $config['artwork']['alt'] ); ?>">
				<a class="wcvir-room-artwork-link" href="<?php echo esc_url( $config['artwork']['full'] ); ?>" data-wcvir-artwork-link tabindex="-1" aria-hidden="true"></a>
			</div>
		</div>
	</div>
</section>
