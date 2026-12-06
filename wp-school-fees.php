<?php
/**
 * Plugin Name: WP School Fees & Student Management
 * Description: Student registration, school fee structures, invoices, payments and reporting for WordPress.
 * Version: 0.2.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: wp-school-fees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WPSF_VERSION', '0.2.0' );
define( 'WPSF_FILE', __FILE__ );
define( 'WPSF_PATH', plugin_dir_path( __FILE__ ) );
define( 'WPSF_URL', plugin_dir_url( __FILE__ ) );

require_once WPSF_PATH . 'includes/class-wpsf-database.php';
require_once WPSF_PATH . 'includes/class-wpsf-capabilities.php';
require_once WPSF_PATH . 'includes/class-wpsf-activator.php';
require_once WPSF_PATH . 'includes/class-wpsf-public-registration.php';
require_once WPSF_PATH . 'includes/class-wpsf-rest-api.php';
require_once WPSF_PATH . 'includes/class-wpsf-admin.php';

register_activation_hook( __FILE__, array( 'WPSF_Activator', 'activate' ) );

add_action(
	'plugins_loaded',
	static function () {
		if ( get_option( 'wpsf_db_version' ) !== WPSF_VERSION ) {
			WPSF_Activator::install();
		}

		WPSF_Capabilities::add_roles();

		$registration = new WPSF_Public_Registration();
		$registration->init();

		$rest_api = new WPSF_REST_API();
		$rest_api->init();

		$admin = new WPSF_Admin();
		$admin->init();
	}
);
