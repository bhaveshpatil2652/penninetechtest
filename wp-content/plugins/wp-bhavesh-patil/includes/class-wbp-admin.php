<?php
/**
 * Admin functionality for WP Bhavesh Patil plugin.
 *
 * @package WP_Bhavesh_Patil
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class WBP_Admin
 */
class WBP_Admin {

	/**
	 * Single instance.
	 *
	 * @var WBP_Admin|null
	 */
	private static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return WBP_Admin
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
		add_action( 'admin_menu', array( $this, 'add_admin_menus' ), 10 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'wp_ajax_wbp_save_coupon', array( $this, 'ajax_save_coupon' ) );
		add_action( 'admin_init', array( $this, 'handle_coupon_delete' ) );
	}

	/**
	 * Add admin menus.
	 */
	public function add_admin_menus() {
		$menu_slug = WP_Bhavesh_Patil::PRODUCTS_MENU_SLUG;

		// Main Products menu.
		add_menu_page(
			__( 'Products', 'wp-bhavesh-patil' ),
			__( 'Products', 'wp-bhavesh-patil' ),
			'manage_options',
			$menu_slug,
			array( $this, 'render_coupons_list_page' ),
			'dashicons-cart',
			56
		);

		// Coupons submenu (list).
		add_submenu_page(
			$menu_slug,
			__( 'Coupons', 'wp-bhavesh-patil' ),
			__( 'Coupons', 'wp-bhavesh-patil' ),
			'manage_options',
			$menu_slug,
			array( $this, 'render_coupons_list_page' )
		);

		// Add Coupon submenu.
		add_submenu_page(
			$menu_slug,
			__( 'Add Coupon', 'wp-bhavesh-patil' ),
			__( 'Add Coupon', 'wp-bhavesh-patil' ),
			'manage_options',
			'wp-bhavesh-patil-add-coupon',
			array( $this, 'render_add_coupon_page' )
		);
	}

	/**
	 * Enqueue admin scripts and styles.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_scripts( $hook ) {
		// Load on Products menu pages (list and add coupon).
		if ( strpos( $hook, 'wp-bhavesh-patil' ) === false ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style(
			'wbp-admin',
			WBP_PLUGIN_URL . 'admin/css/admin.css',
			array(),
			WBP_PLUGIN_VERSION
		);
		wp_enqueue_script(
			'wbp-admin',
			WBP_PLUGIN_URL . 'admin/js/admin.js',
			array( 'jquery' ),
			WBP_PLUGIN_VERSION,
			true
		);

		wp_localize_script( 'wbp-admin', 'wbpAdmin', array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'wbp_coupon_nonce' ),
			'strings' => array(
				'selectImage' => __( 'Select Image', 'wp-bhavesh-patil' ),
				'useImage'    => __( 'Use this image', 'wp-bhavesh-patil' ),
				'remove'      => __( 'Remove', 'wp-bhavesh-patil' ),
				'saving'      => __( 'Saving...', 'wp-bhavesh-patil' ),
				'saved'       => __( 'Saved successfully!', 'wp-bhavesh-patil' ),
				'error'       => __( 'An error occurred. Please try again.', 'wp-bhavesh-patil' ),
			),
		) );
	}

	/**
	 * Render coupons list page.
	 */
	public function render_coupons_list_page() {
		$coupons = WBP_Database::get_all();

		include WBP_PLUGIN_DIR . 'admin/views/coupons-list.php';
	}

	/**
	 * Render add coupon page.
	 */
	public function render_add_coupon_page() {
		$coupon_id = isset( $_GET['edit'] ) ? absint( $_GET['edit'] ) : 0;
		$coupon    = null;
		$is_edit   = false;

		if ( $coupon_id ) {
			$coupon  = WBP_Database::get( $coupon_id );
			$is_edit = ! empty( $coupon );
		}

		$categories    = WP_Bhavesh_Patil::get_coupon_categories();
		$availabilities = WP_Bhavesh_Patil::get_availability_options();

		include WBP_PLUGIN_DIR . 'admin/views/add-coupon.php';
	}

	/**
	 * Handle coupon save via AJAX.
	 */
	public function ajax_save_coupon() {
		check_ajax_referer( 'wbp_coupon_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'wp-bhavesh-patil' ) ) );
		}

		$title       = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		$description = isset( $_POST['description'] ) ? wp_kses_post( wp_unslash( $_POST['description'] ) ) : '';
		$amount      = isset( $_POST['coupon_amount'] ) ? sanitize_text_field( wp_unslash( $_POST['coupon_amount'] ) ) : '';
		$image_id    = isset( $_POST['image_id'] ) ? absint( $_POST['image_id'] ) : 0;
		$category    = isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : '';
		$availability = isset( $_POST['availability'] ) && is_array( $_POST['availability'] )
			? array_map( 'sanitize_text_field', wp_unslash( $_POST['availability'] ) )
			: array();

		// Validation.
		if ( empty( $title ) ) {
			wp_send_json_error( array( 'message' => __( 'Title is required.', 'wp-bhavesh-patil' ) ) );
		}

		if ( empty( $amount ) ) {
			wp_send_json_error( array( 'message' => __( 'Coupon amount is required.', 'wp-bhavesh-patil' ) ) );
		}

		$coupon_id = isset( $_POST['coupon_id'] ) ? absint( $_POST['coupon_id'] ) : 0;

		$data = array(
			'title'         => $title,
			'description'   => $description,
			'coupon_amount' => $amount,
			'image_id'      => $image_id,
			'category'      => $category,
			'availability'  => $availability,
		);

		if ( $coupon_id ) {
			$result = WBP_Database::update( $coupon_id, $data );
			$new_id = $result ? $coupon_id : 0;
		} else {
			$new_id = WBP_Database::insert( $data );
		}

		if ( ! $new_id ) {
			wp_send_json_error( array( 'message' => __( 'Failed to save coupon.', 'wp-bhavesh-patil' ) ) );
		}

		wp_send_json_success( array(
			'id'       => $new_id,
			'redirect' => add_query_arg(
				array(
					'page'    => WP_Bhavesh_Patil::PRODUCTS_MENU_SLUG,
					'message' => 'saved',
				),
				admin_url( 'admin.php' )
			),
		) );
	}

	/**
	 * Handle coupon delete via GET (list page).
	 */
	public function handle_coupon_delete() {
		if ( ! isset( $_GET['wbp_delete_coupon'] ) || ! isset( $_GET['_wpnonce'] ) ) {
			return;
		}

		$coupon_id = absint( $_GET['wbp_delete_coupon'] );
		if ( ! $coupon_id || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'wbp_delete_coupon_' . $coupon_id ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$deleted = WBP_Database::delete( $coupon_id );
		if ( $deleted ) {
			wp_safe_redirect( add_query_arg( 'message', 'deleted', admin_url( 'admin.php?page=' . WP_Bhavesh_Patil::PRODUCTS_MENU_SLUG ) ) );
			exit;
		}
	}
}
