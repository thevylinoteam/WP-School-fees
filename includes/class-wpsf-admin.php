<?php
/**
 * WordPress administration screens.
 *
 * @package WPSchoolFees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPSF_Admin {

	/**
	 * Register admin menus and actions.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'admin_menu', array( $this, 'register_menus' ) );
		add_action( 'admin_post_wpsf_add_fee_head', array( $this, 'handle_add_fee_head' ) );
		add_action( 'admin_post_wpsf_update_student_status', array( $this, 'handle_update_student_status' ) );
	}

	/**
	 * Register plugin menu pages.
	 *
	 * @return void
	 */
	public function register_menus() {
		add_menu_page(
			__( 'School Fees', 'wp-school-fees' ),
			__( 'School Fees', 'wp-school-fees' ),
			'wpsf_access_dashboard',
			'wpsf-dashboard',
			array( $this, 'render_dashboard' ),
			'dashicons-welcome-learn-more',
			56
		);

		add_submenu_page( 'wpsf-dashboard', __( 'Students', 'wp-school-fees' ), __( 'Students', 'wp-school-fees' ), 'wpsf_view_students', 'wpsf-students', array( $this, 'render_students' ) );
		add_submenu_page( 'wpsf-dashboard', __( 'Fee Setup', 'wp-school-fees' ), __( 'Fee Setup', 'wp-school-fees' ), 'wpsf_view_fees', 'wpsf-fees', array( $this, 'render_fee_setup' ) );
		add_submenu_page( 'wpsf-dashboard', __( 'Invoices', 'wp-school-fees' ), __( 'Invoices', 'wp-school-fees' ), 'wpsf_view_invoices', 'wpsf-invoices', array( $this, 'render_invoices' ) );
		add_submenu_page( 'wpsf-dashboard', __( 'Payments', 'wp-school-fees' ), __( 'Payments', 'wp-school-fees' ), 'wpsf_view_payments', 'wpsf-payments', array( $this, 'render_payments' ) );
	}

	/**
	 * Render the overview dashboard.
	 *
	 * @return void
	 */
	public function render_dashboard() {
		global $wpdb;

		$students_table = WPSF_Database::table( 'students' );
		$invoices_table = WPSF_Database::table( 'invoices' );
		$payments_table = WPSF_Database::table( 'payments' );

		$student_count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$students_table} WHERE status = 'active'" );
		$pending_count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$students_table} WHERE status = 'pending'" );
		$invoice_due   = (float) $wpdb->get_var( "SELECT COALESCE(SUM(total_amount - paid_amount), 0) FROM {$invoices_table} WHERE status IN ('pending','partial','overdue')" );
		$collected     = (float) $wpdb->get_var( "SELECT COALESCE(SUM(amount), 0) FROM {$payments_table} WHERE status = 'completed'" );

		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'School Fees Dashboard', 'wp-school-fees' ); ?></h1>
			<p><?php esc_html_e( 'Manage student registrations, fee structures, invoices and collections from one place.', 'wp-school-fees' ); ?></p>
			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;max-width:1100px;margin:20px 0;">
				<?php $this->metric_card( __( 'Active students', 'wp-school-fees' ), number_format_i18n( $student_count ) ); ?>
				<?php $this->metric_card( __( 'Pending registrations', 'wp-school-fees' ), number_format_i18n( $pending_count ) ); ?>
				<?php $this->metric_card( __( 'Outstanding fees', 'wp-school-fees' ), number_format_i18n( $invoice_due, 2 ) ); ?>
				<?php $this->metric_card( __( 'Payments recorded', 'wp-school-fees' ), number_format_i18n( $collected, 2 ) ); ?>
			</div>
			<div class="card" style="max-width:1060px;padding:18px;">
				<h2><?php esc_html_e( 'Quick access', 'wp-school-fees' ); ?></h2>
				<p>
					<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=wpsf-students' ) ); ?>"><?php esc_html_e( 'View students', 'wp-school-fees' ); ?></a>
					<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=wpsf-fees' ) ); ?>"><?php esc_html_e( 'Configure fee heads', 'wp-school-fees' ); ?></a>
					<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=wpsf-invoices' ) ); ?>"><?php esc_html_e( 'View invoices', 'wp-school-fees' ); ?></a>
					<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=wpsf-payments' ) ); ?>"><?php esc_html_e( 'View payments', 'wp-school-fees' ); ?></a>
				</p>
				<p><strong><?php esc_html_e( 'Registration form shortcode:', 'wp-school-fees' ); ?></strong> <code>[wpsf_student_registration]</code></p>
				<p><strong><?php esc_html_e( 'REST API base:', 'wp-school-fees' ); ?></strong> <code><?php echo esc_html( rest_url( 'wpsf/v1/' ) ); ?></code></p>
				<p><?php esc_html_e( 'External integrations should use a dedicated WordPress user with the School Fees Manager role and an Application Password over HTTPS. Do not use an administrator password in an integration.', 'wp-school-fees' ); ?></p>
			</div>
		</div>
		<?php
	}

	/**
	 * Render a dashboard metric.
	 *
	 * @param string $label Metric label.
	 * @param string $value Metric value.
	 * @return void
	 */
	private function metric_card( $label, $value ) {
		?>
		<div class="card" style="margin:0;padding:18px;">
			<div style="color:#646970;"><?php echo esc_html( $label ); ?></div>
			<div style="font-size:26px;font-weight:600;margin-top:8px;"><?php echo esc_html( $value ); ?></div>
		</div>
		<?php
	}

	/**
	 * Render student records.
	 *
	 * @return void
	 */
	public function render_students() {
		global $wpdb;
		$table   = WPSF_Database::table( 'students' );
		$records = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC LIMIT 100", ARRAY_A );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Students & Registrations', 'wp-school-fees' ); ?></h1>
			<?php
			$student_notice = isset( $_GET['wpsf_student'] ) ? sanitize_key( wp_unslash( $_GET['wpsf_student'] ) ) : '';
			if ( 'updated' === $student_notice ) {
				echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Student status updated successfully.', 'wp-school-fees' ) . '</p></div>';
			} elseif ( 'duplicate' === $student_notice ) {
				echo '<div class="notice notice-error"><p>' . esc_html__( 'That admission number is already assigned to another student.', 'wp-school-fees' ) . '</p></div>';
			} elseif ( in_array( $student_notice, array( 'invalid', 'missing', 'error' ), true ) ) {
				echo '<div class="notice notice-error"><p>' . esc_html__( 'The student record could not be updated.', 'wp-school-fees' ) . '</p></div>';
			}
			?>
			<p><?php esc_html_e( 'New public form submissions are stored as pending registrations. Review and approve them before treating them as enrolled students.', 'wp-school-fees' ); ?></p>
			<table class="widefat striped">
				<thead><tr>
					<th><?php esc_html_e( 'Registration / Admission No.', 'wp-school-fees' ); ?></th>
					<th><?php esc_html_e( 'Student', 'wp-school-fees' ); ?></th>
					<th><?php esc_html_e( 'Class', 'wp-school-fees' ); ?></th>
					<th><?php esc_html_e( 'Academic year', 'wp-school-fees' ); ?></th>
					<th><?php esc_html_e( 'Parent / guardian', 'wp-school-fees' ); ?></th>
					<th><?php esc_html_e( 'Phone', 'wp-school-fees' ); ?></th>
					<th><?php esc_html_e( 'Status', 'wp-school-fees' ); ?></th>
					<th><?php esc_html_e( 'Action', 'wp-school-fees' ); ?></th>
				</tr></thead>
				<tbody>
				<?php if ( $records ) : foreach ( $records as $record ) : ?>
					<tr>
						<td><?php echo esc_html( $record['admission_number'] ? $record['admission_number'] : $record['registration_number'] ); ?></td>
						<td><?php echo esc_html( trim( $record['first_name'] . ' ' . $record['middle_name'] . ' ' . $record['last_name'] ) ); ?></td>
						<td><?php echo esc_html( $record['class_name'] . ( $record['section'] ? ' / ' . $record['section'] : '' ) ); ?></td>
						<td><?php echo esc_html( $record['academic_year'] ); ?></td>
						<td><?php echo esc_html( $record['guardian_name'] ); ?></td>
						<td><?php echo esc_html( $record['guardian_phone'] ); ?></td>
						<td><span class="dashicons dashicons-marker"></span><?php echo esc_html( ucfirst( $record['status'] ) ); ?></td>
						<td>
							<?php if ( 'pending' === $record['status'] || 'active' === $record['status'] ) : ?>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
									<input type="hidden" name="action" value="wpsf_update_student_status">
									<input type="hidden" name="student_id" value="<?php echo esc_attr( $record['id'] ); ?>">
									<?php wp_nonce_field( 'wpsf_update_student_' . $record['id'], 'wpsf_student_nonce' ); ?>
									<?php if ( 'pending' === $record['status'] ) : ?>
										<input type="hidden" name="student_status" value="active">
										<input type="text" name="admission_number" maxlength="50" placeholder="<?php esc_attr_e( 'Admission no. (optional)', 'wp-school-fees' ); ?>" aria-label="<?php esc_attr_e( 'Admission number', 'wp-school-fees' ); ?>">
										<button class="button button-primary" type="submit"><?php esc_html_e( 'Approve', 'wp-school-fees' ); ?></button>
									<?php else : ?>
										<input type="hidden" name="student_status" value="inactive">
										<button class="button" type="submit"><?php esc_html_e( 'Archive', 'wp-school-fees' ); ?></button>
									<?php endif; ?>
								</form>
							<?php else : ?>
								&mdash;
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; else : ?>
					<tr><td colspan="8"><?php esc_html_e( 'No student registrations found yet.', 'wp-school-fees' ); ?></td></tr>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	/**
	 * Render fee head setup and list.
	 *
	 * @return void
	 */
	public function render_fee_setup() {
		global $wpdb;
		$table   = WPSF_Database::table( 'fee_heads' );
		$records = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY name ASC", ARRAY_A );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Fee Setup', 'wp-school-fees' ); ?></h1>
			<h2><?php esc_html_e( 'Add a fee head', 'wp-school-fees' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width:650px;background:#fff;border:1px solid #c3c4c7;padding:16px;">
				<input type="hidden" name="action" value="wpsf_add_fee_head">
				<?php wp_nonce_field( 'wpsf_add_fee_head', 'wpsf_fee_head_nonce' ); ?>
				<p><label for="wpsf_fee_name"><?php esc_html_e( 'Fee name', 'wp-school-fees' ); ?></label><br><input class="regular-text" id="wpsf_fee_name" name="name" type="text" required maxlength="120"></p>
				<p><label for="wpsf_fee_code"><?php esc_html_e( 'Code (optional)', 'wp-school-fees' ); ?></label><br><input class="regular-text" id="wpsf_fee_code" name="code" type="text" maxlength="40" placeholder="TUITION"></p>
				<p><label for="wpsf_fee_description"><?php esc_html_e( 'Description', 'wp-school-fees' ); ?></label><br><textarea class="large-text" id="wpsf_fee_description" name="description" rows="2"></textarea></p>
				<p><label><input type="checkbox" name="is_mandatory" value="1" checked> <?php esc_html_e( 'Mandatory fee', 'wp-school-fees' ); ?></label></p>
				<?php submit_button( __( 'Add fee head', 'wp-school-fees' ), 'primary', 'submit', false ); ?>
			</form>
			<h2><?php esc_html_e( 'Existing fee heads', 'wp-school-fees' ); ?></h2>
			<table class="widefat striped">
				<thead><tr><th><?php esc_html_e( 'Name', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Code', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Mandatory', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Status', 'wp-school-fees' ); ?></th></tr></thead>
				<tbody>
				<?php if ( $records ) : foreach ( $records as $record ) : ?>
					<tr><td><?php echo esc_html( $record['name'] ); ?></td><td><code><?php echo esc_html( $record['code'] ); ?></code></td><td><?php echo $record['is_mandatory'] ? esc_html__( 'Yes', 'wp-school-fees' ) : esc_html__( 'No', 'wp-school-fees' ); ?></td><td><?php echo esc_html( ucfirst( $record['status'] ) ); ?></td></tr>
				<?php endforeach; else : ?>
					<tr><td colspan="4"><?php esc_html_e( 'No fee heads configured.', 'wp-school-fees' ); ?></td></tr>
				<?php endif; ?>
				</tbody>
			</table>
			<p><?php esc_html_e( 'Fee structures and invoice creation are available through the authenticated REST API in this initial development release.', 'wp-school-fees' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Approve a pending registration or archive an active student.
	 *
	 * @return void
	 */
	public function handle_update_student_status() {
		if ( ! current_user_can( 'wpsf_manage_students' ) ) {
			wp_die( esc_html__( 'You are not allowed to manage students.', 'wp-school-fees' ), 403 );
		}

		$student_id = isset( $_POST['student_id'] ) ? absint( $_POST['student_id'] ) : 0;
		check_admin_referer( 'wpsf_update_student_' . $student_id, 'wpsf_student_nonce' );

		$status = isset( $_POST['student_status'] ) ? sanitize_key( wp_unslash( $_POST['student_status'] ) ) : '';
		if ( ! $student_id || ! in_array( $status, array( 'active', 'inactive' ), true ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=wpsf-students&wpsf_student=invalid' ) );
			exit;
		}

		global $wpdb;
		$table = WPSF_Database::table( 'students' );
		$student = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM {$table} WHERE id = %d", $student_id ), ARRAY_A );
		if ( ! $student ) {
			wp_safe_redirect( admin_url( 'admin.php?page=wpsf-students&wpsf_student=missing' ) );
			exit;
		}

		$update = array(
			'status'     => $status,
			'updated_at' => current_time( 'mysql' ),
		);
		$admission_number = isset( $_POST['admission_number'] ) ? sanitize_text_field( wp_unslash( $_POST['admission_number'] ) ) : '';
		if ( 'active' === $status && '' !== $admission_number ) {
			$duplicate = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT id FROM {$table} WHERE admission_number = %s AND id <> %d LIMIT 1",
					$admission_number,
					$student_id
				)
			);
			if ( $duplicate ) {
				wp_safe_redirect( admin_url( 'admin.php?page=wpsf-students&wpsf_student=duplicate' ) );
				exit;
			}
			$update['admission_number'] = $admission_number;
		}

		$updated = $wpdb->update( $table, $update, array( 'id' => $student_id ) );
		if ( false === $updated ) {
			wp_safe_redirect( admin_url( 'admin.php?page=wpsf-students&wpsf_student=error' ) );
			exit;
		}

		WPSF_Database::audit( 'student_status_changed', 'student', $student_id, array( 'status' => $status ) );
		wp_safe_redirect( admin_url( 'admin.php?page=wpsf-students&wpsf_student=updated' ) );
		exit;
	}

	/**
	 * Add a fee head from the admin form.
	 *
	 * @return void
	 */
	public function handle_add_fee_head() {
		if ( ! current_user_can( 'wpsf_manage_fees' ) ) {
			wp_die( esc_html__( 'You are not allowed to manage fee heads.', 'wp-school-fees' ), 403 );
		}

		check_admin_referer( 'wpsf_add_fee_head', 'wpsf_fee_head_nonce' );

		$name        = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$code        = isset( $_POST['code'] ) ? strtoupper( sanitize_key( wp_unslash( $_POST['code'] ) ) ) : '';
		$description = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';
		$mandatory   = isset( $_POST['is_mandatory'] ) ? 1 : 0;

		if ( '' === $name ) {
			wp_safe_redirect( add_query_arg( 'wpsf_fee', 'invalid', admin_url( 'admin.php?page=wpsf-fees' ) ) );
			exit;
		}

		if ( '' === $code ) {
			$code = strtoupper( sanitize_key( sanitize_title( $name ) ) );
		}

		global $wpdb;
		$now = current_time( 'mysql' );
		$wpdb->insert(
			WPSF_Database::table( 'fee_heads' ),
			array(
				'name'         => $name,
				'code'         => substr( $code, 0, 40 ),
				'description'  => $description,
				'is_mandatory' => $mandatory,
				'status'       => 'active',
				'created_at'   => $now,
				'updated_at'   => $now,
			)
		);

		if ( false === $wpdb->insert_id ) {
			wp_safe_redirect( add_query_arg( 'wpsf_fee', 'error', admin_url( 'admin.php?page=wpsf-fees' ) ) );
			exit;
		}

		WPSF_Database::audit( 'fee_head_created', 'fee_head', (int) $wpdb->insert_id );
		wp_safe_redirect( add_query_arg( 'wpsf_fee', 'created', admin_url( 'admin.php?page=wpsf-fees' ) ) );
		exit;
	}

	/**
	 * Render invoices.
	 *
	 * @return void
	 */
	public function render_invoices() {
		global $wpdb;
		$invoices = WPSF_Database::table( 'invoices' );
		$students = WPSF_Database::table( 'students' );
		$records  = $wpdb->get_results( "SELECT i.*, s.first_name, s.last_name, s.admission_number, s.registration_number FROM {$invoices} i LEFT JOIN {$students} s ON s.id = i.student_id ORDER BY i.id DESC LIMIT 100", ARRAY_A );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Fee Invoices', 'wp-school-fees' ); ?></h1>
			<table class="widefat striped">
				<thead><tr><th><?php esc_html_e( 'Invoice', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Student', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Academic year', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Due date', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Total', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Paid', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Status', 'wp-school-fees' ); ?></th></tr></thead>
				<tbody>
				<?php if ( $records ) : foreach ( $records as $record ) : ?>
					<tr>
						<td><?php echo esc_html( $record['invoice_number'] ); ?></td>
						<td><?php echo esc_html( trim( $record['first_name'] . ' ' . $record['last_name'] ) ); ?></td>
						<td><?php echo esc_html( $record['academic_year'] ); ?></td>
						<td><?php echo esc_html( $record['due_date'] ? $record['due_date'] : '—' ); ?></td>
						<td><?php echo esc_html( number_format_i18n( (float) $record['total_amount'], 2 ) ); ?></td>
						<td><?php echo esc_html( number_format_i18n( (float) $record['paid_amount'], 2 ) ); ?></td>
						<td><?php echo esc_html( ucfirst( $record['status'] ) ); ?></td>
					</tr>
				<?php endforeach; else : ?>
					<tr><td colspan="7"><?php esc_html_e( 'No invoices created yet.', 'wp-school-fees' ); ?></td></tr>
				<?php endif; ?>
				</tbody>
			</table>
			<p><?php esc_html_e( 'Create invoices using POST /wp-json/wpsf/v1/invoices with a School Fees Manager integration account.', 'wp-school-fees' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render payment records.
	 *
	 * @return void
	 */
	public function render_payments() {
		global $wpdb;
		$payments = WPSF_Database::table( 'payments' );
		$students = WPSF_Database::table( 'students' );
		$records  = $wpdb->get_results( "SELECT p.*, s.first_name, s.last_name FROM {$payments} p LEFT JOIN {$students} s ON s.id = p.student_id ORDER BY p.id DESC LIMIT 100", ARRAY_A );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Fee Payments', 'wp-school-fees' ); ?></h1>
			<table class="widefat striped">
				<thead><tr><th><?php esc_html_e( 'Receipt', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Student', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Date', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Amount', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Method', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Reference', 'wp-school-fees' ); ?></th></tr></thead>
				<tbody>
				<?php if ( $records ) : foreach ( $records as $record ) : ?>
					<tr>
						<td><?php echo esc_html( $record['receipt_number'] ); ?></td>
						<td><?php echo esc_html( trim( $record['first_name'] . ' ' . $record['last_name'] ) ); ?></td>
						<td><?php echo esc_html( $record['payment_date'] ); ?></td>
						<td><?php echo esc_html( number_format_i18n( (float) $record['amount'], 2 ) ); ?></td>
						<td><?php echo esc_html( ucfirst( str_replace( '_', ' ', $record['method'] ) ) ); ?></td>
						<td><?php echo esc_html( $record['transaction_reference'] ); ?></td>
					</tr>
				<?php endforeach; else : ?>
					<tr><td colspan="6"><?php esc_html_e( 'No payments recorded yet.', 'wp-school-fees' ); ?></td></tr>
				<?php endif; ?>
				</tbody>
			</table>
			<p><?php esc_html_e( 'Record payments using POST /wp-json/wpsf/v1/payments. Payments are allocated to invoices in a database transaction.', 'wp-school-fees' ); ?></p>
		</div>
		<?php
	}
}
