<?php
/**
 * Plugin Name: WP Bhavesh Patil
 * Plugin URI: https://example.com/wp-bhavesh-patil
 * Description: Products and Coupons management plugin for WordPress.
 * Version: 1.0.0
 * Author: Bhavesh Patil
 * Author URI: https://example.com
 * Text Domain: wp-bhavesh-patil
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package WP_Bhavesh_Patil
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin constants.
 */
define( 'WBP_PLUGIN_VERSION', '1.0.0' );
define( 'WBP_PLUGIN_FILE', __FILE__ );
define( 'WBP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WBP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WBP_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main plugin class.
 */
final class WP_Bhavesh_Patil {

	/**
	 * Single instance of the class.
	 *
	 * @var WP_Bhavesh_Patil|null
	 */
	private static $instance = null;

	/**
	 * Products menu slug.
	 *
	 * @var string
	 */
	const PRODUCTS_MENU_SLUG = 'wp-bhavesh-patil-products';

	/**
	 * Get single instance.
	 *
	 * @return WP_Bhavesh_Patil
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->load_dependencies();
		$this->init_hooks();
	}

	/**
	 * Load required files.
	 */
	private function load_dependencies() {
		require_once WBP_PLUGIN_DIR . 'includes/class-wbp-database.php';
		require_once WBP_PLUGIN_DIR . 'includes/class-wbp-admin.php';
		require_once WBP_PLUGIN_DIR . 'includes/class-wbp-shortcode.php';
	}

	/**
	 * Initialize hooks.
	 */
	private function init_hooks() {
		register_activation_hook( __FILE__, array( $this, 'activate' ) );

		add_action( 'init', array( $this, 'init' ), 0 );
	}

	/**
	 * Plugin activation.
	 */
	public function activate() {
		WBP_Database::create_table();
	}

	/**
	 * Initialize plugin.
	 */
	public function init() {
		// Load plugin text domain for translations.
		load_plugin_textdomain(
			'wp-bhavesh-patil',
			false,
			dirname( WBP_PLUGIN_BASENAME ) . '/languages'
		);

		// Ensure table exists (e.g. after plugin update or manual activation).
		$db_version = get_option( 'wbp_db_version', '' );
		if ( version_compare( $db_version, WBP_PLUGIN_VERSION, '<' ) ) {
			WBP_Database::create_table();
		}

		if ( is_admin() ) {
			WBP_Admin::instance();
		}

		WBP_Shortcode::init();
	}

	/**
	 * Get static category options for coupons.
	 *
	 * @return array
	 */
	public static function get_coupon_categories() {
		return array(
			'electronics' => __( 'Electronics', 'wp-bhavesh-patil' ),
			'clothing'    => __( 'Clothing', 'wp-bhavesh-patil' ),
			'groceries'   => __( 'Groceries', 'wp-bhavesh-patil' ),
		);
	}

	/**
	 * Get availability options for coupons.
	 *
	 * @return array
	 */
	public static function get_availability_options() {
		return array(
			'online'   => __( 'Online', 'wp-bhavesh-patil' ),
			'in_store' => __( 'In Store', 'wp-bhavesh-patil' ),
			'mobile'   => __( 'Mobile App', 'wp-bhavesh-patil' ),
		);
	}
}

/**
 * Initialize the plugin.
 *
 * @return WP_Bhavesh_Patil
 */
function wp_bhavesh_patil() {
	return WP_Bhavesh_Patil::instance();
}

// Start the plugin.
add_action( 'plugins_loaded', 'wp_bhavesh_patil' );
