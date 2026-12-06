<?php
/**
 * Public student registration form.
 *
 * @package WPSchoolFees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPSF_Public_Registration {

	/**
	 * Register shortcode and form handlers.
	 *
	 * @return void
	 */
	public function init() {
		add_shortcode( 'wpsf_student_registration', array( $this, 'render_form' ) );
		add_action( 'admin_post_nopriv_wpsf_register_student', array( $this, 'handle_submission' ) );
		add_action( 'admin_post_wpsf_register_student', array( $this, 'handle_submission' ) );
	}

	/**
	 * Render the student registration form.
	 *
	 * @return string
	 */
	public function render_form() {
		$status  = isset( $_GET['wpsf_registration'] ) ? sanitize_key( wp_unslash( $_GET['wpsf_registration'] ) ) : '';
		$message = '';

		if ( 'success' === $status ) {
			$message = '<div class="wpsf-notice wpsf-notice-success" role="status">' . esc_html__( 'Your registration has been received. The school will review the details.', 'wp-school-fees' ) . '</div>';
		} elseif ( 'error' === $status ) {
			$message = '<div class="wpsf-notice wpsf-notice-error" role="alert">' . esc_html__( 'We could not submit the registration. Please check the required fields and try again.', 'wp-school-fees' ) . '</div>';
		}

		global $wpdb;
		$classes_table = WPSF_Database::table( 'classes' );
		$sessions_table = WPSF_Database::table( 'academic_sessions' );
		$students_table = WPSF_Database::table( 'students' );
		$available_classes = $wpdb->get_results( "SELECT c.id, c.class_name, c.section, c.academic_year FROM {$classes_table} c INNER JOIN {$sessions_table} s ON s.academic_year = c.academic_year WHERE c.status = 'active' AND s.status = 'active' AND (c.capacity = 0 OR (SELECT COUNT(*) FROM {$students_table} st WHERE st.class_id = c.id AND st.status IN ('pending','active')) < c.capacity) ORDER BY c.academic_year DESC, c.class_name, c.section", ARRAY_A );
		$has_active_classes = (bool) $wpdb->get_var( "SELECT COUNT(*) FROM {$classes_table} c INNER JOIN {$sessions_table} s ON s.academic_year = c.academic_year WHERE c.status = 'active' AND s.status = 'active'" );
		ob_start();
		?>
		<div class="wpsf-registration">
			<?php echo wp_kses_post( $message ); ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wpsf_register_student">
				<?php wp_nonce_field( 'wpsf_register_student', 'wpsf_nonce' ); ?>
				<p>
					<label for="wpsf_first_name"><?php esc_html_e( 'First name *', 'wp-school-fees' ); ?></label>
					<input id="wpsf_first_name" name="first_name" type="text" maxlength="100" required>
				</p>
				<p>
					<label for="wpsf_middle_name"><?php esc_html_e( 'Middle name', 'wp-school-fees' ); ?></label>
					<input id="wpsf_middle_name" name="middle_name" type="text" maxlength="100">
				</p>
				<p>
					<label for="wpsf_last_name"><?php esc_html_e( 'Last name', 'wp-school-fees' ); ?></label>
					<input id="wpsf_last_name" name="last_name" type="text" maxlength="100">
				</p>
				<p>
					<label for="wpsf_dob"><?php esc_html_e( 'Date of birth', 'wp-school-fees' ); ?></label>
					<input id="wpsf_dob" name="date_of_birth" type="date">
				</p>
				<p>
					<label for="wpsf_gender"><?php esc_html_e( 'Gender', 'wp-school-fees' ); ?></label>
					<select id="wpsf_gender" name="gender">
						<option value=""><?php esc_html_e( 'Select', 'wp-school-fees' ); ?></option>
						<option value="female"><?php esc_html_e( 'Female', 'wp-school-fees' ); ?></option>
						<option value="male"><?php esc_html_e( 'Male', 'wp-school-fees' ); ?></option>
						<option value="other"><?php esc_html_e( 'Other', 'wp-school-fees' ); ?></option>
						<option value="prefer_not_to_say"><?php esc_html_e( 'Prefer not to say', 'wp-school-fees' ); ?></option>
					</select>
				</p>
				<?php if ( $available_classes ) : ?>
					<p>
						<label for="wpsf_class_id"><?php esc_html_e( 'Class / section applying for *', 'wp-school-fees' ); ?></label>
						<select id="wpsf_class_id" name="class_id" required>
							<option value=""><?php esc_html_e( 'Select a class', 'wp-school-fees' ); ?></option>
							<?php foreach ( $available_classes as $class ) : ?>
								<option value="<?php echo esc_attr( $class['id'] ); ?>"><?php echo esc_html( $class['class_name'] . ( $class['section'] ? ' - ' . $class['section'] : '' ) . ' (' . $class['academic_year'] . ')' ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
				<?php elseif ( $has_active_classes ) : ?>
					<p><?php esc_html_e( 'No seats are currently available for online registration. Please contact the school office.', 'wp-school-fees' ); ?></p>
				<?php else : ?>
					<p>
						<label for="wpsf_class"><?php esc_html_e( 'Class applying for *', 'wp-school-fees' ); ?></label>
						<input id="wpsf_class" name="class_name" type="text" maxlength="100" required>
					</p>
					<p>
						<label for="wpsf_section"><?php esc_html_e( 'Preferred section', 'wp-school-fees' ); ?></label>
						<input id="wpsf_section" name="section" type="text" maxlength="50">
					</p>
					<p>
						<label for="wpsf_year"><?php esc_html_e( 'Academic year *', 'wp-school-fees' ); ?></label>
						<input id="wpsf_year" name="academic_year" type="text" maxlength="20" placeholder="2026-27" required>
					</p>
				<?php endif; ?>
				<p>
					<label for="wpsf_guardian"><?php esc_html_e( 'Parent / guardian name *', 'wp-school-fees' ); ?></label>
					<input id="wpsf_guardian" name="guardian_name" type="text" maxlength="150" required>
				</p>
				<p>
					<label for="wpsf_phone"><?php esc_html_e( 'Parent / guardian phone *', 'wp-school-fees' ); ?></label>
					<input id="wpsf_phone" name="guardian_phone" type="tel" maxlength="30" required>
				</p>
				<p>
					<label for="wpsf_email"><?php esc_html_e( 'Parent / guardian email', 'wp-school-fees' ); ?></label>
					<input id="wpsf_email" name="guardian_email" type="email" maxlength="190">
				</p>
				<p>
					<label for="wpsf_address"><?php esc_html_e( 'Address', 'wp-school-fees' ); ?></label>
					<textarea id="wpsf_address" name="address" rows="3"></textarea>
				</p>
				<p class="wpsf-honeypot" aria-hidden="true">
					<label for="wpsf_website"><?php esc_html_e( 'Leave this field empty', 'wp-school-fees' ); ?></label>
					<input id="wpsf_website" name="wpsf_website" type="text" tabindex="-1" autocomplete="off">
				</p>
				<p>
					<button type="submit"><?php esc_html_e( 'Submit registration', 'wp-school-fees' ); ?></button>
				</p>
			</form>
		</div>
		<style>
			.wpsf-registration .wpsf-honeypot { position:absolute !important; left:-9999px !important; width:1px !important; height:1px !important; overflow:hidden !important; }
			.wpsf-registration label { display:block; margin-bottom:5px; }
			.wpsf-registration input, .wpsf-registration select, .wpsf-registration textarea { box-sizing:border-box; max-width:100%; width:100%; }
			.wpsf-registration .wpsf-notice { padding:12px 14px; margin:0 0 16px; border-left:4px solid #2271b1; background:#f0f6fc; }
			.wpsf-registration .wpsf-notice-error { border-color:#b32d2e; background:#fcf0f1; }
		</style>
		<?php
		return ob_get_clean();
	}

	/**
	 * Process a public registration.
	 *
	 * @return void
	 */
	public function handle_submission() {
		if ( ! isset( $_POST['wpsf_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wpsf_nonce'] ) ), 'wpsf_register_student' ) ) {
			wp_die( esc_html__( 'The registration session expired. Please return to the form and try again.', 'wp-school-fees' ), 403 );
		}

		$referer = wp_get_referer();
		$target  = $referer ? $referer : home_url( '/' );

		if ( ! empty( $_POST['wpsf_website'] ) ) {
			wp_safe_redirect( add_query_arg( 'wpsf_registration', 'success', $target ) );
			exit;
		}

		$fields = array(
			'first_name'     => isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '',
			'middle_name'    => isset( $_POST['middle_name'] ) ? sanitize_text_field( wp_unslash( $_POST['middle_name'] ) ) : '',
			'last_name'      => isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '',
			'date_of_birth'  => isset( $_POST['date_of_birth'] ) ? sanitize_text_field( wp_unslash( $_POST['date_of_birth'] ) ) : '',
			'gender'         => isset( $_POST['gender'] ) ? sanitize_key( wp_unslash( $_POST['gender'] ) ) : '',
			'class_id'       => isset( $_POST['class_id'] ) ? absint( $_POST['class_id'] ) : 0,
			'class_name'     => isset( $_POST['class_name'] ) ? sanitize_text_field( wp_unslash( $_POST['class_name'] ) ) : '',
			'section'        => isset( $_POST['section'] ) ? sanitize_text_field( wp_unslash( $_POST['section'] ) ) : '',
			'academic_year'  => isset( $_POST['academic_year'] ) ? sanitize_text_field( wp_unslash( $_POST['academic_year'] ) ) : '',
			'guardian_name'  => isset( $_POST['guardian_name'] ) ? sanitize_text_field( wp_unslash( $_POST['guardian_name'] ) ) : '',
			'guardian_phone' => isset( $_POST['guardian_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['guardian_phone'] ) ) : '',
			'guardian_email' => isset( $_POST['guardian_email'] ) ? sanitize_email( wp_unslash( $_POST['guardian_email'] ) ) : '',
			'address'        => isset( $_POST['address'] ) ? sanitize_textarea_field( wp_unslash( $_POST['address'] ) ) : '',
		);

		if ( $fields['class_id'] ) {
			$classes_table = WPSF_Database::table( 'classes' );
			$sessions_table = WPSF_Database::table( 'academic_sessions' );
			$students_table = WPSF_Database::table( 'students' );
			$class = $wpdb->get_row( $wpdb->prepare( "SELECT c.* FROM {$classes_table} c INNER JOIN {$sessions_table} s ON s.academic_year = c.academic_year WHERE c.id = %d AND c.status = 'active' AND s.status = 'active'", $fields['class_id'] ), ARRAY_A );
			if ( ! $class ) {
				wp_safe_redirect( add_query_arg( 'wpsf_registration', 'error', $target ) );
				exit;
			}
			if ( (int) $class['capacity'] > 0 ) {
				$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$students_table} WHERE class_id = %d AND status IN ('pending','active')", $fields['class_id'] ) );
				if ( $count >= (int) $class['capacity'] ) {
					wp_safe_redirect( add_query_arg( 'wpsf_registration', 'error', $target ) );
					exit;
				}
			}
			$fields['class_name'] = $class['class_name'];
			$fields['section'] = $class['section'];
			$fields['academic_year'] = $class['academic_year'];
		} else {
			$active_classes = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$classes_table} c INNER JOIN {$sessions_table} s ON s.academic_year = c.academic_year WHERE c.status = 'active' AND s.status = 'active'" );
			if ( $active_classes > 0 ) {
				wp_safe_redirect( add_query_arg( 'wpsf_registration', 'error', $target ) );
				exit;
			}
		}

		$required = array( 'first_name', 'class_name', 'academic_year', 'guardian_name', 'guardian_phone' );
		foreach ( $required as $key ) {
			if ( '' === $fields[ $key ] ) {
				wp_safe_redirect( add_query_arg( 'wpsf_registration', 'error', $target ) );
				exit;
			}
		}

		if ( '' !== $fields['guardian_email'] && ! is_email( $fields['guardian_email'] ) ) {
			wp_safe_redirect( add_query_arg( 'wpsf_registration', 'error', $target ) );
			exit;
		}

		if ( '' !== $fields['date_of_birth'] ) {
			$birth_date = DateTime::createFromFormat( '!Y-m-d', $fields['date_of_birth'] );
			if ( ! $birth_date || $birth_date->format( 'Y-m-d' ) !== $fields['date_of_birth'] ) {
				wp_safe_redirect( add_query_arg( 'wpsf_registration', 'error', $target ) );
				exit;
			}
		}

		if ( ! in_array( $fields['gender'], array( '', 'female', 'male', 'other', 'prefer_not_to_say' ), true ) ) {
			$fields['gender'] = '';
		}

		global $wpdb;
		$now                = current_time( 'mysql' );
		$fields['date_of_birth'] = '' === $fields['date_of_birth'] ? null : $fields['date_of_birth'];
		$registration_number = 'REG-' . gmdate( 'Ymd' ) . '-' . strtoupper( wp_generate_password( 6, false, false ) );

		$inserted = $wpdb->insert(
			WPSF_Database::table( 'students' ),
			array(
				'registration_number' => $registration_number,
				'admission_number'    => null,
				'class_id'            => $fields['class_id'] ? $fields['class_id'] : null,
				'first_name'          => $fields['first_name'],
				'middle_name'         => $fields['middle_name'],
				'last_name'           => $fields['last_name'],
				'date_of_birth'       => $fields['date_of_birth'],
				'gender'              => $fields['gender'],
				'class_name'          => $fields['class_name'],
				'section'             => $fields['section'],
				'academic_year'       => $fields['academic_year'],
				'guardian_name'       => $fields['guardian_name'],
				'guardian_phone'      => $fields['guardian_phone'],
				'guardian_email'      => $fields['guardian_email'],
				'address'             => $fields['address'],
				'status'              => 'pending',
				'created_at'          => $now,
				'updated_at'          => $now,
			)
		);

		if ( false === $inserted ) {
			wp_safe_redirect( add_query_arg( 'wpsf_registration', 'error', $target ) );
			exit;
		}

		WPSF_Database::audit(
			'registration_submitted',
			'student',
			(int) $wpdb->insert_id,
			array( 'source' => 'public_form' )
		);

		wp_safe_redirect( add_query_arg( 'wpsf_registration', 'success', $target ) );
		exit;
	}
}
