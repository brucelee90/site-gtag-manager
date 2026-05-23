<?php
/**
 * Runtime environment helpers for Site Gtag Manager.
 *
 * @package Site_Gtag_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function site_gtag_manager_normalize_host( $host ) {
	$host = trim( strtolower( (string) $host ) );

	if ( '' === $host ) {
		return '';
	}

	$host = preg_replace( '#^https?://#', '', $host );
	$host = preg_replace( '#/.*$#', '', $host );
	$host = rtrim( $host, '/' );
	$host = preg_replace( '#^www\.#', '', $host );

	return $host;
}

function site_gtag_manager_get_current_host() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );

	if ( ! is_string( $host ) ) {
		return '';
	}

	return site_gtag_manager_normalize_host( $host );
}

function site_gtag_manager_is_production( $settings = null ) {
	$settings          = is_array( $settings ) ? wp_parse_args( $settings, site_gtag_manager_get_settings_defaults() ) : site_gtag_manager_get_settings();
	$current_host      = site_gtag_manager_get_current_host();
	$production_domain = site_gtag_manager_normalize_host( $settings['production_domain'] );

	if ( '' === $current_host || '' === $production_domain ) {
		return false;
	}

	return $current_host === $production_domain;
}

function site_gtag_manager_should_output_tracking( $settings = null ) {
	$settings = is_array( $settings ) ? wp_parse_args( $settings, site_gtag_manager_get_settings_defaults() ) : site_gtag_manager_get_settings();

	if ( '' === $settings['measurement_id'] ) {
		return false;
	}

	if ( 'all_environments' === $settings['tracking_scope'] ) {
		return true;
	}

	return site_gtag_manager_is_production( $settings );
}

function site_gtag_manager_should_output_verification( $settings = null ) {
	$settings = is_array( $settings ) ? wp_parse_args( $settings, site_gtag_manager_get_settings_defaults() ) : site_gtag_manager_get_settings();

	if ( '' === $settings['site_verification'] ) {
		return false;
	}

	if ( 'all_environments' === $settings['verification_scope'] ) {
		return true;
	}

	return site_gtag_manager_is_production( $settings );
}
