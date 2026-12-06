<?php
/**
 * Authenticated REST API for student and fee operations.
 *
 * @package WPSchoolFees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPSF_REST_API {

	/**
	 * Register REST API hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register plugin endpoints.
	 *
	 * @return void
	 */
	public function register_routes() {
		register_rest_route(
			'wpsf/v1',
			'/students',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'list_students' ),
					'permission_callback' => array( $this, 'can_view_students' ),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'create_student' ),
					'permission_callback' => array( $this, 'can_manage_students' ),
				),
			)
		);

		register_rest_route(
			'wpsf/v1',
			'/students/(?P<id>\d+)',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_student' ),
					'permission_callback' => array( $this, 'can_view_students' ),
				),
				array(
					'methods'             => WP_REST_Server::EDITABLE,
					'callback'            => array( $this, 'update_student' ),
					'permission_callback' => array( $this, 'can_manage_students' ),
				),
				array(
					'methods'             => WP_REST_Server::DELETABLE,
					'callback'            => array( $this, 'archive_student' ),
					'permission_callback' => array( $this, 'can_manage_students' ),
				),
			)
		);

		register_rest_route(
			'wpsf/v1',
			'/academic-sessions',
			array(
				array( 'methods' => WP_REST_Server::READABLE, 'callback' => array( $this, 'list_academic_sessions' ), 'permission_callback' => array( $this, 'can_view_academics' ) ),
				array( 'methods' => WP_REST_Server::CREATABLE, 'callback' => array( $this, 'create_academic_session' ), 'permission_callback' => array( $this, 'can_manage_academics' ) ),
			)
		);
		register_rest_route(
			'wpsf/v1',
			'/academic-sessions/(?P<id>\d+)',
			array(
				array( 'methods' => WP_REST_Server::READABLE, 'callback' => array( $this, 'get_academic_session' ), 'permission_callback' => array( $this, 'can_view_academics' ) ),
				array( 'methods' => WP_REST_Server::EDITABLE, 'callback' => array( $this, 'update_academic_session' ), 'permission_callback' => array( $this, 'can_manage_academics' ) ),
				array( 'methods' => WP_REST_Server::DELETABLE, 'callback' => array( $this, 'archive_academic_session' ), 'permission_callback' => array( $this, 'can_manage_academics' ) ),
			)
		);
		register_rest_route(
			'wpsf/v1',
			'/classes',
			array(
				array( 'methods' => WP_REST_Server::READABLE, 'callback' => array( $this, 'list_classes' ), 'permission_callback' => array( $this, 'can_view_academics' ) ),
				array( 'methods' => WP_REST_Server::CREATABLE, 'callback' => array( $this, 'create_class' ), 'permission_callback' => array( $this, 'can_manage_academics' ) ),
			)
		);
		register_rest_route(
			'wpsf/v1',
			'/classes/(?P<id>\d+)',
			array(
				array( 'methods' => WP_REST_Server::READABLE, 'callback' => array( $this, 'get_class' ), 'permission_callback' => array( $this, 'can_view_academics' ) ),
				array( 'methods' => WP_REST_Server::EDITABLE, 'callback' => array( $this, 'update_class' ), 'permission_callback' => array( $this, 'can_manage_academics' ) ),
				array( 'methods' => WP_REST_Server::DELETABLE, 'callback' => array( $this, 'archive_class' ), 'permission_callback' => array( $this, 'can_manage_academics' ) ),
			)
		);

		register_rest_route(
			'wpsf/v1',
			'/fee-heads',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'list_fee_heads' ),
					'permission_callback' => array( $this, 'can_view_fees' ),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'create_fee_head' ),
					'permission_callback' => array( $this, 'can_manage_fees' ),
				),
			)
		);

		register_rest_route(
			'wpsf/v1',
			'/fee-structures',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'list_fee_structures' ),
					'permission_callback' => array( $this, 'can_view_fees' ),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'create_fee_structure' ),
					'permission_callback' => array( $this, 'can_manage_fees' ),
				),
			)
		);

		register_rest_route(
			'wpsf/v1',
			'/invoices',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'list_invoices' ),
					'permission_callback' => array( $this, 'can_view_invoices' ),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'create_invoice' ),
					'permission_callback' => array( $this, 'can_manage_invoices' ),
				),
			)
		);

		register_rest_route(
			'wpsf/v1',
			'/invoices/(?P<id>\d+)',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'get_invoice_endpoint' ),
				'permission_callback' => array( $this, 'can_view_invoices' ),
			)
		);

		register_rest_route(
			'wpsf/v1',
			'/payments',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'list_payments' ),
					'permission_callback' => array( $this, 'can_view_payments' ),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'create_payment' ),
					'permission_callback' => array( $this, 'can_manage_payments' ),
				),
			)
		);

		register_rest_route(
			'wpsf/v1',
			'/reports/summary',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'summary_report' ),
				'permission_callback' => array( $this, 'can_view_reports' ),
			)
		);
	}

	public function can_view_academics() {
		return current_user_can( 'wpsf_view_academics' );
	}

	public function can_manage_academics() {
		return current_user_can( 'wpsf_manage_academics' );
	}

	private function academic_year_valid( $year ) {
		if ( ! is_string( $year ) || ! preg_match( '/^(\d{4})-(\d{2})$/D', $year, $matches ) ) {
			return false;
		}
		return ( ( (int) $matches[1] + 1 ) % 100 ) === (int) $matches[2];
	}

	private function capacity_value( $value ) {
		if ( null === $value || '' === $value ) {
			return 0;
		}
		if ( is_int( $value ) && $value >= 0 && $value <= 100000 ) {
			return $value;
		}
		if ( is_string( $value ) && preg_match( '/^\d{1,6}$/D', $value ) ) {
			$capacity = (int) $value;
			return $capacity <= 100000 ? $capacity : null;
		}
		return null;
	}

	private function academic_session_by_id( $id ) {
		global $wpdb;
		$table = WPSF_Database::table( 'academic_sessions' );
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ), ARRAY_A );
	}

	private function class_by_id( $id ) {
		global $wpdb;
		$table = WPSF_Database::table( 'classes' );
		$sessions = WPSF_Database::table( 'academic_sessions' );
		return $wpdb->get_row( $wpdb->prepare( "SELECT c.*, s.status AS session_status FROM {$table} c LEFT JOIN {$sessions} s ON s.academic_year = c.academic_year WHERE c.id = %d", $id ), ARRAY_A );
	}

	public function list_academic_sessions( $request ) {
		global $wpdb;
		$table = WPSF_Database::table( 'academic_sessions' );
		list( $page, $per_page, $offset ) = $this->pagination( $request );
		$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} ORDER BY start_date DESC, id DESC LIMIT %d OFFSET %d", $per_page, $offset ), ARRAY_A );
		return $this->paginated_response( $rows, $total, $page, $per_page );
	}

	public function create_academic_session( $request ) {
		global $wpdb;
		$year = sanitize_text_field( (string) $request->get_param( 'academic_year' ) );
		$start = sanitize_text_field( (string) $request->get_param( 'start_date' ) );
		$end = sanitize_text_field( (string) $request->get_param( 'end_date' ) );
		if ( ! $this->academic_year_valid( $year ) || ! $this->valid_date_or_empty( $start ) || ! $this->valid_date_or_empty( $end ) || '' === $start || '' === $end || $start >= $end ) {
			return new WP_Error( 'wpsf_invalid_academic_session', __( 'Provide a valid academic year (for example 2026-27) and a valid start and end date.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$table = WPSF_Database::table( 'academic_sessions' );
		$overlap = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE status = 'active' AND start_date <= %s AND end_date >= %s LIMIT 1", $end, $start ) );
		if ( $overlap ) {
			return new WP_Error( 'wpsf_session_date_overlap', __( 'Academic session dates overlap another active session.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		if ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE academic_year = %s LIMIT 1", $year ) ) ) {
			return new WP_Error( 'wpsf_duplicate_academic_session', __( 'That academic session already exists.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		$is_current = rest_sanitize_boolean( $request->get_param( 'is_current' ) );
		if ( ! $wpdb->get_var( "SELECT id FROM {$table} WHERE is_current = 1 LIMIT 1" ) ) {
			$is_current = true;
		}
		if ( false === $wpdb->query( 'START TRANSACTION' ) ) {
			return new WP_Error( 'wpsf_transaction_failed', __( 'Unable to start database transaction.', 'wp-school-fees' ), array( 'status' => 500 ) );
		}
		if ( $is_current ) {
			$wpdb->query( "UPDATE {$table} SET is_current = 0" );
		}
		$now = current_time( 'mysql' );
		$inserted = $wpdb->insert( $table, array(
			'academic_year' => $year, 'start_date' => $start, 'end_date' => $end,
			'status' => 'active', 'is_current' => $is_current ? 1 : 0, 'created_at' => $now, 'updated_at' => $now,
		) );
		if ( false === $inserted ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_session_create_failed', __( 'Academic session could not be created.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		$id = (int) $wpdb->insert_id;
		if ( false === $wpdb->query( 'COMMIT' ) ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_commit_failed', __( 'Academic session save could not be confirmed.', 'wp-school-fees' ), array( 'status' => 500 ) );
		}
		WPSF_Database::audit( 'academic_session_created', 'academic_session', $id, array( 'academic_year' => $year, 'is_current' => $is_current ) );
		return new WP_REST_Response( array( 'data' => $this->academic_session_by_id( $id ) ), 201 );
	}

	public function get_academic_session( $request ) {
		$row = $this->academic_session_by_id( absint( $request['id'] ) );
		return $row ? rest_ensure_response( array( 'data' => $row ) ) : new WP_Error( 'wpsf_session_not_found', __( 'Academic session not found.', 'wp-school-fees' ), array( 'status' => 404 ) );
	}

	public function update_academic_session( $request ) {
		global $wpdb;
		$id = absint( $request['id'] );
		$current = $this->academic_session_by_id( $id );
		if ( ! $current ) {
			return new WP_Error( 'wpsf_session_not_found', __( 'Academic session not found.', 'wp-school-fees' ), array( 'status' => 404 ) );
		}
		$year = $request->has_param( 'academic_year' ) ? sanitize_text_field( (string) $request->get_param( 'academic_year' ) ) : $current['academic_year'];
		$start = $request->has_param( 'start_date' ) ? sanitize_text_field( (string) $request->get_param( 'start_date' ) ) : $current['start_date'];
		$end = $request->has_param( 'end_date' ) ? sanitize_text_field( (string) $request->get_param( 'end_date' ) ) : $current['end_date'];
		$status = $request->has_param( 'status' ) ? sanitize_key( (string) $request->get_param( 'status' ) ) : $current['status'];
		$is_current = $request->has_param( 'is_current' ) ? rest_sanitize_boolean( $request->get_param( 'is_current' ) ) : (bool) $current['is_current'];
		if ( ! $this->academic_year_valid( $year ) || ! $this->valid_date_or_empty( $start ) || ! $this->valid_date_or_empty( $end ) || $start >= $end || ! in_array( $status, array( 'active', 'closed' ), true ) ) {
			return new WP_Error( 'wpsf_invalid_academic_session', __( 'Academic session details are invalid.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( 'closed' === $status ) {
			$is_current = false;
		}
		$table = WPSF_Database::table( 'academic_sessions' );
		if ( $year !== $current['academic_year'] ) {
			foreach ( array( 'classes', 'students', 'fee_structures', 'invoices' ) as $related_name ) {
				$related_table = WPSF_Database::table( $related_name );
				if ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$related_table} WHERE academic_year = %s LIMIT 1", $current['academic_year'] ) ) ) {
					return new WP_Error( 'wpsf_session_in_use', __( 'Academic year cannot be renamed after classes, students or fee records have been linked to it.', 'wp-school-fees' ), array( 'status' => 409 ) );
				}
			}
		}
		$overlap = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE status = 'active' AND id <> %d AND start_date <= %s AND end_date >= %s LIMIT 1", $id, $end, $start ) );
		if ( $overlap ) {
			return new WP_Error( 'wpsf_session_date_overlap', __( 'Academic session dates overlap another active session.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		if ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE academic_year = %s AND id <> %d LIMIT 1", $year, $id ) ) ) {
			return new WP_Error( 'wpsf_duplicate_academic_session', __( 'That academic year is already in use.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		if ( $is_current ) {
			$wpdb->query( 'START TRANSACTION' );
			$wpdb->query( $wpdb->prepare( "UPDATE {$table} SET is_current = 0 WHERE id <> %d", $id ) );
		}
		$updated = $wpdb->update( $table, array(
			'academic_year' => $year, 'start_date' => $start, 'end_date' => $end, 'status' => $status,
			'is_current' => $is_current ? 1 : 0, 'updated_at' => current_time( 'mysql' ),
		), array( 'id' => $id ) );
		if ( false === $updated ) {
			if ( $is_current ) { $wpdb->query( 'ROLLBACK' ); }
			return new WP_Error( 'wpsf_session_update_failed', __( 'Academic session could not be updated.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( $is_current && false === $wpdb->query( 'COMMIT' ) ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_commit_failed', __( 'Academic session update could not be confirmed.', 'wp-school-fees' ), array( 'status' => 500 ) );
		}
		WPSF_Database::audit( 'academic_session_updated', 'academic_session', $id );
		return rest_ensure_response( array( 'data' => $this->academic_session_by_id( $id ) ) );
	}

	public function archive_academic_session( $request ) {
		global $wpdb;
		$id = absint( $request['id'] );
		if ( ! $this->academic_session_by_id( $id ) ) {
			return new WP_Error( 'wpsf_session_not_found', __( 'Academic session not found.', 'wp-school-fees' ), array( 'status' => 404 ) );
		}
		$updated = $wpdb->update( WPSF_Database::table( 'academic_sessions' ), array( 'status' => 'closed', 'is_current' => 0, 'updated_at' => current_time( 'mysql' ) ), array( 'id' => $id ) );
		if ( false === $updated ) {
			return new WP_Error( 'wpsf_session_archive_failed', __( 'Academic session could not be closed.', 'wp-school-fees' ), array( 'status' => 500 ) );
		}
		WPSF_Database::audit( 'academic_session_closed', 'academic_session', $id );
		return rest_ensure_response( array( 'success' => true, 'message' => __( 'Academic session closed. Existing records are retained.', 'wp-school-fees' ) ) );
	}

	public function list_classes( $request ) {
		global $wpdb;
		$table = WPSF_Database::table( 'classes' );
		$where = array( '1=1' );
		$params = array();
		foreach ( array( 'academic_year', 'class_name', 'status' ) as $field ) {
			$value = $request->get_param( $field );
			if ( null !== $value && '' !== $value ) {
				$where[] = 'c.' . $field . ' = %s';
				$params[] = sanitize_text_field( $value );
			}
		}
		list( $page, $per_page, $offset ) = $this->pagination( $request );
		$where_sql = implode( ' AND ', $where );
		$total = (int) $wpdb->get_var( $this->prepare_query( "SELECT COUNT(*) FROM {$table} c WHERE {$where_sql}", $params ) );
		$sql = "SELECT c.* FROM {$table} c WHERE {$where_sql} ORDER BY c.academic_year DESC, c.class_name ASC, c.section ASC LIMIT %d OFFSET %d";
		$rows = $wpdb->get_results( $wpdb->prepare( $sql, array_merge( $params, array( $per_page, $offset ) ) ), ARRAY_A );
		return $this->paginated_response( $rows, $total, $page, $per_page );
	}

	public function create_class( $request ) {
		global $wpdb;
		$name = sanitize_text_field( (string) $request->get_param( 'class_name' ) );
		$section = sanitize_text_field( (string) $request->get_param( 'section' ) );
		$year = sanitize_text_field( (string) $request->get_param( 'academic_year' ) );
		$capacity = $this->capacity_value( $request->get_param( 'capacity' ) );
		if ( '' === $name || strlen( $name ) > 100 || strlen( $section ) > 50 || ! $this->academic_year_valid( $year ) || null === $capacity ) {
			return new WP_Error( 'wpsf_invalid_class', __( 'Provide a valid class name, academic session and capacity.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$sessions = WPSF_Database::table( 'academic_sessions' );
		if ( ! $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$sessions} WHERE academic_year = %s AND status = 'active'", $year ) ) ) {
			return new WP_Error( 'wpsf_session_not_active', __( 'Select an active academic session before adding a class.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$class_table = WPSF_Database::table( 'classes' );
		if ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$class_table} WHERE class_name = %s AND section = %s AND academic_year = %s LIMIT 1", $name, $section, $year ) ) ) {
			return new WP_Error( 'wpsf_duplicate_class', __( 'Class and section already exist for this academic session.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		$now = current_time( 'mysql' );
		$inserted = $wpdb->insert( $class_table, array(
			'class_name' => $name, 'section' => $section, 'academic_year' => $year, 'capacity' => $capacity,
			'status' => 'active', 'created_at' => $now, 'updated_at' => $now,
		) );
		if ( false === $inserted ) {
			return new WP_Error( 'wpsf_duplicate_class', __( 'Class and section already exist for this academic session.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		$id = (int) $wpdb->insert_id;
		WPSF_Database::audit( 'class_created', 'class', $id, array( 'class_name' => $name, 'section' => $section, 'academic_year' => $year ) );
		return new WP_REST_Response( array( 'data' => $this->class_by_id( $id ) ), 201 );
	}

	public function get_class( $request ) {
		$row = $this->class_by_id( absint( $request['id'] ) );
		return $row ? rest_ensure_response( array( 'data' => $row ) ) : new WP_Error( 'wpsf_class_not_found', __( 'Class not found.', 'wp-school-fees' ), array( 'status' => 404 ) );
	}

	public function update_class( $request ) {
		global $wpdb;
		$id = absint( $request['id'] );
		$current = $this->class_by_id( $id );
		if ( ! $current ) {
			return new WP_Error( 'wpsf_class_not_found', __( 'Class not found.', 'wp-school-fees' ), array( 'status' => 404 ) );
		}
		$name = $request->has_param( 'class_name' ) ? sanitize_text_field( (string) $request->get_param( 'class_name' ) ) : $current['class_name'];
		$section = $request->has_param( 'section' ) ? sanitize_text_field( (string) $request->get_param( 'section' ) ) : $current['section'];
		$year = $request->has_param( 'academic_year' ) ? sanitize_text_field( (string) $request->get_param( 'academic_year' ) ) : $current['academic_year'];
		$capacity = $request->has_param( 'capacity' ) ? $this->capacity_value( $request->get_param( 'capacity' ) ) : (int) $current['capacity'];
		$status = $request->has_param( 'status' ) ? sanitize_key( (string) $request->get_param( 'status' ) ) : $current['status'];
		if ( '' === $name || strlen( $name ) > 100 || strlen( $section ) > 50 || ! $this->academic_year_valid( $year ) || null === $capacity || ! in_array( $status, array( 'active', 'archived' ), true ) ) {
			return new WP_Error( 'wpsf_invalid_class', __( 'Class details are invalid.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$students = WPSF_Database::table( 'students' );
		$assigned = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$students} WHERE class_id = %d AND status IN ('pending','active')", $id ) );
		$identity_changed = $name !== $current['class_name'] || $section !== $current['section'] || $year !== $current['academic_year'];
		if ( $assigned && ( $identity_changed || 'archived' === $status ) ) {
			return new WP_Error( 'wpsf_class_has_students', __( 'This class has pending or active students. Move or archive those students before changing or archiving the class.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		$sessions = WPSF_Database::table( 'academic_sessions' );
		if ( 'active' === $status && ! $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$sessions} WHERE academic_year = %s AND status = 'active'", $year ) ) ) {
			return new WP_Error( 'wpsf_session_not_active', __( 'An active class requires an active academic session.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$updated = $wpdb->update( WPSF_Database::table( 'classes' ), array(
			'class_name' => $name, 'section' => $section, 'academic_year' => $year, 'capacity' => $capacity,
			'status' => $status, 'updated_at' => current_time( 'mysql' ),
		), array( 'id' => $id ) );
		if ( false === $updated ) {
			return new WP_Error( 'wpsf_class_update_failed', __( 'Class could not be updated; check for a duplicate class and section.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		WPSF_Database::audit( 'class_updated', 'class', $id );
		return rest_ensure_response( array( 'data' => $this->class_by_id( $id ) ) );
	}

	public function archive_class( $request ) {
		$updated_request = new WP_REST_Request( 'POST', '/wpsf/v1/classes/' . absint( $request['id'] ) );
		$updated_request->set_param( 'id', absint( $request['id'] ) );
		$updated_request->set_param( 'status', 'archived' );
		return $this->update_class( $updated_request );
	}

	private function class_assignment_data( $class_id, $exclude_student_id = 0 ) {
		global $wpdb;
		$class = $this->class_by_id( $class_id );
		if ( ! $class || 'active' !== $class['status'] || 'active' !== $class['session_status'] ) {
			return new WP_Error( 'wpsf_class_unavailable', __( 'Select a class in an active academic session.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( (int) $class['capacity'] > 0 ) {
			$students = WPSF_Database::table( 'students' );
			$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$students} WHERE class_id = %d AND status IN ('pending','active') AND id <> %d", $class_id, $exclude_student_id ) );
			if ( $count >= (int) $class['capacity'] ) {
				return new WP_Error( 'wpsf_class_full', __( 'The selected class has reached its registration capacity.', 'wp-school-fees' ), array( 'status' => 409 ) );
			}
		}
		return array( 'class_id' => $class_id, 'class_name' => $class['class_name'], 'section' => $class['section'], 'academic_year' => $class['academic_year'] );
	}

	public function can_view_students() {
		return current_user_can( 'wpsf_view_students' );
	}

	public function can_manage_students() {
		return current_user_can( 'wpsf_manage_students' );
	}

	public function can_view_fees() {
		return current_user_can( 'wpsf_view_fees' );
	}

	public function can_manage_fees() {
		return current_user_can( 'wpsf_manage_fees' );
	}

	public function can_view_invoices() {
		return current_user_can( 'wpsf_view_invoices' );
	}

	public function can_manage_invoices() {
		return current_user_can( 'wpsf_manage_invoices' );
	}

	public function can_view_payments() {
		return current_user_can( 'wpsf_view_payments' );
	}

	public function can_manage_payments() {
		return current_user_can( 'wpsf_manage_payments' );
	}

	public function can_view_reports() {
		return current_user_can( 'wpsf_view_reports' );
	}

	/**
	 * Return a consistent paginated REST response.
	 *
	 * @param array $items    Result rows.
	 * @param int   $total    Total matching rows.
	 * @param int   $page     Current page.
	 * @param int   $per_page Rows per page.
	 * @return WP_REST_Response
	 */
	private function paginated_response( $items, $total, $page, $per_page ) {
		$response = new WP_REST_Response(
			array(
				'data'       => $items,
				'pagination' => array(
					'total'       => (int) $total,
					'page'        => (int) $page,
					'per_page'    => (int) $per_page,
					'total_pages' => (int) ceil( $total / max( 1, $per_page ) ),
				),
			),
			200
		);
		$response->header( 'X-WP-Total', (string) $total );
		$response->header( 'X-WP-TotalPages', (string) ceil( $total / max( 1, $per_page ) ) );
		return $response;
	}

	/**
	 * Read and clamp pagination parameters.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return array
	 */
	private function prepare_query( $sql, $params ) {
		global $wpdb;
		return empty( $params ) ? $sql : $wpdb->prepare( $sql, $params );
	}

	private function pagination( $request ) {
		$page     = max( 1, absint( $request->get_param( 'page' ) ) );
		$per_page = absint( $request->get_param( 'per_page' ) );
		$per_page = $per_page ? min( 100, $per_page ) : 20;
		return array( $page, $per_page, ( $page - 1 ) * $per_page );
	}

	/**
	 * List students.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function list_students( $request ) {
		global $wpdb;
		$table  = WPSF_Database::table( 'students' );
		$where  = array( '1=1' );
		$params = array();

		$search = sanitize_text_field( (string) $request->get_param( 'search' ) );
		if ( '' !== $search ) {
			$like     = '%' . $wpdb->esc_like( $search ) . '%';
			$where[]  = '(first_name LIKE %s OR last_name LIKE %s OR admission_number LIKE %s OR registration_number LIKE %s OR guardian_phone LIKE %s)';
			$params   = array_merge( $params, array( $like, $like, $like, $like, $like ) );
		}

		foreach ( array( 'class_name', 'academic_year', 'status' ) as $filter ) {
			$value = $request->get_param( $filter );
			if ( null !== $value && '' !== $value ) {
				$where[] = $filter . ' = %s';
				$params[] = sanitize_text_field( $value );
			}
		}

		list( $page, $per_page, $offset ) = $this->pagination( $request );
		$where_sql = implode( ' AND ', $where );
		$count_sql = "SELECT COUNT(*) FROM {$table} WHERE {$where_sql}";
		$total     = (int) $wpdb->get_var( $this->prepare_query( $count_sql, $params ) );
		$query     = "SELECT * FROM {$table} WHERE {$where_sql} ORDER BY id DESC LIMIT %d OFFSET %d";
		$query_args = array_merge( $params, array( $per_page, $offset ) );
		$items      = $wpdb->get_results( $wpdb->prepare( $query, $query_args ), ARRAY_A );

		return $this->paginated_response( $items, $total, $page, $per_page );
	}

	/**
	 * Create an enrolled student through an authenticated integration.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function create_student( $request ) {
		global $wpdb;

		$data = $this->student_input( $request );
		if ( ! empty( $data['class_id'] ) ) {
			$assignment = $this->class_assignment_data( $data['class_id'] );
			if ( is_wp_error( $assignment ) ) { return $assignment; }
			$data = array_merge( $data, $assignment );
		} else {
			$classes_table = WPSF_Database::table( 'classes' );
			if ( $wpdb->get_var( "SELECT id FROM {$classes_table} LIMIT 1" ) ) {
				return new WP_Error( 'wpsf_class_selection_required', __( 'Select a configured class and section for this student.', 'wp-school-fees' ), array( 'status' => 400 ) );
			}
			$data['class_id'] = null;
		}
		foreach ( array( 'first_name', 'class_name', 'academic_year', 'guardian_name', 'guardian_phone' ) as $required ) {
			if ( empty( $data[ $required ] ) ) {
				return new WP_Error( 'wpsf_required_field', sprintf( __( 'The %s field is required.', 'wp-school-fees' ), $required ), array( 'status' => 400 ) );
			}
		}

		if ( ! empty( $data['guardian_email'] ) && ! is_email( $data['guardian_email'] ) ) {
			return new WP_Error( 'wpsf_invalid_email', __( 'Please provide a valid guardian email address.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		if ( ! $this->valid_date_or_empty( $data['date_of_birth'] ) ) {
			return new WP_Error( 'wpsf_invalid_date', __( 'Date of birth must use YYYY-MM-DD format.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( ! empty( $data['admission_number'] ) && $this->admission_number_exists( $data['admission_number'] ) ) {
			return new WP_Error( 'wpsf_duplicate_admission_number', __( 'That admission number is already assigned.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$now = current_time( 'mysql' );
		$data['registration_number'] = $this->unique_number( 'REG' );
		$data['status']              = 'active';
		$data['created_at']          = $now;
		$data['updated_at']          = $now;
		if ( '' === $data['date_of_birth'] ) {
			$data['date_of_birth'] = null;
		}
		if ( '' === $data['admission_number'] ) {
			$data['admission_number'] = null;
		}

		$inserted = $wpdb->insert( WPSF_Database::table( 'students' ), $data );
		if ( false === $inserted ) {
			return new WP_Error( 'wpsf_student_create_failed', __( 'The student could not be created. Check for duplicate or invalid data.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$id = (int) $wpdb->insert_id;
		WPSF_Database::audit( 'student_created', 'student', $id, array( 'source' => 'rest_api' ) );

		return new WP_REST_Response( array( 'data' => $this->student_by_id( $id ) ), 201 );
	}

	/**
	 * Sanitize student fields from a REST request.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return array
	 */
	private function student_input( $request ) {
		$data = array(
			'first_name'     => sanitize_text_field( (string) $request->get_param( 'first_name' ) ),
			'middle_name'    => sanitize_text_field( (string) $request->get_param( 'middle_name' ) ),
			'last_name'      => sanitize_text_field( (string) $request->get_param( 'last_name' ) ),
			'date_of_birth'  => sanitize_text_field( (string) $request->get_param( 'date_of_birth' ) ),
			'gender'         => sanitize_key( (string) $request->get_param( 'gender' ) ),
			'class_id'       => absint( $request->get_param( 'class_id' ) ),
			'admission_number' => sanitize_text_field( (string) $request->get_param( 'admission_number' ) ),
			'class_name'     => sanitize_text_field( (string) $request->get_param( 'class_name' ) ),
			'section'        => sanitize_text_field( (string) $request->get_param( 'section' ) ),
			'academic_year'  => sanitize_text_field( (string) $request->get_param( 'academic_year' ) ),
			'guardian_name'  => sanitize_text_field( (string) $request->get_param( 'guardian_name' ) ),
			'guardian_phone' => sanitize_text_field( (string) $request->get_param( 'guardian_phone' ) ),
			'guardian_email' => sanitize_email( (string) $request->get_param( 'guardian_email' ) ),
			'address'        => sanitize_textarea_field( (string) $request->get_param( 'address' ) ),
		);

		if ( ! in_array( $data['gender'], array( '', 'female', 'male', 'other', 'prefer_not_to_say' ), true ) ) {
			$data['gender'] = '';
		}
		return $data;
	}

	/**
	 * Fetch one student.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_student( $request ) {
		$student = $this->student_by_id( absint( $request['id'] ) );
		if ( ! $student ) {
			return new WP_Error( 'wpsf_student_not_found', __( 'Student not found.', 'wp-school-fees' ), array( 'status' => 404 ) );
		}
		return rest_ensure_response( array( 'data' => $student ) );
	}

	/**
	 * Update an existing student.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function update_student( $request ) {
		global $wpdb;
		$id = absint( $request['id'] );
		if ( ! $this->student_by_id( $id ) ) {
			return new WP_Error( 'wpsf_student_not_found', __( 'Student not found.', 'wp-school-fees' ), array( 'status' => 404 ) );
		}

		$allowed = array(
			'first_name', 'middle_name', 'last_name', 'date_of_birth', 'gender',
			'admission_number', 'class_name', 'section', 'academic_year', 'class_id',
			'guardian_name', 'guardian_phone', 'guardian_email', 'address', 'status',
		);
		$data = array();

		foreach ( $allowed as $field ) {
			if ( ! $request->has_param( $field ) ) {
				continue;
			}
			$value = $request->get_param( $field );
			if ( 'class_id' === $field ) {
				$value = absint( $value );
			} elseif ( 'guardian_email' === $field ) {
				$value = sanitize_email( $value );
				if ( '' !== $value && ! is_email( $value ) ) {
					return new WP_Error( 'wpsf_invalid_email', __( 'Please provide a valid guardian email address.', 'wp-school-fees' ), array( 'status' => 400 ) );
				}
			} elseif ( 'address' === $field ) {
				$value = sanitize_textarea_field( $value );
			} elseif ( 'gender' === $field || 'status' === $field ) {
				$value = sanitize_key( $value );
			} else {
				$value = sanitize_text_field( $value );
			}
			$data[ $field ] = $value;
		}

		if ( isset( $data['class_id'] ) ) {
			if ( $data['class_id'] ) {
				$assignment = $this->class_assignment_data( $data['class_id'], $id );
				if ( is_wp_error( $assignment ) ) { return $assignment; }
				$data = array_merge( $data, $assignment );
			} else {
				$data['class_id'] = null;
			}
		}
		if ( isset( $data['status'] ) && ! in_array( $data['status'], array( 'pending', 'active', 'inactive' ), true ) ) {
			return new WP_Error( 'wpsf_invalid_status', __( 'Student status must be pending, active or inactive.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( isset( $data['date_of_birth'] ) && ! $this->valid_date_or_empty( $data['date_of_birth'] ) ) {
			return new WP_Error( 'wpsf_invalid_date', __( 'Date of birth must use YYYY-MM-DD format.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( isset( $data['date_of_birth'] ) && '' === $data['date_of_birth'] ) {
			$data['date_of_birth'] = null;
		}
		if ( isset( $data['admission_number'] ) && '' === $data['admission_number'] ) {
			$data['admission_number'] = null;
		}
		if ( ! empty( $data['admission_number'] ) && $this->admission_number_exists( $data['admission_number'], $id ) ) {
			return new WP_Error( 'wpsf_duplicate_admission_number', __( 'That admission number is already assigned.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( isset( $data['gender'] ) && ! in_array( $data['gender'], array( '', 'female', 'male', 'other', 'prefer_not_to_say' ), true ) ) {
			return new WP_Error( 'wpsf_invalid_gender', __( 'The selected gender value is not supported.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( empty( $data ) ) {
			return new WP_Error( 'wpsf_no_fields', __( 'No supported fields were supplied for update.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$data['updated_at'] = current_time( 'mysql' );
		$updated = $wpdb->update( WPSF_Database::table( 'students' ), $data, array( 'id' => $id ) );
		if ( false === $updated ) {
			return new WP_Error( 'wpsf_student_update_failed', __( 'The student could not be updated.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		WPSF_Database::audit( 'student_updated', 'student', $id, array( 'fields' => array_keys( $data ) ) );
		return rest_ensure_response( array( 'data' => $this->student_by_id( $id ) ) );
	}

	/**
	 * Archive a student without deleting financial history.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function archive_student( $request ) {
		global $wpdb;
		$id = absint( $request['id'] );
		if ( ! $this->student_by_id( $id ) ) {
			return new WP_Error( 'wpsf_student_not_found', __( 'Student not found.', 'wp-school-fees' ), array( 'status' => 404 ) );
		}
		$wpdb->update(
			WPSF_Database::table( 'students' ),
			array( 'status' => 'inactive', 'updated_at' => current_time( 'mysql' ) ),
			array( 'id' => $id ),
			array( '%s', '%s' ),
			array( '%d' )
		);
		WPSF_Database::audit( 'student_archived', 'student', $id );
		return rest_ensure_response( array( 'success' => true, 'message' => __( 'Student archived. Financial records were retained.', 'wp-school-fees' ) ) );
	}

	private function admission_number_exists( $admission_number, $exclude_id = 0 ) {
		global $wpdb;
		$table = WPSF_Database::table( 'students' );
		if ( $exclude_id ) {
			return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE admission_number = %s AND id <> %d LIMIT 1", $admission_number, $exclude_id ) );
		}
		return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE admission_number = %s LIMIT 1", $admission_number ) );
	}

	private function student_by_id( $id ) {
		global $wpdb;
		$table = WPSF_Database::table( 'students' );
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ), ARRAY_A );
	}

	/**
	 * List fee heads.
	 *
	 * @return WP_REST_Response
	 */
	public function list_fee_heads() {
		global $wpdb;
		$table = WPSF_Database::table( 'fee_heads' );
		$rows  = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY name ASC", ARRAY_A );
		return rest_ensure_response( array( 'data' => $rows ) );
	}

	/**
	 * Create a fee head.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function create_fee_head( $request ) {
		global $wpdb;
		$name = sanitize_text_field( (string) $request->get_param( 'name' ) );
		$code = strtoupper( sanitize_key( (string) $request->get_param( 'code' ) ) );
		if ( '' === $name ) {
			return new WP_Error( 'wpsf_fee_name_required', __( 'Fee head name is required.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( '' === $code ) {
			$code = strtoupper( sanitize_key( sanitize_title( $name ) ) );
		}
		$now = current_time( 'mysql' );
		$inserted = $wpdb->insert(
			WPSF_Database::table( 'fee_heads' ),
			array(
				'name'         => $name,
				'code'         => substr( $code, 0, 40 ),
				'description'  => sanitize_textarea_field( (string) $request->get_param( 'description' ) ),
				'is_mandatory' => null === $request->get_param( 'is_mandatory' ) ? 1 : ( rest_sanitize_boolean( $request->get_param( 'is_mandatory' ) ) ? 1 : 0 ),
				'status'       => 'active',
				'created_at'   => $now,
				'updated_at'   => $now,
			)
		);
		if ( false === $inserted ) {
			return new WP_Error( 'wpsf_fee_head_create_failed', __( 'Fee head could not be created. Its code may already exist.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$id = (int) $wpdb->insert_id;
		WPSF_Database::audit( 'fee_head_created', 'fee_head', $id );
		return new WP_REST_Response( array( 'data' => $this->fee_head_by_id( $id ) ), 201 );
	}

	private function fee_head_by_id( $id ) {
		global $wpdb;
		$table = WPSF_Database::table( 'fee_heads' );
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ), ARRAY_A );
	}

	/**
	 * List fee structures.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function list_fee_structures( $request ) {
		global $wpdb;
		$structures = WPSF_Database::table( 'fee_structures' );
		$heads      = WPSF_Database::table( 'fee_heads' );
		$where      = array( '1=1' );
		$params     = array();

		foreach ( array( 'class_name', 'academic_year', 'status' ) as $filter ) {
			$value = $request->get_param( $filter );
			if ( null !== $value && '' !== $value ) {
				$where[]  = 'fs.' . $filter . ' = %s';
				$params[] = sanitize_text_field( $value );
			}
		}
		$sql = "SELECT fs.*, fh.name AS fee_head_name, fh.code AS fee_head_code FROM {$structures} fs LEFT JOIN {$heads} fh ON fh.id = fs.fee_head_id WHERE " . implode( ' AND ', $where ) . ' ORDER BY fs.class_name ASC, fh.name ASC';
		$rows = $wpdb->get_results( $this->prepare_query( $sql, $params ), ARRAY_A );
		return rest_ensure_response( array( 'data' => $rows ) );
	}

	/**
	 * Create a class and academic-year fee structure.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function create_fee_structure( $request ) {
		global $wpdb;
		$fee_head_id = absint( $request->get_param( 'fee_head_id' ) );
		$class_name  = sanitize_text_field( (string) $request->get_param( 'class_name' ) );
		$academic_year = sanitize_text_field( (string) $request->get_param( 'academic_year' ) );
		$amount      = $this->money( $request->get_param( 'amount' ) );
		$frequency   = sanitize_key( (string) $request->get_param( 'frequency' ) );
		$due_date    = sanitize_text_field( (string) $request->get_param( 'due_date' ) );

		if ( ! $fee_head_id || ! $this->fee_head_by_id( $fee_head_id ) || '' === $class_name || '' === $academic_year || null === $amount || (float) $amount <= 0 ) {
			return new WP_Error( 'wpsf_invalid_fee_structure', __( 'A valid fee head, class, academic year and positive amount are required.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$frequencies = array( 'one_time', 'monthly', 'quarterly', 'half_yearly', 'annual' );
		if ( ! in_array( $frequency, $frequencies, true ) ) {
			$frequency = 'annual';
		}
		if ( ! $this->valid_date_or_empty( $due_date ) ) {
			return new WP_Error( 'wpsf_invalid_due_date', __( 'Due date must use YYYY-MM-DD format.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$now = current_time( 'mysql' );
		$inserted = $wpdb->insert(
			WPSF_Database::table( 'fee_structures' ),
			array(
				'fee_head_id'  => $fee_head_id,
				'class_name'   => $class_name,
				'academic_year' => $academic_year,
				'amount'       => $amount,
				'frequency'    => $frequency,
				'due_date'     => '' === $due_date ? null : $due_date,
				'status'       => 'active',
				'created_at'   => $now,
				'updated_at'   => $now,
			)
		);
		if ( false === $inserted ) {
			return new WP_Error( 'wpsf_fee_structure_failed', __( 'Fee structure could not be saved. A matching class, fee head, year and frequency may already exist.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$id = (int) $wpdb->insert_id;
		WPSF_Database::audit( 'fee_structure_created', 'fee_structure', $id );
		return new WP_REST_Response( array( 'data' => $this->fee_structure_by_id( $id ) ), 201 );
	}

	private function fee_structure_by_id( $id ) {
		global $wpdb;
		$table = WPSF_Database::table( 'fee_structures' );
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ), ARRAY_A );
	}

	/**
	 * List invoices.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function list_invoices( $request ) {
		global $wpdb;
		$invoices = WPSF_Database::table( 'invoices' );
		$students = WPSF_Database::table( 'students' );
		$where    = array( '1=1' );
		$params   = array();

		$student_id = absint( $request->get_param( 'student_id' ) );
		if ( $student_id ) {
			$where[]  = 'i.student_id = %d';
			$params[] = $student_id;
		}
		foreach ( array( 'academic_year', 'status' ) as $filter ) {
			$value = $request->get_param( $filter );
			if ( null !== $value && '' !== $value ) {
				$where[]  = 'i.' . $filter . ' = %s';
				$params[] = sanitize_text_field( $value );
			}
		}

		list( $page, $per_page, $offset ) = $this->pagination( $request );
		$where_sql = implode( ' AND ', $where );
		$count_sql = "SELECT COUNT(*) FROM {$invoices} i WHERE {$where_sql}";
		$total = (int) $wpdb->get_var( $this->prepare_query( $count_sql, $params ) );
		$sql = "SELECT i.*, s.first_name, s.last_name, s.admission_number, s.registration_number FROM {$invoices} i LEFT JOIN {$students} s ON s.id = i.student_id WHERE {$where_sql} ORDER BY i.id DESC LIMIT %d OFFSET %d";
		$items = $wpdb->get_results( $wpdb->prepare( $sql, array_merge( $params, array( $per_page, $offset ) ) ), ARRAY_A );
		return $this->paginated_response( $items, $total, $page, $per_page );
	}

	/**
	 * Create an invoice and its line items atomically.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function create_invoice( $request ) {
		global $wpdb;

		$student_id = absint( $request->get_param( 'student_id' ) );
		$student    = $this->student_by_id( $student_id );
		if ( ! $student || 'active' !== $student['status'] ) {
			return new WP_Error( 'wpsf_student_not_active', __( 'An active student is required to create an invoice.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$items = $request->get_param( 'items' );
		if ( ! is_array( $items ) || empty( $items ) ) {
			return new WP_Error( 'wpsf_invoice_items_required', __( 'At least one invoice line item is required.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$clean_items = array();
		$subtotal    = 0;
		foreach ( $items as $item ) {
			if ( ! is_array( $item ) ) {
				return new WP_Error( 'wpsf_invalid_invoice_item', __( 'Each invoice item must be an object.', 'wp-school-fees' ), array( 'status' => 400 ) );
			}
			$description = isset( $item['description'] ) ? sanitize_text_field( $item['description'] ) : '';
			$item_amount = isset( $item['amount'] ) ? $this->money( $item['amount'] ) : null;
			$fee_head_id = isset( $item['fee_head_id'] ) ? absint( $item['fee_head_id'] ) : 0;
			if ( '' === $description || null === $item_amount || (float) $item_amount <= 0 ) {
				return new WP_Error( 'wpsf_invalid_invoice_item', __( 'Each invoice item needs a description and a positive amount.', 'wp-school-fees' ), array( 'status' => 400 ) );
			}
			if ( $fee_head_id && ! $this->fee_head_by_id( $fee_head_id ) ) {
				return new WP_Error( 'wpsf_invalid_fee_head', __( 'An invoice item refers to an unknown fee head.', 'wp-school-fees' ), array( 'status' => 400 ) );
			}
			$clean_items[] = array(
				'fee_head_id' => $fee_head_id ? $fee_head_id : null,
				'description' => $description,
				'amount'      => $item_amount,
			);
			$subtotal += $this->minor_units( $item_amount );
		}

		$discount = $this->money( null === $request->get_param( 'discount_amount' ) ? 0 : $request->get_param( 'discount_amount' ) );
		$late_fee = $this->money( null === $request->get_param( 'late_fee_amount' ) ? 0 : $request->get_param( 'late_fee_amount' ) );
		if ( null === $discount || null === $late_fee || $this->minor_units( $discount ) > ( $subtotal + $this->minor_units( $late_fee ) ) ) {
			return new WP_Error( 'wpsf_invalid_invoice_total', __( 'Discount and late fee values are invalid.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$total = $subtotal - $this->minor_units( $discount ) + $this->minor_units( $late_fee );
		if ( $subtotal > 999999999999 || $total > 999999999999 ) {
			return new WP_Error( 'wpsf_amount_limit', __( 'Invoice exceeds the supported amount.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$issue_date = sanitize_text_field( (string) $request->get_param( 'issue_date' ) );
		$due_date   = sanitize_text_field( (string) $request->get_param( 'due_date' ) );
		$issue_date = '' === $issue_date ? current_time( 'Y-m-d' ) : $issue_date;
		if ( ! $this->valid_date_or_empty( $issue_date ) || ! $this->valid_date_or_empty( $due_date ) ) {
			return new WP_Error( 'wpsf_invalid_invoice_date', __( 'Invoice dates must use YYYY-MM-DD format.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$invoice_number = $this->unique_number( 'INV' );
		$now = current_time( 'mysql' );
		if ( false === $wpdb->query( 'START TRANSACTION' ) ) {
			return new WP_Error( 'wpsf_transaction_failed', __( 'Unable to start database transaction.', 'wp-school-fees' ), array( 'status' => 500 ) );
		}

		$inserted = $wpdb->insert(
			WPSF_Database::table( 'invoices' ),
			array(
				'invoice_number' => $invoice_number,
				'student_id'     => $student_id,
				'academic_year'  => sanitize_text_field( (string) $request->get_param( 'academic_year' ) ) ?: $student['academic_year'],
				'issue_date'     => $issue_date,
				'due_date'       => '' === $due_date ? null : $due_date,
				'subtotal'       => $this->decimal_amount( $subtotal ),
				'discount_amount' => $discount,
				'late_fee_amount' => $late_fee,
				'total_amount'   => $this->decimal_amount( $total ),
				'paid_amount'    => '0.00',
				'status'         => 0 === $total ? 'paid' : 'pending',
				'notes'          => sanitize_textarea_field( (string) $request->get_param( 'notes' ) ),
				'created_by'     => get_current_user_id(),
				'created_at'     => $now,
				'updated_at'     => $now,
			)
		);

		if ( false === $inserted ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_invoice_create_failed', __( 'Invoice could not be created.', 'wp-school-fees' ), array( 'status' => 500 ) );
		}

		$invoice_id = (int) $wpdb->insert_id;
		foreach ( $clean_items as $item ) {
			$line_inserted = $wpdb->insert(
				WPSF_Database::table( 'invoice_items' ),
				array(
					'invoice_id'  => $invoice_id,
					'fee_head_id' => $item['fee_head_id'],
					'description' => $item['description'],
					'amount'      => $item['amount'],
					'created_at'  => $now,
				)
			);
			if ( false === $line_inserted ) {
				$wpdb->query( 'ROLLBACK' );
				return new WP_Error( 'wpsf_invoice_item_failed', __( 'Invoice line items could not be saved. No invoice was committed.', 'wp-school-fees' ), array( 'status' => 500 ) );
			}
		}

		if ( false === $wpdb->query( 'COMMIT' ) ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_commit_failed', __( 'Transaction outcome could not be confirmed. Check records before retrying.', 'wp-school-fees' ), array( 'status' => 500 ) );
		}
		WPSF_Database::audit( 'invoice_created', 'invoice', $invoice_id, array( 'student_id' => $student_id, 'total_amount' => $this->decimal_amount( $total ) ) );
		return new WP_REST_Response( array( 'data' => $this->invoice_by_id( $invoice_id ) ), 201 );
	}

	public function get_invoice_endpoint( $request ) {
		$invoice = $this->invoice_by_id( absint( $request['id'] ) );
		if ( ! $invoice ) {
			return new WP_Error( 'wpsf_invoice_not_found', __( 'Invoice not found.', 'wp-school-fees' ), array( 'status' => 404 ) );
		}
		return rest_ensure_response( array( 'data' => $invoice ) );
	}

	private function invoice_by_id( $id ) {
		global $wpdb;
		$invoices = WPSF_Database::table( 'invoices' );
		$students = WPSF_Database::table( 'students' );
		$items    = WPSF_Database::table( 'invoice_items' );
		$invoice  = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT i.*, s.first_name, s.last_name, s.admission_number, s.registration_number, s.guardian_name, s.guardian_phone FROM {$invoices} i LEFT JOIN {$students} s ON s.id = i.student_id WHERE i.id = %d",
				$id
			),
			ARRAY_A
		);
		if ( ! $invoice ) {
			return null;
		}
		$invoice['items'] = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$items} WHERE invoice_id = %d ORDER BY id ASC", $id ), ARRAY_A );
		return $invoice;
	}

	/**
	 * List payment receipts.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function list_payments( $request ) {
		global $wpdb;
		$payments = WPSF_Database::table( 'payments' );
		$students = WPSF_Database::table( 'students' );
		$where    = array( '1=1' );
		$params   = array();

		$student_id = absint( $request->get_param( 'student_id' ) );
		if ( $student_id ) {
			$where[]  = 'p.student_id = %d';
			$params[] = $student_id;
		}
		$from = sanitize_text_field( (string) $request->get_param( 'from' ) );
		$to   = sanitize_text_field( (string) $request->get_param( 'to' ) );
		if ( '' !== $from && $this->valid_date_or_empty( $from ) ) {
			$where[]  = 'p.payment_date >= %s';
			$params[] = $from;
		}
		if ( '' !== $to && $this->valid_date_or_empty( $to ) ) {
			$where[]  = 'p.payment_date <= %s';
			$params[] = $to;
		}

		list( $page, $per_page, $offset ) = $this->pagination( $request );
		$where_sql = implode( ' AND ', $where );
		$count_sql = "SELECT COUNT(*) FROM {$payments} p WHERE {$where_sql}";
		$total = (int) $wpdb->get_var( $this->prepare_query( $count_sql, $params ) );
		$sql = "SELECT p.*, s.first_name, s.last_name, s.admission_number, s.registration_number FROM {$payments} p LEFT JOIN {$students} s ON s.id = p.student_id WHERE {$where_sql} ORDER BY p.id DESC LIMIT %d OFFSET %d";
		$items = $wpdb->get_results( $wpdb->prepare( $sql, array_merge( $params, array( $per_page, $offset ) ) ), ARRAY_A );
		return $this->paginated_response( $items, $total, $page, $per_page );
	}

	/**
	 * Record a payment and allocate it to one or more invoices atomically.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function create_payment( $request ) {
		global $wpdb;

		$student_id = absint( $request->get_param( 'student_id' ) );
		$student    = $this->student_by_id( $student_id );
		$amount     = $this->money( $request->get_param( 'amount' ) );
		$allocations = $request->get_param( 'allocations' );

		if ( ! $student || 'active' !== $student['status'] || null === $amount || (float) $amount <= 0 ) {
			return new WP_Error( 'wpsf_invalid_payment', __( 'An active student and a positive payment amount are required.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( ! is_array( $allocations ) || empty( $allocations ) ) {
			return new WP_Error( 'wpsf_payment_allocations_required', __( 'Allocate the payment to at least one invoice.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$clean_allocations = array();
		$allocated_total   = 0;
		foreach ( $allocations as $allocation ) {
			if ( ! is_array( $allocation ) || empty( $allocation['invoice_id'] ) || ! isset( $allocation['amount'] ) ) {
				return new WP_Error( 'wpsf_invalid_allocation', __( 'Each allocation needs an invoice ID and amount.', 'wp-school-fees' ), array( 'status' => 400 ) );
			}
			$invoice_id = absint( $allocation['invoice_id'] );
			$allocation_amount = $this->money( $allocation['amount'] );
			if ( ! $invoice_id || null === $allocation_amount || (float) $allocation_amount <= 0 ) {
				return new WP_Error( 'wpsf_invalid_allocation', __( 'Allocation amounts must be positive.', 'wp-school-fees' ), array( 'status' => 400 ) );
			}
			if ( isset( $clean_allocations[ $invoice_id ] ) ) {
				return new WP_Error( 'wpsf_duplicate_allocation', __( 'Use one allocation per invoice.', 'wp-school-fees' ), array( 'status' => 400 ) );
			}
			$clean_allocations[ $invoice_id ] = $allocation_amount;
			$allocated_total += $this->minor_units( $allocation_amount );
		}

		if ( $allocated_total !== $this->minor_units( $amount ) ) {
			return new WP_Error( 'wpsf_allocation_total_mismatch', __( 'The allocation total must equal the payment amount.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$method = sanitize_key( (string) $request->get_param( 'method' ) );
		$methods = array( 'cash', 'bank_transfer', 'cheque', 'card', 'upi', 'online', 'other' );
		if ( ! in_array( $method, $methods, true ) ) {
			return new WP_Error( 'wpsf_invalid_method', __( 'Select a valid payment method.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$payment_date = sanitize_text_field( (string) $request->get_param( 'payment_date' ) );
		$payment_date = '' === $payment_date ? current_time( 'Y-m-d' ) : $payment_date;
		if ( ! $this->valid_date_or_empty( $payment_date ) ) {
			return new WP_Error( 'wpsf_invalid_payment_date', __( 'Payment date must use YYYY-MM-DD format.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}

		$invoice_table = WPSF_Database::table( 'invoices' );
		$payment_table = WPSF_Database::table( 'payments' );
		$allocation_table = WPSF_Database::table( 'payment_allocations' );
		$now = current_time( 'mysql' );
		$receipt_number = $this->unique_number( 'RCP' );

		if ( false === $wpdb->query( 'START TRANSACTION' ) ) {
			return new WP_Error( 'wpsf_transaction_failed', __( 'Unable to start database transaction.', 'wp-school-fees' ), array( 'status' => 500 ) );
		}

		$reference = sanitize_text_field( (string) $request->get_param( 'transaction_reference' ) );
		if ( strlen( $reference ) > 120 || ( 'cash' !== $method && '' === $reference ) ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_invalid_reference', __( 'Non-cash payments require a transaction reference of at most 120 characters.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		$student_table = WPSF_Database::table( 'students' );
		$locked_student = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$student_table} WHERE id = %d AND status = 'active' FOR UPDATE", $student_id ) );
		if ( ! $locked_student ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_student_not_active', __( 'Student is not active.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( '' !== $reference && $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$payment_table} WHERE student_id = %d AND method = %s AND transaction_reference = %s LIMIT 1", $student_id, $method, $reference ) ) ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_duplicate_payment', __( 'This payment reference has already been recorded for this student.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		ksort( $clean_allocations, SORT_NUMERIC );
		$idempotency_key = sanitize_text_field( (string) $request->get_param( 'idempotency_key' ) );
		if ( '' !== $idempotency_key && ! preg_match( '/^[A-Za-z0-9._:-]{8,64}$/D', $idempotency_key ) ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_invalid_idempotency_key', __( 'Idempotency key must be 8 to 64 safe characters.', 'wp-school-fees' ), array( 'status' => 400 ) );
		}
		if ( '' === $idempotency_key ) {
			$idempotency_key = hash( 'sha256', wp_json_encode( array(
				'student_id' => $student_id, 'method' => $method, 'payment_date' => $payment_date,
				'amount' => $amount, 'allocations' => $clean_allocations, 'reference' => $reference,
			) ) );
		}
		$existing_payment = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$payment_table} WHERE idempotency_key = %s LIMIT 1", $idempotency_key ) );
		if ( $existing_payment ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_duplicate_payment_request', __( 'This payment request has already been recorded. Check the existing receipt before retrying.', 'wp-school-fees' ), array( 'status' => 409 ) );
		}
		$locked_invoices = array();
		foreach ( $clean_allocations as $invoice_id => $allocation_amount ) {
			$invoice = $wpdb->get_row(
				$wpdb->prepare( "SELECT * FROM {$invoice_table} WHERE id = %d AND student_id = %d FOR UPDATE", $invoice_id, $student_id ),
				ARRAY_A
			);
			if ( ! $invoice || 'cancelled' === $invoice['status'] ) {
				$wpdb->query( 'ROLLBACK' );
				return new WP_Error( 'wpsf_invoice_unavailable', __( 'One of the invoices does not belong to this student or is unavailable.', 'wp-school-fees' ), array( 'status' => 400 ) );
			}
			$balance = $this->minor_units( $invoice['total_amount'] ) - $this->minor_units( $invoice['paid_amount'] );
			if ( $this->minor_units( $allocation_amount ) > $balance ) {
				$wpdb->query( 'ROLLBACK' );
				return new WP_Error( 'wpsf_overpayment', __( 'An allocation exceeds the outstanding balance on an invoice.', 'wp-school-fees' ), array( 'status' => 400 ) );
			}
			$locked_invoices[ $invoice_id ] = $invoice;
		}

		$inserted = $wpdb->insert(
			$payment_table,
			array(
				'receipt_number'        => $receipt_number,
				'student_id'            => $student_id,
				'payment_date'          => $payment_date,
				'amount'                => $amount,
				'method'                => $method,
				'transaction_reference' => $reference,
				'idempotency_key'      => $idempotency_key,
				'notes'                 => sanitize_textarea_field( (string) $request->get_param( 'notes' ) ),
				'received_by'           => get_current_user_id(),
				'status'                => 'completed',
				'created_at'            => $now,
			)
		);

		if ( false === $inserted ) {
			$duplicate = false !== stripos( $wpdb->last_error, 'duplicate' );
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( $duplicate ? 'wpsf_duplicate_payment_request' : 'wpsf_payment_create_failed', $duplicate ? __( 'This payment request has already been recorded.', 'wp-school-fees' ) : __( 'Payment could not be recorded.', 'wp-school-fees' ), array( 'status' => $duplicate ? 409 : 500 ) );
		}

		$payment_id = (int) $wpdb->insert_id;
		foreach ( $clean_allocations as $invoice_id => $allocation_amount ) {
			$allocation_inserted = $wpdb->insert(
				$allocation_table,
				array(
					'payment_id' => $payment_id,
					'invoice_id' => $invoice_id,
					'amount'     => $allocation_amount,
					'created_at' => $now,
				)
			);
			if ( false === $allocation_inserted ) {
				$wpdb->query( 'ROLLBACK' );
				return new WP_Error( 'wpsf_payment_allocation_failed', __( 'Payment allocation failed. No payment was committed.', 'wp-school-fees' ), array( 'status' => 500 ) );
			}

			$invoice = $locked_invoices[ $invoice_id ];
			$new_paid = $this->minor_units( $invoice['paid_amount'] ) + $this->minor_units( $allocation_amount );
			$new_status = $new_paid === $this->minor_units( $invoice['total_amount'] ) ? 'paid' : 'partial';
			$updated = $wpdb->update(
				$invoice_table,
				array(
					'paid_amount' => $this->decimal_amount( $new_paid ),
					'status'      => $new_status,
					'updated_at'  => $now,
				),
				array( 'id' => $invoice_id ),
				array( '%s', '%s', '%s' ),
				array( '%d' )
			);
			if ( false === $updated ) {
				$wpdb->query( 'ROLLBACK' );
				return new WP_Error( 'wpsf_invoice_update_failed', __( 'Invoice balance could not be updated. No payment was committed.', 'wp-school-fees' ), array( 'status' => 500 ) );
			}
		}

		if ( false === $wpdb->query( 'COMMIT' ) ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error( 'wpsf_commit_failed', __( 'Transaction outcome could not be confirmed. Check records before retrying.', 'wp-school-fees' ), array( 'status' => 500 ) );
		}
		WPSF_Database::audit( 'payment_recorded', 'payment', $payment_id, array( 'student_id' => $student_id, 'amount' => $amount ) );

		$payment = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$payment_table} WHERE id = %d", $payment_id ), ARRAY_A );
		$payment['allocations'] = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$allocation_table} WHERE payment_id = %d", $payment_id ), ARRAY_A );
		return new WP_REST_Response( array( 'data' => $payment ), 201 );
	}

	/**
	 * Summary totals for the dashboard.
	 *
	 * @return WP_REST_Response
	 */
	public function summary_report() {
		global $wpdb;
		$students = WPSF_Database::table( 'students' );
		$invoices = WPSF_Database::table( 'invoices' );
		$payments = WPSF_Database::table( 'payments' );

		$data = array(
			'active_students'         => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$students} WHERE status = 'active'" ),
			'pending_registrations'   => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$students} WHERE status = 'pending'" ),
			'total_invoiced'          => (float) $wpdb->get_var( "SELECT COALESCE(SUM(total_amount),0) FROM {$invoices} WHERE status <> 'cancelled'" ),
			'total_outstanding'       => (float) $wpdb->get_var( "SELECT COALESCE(SUM(total_amount - paid_amount),0) FROM {$invoices} WHERE status IN ('pending','partial','overdue')" ),
			'total_collected'         => (float) $wpdb->get_var( "SELECT COALESCE(SUM(amount),0) FROM {$payments} WHERE status = 'completed'" ),
			'generated_at'            => current_time( 'mysql' ),
		);
		return rest_ensure_response( array( 'data' => $data ) );
	}

	private function money( $value ) {
		if ( ! is_string( $value ) && ! is_int( $value ) && ! is_float( $value ) ) {
			return null;
		}
		$value = (string) $value;
		if ( ! preg_match( '/^\d{1,10}(?:\.\d{1,2})?$/D', $value ) ) {
			return null;
		}
		return $this->decimal_amount( $this->minor_units( $value ) );
	}

	private function minor_units( $value ) {
		$parts = explode( '.', (string) $value, 2 );
		return (int) $parts[0] * 100 + (int) str_pad( $parts[1] ?? '', 2, '0' );
	}

	private function decimal_amount( $units ) {
		return sprintf( '%d.%02d', intdiv( $units, 100 ), $units % 100 );
	}

	private function valid_date_or_empty( $value ) {
		if ( '' === $value || null === $value ) {
			return true;
		}
		if ( ! is_string( $value ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
			return false;
		}
		$date = DateTime::createFromFormat( '!Y-m-d', $value );
		return $date && $date->format( 'Y-m-d' ) === $value;
	}

	private function unique_number( $prefix ) {
		return $prefix . '-' . gmdate( 'Ymd' ) . '-' . strtoupper( wp_generate_password( 8, false, false ) );
	}
}
