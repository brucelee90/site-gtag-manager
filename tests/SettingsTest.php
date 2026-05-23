<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SettingsTest extends TestCase {
	protected function setUp(): void {
		$GLOBALS['site_gtag_manager_test_settings_errors'] = array();
	}

	public function test_sanitize_scope_falls_back_to_production_only(): void {
		self::assertSame( 'production_only', site_gtag_manager_sanitize_scope( 'invalid-scope' ) );
	}

	public function test_sanitize_settings_normalizes_valid_values(): void {
		$sanitized = site_gtag_manager_sanitize_settings(
			array(
				'measurement_id'     => 'g-test123',
				'site_verification'  => ' verify-token ',
				'production_domain'  => 'https://www.example.com/path',
				'tracking_scope'     => 'all_environments',
				'verification_scope' => 'production_only',
			)
		);

		self::assertSame( 'G-TEST123', $sanitized['measurement_id'] );
		self::assertSame( 'verify-token', $sanitized['site_verification'] );
		self::assertSame( 'example.com', $sanitized['production_domain'] );
		self::assertSame( 'all_environments', $sanitized['tracking_scope'] );
		self::assertSame( 'production_only', $sanitized['verification_scope'] );
		self::assertSame( array(), $GLOBALS['site_gtag_manager_test_settings_errors'] );
	}

	public function test_sanitize_settings_rejects_invalid_measurement_id(): void {
		$sanitized = site_gtag_manager_sanitize_settings(
			array(
				'measurement_id' => 'UA-12345',
			)
		);

		self::assertSame( '', $sanitized['measurement_id'] );
		self::assertCount( 1, $GLOBALS['site_gtag_manager_test_settings_errors'] );
		self::assertSame(
			'site_gtag_manager_invalid_measurement_id',
			$GLOBALS['site_gtag_manager_test_settings_errors'][0]['code']
		);
	}
}
