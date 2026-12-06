<?php
/**
 * Integration smoke test. Run only with wp eval-file on a fresh disposable WordPress database.
 */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || '1' !== getenv( 'WPSF_DISPOSABLE_TEST_DB' ) ) {
	exit(1);
}
function wpsf_expect( $condition, $message ) {
	if ( ! $condition ) {
		WP_CLI::error( $message );
	}
	WP_CLI::log( 'PASS: ' . $message );
}
function wpsf_request( $method, $route, $data = array(), $status = 200 ) {
	$request = new WP_REST_Request( $method, '/wpsf/v1/' . $route );
	$request->set_body_params( $data );
	$response = rest_do_request( $request );
	wpsf_expect( $status === $response->get_status(), $method . ' ' . $route . ' returns ' . $status . ' (actual ' . $response->get_status() . ')' );
	return $response->get_data();
}
global $wpdb;
foreach ( array( 'academic_sessions', 'classes', 'students', 'fee_heads', 'fee_structures', 'invoices', 'invoice_items', 'payments', 'payment_allocations', 'audit_logs' ) as $name ) {
	$table = WPSF_Database::table( $name );
	$engine = $wpdb->get_var( $wpdb->prepare( 'SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s', $table ) );
	wpsf_expect( 'InnoDB' === $engine, $name . ' table uses InnoDB' );
	wpsf_expect( 0 === (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ), $name . ' is empty' );
}
wp_set_current_user( 0 );
wpsf_request( 'GET', 'students', array(), 401 );
wpsf_request( 'POST', 'payments', array(), 401 );
$subscriber = wp_insert_user( array( 'user_login' => 'test_subscriber', 'user_pass' => wp_generate_password(), 'role' => 'subscriber' ) );
wpsf_expect( ! is_wp_error( $subscriber ), 'Subscriber created' );
wp_set_current_user( $subscriber );
wpsf_request( 'GET', 'students', array(), 403 );
wpsf_request( 'POST', 'payments', array(), 403 );
wpsf_request( 'GET', 'academic-sessions', array(), 403 );
wpsf_request( 'POST', 'classes', array(), 403 );
$manager = wp_insert_user( array( 'user_login' => 'test_school_manager', 'user_pass' => wp_generate_password(), 'role' => 'wpsf_school_manager' ) );
wpsf_expect( ! is_wp_error( $manager ), 'Manager created' );
wp_set_current_user( $manager );
wpsf_expect( current_user_can( 'wpsf_manage_students' ) && ! current_user_can( 'manage_options' ), 'Manager has limited capabilities' );
wpsf_expect( shortcode_exists( 'wpsf_student_registration' ), 'Registration shortcode is available' );
$student = array( 'first_name' => 'Fictional', 'last_name' => 'Student', 'class_name' => 'Grade 5', 'academic_year' => '2026-27', 'guardian_name' => 'Test Guardian', 'guardian_phone' => '0000000000', 'guardian_email' => 'guardian@example.invalid', 'admission_number' => 'TEST-001' );
wpsf_request( 'POST', 'students', array_merge( $student, array( 'date_of_birth' => '2016-02-30' ) ), 400 );
$id = (int) wpsf_request( 'POST', 'students', $student, 201 )['data']['id'];
wpsf_request( 'POST', 'students', $student, 400 );
wpsf_request( 'GET', 'students/' . $id );
$second = (int) wpsf_request( 'POST', 'students', array_merge( $student, array( 'admission_number' => 'TEST-002' ) ), 201 )['data']['id'];
$session = wpsf_request( 'POST', 'academic-sessions', array( 'academic_year' => '2026-27', 'start_date' => '2026-04-01', 'end_date' => '2027-03-31', 'is_current' => true ), 201 )['data'];
$session_id = (int) $session['id'];
wpsf_expect( 1 === (int) $session['is_current'] && 'active' === $session['status'], 'First academic session becomes current' );
wpsf_request( 'POST', 'academic-sessions', array( 'academic_year' => '2026-27', 'start_date' => '2026-04-01', 'end_date' => '2027-03-31' ), 409 );
wpsf_request( 'POST', 'academic-sessions', array( 'academic_year' => '2026-28', 'start_date' => '2026-04-01', 'end_date' => '2027-03-31' ), 400 );
wpsf_request( 'GET', 'academic-sessions' );
$class = wpsf_request( 'POST', 'classes', array( 'class_name' => 'Grade 6', 'section' => 'A', 'academic_year' => '2026-27', 'capacity' => 1 ), 201 )['data'];
$class_id = (int) $class['id'];
wpsf_request( 'POST', 'classes', array( 'class_name' => 'Grade 6', 'section' => 'A', 'academic_year' => '2026-27', 'capacity' => 1 ), 409 );
wpsf_request( 'GET', 'classes' );

