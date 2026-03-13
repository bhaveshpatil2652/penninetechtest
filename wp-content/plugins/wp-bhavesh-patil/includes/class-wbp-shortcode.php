<?php
/**
 * Shortcode functionality for WP Bhavesh Patil plugin.
 *
 * @package WP_Bhavesh_Patil
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class WBP_Shortcode
 */
class WBP_Shortcode {

	/**
	 * Initialize shortcode.
	 */
	public static function init() {
		add_shortcode( 'coupon_form', array( __CLASS__, 'render_coupon_form' ) );
		add_action( 'wp_ajax_wbp_save_coupon_frontend', array( __CLASS__, 'ajax_save_coupon' ) );
		add_action( 'wp_ajax_nopriv_wbp_save_coupon_frontend', array( __CLASS__, 'ajax_save_coupon' ) );
	}

	/**
	 * Render coupon form shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public static function render_coupon_form( $atts ) {
		self::enqueue_scripts();

		$categories     = WP_Bhavesh_Patil::get_coupon_categories();
		$availabilities  = WP_Bhavesh_Patil::get_availability_options();

		ob_start();
		include WBP_PLUGIN_DIR . 'templates/coupon-form.php';
		return ob_get_clean();
	}

	/**
	 * Enqueue scripts and styles for frontend form.
	 */
	private static function enqueue_scripts() {
		wp_enqueue_style(
			'wbp-frontend',
			WBP_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			WBP_PLUGIN_VERSION
		);
		wp_enqueue_script(
			'wbp-frontend',
			WBP_PLUGIN_URL . 'assets/js/frontend.js',
			array( 'jquery' ),
			WBP_PLUGIN_VERSION,
			true
		);

		wp_localize_script( 'wbp-frontend', 'wbpFrontend', array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'wbp_coupon_frontend_nonce' ),
			'strings' => array(
				'selectImage'      => __( 'Select Image', 'wp-bhavesh-patil' ),
				'useImage'         => __( 'Use this image', 'wp-bhavesh-patil' ),
				'remove'           => __( 'Remove', 'wp-bhavesh-patil' ),
				'saving'           => __( 'Saving...', 'wp-bhavesh-patil' ),
				'success'          => __( 'Coupon submitted successfully!', 'wp-bhavesh-patil' ),
				'error'            => __( 'An error occurred. Please try again.', 'wp-bhavesh-patil' ),
				'titleRequired'    => __( 'Title is required.', 'wp-bhavesh-patil' ),
				'amountRequired'   => __( 'Coupon amount is required.', 'wp-bhavesh-patil' ),
				'categoryRequired' => __( 'Please select a category.', 'wp-bhavesh-patil' ),
				'availabilityRequired' => __( 'Please select at least one availability option.', 'wp-bhavesh-patil' ),
				'submitButton'    => __( 'Submit Coupon', 'wp-bhavesh-patil' ),
			),
		) );
	}

	/**
	 * Handle coupon save from frontend form via AJAX.
	 */
	public static function ajax_save_coupon() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'wbp_coupon_frontend_nonce' ) ) {
			wp_send_json_error( array(
				'message' => __( 'Security verification failed. Please refresh the page and try again.', 'wp-bhavesh-patil' ),
			) );
		}

		$title        = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		$description  = isset( $_POST['description'] ) ? wp_kses_post( wp_unslash( $_POST['description'] ) ) : '';
		$amount       = isset( $_POST['coupon_amount'] ) ? sanitize_text_field( wp_unslash( $_POST['coupon_amount'] ) ) : '';
		$image_id     = isset( $_POST['image_id'] ) ? absint( $_POST['image_id'] ) : 0;
		$category     = isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : '';
		$availability = array();
		if ( isset( $_POST['availability'] ) ) {
			$availability = is_array( $_POST['availability'] )
				? array_map( 'sanitize_text_field', wp_unslash( $_POST['availability'] ) )
				: array( sanitize_text_field( wp_unslash( $_POST['availability'] ) ) );
			$availability = array_filter( $availability );
		}

		$errors = array();

		if ( '' === trim( $title ) ) {
			$errors['title'] = __( 'Title is required.', 'wp-bhavesh-patil' );
		}

		if ( '' === trim( $amount ) ) {
			$errors['coupon_amount'] = __( 'Coupon amount is required.', 'wp-bhavesh-patil' );
		}

		if ( empty( $category ) ) {
			$errors['category'] = __( 'Please select a category.', 'wp-bhavesh-patil' );
		}

		if ( empty( $availability ) ) {
			$errors['availability'] = __( 'Please select at least one availability option.', 'wp-bhavesh-patil' );
		}

		if ( ! empty( $errors ) ) {
			wp_send_json_error( array(
				'message' => __( 'Please fill required fields.', 'wp-bhavesh-patil' ),
				'errors'  => $errors,
			) );
		}

		// Handle image upload for guests and logged-in users.
		if ( ! empty( $_FILES['coupon_image']['name'] ) && ! empty( $_FILES['coupon_image']['tmp_name'] ) ) {
			$uploaded_id = self::handle_image_upload( $_FILES['coupon_image'] );
			if ( is_wp_error( $uploaded_id ) ) {
				wp_send_json_error( array( 'message' => $uploaded_id->get_error_message() ) );
			}
			if ( $uploaded_id ) {
				$image_id = $uploaded_id;
			}
		}

		$data = array(
			'title'         => $title,
			'description'   => $description,
			'coupon_amount' => $amount,
			'image_id'      => $image_id,
			'category'      => $category,
			'availability'  => $availability,
		);

		$new_id = WBP_Database::insert( $data );

		if ( ! $new_id ) {
			wp_send_json_error( array( 'message' => __( 'Failed to save coupon.', 'wp-bhavesh-patil' ) ) );
		}

		wp_send_json_success( array(
			'message' => __( 'Coupon submitted successfully!', 'wp-bhavesh-patil' ),
		) );
	}

	/**
	 * Handle image file upload for frontend (works for all users including guests).
	 *
	 * @param array $file File array from $_FILES.
	 * @return int|WP_Error|false Attachment ID on success, WP_Error or false on failure.
	 */
	private static function handle_image_upload( $file ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		$allowed_types   = array( 'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp' );
		$allowed_ext     = array( 'jpg', 'jpeg', 'png', 'gif', 'webp' );
		$max_size        = 5 * 1024 * 1024; // 5MB.

		$file_ext = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );
		$is_valid_type = in_array( $file['type'], $allowed_types, true ) || in_array( $file_ext, $allowed_ext, true );

		if ( ! $is_valid_type ) {
			return new WP_Error( 'invalid_type', __( 'Invalid image type. Allowed: JPEG, PNG, GIF, WebP.', 'wp-bhavesh-patil' ) );
		}

		if ( $file['size'] > $max_size ) {
			return new WP_Error( 'file_too_large', __( 'Image must be less than 5MB.', 'wp-bhavesh-patil' ) );
		}

		$override = array(
			'test_form' => false,
		);

		$upload = wp_handle_upload( $file, $override );

		if ( isset( $upload['error'] ) ) {
			return new WP_Error( 'upload_error', $upload['error'] );
		}

		$attachment = array(
			'post_mime_type' => $upload['type'],
			'post_title'     => sanitize_file_name( pathinfo( $file['name'], PATHINFO_FILENAME ) ),
			'post_content'   => '',
			'post_status'    => 'inherit',
			'post_author'    => get_current_user_id() ? get_current_user_id() : 0,
		);

		$attach_id = wp_insert_attachment( $attachment, $upload['file'] );

		if ( is_wp_error( $attach_id ) ) {
			return $attach_id;
		}

		$attach_data = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
		wp_update_attachment_metadata( $attach_id, $attach_data );

		return $attach_id;
	}
}
