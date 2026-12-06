<?php
/**
 * Database helpers.
 *
 * @package WPSchoolFees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPSF_Database {

	/**
	 * Get a plugin table name, including the active WordPress prefix.
	 *
	 * @param string $name Table suffix.
	 * @return string
	 */
	public static function table( $name ) {
		global $wpdb;
		return $wpdb->prefix . 'wpsf_' . sanitize_key( $name );
	}

	/**
	 * Record a non-sensitive audit event.
	 *
	 * @param string $action      Event action.
	 * @param string $object_type Object type.
	 * @param int    $object_id   Object ID.
	 * @param array  $details     Safe event metadata.
	 * @return void
	 */
	public static function audit( $action, $object_type, $object_id = 0, $details = array() ) {
		global $wpdb;

		$wpdb->insert(
			self::table( 'audit_logs' ),
			array(
				'actor_user_id' => get_current_user_id(),
				'action'        => sanitize_key( $action ),
				'object_type'   => sanitize_key( $object_type ),
				'object_id'     => absint( $object_id ),
				'details'       => wp_json_encode( $details ),
				'created_at'    => current_time( 'mysql' ),
			),
			array( '%d', '%s', '%s', '%d', '%s', '%s' )
		);
	}
}
