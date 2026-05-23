<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class EnvironmentTest extends TestCase {
	protected function setUp(): void {
		$GLOBALS['site_gtag_manager_test_home_url'] = 'https://example.com';
	}

	public function test_normalize_host_removes_protocol_www_and_path(): void {
		self::assertSame(
			'example.com',
			site_gtag_manager_normalize_host( ' HTTPS://WWW.Example.com/shop/?x=1 ' )
		);
	}

	public function test_is_production_matches_normalized_host(): void {
		$GLOBALS['site_gtag_manager_test_home_url'] = 'https://www.example.com';

		self::assertTrue(
			site_gtag_manager_is_production(
				array(
					'production_domain' => 'example.com',
				)
			)
		);
	}

	public function test_should_output_tracking_only_on_production_by_default(): void {
		$GLOBALS['site_gtag_manager_test_home_url'] = 'https://staging.example.com';

		self::assertFalse(
			site_gtag_manager_should_output_tracking(
				array(
					'measurement_id'    => 'G-TEST123',
					'production_domain' => 'example.com',
				)
			)
		);
	}

	public function test_should_output_tracking_for_all_environments_when_enabled(): void {
		$GLOBALS['site_gtag_manager_test_home_url'] = 'https://staging.example.com';

		self::assertTrue(
			site_gtag_manager_should_output_tracking(
				array(
					'measurement_id'    => 'G-TEST123',
					'production_domain' => 'example.com',
					'tracking_scope'    => 'all_environments',
				)
			)
		);
	}

	public function test_should_output_verification_requires_token(): void {
		self::assertFalse(
			site_gtag_manager_should_output_verification(
				array(
					'production_domain' => 'example.com',
				)
			)
		);
	}
}
