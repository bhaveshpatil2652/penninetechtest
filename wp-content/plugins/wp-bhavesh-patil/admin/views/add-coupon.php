<?php
/**
 * Add/Edit Coupon page template.
 *
 * @package WP_Bhavesh_Patil
 *
 * @var object|null $coupon Coupon row from database.
 * @var bool        $is_edit
 * @var array      $categories
 * @var array      $availabilities
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title        = $is_edit ? $coupon->title : '';
$description  = $is_edit ? $coupon->description : '';
$amount       = $is_edit ? $coupon->coupon_amount : '';
$image_id     = $is_edit ? (int) $coupon->image_id : 0;
$category     = $is_edit ? $coupon->category : '';
$availability = $is_edit ? (array) $coupon->availability : array();

$image_url   = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
$page_title  = $is_edit ? __( 'Edit Coupon', 'wp-bhavesh-patil' ) : __( 'Add Coupon', 'wp-bhavesh-patil' );

$list_url = add_query_arg(
	array( 'page' => WP_Bhavesh_Patil::PRODUCTS_MENU_SLUG ),
	admin_url( 'admin.php' )
);
?>

<div class="wrap wbp-wrap wbp-add-coupon">
	<h1><?php echo esc_html( $page_title ); ?></h1>

	<form id="wbp-coupon-form" class="wbp-form" novalidate>
		<?php wp_nonce_field( 'wbp_coupon_nonce', 'wbp_coupon_nonce' ); ?>
		<?php if ( $is_edit ) : ?>
			<input type="hidden" name="coupon_id" value="<?php echo esc_attr( $coupon->id ); ?>" />
		<?php endif; ?>

		<table class="form-table" role="presentation">
			<tr>
				<th scope="row">
					<label for="wbp-title"><?php esc_html_e( 'Title', 'wp-bhavesh-patil' ); ?> <span class="required">*</span></label>
				</th>
				<td>
					<input type="text" id="wbp-title" name="title" class="regular-text" value="<?php echo esc_attr( $title ); ?>" />
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="wbp-description"><?php esc_html_e( 'Description', 'wp-bhavesh-patil' ); ?></label>
				</th>
				<td>
					<textarea id="wbp-description" name="description" rows="5" class="large-text"><?php echo esc_textarea( $description ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="wbp-coupon-amount"><?php esc_html_e( 'Coupon amount', 'wp-bhavesh-patil' ); ?> <span class="required">*</span></label>
				</th>
				<td>
					<input type="text" id="wbp-coupon-amount" name="coupon_amount" class="regular-text" value="<?php echo esc_attr( $amount ); ?>" />
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label><?php esc_html_e( 'Image', 'wp-bhavesh-patil' ); ?></label>
				</th>
				<td>
					<div class="wbp-image-upload">
						<input type="hidden" id="wbp-image-id" name="image_id" value="<?php echo esc_attr( $image_id ); ?>" />
						<div id="wbp-image-preview" class="wbp-image-preview">
							<?php if ( $image_url ) : ?>
								<img src="<?php echo esc_url( $image_url ); ?>" alt="" />
							<?php endif; ?>
						</div>
						<p class="wbp-image-actions">
							<button type="button" id="wbp-upload-image" class="button"><?php esc_html_e( 'Select Image', 'wp-bhavesh-patil' ); ?></button>
							<button type="button" id="wbp-remove-image" class="button" <?php echo $image_id ? '' : 'style="display:none;"'; ?>><?php esc_html_e( 'Remove', 'wp-bhavesh-patil' ); ?></button>
						</p>
					</div>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="wbp-category"><?php esc_html_e( 'Category', 'wp-bhavesh-patil' ); ?></label>
				</th>
				<td>
					<select id="wbp-category" name="category">
						<option value=""><?php esc_html_e( '— Select —', 'wp-bhavesh-patil' ); ?></option>
						<?php foreach ( $categories as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $category, $key ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label><?php esc_html_e( 'Availability', 'wp-bhavesh-patil' ); ?></label>
				</th>
				<td>
					<fieldset class="wbp-availability-group">
						<?php foreach ( $availabilities as $key => $label ) : ?>
							<label class="wbp-checkbox-label">
								<input type="checkbox" name="availability[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $availability, true ) ); ?> />
								<?php echo esc_html( $label ); ?>
							</label>
						<?php endforeach; ?>
					</fieldset>
				</td>
			</tr>
		</table>

		<p class="submit">
			<button type="submit" class="button button-primary" id="wbp-save-coupon">
				<?php echo $is_edit ? esc_html__( 'Update Coupon', 'wp-bhavesh-patil' ) : esc_html__( 'Add Coupon', 'wp-bhavesh-patil' ); ?>
			</button>
			<a href="<?php echo esc_url( $list_url ); ?>" class="button"><?php esc_html_e( 'Cancel', 'wp-bhavesh-patil' ); ?></a>
		</p>
	</form>
</div>
