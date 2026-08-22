<?php
/**
 * Plugin Name: WooCommerce View in Room
 * Plugin URI: https://example.com/woocommerce-view-in-room
 * Description: Adds a synchronized 2D room preview card and modal for WooCommerce wall-art products.
 * Version: 1.0.5
 * Requires PHP: 8.0
 * Requires Plugins: woocommerce
 * Author: Codex
 * Text Domain: woocommerce-view-in-room
 * Domain Path: /languages
 * WC requires at least: 8.0
 * WC tested up to: 10.0
 *
 * @package WooCommerce_View_In_Room
 */

defined( 'ABSPATH' ) || exit;

define( 'WCVIR_VERSION', '1.0.5' );
define( 'WCVIR_FILE', __FILE__ );
define( 'WCVIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'WCVIR_URL', plugin_dir_url( __FILE__ ) );

require_once WCVIR_PATH . 'includes/class-wcvir-plugin.php';

add_action( 'plugins_loaded', array( 'WCVIR_Plugin', 'instance' ) );
