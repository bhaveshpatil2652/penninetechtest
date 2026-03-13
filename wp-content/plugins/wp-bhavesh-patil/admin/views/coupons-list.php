<?php
/**
 * Coupons list page template.
 *
 * Layout matches WordPress posts/pages list table.
 *
 * @package WP_Bhavesh_Patil
 *
 * @var array $coupons Array of coupon objects from database.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$add_url = add_query_arg(
	array(
		'page' => 'wp-bhavesh-patil-add-coupon',
	),
	admin_url( 'admin.php' )
);

$message = isset( $_GET['message'] ) ? sanitize_text_field( wp_unslash( $_GET['message'] ) ) : '';

$categories    = WP_Bhavesh_Patil::get_coupon_categories();
$availabilities = WP_Bhavesh_Patil::get_availability_options();
?>

<div class="wrap wbp-wrap">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Coupons', 'wp-bhavesh-patil' ); ?></h1>
	<a href="<?php echo esc_url( $add_url ); ?>" class="page-title-action"><?php esc_html_e( 'Add New', 'wp-bhavesh-patil' ); ?></a>
	<hr class="wp-header-end">

	<?php if ( $message === 'saved' ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Coupon saved successfully.', 'wp-bhavesh-patil' ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( $message === 'deleted' ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Coupon deleted successfully.', 'wp-bhavesh-patil' ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( empty( $coupons ) ) : ?>
		<p><?php esc_html_e( 'No coupons found. Add your first coupon to get started.', 'wp-bhavesh-patil' ); ?></p>
	<?php else : ?>
		<table class="wp-list-table widefat fixed striped table-view-list">
			<thead>
				<tr>
					<th scope="col" id="wbp_image" class="manage-column column-wbp-image column-primary" style="width:80px"><?php esc_html_e( 'Image', 'wp-bhavesh-patil' ); ?></th>
					<th scope="col" id="wbp_title" class="manage-column column-wbp-title"><?php esc_html_e( 'Title', 'wp-bhavesh-patil' ); ?></th>
					<th scope="col" id="wbp_amount" class="manage-column column-wbp-amount" style="width:120px"><?php esc_html_e( 'Coupon Amount', 'wp-bhavesh-patil' ); ?></th>
					<th scope="col" id="wbp_category" class="manage-column column-wbp-category" style="width:120px"><?php esc_html_e( 'Category', 'wp-bhavesh-patil' ); ?></th>
					<th scope="col" id="wbp_availability" class="manage-column column-wbp-availability"><?php esc_html_e( 'Availability', 'wp-bhavesh-patil' ); ?></th>
					<th scope="col" id="wbp_actions" class="manage-column column-wbp-actions" style="width:150px"><?php esc_html_e( 'Actions', 'wp-bhavesh-patil' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $coupons as $coupon ) : ?>
					<?php
					$image_id    = (int) $coupon->image_id;
					$image_url   = $image_id ? wp_get_attachment_image_url( $image_id, array( 60, 60 ) ) : '';
					$cat_label   = isset( $categories[ $coupon->category ] ) ? $categories[ $coupon->category ] : $coupon->category;
					$avail_array = is_array( $coupon->availability ) ? $coupon->availability : array();
					$avail_labels = array();
					foreach ( $avail_array as $avail_key ) {
						if ( isset( $availabilities[ $avail_key ] ) ) {
							$avail_labels[] = $availabilities[ $avail_key ];
						}
					}
					$avail_text = ! empty( $avail_labels ) ? implode( ', ', $avail_labels ) : '—';

					$edit_url = add_query_arg(
						array(
							'page' => 'wp-bhavesh-patil-add-coupon',
							'edit' => $coupon->id,
						),
						admin_url( 'admin.php' )
					);
					$delete_url = wp_nonce_url(
						add_query_arg(
							array(
								'page'                => WP_Bhavesh_Patil::PRODUCTS_MENU_SLUG,
								'wbp_delete_coupon'   => $coupon->id,
							),
							admin_url( 'admin.php' )
						),
						'wbp_delete_coupon_' . $coupon->id
					);
					?>
					<tr id="coupon-<?php echo esc_attr( $coupon->id ); ?>">
						<td class="column-wbp-image column-primary" data-colname="<?php esc_attr_e( 'Image', 'wp-bhavesh-patil' ); ?>">
							<?php if ( $image_url ) : ?>
								<img src="<?php echo esc_url( $image_url ); ?>" alt="" class="wbp-coupon-thumb" />
							<?php else : ?>
								<span class="wbp-no-image dashicons dashicons-format-image" aria-hidden="true"></span>
							<?php endif; ?>
						</td>
						<td class="column-wbp-title" data-colname="<?php esc_attr_e( 'Title', 'wp-bhavesh-patil' ); ?>">
							<strong>
								<a href="<?php echo esc_url( $edit_url ); ?>" class="row-title"><?php echo esc_html( $coupon->title ); ?></a>
							</strong>
							<div class="row-actions">
								<span class="edit">
									<a href="<?php echo esc_url( $edit_url ); ?>"><?php esc_html_e( 'Edit coupon', 'wp-bhavesh-patil' ); ?></a>
								</span>
								|
								<span class="trash">
									<a href="<?php echo esc_url( $delete_url ); ?>" class="wbp-delete-link submitdelete" onclick="return confirm('<?php echo esc_js( __( 'Are you sure you want to delete this coupon?', 'wp-bhavesh-patil' ) ); ?>');"><?php esc_html_e( 'Delete', 'wp-bhavesh-patil' ); ?></a>
								</span>
							</div>
						</td>
						<td class="column-wbp-amount" data-colname="<?php esc_attr_e( 'Coupon Amount', 'wp-bhavesh-patil' ); ?>">
							<?php echo esc_html( $coupon->coupon_amount ); ?>
						</td>
						<td class="column-wbp-category" data-colname="<?php esc_attr_e( 'Category', 'wp-bhavesh-patil' ); ?>">
							<?php echo esc_html( $cat_label ); ?>
						</td>
						<td class="column-wbp-availability" data-colname="<?php esc_attr_e( 'Availability', 'wp-bhavesh-patil' ); ?>">
							<?php echo esc_html( $avail_text ); ?>
						</td>
						<td class="column-wbp-actions" data-colname="<?php esc_attr_e( 'Actions', 'wp-bhavesh-patil' ); ?>">
							<a href="<?php echo esc_url( $edit_url ); ?>"><?php esc_html_e( 'Edit', 'wp-bhavesh-patil' ); ?></a>
							|
							<a href="<?php echo esc_url( $delete_url ); ?>" class="wbp-delete-link submitdelete" onclick="return confirm('<?php echo esc_js( __( 'Are you sure you want to delete this coupon?', 'wp-bhavesh-patil' ) ); ?>');"><?php esc_html_e( 'Delete', 'wp-bhavesh-patil' ); ?></a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>
