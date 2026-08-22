<?php
/**
 * Uninstall cleanup.
 *
 * @package WooCommerce_View_In_Room
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$settings = get_option( 'wcvir_settings', array() );
if ( ! is_array( $settings ) || 'yes' !== ( $settings['delete_on_uninstall'] ?? 'no' ) ) {
	return;
}

delete_option( 'wcvir_settings' );

$meta_keys = array(
	'_wcvir_enabled',
	'_wcvir_background_id',
	'_wcvir_art_x',
	'_wcvir_art_y',
	'_wcvir_art_width',
	'_wcvir_frame_color',
	'_wcvir_frame_thickness',
	'_wcvir_heading',
	'_wcvir_description',
	'_wcvir_button_label',
);

foreach ( $meta_keys as $meta_key ) {
	delete_post_meta_by_key( $meta_key );
}
