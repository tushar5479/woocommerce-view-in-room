<?php
/**
 * Main plugin coordinator.
 *
 * @package WooCommerce_View_In_Room
 */

defined( 'ABSPATH' ) || exit;

final class WCVIR_Plugin {
	private static ?WCVIR_Plugin $instance = null;
	private bool $woocommerce_active = false;

	public WCVIR_Settings $settings;
	public WCVIR_Product_Settings $product_settings;
	public WCVIR_Frontend $frontend;
	public WCVIR_Shortcode $shortcode;
	public WCVIR_Assets $assets;

	public static function instance(): WCVIR_Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->woocommerce_active = class_exists( 'WooCommerce' );
		$this->includes();

		add_action( 'before_woocommerce_init', array( $this, 'declare_woocommerce_features' ) );
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'admin_notices', array( $this, 'maybe_show_woocommerce_notice' ) );

		$this->settings = new WCVIR_Settings();
		$this->assets   = new WCVIR_Assets( $this->settings );

		if ( $this->woocommerce_active ) {
			$this->product_settings = new WCVIR_Product_Settings( $this->settings );
			$this->frontend         = new WCVIR_Frontend( $this->settings, $this->assets );
			$this->shortcode        = new WCVIR_Shortcode( $this->frontend );
		}
	}

	private function includes(): void {
		require_once WCVIR_PATH . 'includes/class-wcvir-settings.php';
		require_once WCVIR_PATH . 'includes/class-wcvir-assets.php';
		require_once WCVIR_PATH . 'includes/class-wcvir-product-settings.php';
		require_once WCVIR_PATH . 'includes/class-wcvir-gallery-data.php';
		require_once WCVIR_PATH . 'includes/class-wcvir-frontend.php';
		require_once WCVIR_PATH . 'includes/class-wcvir-shortcode.php';
	}

	public function declare_woocommerce_features(): void {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', WCVIR_FILE, true );
		}
	}

	public function load_textdomain(): void {
		load_plugin_textdomain( 'woocommerce-view-in-room', false, dirname( plugin_basename( WCVIR_FILE ) ) . '/languages' );
	}

	public function maybe_show_woocommerce_notice(): void {
		if ( $this->woocommerce_active || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			esc_html__( 'WooCommerce View in Room is installed, but WooCommerce is not active. Activate WooCommerce to use product previews.', 'woocommerce-view-in-room' )
		);
	}
}