wpsf_request( 'POST', 'students', array( 'first_name' => 'No Class', 'class_name' => 'Manual', 'academic_year' => '2026-27', 'guardian_name' => 'Test Guardian', 'guardian_phone' => '0000000003', 'admission_number' => 'TEST-005' ), 400 );
wpsf_request( 'POST', 'classes', array( 'class_name' => 'Grade 7', 'section' => 'A', 'academic_year' => '2026-27', 'capacity' => '1.5' ), 400 );
$assigned = wpsf_request( 'POST', 'students', array( 'first_name' => 'Capacity', 'last_name' => 'Test', 'class_id' => $class_id, 'guardian_name' => 'Test Guardian', 'guardian_phone' => '0000000001', 'admission_number' => 'TEST-003' ), 201 )['data'];
wpsf_expect( (int) $assigned['class_id'] === $class_id && 'Grade 6' === $assigned['class_name'] && 'A' === $assigned['section'], 'Class assignment fills class and section from master data' );
wpsf_request( 'POST', 'students', array( 'first_name' => 'Capacity', 'last_name' => 'Overflow', 'class_id' => $class_id, 'guardian_name' => 'Test Guardian', 'guardian_phone' => '0000000002', 'admission_number' => 'TEST-004' ), 409 );
wpsf_request( 'DELETE', 'classes/' . $class_id, array(), 409 );
$head = (int) wpsf_request( 'POST', 'fee-heads', array( 'name' => 'Test tuition', 'code' => 'TEST-TUITION' ), 201 )['data']['id'];
wpsf_request( 'POST', 'fee-structures', array( 'fee_head_id' => $head, 'class_name' => 'Grade 5', 'academic_year' => '2026-27', 'amount' => '1000.00', 'frequency' => 'monthly' ), 201 );
wpsf_request( 'GET', 'fee-structures' );
$invoice = array( 'student_id' => $id, 'items' => array( array( 'fee_head_id' => $head, 'description' => 'Tuition', 'amount' => '1000.10' ), array( 'description' => 'Other fee', 'amount' => '0.20' ) ), 'discount_amount' => '0.30' );
$record = wpsf_request( 'POST', 'invoices', $invoice, 201 )['data'];
$invoice_id = (int) $record['id'];
wpsf_expect( '1000.00' === $record['total_amount'], 'Invoice arithmetic exact' );
$payment = array( 'student_id' => $id, 'method' => 'upi', 'transaction_reference' => 'TEST-REFERENCE-001', 'amount' => '400.25', 'allocations' => array( array( 'invoice_id' => $invoice_id, 'amount' => '400.25' ) ) );
wpsf_request( 'POST', 'payments', array_merge( $payment, array( 'amount' => '400.26' ) ), 400 );
wpsf_request( 'POST', 'payments', array_merge( $payment, array( 'student_id' => $second ) ), 400 );
wpsf_request( 'POST', 'payments', $payment, 201 );
wpsf_request( 'POST', 'payments', $payment, 409 );
$record = wpsf_request( 'GET', 'invoices/' . $invoice_id )['data'];
wpsf_expect( 'partial' === $record['status'] && '400.25' === $record['paid_amount'], 'Partial payment applied once' );
wpsf_request( 'POST', 'payments', array_merge( $payment, array( 'transaction_reference' => 'TEST-REFERENCE-002', 'amount' => '600.00', 'allocations' => array( array( 'invoice_id' => $invoice_id, 'amount' => '600.00' ) ) ) ), 400 );
wpsf_request( 'POST', 'payments', array_merge( $payment, array( 'transaction_reference' => 'TEST-REFERENCE-003', 'amount' => '599.75', 'allocations' => array( array( 'invoice_id' => $invoice_id, 'amount' => '599.75' ) ) ) ), 201 );
$record = wpsf_request( 'GET', 'invoices/' . $invoice_id )['data'];
wpsf_expect( 'paid' === $record['status'] && '1000.00' === $record['paid_amount'], 'Invoice settled exactly' );
$cash_invoice = wpsf_request( 'POST', 'invoices', array( 'student_id' => $second, 'items' => array( array( 'description' => 'Cash test fee', 'amount' => '50.00' ) ) ), 201 )['data'];
	$cash = array( 'student_id' => $second, 'method' => 'cash', 'amount' => '50.00', 'allocations' => array( array( 'invoice_id' => (int) $cash_invoice['id'], 'amount' => '50.00' ) ) );
	wpsf_request( 'POST', 'payments', $cash, 201 );
	wpsf_request( 'POST', 'payments', $cash, 409 );
	$payments = wpsf_request( 'GET', 'payments' );
	wpsf_expect( 3 === (int) $payments['pagination']['total'], 'Duplicate cash retries do not create extra payment records' );
$summary = wpsf_request( 'GET', 'reports/summary' )['data'];
wpsf_expect( 1050.0 === (float) $summary['total_collected'] && 0.0 === (float) $summary['total_outstanding'], 'Collection and outstanding totals reconcile' );
WP_CLI::success( 'Integration smoke tests completed.' );
