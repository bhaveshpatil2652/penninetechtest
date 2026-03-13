<?php
/**
 * Frontend coupon form template.
 *
 * @package WP_Bhavesh_Patil
 *
 * @var array $categories
 * @var array $availabilities
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wbp-coupon-form-wrap">
	<form id="wbp-coupon-form-frontend" class="wbp-coupon-form" method="post" action="" novalidate>
		<div class="wbp-form-row">
			<label for="wbp-frontend-title"><?php esc_html_e( 'Title', 'wp-bhavesh-patil' ); ?> <span class="wbp-required">*</span></label>
			<input type="text" id="wbp-frontend-title" name="title" class="wbp-input" value="" />
			<span class="wbp-field-error" id="wbp-error-title"></span>
		</div>

		<div class="wbp-form-row">
			<label for="wbp-frontend-description"><?php esc_html_e( 'Description', 'wp-bhavesh-patil' ); ?></label>
			<textarea id="wbp-frontend-description" name="description" class="wbp-textarea" rows="4"></textarea>
		</div>

		<div class="wbp-form-row">
			<label for="wbp-frontend-coupon-amount"><?php esc_html_e( 'Coupon Amount', 'wp-bhavesh-patil' ); ?> <span class="wbp-required">*</span></label>
			<input type="text" id="wbp-frontend-coupon-amount" name="coupon_amount" class="wbp-input" value="" />
			<span class="wbp-field-error" id="wbp-error-amount"></span>
		</div>

		<div class="wbp-form-row">
			<label><?php esc_html_e( 'Image', 'wp-bhavesh-patil' ); ?></label>
			<div class="wbp-image-upload">
				<input type="file" id="wbp-frontend-image-file" name="coupon_image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" class="wbp-file-input" />
				<div id="wbp-frontend-image-preview" class="wbp-image-preview"></div>
				<button type="button" id="wbp-frontend-remove-image" class="wbp-button wbp-button-secondary" style="display:none;"><?php esc_html_e( 'Remove', 'wp-bhavesh-patil' ); ?></button>
			</div>
			<span class="wbp-field-error" id="wbp-error-image"></span>
		</div>

		<div class="wbp-form-row">
			<label for="wbp-frontend-category"><?php esc_html_e( 'Category', 'wp-bhavesh-patil' ); ?> <span class="wbp-required">*</span></label>
			<select id="wbp-frontend-category" name="category" class="wbp-select">
				<option value=""><?php esc_html_e( '— Select —', 'wp-bhavesh-patil' ); ?></option>
				<?php foreach ( $categories as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
			<span class="wbp-field-error" id="wbp-error-category"></span>
		</div>

		<div class="wbp-form-row">
			<label><?php esc_html_e( 'Availability', 'wp-bhavesh-patil' ); ?> <span class="wbp-required">*</span></label>
			<div class="wbp-availability-group">
				<?php foreach ( $availabilities as $key => $label ) : ?>
					<label class="wbp-checkbox-label">
						<input type="checkbox" name="availability[]" value="<?php echo esc_attr( $key ); ?>" class="wbp-availability-checkbox" />
						<?php echo esc_html( $label ); ?>
					</label>
				<?php endforeach; ?>
			</div>
			<span class="wbp-field-error" id="wbp-error-availability"></span>
		</div>

		<div class="wbp-form-row wbp-form-submit">
			<button type="submit" id="wbp-frontend-submit" class="wbp-button wbp-button-primary">
				<span class="wbp-submit-text"><?php echo esc_html( __( 'Submit Coupon', 'wp-bhavesh-patil' ) ); ?></span>
				<span class="wbp-loader" style="display:none;"></span>
			</button>
		</div>

		<div id="wbp-form-notice" class="wbp-notice" style="display:none;"></div>
	</form>
</div>
