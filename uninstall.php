<?php
/**
 * Uninstall handler.
 *
 * School, student and financial records are intentionally retained when the
 * plugin is uninstalled. Data deletion must be a separate, explicit,
 * administrator-controlled maintenance operation.
 *
 * @package WPSchoolFees
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Intentionally do not drop tables or delete plugin options here.
