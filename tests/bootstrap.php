<?php
declare(strict_types=1);

define( 'ABSPATH', __DIR__ . '/../' );

$GLOBALS['site_gtag_manager_test_home_url']        = 'https://example.com';
$GLOBALS['site_gtag_manager_test_options']         = array();
$GLOBALS['site_gtag_manager_test_settings_errors'] = array();

function __( string $text, string $domain = '' ): string {
	return $text;
}

function esc_html__( string $text, string $domain = '' ): string {
	return $text;
}

function add_action( string $hook, callable|string $callback, int $priority = 10, int $accepted_args = 1 ): void {
}

function add_settings_error( string $setting, string $code, string $message, string $type = 'error' ): void {
	$GLOBALS['site_gtag_manager_test_settings_errors'][] = compact( 'setting', 'code', 'message', 'type' );
}

function get_option( string $option, mixed $default = false ): mixed {
	return $GLOBALS['site_gtag_manager_test_options'][ $option ] ?? $default;
}

function home_url(): string {
	return $GLOBALS['site_gtag_manager_test_home_url'];
}

function sanitize_text_field( string $text ): string {
	$text = strip_tags( $text );
	$text = preg_replace( '/[\r\n\t ]+/', ' ', $text );

	return trim( (string) $text );
}

function wp_parse_args( array|object|string $args, array $defaults = array() ): array {
	if ( is_object( $args ) ) {
		$args = get_object_vars( $args );
	}

	if ( ! is_array( $args ) ) {
		parse_str( (string) $args, $args );
	}

	return array_merge( $defaults, $args );
}

function wp_parse_url( string $url, int $component = -1 ): string|array|int|null|false {
	return parse_url( $url, $component );
}

require_once __DIR__ . '/../includes/settings.php';
require_once __DIR__ . '/../includes/environment.php';
