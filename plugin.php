<?php
/**
 * Plugin Name: Site Gtag Manager
 * Description: Konfigurierbare Ausgabe von Google Tracking und Site Verification pro WordPress-Instanz.
 * Version: 1.0.0
 * Author: Lee Klopfers
 *
 * @package Site_Gtag_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$site_gtag_manager_includes = array(
	__DIR__ . '/includes/settings.php',
	__DIR__ . '/includes/environment.php',
	__DIR__ . '/includes/output.php',
);

foreach ( $site_gtag_manager_includes as $site_gtag_manager_include ) {
	require_once $site_gtag_manager_include;
}
