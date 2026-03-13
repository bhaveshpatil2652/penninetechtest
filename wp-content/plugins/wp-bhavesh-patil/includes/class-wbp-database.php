<?php
/**
 * Database operations for WP Bhavesh Patil plugin.
 *
 * @package WP_Bhavesh_Patil
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class WBP_Database
 */
class WBP_Database {

	/**
	 * Get the coupons table name.
	 *
	 * Table name format: {prefix}_coupons_bhavesh_patil
	 *
	 * @return string
	 */
	public static function get_table_name() {
		global $wpdb;
		return $wpdb->prefix . 'coupons_bhavesh_patil';
	}

	/**
	 * Create the coupons table on plugin activation.
	 */
	public static function create_table() {
		global $wpdb;

		$table_name      = self::get_table_name();
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE $table_name (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			title varchar(255) NOT NULL DEFAULT '',
			description longtext NOT NULL,
			coupon_amount varchar(100) NOT NULL DEFAULT '',
			image_id bigint(20) unsigned NOT NULL DEFAULT 0,
			category varchar(100) NOT NULL DEFAULT '',
			availability longtext NOT NULL,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY title (title(191)),
			KEY category (category(100))
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );

		update_option( 'wbp_db_version', WBP_PLUGIN_VERSION );
	}

	/**
	 * Insert a new coupon.
	 *
	 * @param array $data Coupon data.
	 * @return int|false Insert ID on success, false on failure.
	 */
	public static function insert( $data ) {
		global $wpdb;

		$table_name = self::get_table_name();

		$defaults = array(
			'title'         => '',
			'description'   => '',
			'coupon_amount' => '',
			'image_id'      => 0,
			'category'      => '',
			'availability'  => '',
		);

		$data = wp_parse_args( $data, $defaults );

		// Serialize availability array.
		if ( is_array( $data['availability'] ) ) {
			$data['availability'] = maybe_serialize( $data['availability'] );
		}

		$result = $wpdb->insert(
			$table_name,
			array(
				'title'         => $data['title'],
				'description'   => $data['description'],
				'coupon_amount' => $data['coupon_amount'],
				'image_id'      => absint( $data['image_id'] ),
				'category'      => $data['category'],
				'availability'  => $data['availability'],
			),
			array( '%s', '%s', '%s', '%d', '%s', '%s' )
		);

		return $result ? $wpdb->insert_id : false;
	}

	/**
	 * Update an existing coupon.
	 *
	 * @param int   $id   Coupon ID.
	 * @param array $data Coupon data.
	 * @return bool
	 */
	public static function update( $id, $data ) {
		global $wpdb;

		$table_name = self::get_table_name();
		$id         = absint( $id );

		if ( ! $id ) {
			return false;
		}

		// Serialize availability array.
		if ( isset( $data['availability'] ) && is_array( $data['availability'] ) ) {
			$data['availability'] = maybe_serialize( $data['availability'] );
		}

		$update_data = array();
		$format      = array();

		$allowed = array( 'title', 'description', 'coupon_amount', 'image_id', 'category', 'availability' );
		foreach ( $allowed as $key ) {
			if ( isset( $data[ $key ] ) ) {
				$update_data[ $key ] = $data[ $key ];
				$format[]            = ( 'image_id' === $key ) ? '%d' : '%s';
			}
		}

		if ( empty( $update_data ) ) {
			return false;
		}

		return false !== $wpdb->update(
			$table_name,
			$update_data,
			array( 'id' => $id ),
			$format,
			array( '%d' )
		);
	}

	/**
	 * Get a single coupon by ID.
	 *
	 * @param int $id Coupon ID.
	 * @return object|null
	 */
	public static function get( $id ) {
		global $wpdb;

		$table_name = self::get_table_name();
		$id         = absint( $id );

		if ( ! $id ) {
			return null;
		}

		$coupon = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM $table_name WHERE id = %d",
				$id
			)
		);

		if ( $coupon && ! empty( $coupon->availability ) ) {
			$coupon->availability = maybe_unserialize( $coupon->availability );
			if ( ! is_array( $coupon->availability ) ) {
				$coupon->availability = array();
			}
		}

		return $coupon;
	}

	/**
	 * Get all coupons.
	 *
	 * @param array $args Optional. Query args (orderby, order, limit, offset).
	 * @return array
	 */
	public static function get_all( $args = array() ) {
		global $wpdb;

		$table_name = self::get_table_name();

		$defaults = array(
			'orderby' => 'id',
			'order'   => 'DESC',
			'limit'   => 0,
			'offset'  => 0,
		);

		$args = wp_parse_args( $args, $defaults );

		$allowed_orderby = array( 'id', 'title', 'coupon_amount', 'category', 'created_at', 'updated_at' );
		$orderby         = in_array( $args['orderby'], $allowed_orderby, true ) ? $args['orderby'] : 'id';
		$order           = 'ASC' === strtoupper( $args['order'] ) ? 'ASC' : 'DESC';
		$limit           = absint( $args['limit'] );
		$offset          = absint( $args['offset'] );

		$sql = "SELECT * FROM $table_name ORDER BY $orderby $order";

		if ( $limit > 0 ) {
			$sql .= $wpdb->prepare( ' LIMIT %d OFFSET %d', $limit, $offset );
		}

		$results = $wpdb->get_results( $sql );

		// Unserialize availability for each coupon.
		if ( $results ) {
			foreach ( $results as $coupon ) {
				if ( ! empty( $coupon->availability ) ) {
					$coupon->availability = maybe_unserialize( $coupon->availability );
					if ( ! is_array( $coupon->availability ) ) {
						$coupon->availability = array();
					}
				}
			}
		}

		return $results;
	}

	/**
	 * Delete a coupon.
	 *
	 * @param int $id Coupon ID.
	 * @return bool
	 */
	public static function delete( $id ) {
		global $wpdb;

		$table_name = self::get_table_name();
		$id         = absint( $id );

		if ( ! $id ) {
			return false;
		}

		return false !== $wpdb->delete(
			$table_name,
			array( 'id' => $id ),
			array( '%d' )
		);
	}
}
