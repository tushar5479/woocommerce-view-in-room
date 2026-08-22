<?php
/**
 * Conditional asset loading.
 *
 * @package WooCommerce_View_In_Room
 */

defined( 'ABSPATH' ) || exit;

class WCVIR_Assets {
	private WCVIR_Settings $settings;
	private bool $frontend_needed = false;

	public function __construct( WCVIR_Settings $settings ) {
		$this->settings = $settings;
		add_action( 'wp_enqueue_scripts', array( $this, 'register_frontend_assets' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'maybe_enqueue_admin' ) );
	}

	public function need_frontend(): void {
		$this->frontend_needed = true;
	}

	public function register_frontend_assets(): void {
		wp_register_style( 'wcvir-frontend', WCVIR_URL . 'assets/css/frontend.css', array(), WCVIR_VERSION );
		wp_register_script( 'wcvir-frontend', WCVIR_URL . 'assets/js/frontend.js', array(), WCVIR_VERSION, true );
	}

	public function enqueue_frontend(): void {
		$this->need_frontend();
		wp_enqueue_style( 'wcvir-frontend' );
		wp_enqueue_script( 'wcvir-frontend' );
	}

	public function maybe_enqueue_admin( string $hook ): void {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$is_product = $screen && 'product' === $screen->id;
		$is_settings = isset( $_GET['page'], $_GET['tab'], $_GET['section'] )
			&& 'wc-settings' === $_GET['page']
			&& 'products' === $_GET['tab']
			&& 'view_in_room' === $_GET['section'];

		if ( ! $is_product && ! $is_settings ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_script( 'wcvir-admin', WCVIR_URL . 'assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), WCVIR_VERSION, true );
	}
}
