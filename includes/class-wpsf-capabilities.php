<?php
/**
 * Roles and capabilities.
 *
 * @package WPSchoolFees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPSF_Capabilities {

	/**
	 * Capabilities used by the plugin.
	 *
	 * @return array
	 */
	public static function all() {
		return array(
			'wpsf_access_dashboard',
			'wpsf_view_academics',
			'wpsf_manage_academics',
			'wpsf_view_students',
			'wpsf_manage_students',
			'wpsf_view_fees',
			'wpsf_manage_fees',
			'wpsf_view_invoices',
			'wpsf_manage_invoices',
			'wpsf_view_payments',
			'wpsf_manage_payments',
			'wpsf_view_reports',
		);
	}

	/**
	 * Add the school manager role and ensure administrator capabilities exist.
	 *
	 * @return void
	 */
	public static function add_roles() {
		$caps = array_fill_keys( self::all(), true );
		$caps['read'] = true;

		$role = get_role( 'wpsf_school_manager' );
		if ( ! $role ) {
			add_role( 'wpsf_school_manager', __( 'School Fees Manager', 'wp-school-fees' ), $caps );
			$role = get_role( 'wpsf_school_manager' );
		}

		if ( $role ) {
			foreach ( self::all() as $capability ) {
				$role->add_cap( $capability );
			}
		}

		$administrator = get_role( 'administrator' );
		if ( $administrator ) {
			foreach ( self::all() as $capability ) {
				$administrator->add_cap( $capability );
			}
		}
	}
}
