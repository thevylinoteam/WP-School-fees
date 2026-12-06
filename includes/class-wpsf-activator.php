<?php
/**
 * Activation and schema installation.
 *
 * @package WPSchoolFees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPSF_Activator {

	/**
	 * Run on plugin activation.
	 *
	 * @return void
	 */
	public static function activate() {
		self::install();
		WPSF_Capabilities::add_roles();
	}

	/**
	 * Create or upgrade plugin tables.
	 *
	 * @return void
	 */
	public static function install() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$collate       = $wpdb->get_charset_collate();
		$students      = WPSF_Database::table( 'students' );
		$academic_sessions = WPSF_Database::table( 'academic_sessions' );
		$classes = WPSF_Database::table( 'classes' );
		$fee_heads     = WPSF_Database::table( 'fee_heads' );
		$fee_structures = WPSF_Database::table( 'fee_structures' );
		$invoices      = WPSF_Database::table( 'invoices' );
		$invoice_items = WPSF_Database::table( 'invoice_items' );
		$payments      = WPSF_Database::table( 'payments' );
		$allocations   = WPSF_Database::table( 'payment_allocations' );
		$audit_logs    = WPSF_Database::table( 'audit_logs' );

		$queries = array();

		$queries[] = "CREATE TABLE {$academic_sessions} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			academic_year varchar(20) NOT NULL,
			start_date date NOT NULL,
			end_date date NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'active',
			is_current tinyint(1) NOT NULL DEFAULT 0,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY academic_year (academic_year),
			KEY status (status),
			KEY is_current (is_current)
		) ENGINE=InnoDB {$collate};";

		$queries[] = "CREATE TABLE {$classes} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			class_name varchar(100) NOT NULL,
			section varchar(50) NOT NULL DEFAULT '',
			academic_year varchar(20) NOT NULL,
			capacity int(10) unsigned NOT NULL DEFAULT 0,
			status varchar(20) NOT NULL DEFAULT 'active',
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY class_section_year (class_name,section,academic_year),
			KEY academic_year (academic_year),
			KEY status (status)
		) ENGINE=InnoDB {$collate};";

		$queries[] = "CREATE TABLE {$students} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			registration_number varchar(50) NOT NULL,
			admission_number varchar(50) DEFAULT NULL,
			class_id bigint(20) unsigned DEFAULT NULL,
			first_name varchar(100) NOT NULL,
			middle_name varchar(100) NOT NULL DEFAULT '',
			last_name varchar(100) NOT NULL DEFAULT '',
			date_of_birth date DEFAULT NULL,
			gender varchar(20) NOT NULL DEFAULT '',
			class_name varchar(100) NOT NULL,
			section varchar(50) NOT NULL DEFAULT '',
			academic_year varchar(20) NOT NULL,
			guardian_name varchar(150) NOT NULL,
			guardian_phone varchar(30) NOT NULL,
			guardian_email varchar(190) NOT NULL DEFAULT '',
			address text DEFAULT NULL,
			status varchar(20) NOT NULL DEFAULT 'pending',
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY registration_number (registration_number),
			UNIQUE KEY admission_number (admission_number),
			KEY class_year (class_name,academic_year),
			KEY class_id (class_id),
			KEY guardian_phone (guardian_phone),
			KEY status (status)
		) ENGINE=InnoDB {$collate};";

		$queries[] = "CREATE TABLE {$fee_heads} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(120) NOT NULL,
			code varchar(40) NOT NULL,
			description text DEFAULT NULL,
			is_mandatory tinyint(1) NOT NULL DEFAULT 1,
			status varchar(20) NOT NULL DEFAULT 'active',
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY code (code),
			KEY status (status)
		) ENGINE=InnoDB {$collate};";

		$queries[] = "CREATE TABLE {$fee_structures} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			fee_head_id bigint(20) unsigned NOT NULL,
			class_name varchar(100) NOT NULL,
			academic_year varchar(20) NOT NULL,
			amount decimal(12,2) NOT NULL DEFAULT 0.00,
			frequency varchar(20) NOT NULL DEFAULT 'annual',
			due_date date DEFAULT NULL,
			status varchar(20) NOT NULL DEFAULT 'active',
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY class_head_year_frequency (class_name,fee_head_id,academic_year,frequency),
			KEY fee_head_id (fee_head_id),
			KEY class_year (class_name,academic_year),
			KEY status (status)
		) ENGINE=InnoDB {$collate};";

		$queries[] = "CREATE TABLE {$invoices} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			invoice_number varchar(50) NOT NULL,
			student_id bigint(20) unsigned NOT NULL,
			academic_year varchar(20) NOT NULL,
			issue_date date NOT NULL,
			due_date date DEFAULT NULL,
			subtotal decimal(12,2) NOT NULL DEFAULT 0.00,
			discount_amount decimal(12,2) NOT NULL DEFAULT 0.00,
			late_fee_amount decimal(12,2) NOT NULL DEFAULT 0.00,
			total_amount decimal(12,2) NOT NULL DEFAULT 0.00,
			paid_amount decimal(12,2) NOT NULL DEFAULT 0.00,
			status varchar(20) NOT NULL DEFAULT 'pending',
			notes text DEFAULT NULL,
			created_by bigint(20) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY invoice_number (invoice_number),
			KEY student_id (student_id),
			KEY academic_year (academic_year),
			KEY status (status),
			KEY due_date (due_date)
		) ENGINE=InnoDB {$collate};";

		$queries[] = "CREATE TABLE {$invoice_items} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			invoice_id bigint(20) unsigned NOT NULL,
			fee_head_id bigint(20) unsigned DEFAULT NULL,
			description varchar(190) NOT NULL,
			amount decimal(12,2) NOT NULL DEFAULT 0.00,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY invoice_id (invoice_id),
			KEY fee_head_id (fee_head_id)
		) ENGINE=InnoDB {$collate};";

		$queries[] = "CREATE TABLE {$payments} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			receipt_number varchar(50) NOT NULL,
			student_id bigint(20) unsigned NOT NULL,
			payment_date date NOT NULL,
			amount decimal(12,2) NOT NULL DEFAULT 0.00,
			method varchar(30) NOT NULL DEFAULT 'cash',
			transaction_reference varchar(120) NOT NULL DEFAULT '',
			idempotency_key varchar(64) DEFAULT NULL,
			notes text DEFAULT NULL,
			received_by bigint(20) unsigned NOT NULL DEFAULT 0,
			status varchar(20) NOT NULL DEFAULT 'completed',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY receipt_number (receipt_number),
			KEY student_id (student_id),
			KEY payment_date (payment_date),
			KEY method (method),
			UNIQUE KEY idempotency_key (idempotency_key)
		) ENGINE=InnoDB {$collate};";

		$queries[] = "CREATE TABLE {$allocations} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			payment_id bigint(20) unsigned NOT NULL,
			invoice_id bigint(20) unsigned NOT NULL,
			amount decimal(12,2) NOT NULL DEFAULT 0.00,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY payment_id (payment_id),
			KEY invoice_id (invoice_id)
		) ENGINE=InnoDB {$collate};";

		$queries[] = "CREATE TABLE {$audit_logs} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			actor_user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			action varchar(60) NOT NULL,
			object_type varchar(60) NOT NULL,
			object_id bigint(20) unsigned NOT NULL DEFAULT 0,
			details longtext DEFAULT NULL,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY actor_user_id (actor_user_id),
			KEY object_lookup (object_type,object_id),
			KEY created_at (created_at)
		) ENGINE=InnoDB {$collate};";

		foreach ( $queries as $query ) {
			dbDelta( $query );
		}

		update_option( 'wpsf_db_version', WPSF_VERSION );
	}
}
