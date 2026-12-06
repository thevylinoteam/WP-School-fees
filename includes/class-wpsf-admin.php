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
		add_action( 'admin_post_wpsf_admin_create', array( $this, 'handle_admin_create' ) );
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

		add_submenu_page( 'wpsf-dashboard', __( 'Academic Setup', 'wp-school-fees' ), __( 'Academic Setup', 'wp-school-fees' ), 'wpsf_view_academics', 'wpsf-academics', array( $this, 'render_academic_setup' ) );
		add_submenu_page( 'wpsf-dashboard', __( 'Students', 'wp-school-fees' ), __( 'Students', 'wp-school-fees' ), 'wpsf_view_students', 'wpsf-students', array( $this, 'render_students' ) );
		add_submenu_page( 'wpsf-dashboard', __( 'Fee Setup', 'wp-school-fees' ), __( 'Fee Setup', 'wp-school-fees' ), 'wpsf_view_fees', 'wpsf-fees', array( $this, 'render_fee_setup' ) );
		add_submenu_page( 'wpsf-dashboard', __( 'Invoices', 'wp-school-fees' ), __( 'Invoices', 'wp-school-fees' ), 'wpsf_view_invoices', 'wpsf-invoices', array( $this, 'render_invoices' ) );
		add_submenu_page( 'wpsf-dashboard', __( 'Payments', 'wp-school-fees' ), __( 'Payments', 'wp-school-fees' ), 'wpsf_view_payments', 'wpsf-payments', array( $this, 'render_payments' ) );
	}


	/**
	 * Academic session and class setup.
	 *
	 * @return void
	 */
	public function render_academic_setup() {
		global $wpdb;
		$sessions = WPSF_Database::table( 'academic_sessions' );
		$classes = WPSF_Database::table( 'classes' );
		$session_rows = $wpdb->get_results( "SELECT * FROM {$sessions} ORDER BY start_date DESC LIMIT 100", ARRAY_A );
		$class_rows = $wpdb->get_results( "SELECT c.*, s.status AS session_status FROM {$classes} c LEFT JOIN {$sessions} s ON s.academic_year = c.academic_year ORDER BY c.academic_year DESC, c.class_name, c.section LIMIT 200", ARRAY_A );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Academic Setup', 'wp-school-fees' ); ?></h1>
			<p><?php esc_html_e( 'Create academic sessions first, then configure classes and sections. Student registration can use these records and respect the seat capacity.', 'wp-school-fees' ); ?></p>
			<?php $this->render_create_form( 'academic-sessions' ); ?>
			<h2><?php esc_html_e( 'Academic sessions', 'wp-school-fees' ); ?></h2>
			<table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Academic year', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Start', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'End', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Status', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Current', 'wp-school-fees' ); ?></th></tr></thead><tbody>
			<?php if ( $session_rows ) : foreach ( $session_rows as $row ) : ?>
				<tr><td><?php echo esc_html( $row['academic_year'] ); ?></td><td><?php echo esc_html( $row['start_date'] ); ?></td><td><?php echo esc_html( $row['end_date'] ); ?></td><td><?php echo esc_html( ucfirst( $row['status'] ) ); ?></td><td><?php echo $row['is_current'] ? esc_html__( 'Yes', 'wp-school-fees' ) : esc_html__( 'No', 'wp-school-fees' ); ?></td></tr>
			<?php endforeach; else : ?><tr><td colspan="5"><?php esc_html_e( 'No academic sessions configured.', 'wp-school-fees' ); ?></td></tr><?php endif; ?>
			</tbody></table>
			<?php $this->render_create_form( 'classes' ); ?>
			<h2><?php esc_html_e( 'Classes and sections', 'wp-school-fees' ); ?></h2>
			<table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Class', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Section', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Academic year', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Capacity', 'wp-school-fees' ); ?></th><th><?php esc_html_e( 'Status', 'wp-school-fees' ); ?></th></tr></thead><tbody>
			<?php if ( $class_rows ) : foreach ( $class_rows as $row ) : ?>
				<tr><td><?php echo esc_html( $row['class_name'] ); ?></td><td><?php echo esc_html( $row['section'] ? $row['section'] : '—' ); ?></td><td><?php echo esc_html( $row['academic_year'] ); ?></td><td><?php echo (int) $row['capacity'] ? esc_html( number_format_i18n( (int) $row['capacity'] ) ) : esc_html__( 'Unlimited', 'wp-school-fees' ); ?></td><td><?php echo esc_html( ucfirst( $row['status'] ) ); ?></td></tr>
			<?php endforeach; else : ?><tr><td colspan="5"><?php esc_html_e( 'No classes configured.', 'wp-school-fees' ); ?></td></tr><?php endif; ?>
			</tbody></table>
		</div>
		<?php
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
			<?php $this->render_create_form( 'students' ); ?>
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
							<?php if ( current_user_can( 'wpsf_manage_students' ) && in_array( $record['status'], array( 'pending', 'active' ), true ) ) : ?>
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
			<?php $this->render_create_form( 'fee-structures' ); ?>
			<?php if ( current_user_can( 'wpsf_manage_fees' ) ) : ?>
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
			<?php endif; ?>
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
			<?php $this->render_structures(); ?>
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
			wp_die( esc_html__( 'You are not allowed to manage students.', 'wp-school-fees' ), '', array( 'response' => 403 ) );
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
			wp_die( esc_html__( 'You are not allowed to manage fee heads.', 'wp-school-fees' ), '', array( 'response' => 403 ) );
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
		$inserted = $wpdb->insert(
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

		if ( false === $inserted ) {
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
			<?php $this->render_create_form( 'invoices' ); ?>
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
			<?php $this->render_create_form( 'payments' ); ?>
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

	/** Admin entry forms use the same capability-checked REST business logic. */
	private function create_config() {
		return array(
			'students' => array( 'wpsf_manage_students', 'wpsf-students', 'Add student', array(
				'first_name' => array( 'First name', 'text', true ), 'last_name' => array( 'Last name', 'text', false ),
				'admission_number' => array( 'Admission number', 'text', false ), 'class_id' => array( 'Class / section', 'class_record', true ),
				'guardian_name' => array( 'Guardian name', 'text', true ), 'guardian_phone' => array( 'Guardian phone', 'tel', true ),
				'guardian_email' => array( 'Guardian email', 'email', false ), 'date_of_birth' => array( 'Date of birth', 'date', false ),
			) ),
			'academic-sessions' => array( 'wpsf_manage_academics', 'wpsf-academics', 'Add academic session', array(
				'academic_year' => array( 'Academic year (e.g. 2026-27)', 'text', true ),
				'start_date' => array( 'Start date', 'date', true ), 'end_date' => array( 'End date', 'date', true ),
				'is_current' => array( 'Set as current session', 'checkbox', false ),
			) ),
			'classes' => array( 'wpsf_manage_academics', 'wpsf-academics', 'Add class / section', array(
				'class_name' => array( 'Class name', 'text', true ), 'section' => array( 'Section (optional)', 'text', false ),
				'academic_year' => array( 'Academic session', 'academic_session', true ),
				'capacity' => array( 'Seat capacity (0 = unlimited)', 'integer', false ),
			) ),
			'fee-structures' => array( 'wpsf_manage_fees', 'wpsf-fees', 'Add class fee structure', array(
				'fee_head_id' => array( 'Fee head', 'fee_head', true ), 'class_name' => array( 'Class', 'text', true ),
				'academic_year' => array( 'Academic year', 'text', true ), 'amount' => array( 'Amount', 'money', true ),
				'frequency' => array( 'Frequency', array( 'monthly', 'quarterly', 'half_yearly', 'annual', 'one_time' ), true ),
				'due_date' => array( 'Due date', 'date', false ),
			) ),
			'invoices' => array( 'wpsf_manage_invoices', 'wpsf-invoices', 'Create invoice', array(
				'student_id' => array( 'Student', 'student', true ), 'fee_head_id' => array( 'Fee head', 'fee_head', true ),
				'description' => array( 'Description', 'text', true ), 'amount' => array( 'Amount', 'money', true ),
				'due_date' => array( 'Due date', 'date', false ), 'discount_amount' => array( 'Discount', 'money_optional', false ),
				'late_fee_amount' => array( 'Late fee', 'money_optional', false ),
			) ),
			'payments' => array( 'wpsf_manage_payments', 'wpsf-payments', 'Record payment', array(
				'invoice_id' => array( 'Outstanding invoice', 'invoice', true ), 'amount' => array( 'Amount', 'money', true ),
				'method' => array( 'Method', array( 'cash', 'bank_transfer', 'cheque', 'card', 'upi', 'online', 'other' ), true ),
				'transaction_reference' => array( 'Transaction reference', 'text', false ), 'payment_date' => array( 'Payment date', 'date', false ),
			) ),
		);
	}
	private function render_create_form( $kind ) {
		$config = $this->create_config()[ $kind ];
		$notice = isset( $_GET['wpsf_result'] ) && is_string( $_GET['wpsf_result'] ) ? sanitize_key( wp_unslash( $_GET['wpsf_result'] ) ) : '';
		if ( 'created' === $notice || 'failed' === $notice ) {
			$success = 'created' === $notice;
			printf( '<div class="notice notice-%s"><p>%s</p></div>', $success ? 'success' : 'error', esc_html( $success ? __( 'Record saved.', 'wp-school-fees' ) : __( 'Record could not be saved. Check values, duplicates and outstanding balance.', 'wp-school-fees' ) ) );
		}
		if ( ! current_user_can( $config[0] ) ) {
			return;
		}
		?>
		<details class="card" style="max-width:760px;margin:16px 0;padding:16px;">
			<summary><strong><?php echo esc_html( $config[2] ); ?></strong></summary>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wpsf_admin_create">
				<input type="hidden" name="kind" value="<?php echo esc_attr( $kind ); ?>">
				<?php wp_nonce_field( 'wpsf_create_' . $kind ); ?>
				<?php foreach ( $config[3] as $name => $field ) : ?>
					<p><label for="wpsf-<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $field[0] ); ?></label><br>
					<?php $this->render_create_field( $name, $field[1], $field[2] ); ?></p>
				<?php endforeach; ?>
				<?php submit_button( $config[2], 'primary', 'submit', false ); ?>
			</form>
		</details>
		<?php
	}

	private function render_create_field( $name, $type, $required ) {
		global $wpdb;
		$options = null;
		if ( 'checkbox' === $type ) {
			printf( '<label><input id="wpsf-%1$s" name="%1$s" type="checkbox" value="1"> %2$s</label>', esc_attr( $name ), esc_html__( 'Yes', 'wp-school-fees' ) );
			return;
		}
		if ( is_array( $type ) ) {
			$options = array_combine( $type, array_map( static function ( $value ) { return ucwords( str_replace( '_', ' ', $value ) ); }, $type ) );
		} elseif ( 'fee_head' === $type && current_user_can( 'wpsf_view_fees' ) ) {
			$table = WPSF_Database::table( 'fee_heads' );
			$options = $wpdb->get_results( "SELECT id, name AS label FROM {$table} WHERE status = 'active' ORDER BY name LIMIT 500", OBJECT_K );
			$options = array_map( static function ( $row ) { return $row->label; }, $options ?: array() );
		} elseif ( 'student' === $type && current_user_can( 'wpsf_view_students' ) ) {
			$table = WPSF_Database::table( 'students' );
			$options = $wpdb->get_results( "SELECT id, CONCAT(first_name, ' ', last_name, ' (', registration_number, ')') AS label FROM {$table} WHERE status = 'active' ORDER BY id DESC LIMIT 500", OBJECT_K );
			$options = array_map( static function ( $row ) { return $row->label; }, $options ?: array() );
		} elseif ( 'invoice' === $type && current_user_can( 'wpsf_view_invoices' ) ) {
			$table = WPSF_Database::table( 'invoices' );
			$options = $wpdb->get_results( "SELECT id, CONCAT(invoice_number, ' | Balance: ', total_amount - paid_amount) AS label FROM {$table} WHERE status IN ('pending','partial','overdue') AND total_amount > paid_amount ORDER BY id DESC LIMIT 500", OBJECT_K );
			$options = array_map( static function ( $row ) { return $row->label; }, $options ?: array() );
		} elseif ( 'academic_session' === $type && current_user_can( 'wpsf_view_academics' ) ) {
			$table = WPSF_Database::table( 'academic_sessions' );
			$options = $wpdb->get_results( "SELECT academic_year AS id, academic_year AS label FROM {$table} WHERE status = 'active' ORDER BY start_date DESC LIMIT 100", OBJECT_K );
			$options = array_map( static function ( $row ) { return $row->label; }, $options ?: array() );
		} elseif ( 'class_record' === $type && current_user_can( 'wpsf_view_academics' ) ) {
			$table = WPSF_Database::table( 'classes' );
			$sessions = WPSF_Database::table( 'academic_sessions' );
			$options = $wpdb->get_results( "SELECT c.id, CONCAT(c.class_name, IF(c.section = '', '', CONCAT(' - ', c.section)), ' (', c.academic_year, ')') AS label FROM {$table} c INNER JOIN {$sessions} s ON s.academic_year = c.academic_year WHERE c.status = 'active' AND s.status = 'active' ORDER BY c.academic_year DESC, c.class_name, c.section LIMIT 500", OBJECT_K );
			$options = array_map( static function ( $row ) { return $row->label; }, $options ?: array() );
		} elseif ( in_array( $type, array( 'fee_head', 'student', 'invoice', 'academic_session', 'class_record' ), true ) ) {
			$options = array();
		}
		if ( is_array( $options ) ) {
			printf( '<select id="wpsf-%1$s" name="%1$s" %2$s><option value="">%3$s</option>', esc_attr( $name ), $required ? 'required' : '', esc_html__( 'Select', 'wp-school-fees' ) );
			foreach ( $options as $id => $label ) {
				printf( '<option value="%s">%s</option>', esc_attr( $id ), esc_html( $label ) );
			}
			echo '</select>';
			return;
		}
		$money = in_array( $type, array( 'money', 'money_optional' ), true );
		$integer = 'integer' === $type;
		printf( '<input class="regular-text" id="wpsf-%1$s" name="%1$s" type="%2$s" %3$s %4$s>', esc_attr( $name ), esc_attr( $money || $integer ? 'number' : $type ), $required ? 'required' : '', $money ? 'step="0.01" min="0" max="9999999999"' : ( $integer ? 'step="1" min="0" max="100000"' : 'maxlength="120"' ) );
	}
	private function render_structures() {
		global $wpdb;
		$table = WPSF_Database::table( 'fee_structures' );
		$heads = WPSF_Database::table( 'fee_heads' );
		$rows = $wpdb->get_results( "SELECT f.*, h.name FROM {$table} f LEFT JOIN {$heads} h ON h.id = f.fee_head_id ORDER BY f.id DESC LIMIT 100", ARRAY_A );
		echo '<h2>' . esc_html__( 'Class fee structures', 'wp-school-fees' ) . '</h2><table class="widefat striped"><thead><tr>';
		foreach ( array( 'Fee', 'Class', 'Year', 'Amount', 'Frequency', 'Due date' ) as $label ) {
			echo '<th>' . esc_html( $label ) . '</th>';
		}
		echo '</tr></thead><tbody>';
		foreach ( $rows ?: array() as $row ) {
			echo '<tr>';
			foreach ( array( 'name', 'class_name', 'academic_year', 'amount', 'frequency', 'due_date' ) as $key ) {
				echo '<td>' . esc_html( (string) $row[$key] ) . '</td>';
			}
			echo '</tr>';
		}
		if ( ! $rows ) {
			echo '<tr><td colspan="6">' . esc_html__( 'No fee structures.', 'wp-school-fees' ) . '</td></tr>';
		}
		echo '</tbody></table>';
	}

	public function handle_admin_create() {
		$kind = isset( $_POST['kind'] ) && is_string( $_POST['kind'] ) ? sanitize_key( wp_unslash( $_POST['kind'] ) ) : '';
		$configs = $this->create_config();
		if ( ! isset( $configs[$kind] ) || ! current_user_can( $configs[$kind][0] ) ) {
			wp_die( esc_html__( 'Not allowed.', 'wp-school-fees' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'wpsf_create_' . $kind );
		$config = $configs[$kind];
		$data = array();
		foreach ( $config[3] as $name => $field ) {
			if ( isset( $_POST[$name] ) && is_string( $_POST[$name] ) ) {
				$value = sanitize_text_field( wp_unslash( $_POST[$name] ) );
				if ( '' !== $value ) {
					$data[$name] = $value;
				}
			}
		}
		if ( 'academic-sessions' === $kind ) {
			$data['is_current'] = isset( $_POST['is_current'] ) ? 1 : 0;
		}
		if ( 'invoices' === $kind ) {
			$data['items'] = array( array( 'fee_head_id' => absint( $data['fee_head_id'] ?? 0 ), 'description' => $data['description'] ?? '', 'amount' => $data['amount'] ?? '' ) );
		} elseif ( 'payments' === $kind ) {
			global $wpdb;
			$table = WPSF_Database::table( 'invoices' );
			$id = absint( $data['invoice_id'] ?? 0 );
			$data['student_id'] = (int) $wpdb->get_var( $wpdb->prepare( "SELECT student_id FROM {$table} WHERE id = %d", $id ) );
			$data['allocations'] = array( array( 'invoice_id' => $id, 'amount' => $data['amount'] ?? '' ) );
		}
		$request = new WP_REST_Request( 'POST', '/wpsf/v1/' . $kind );
		$request->set_body_params( $data );
		$response = rest_do_request( $request );
		$ok = 201 === $response->get_status();
		wp_safe_redirect( add_query_arg( array( 'page' => $config[1], 'wpsf_result' => $ok ? 'created' : 'failed' ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
