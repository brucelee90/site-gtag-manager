<?php
/**
 * Admin settings for Site Gtag Manager.
 *
 * @package Site_Gtag_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function site_gtag_manager_get_settings_defaults() {
	return array(
		'measurement_id'     => '',
		'site_verification'  => '',
		'production_domain'  => '',
		'tracking_scope'     => 'production_only',
		'verification_scope' => 'production_only',
	);
}

function site_gtag_manager_get_settings() {
	$settings = get_option( 'site_gtag_manager_settings', array() );

	if ( ! is_array( $settings ) ) {
		$settings = array();
	}

	return wp_parse_args( $settings, site_gtag_manager_get_settings_defaults() );
}

function site_gtag_manager_get_scope_options() {
	return array(
		'production_only' => __( 'Nur Production', 'site-gtag-manager' ),
		'all_environments' => __( 'Alle Umgebungen', 'site-gtag-manager' ),
	);
}

function site_gtag_manager_register_settings() {
	register_setting(
		'site_gtag_manager',
		'site_gtag_manager_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'site_gtag_manager_sanitize_settings',
			'default'           => site_gtag_manager_get_settings_defaults(),
		)
	);

	add_settings_section(
		'site_gtag_manager_main_section',
		__( 'Tracking-Konfiguration', 'site-gtag-manager' ),
		'site_gtag_manager_render_settings_intro',
		'site_gtag_manager'
	);

	add_settings_field(
		'measurement_id',
		__( 'Google Measurement ID', 'site-gtag-manager' ),
		'site_gtag_manager_render_measurement_id_field',
		'site_gtag_manager',
		'site_gtag_manager_main_section'
	);

	add_settings_field(
		'site_verification',
		__( 'Google Site Verification', 'site-gtag-manager' ),
		'site_gtag_manager_render_site_verification_field',
		'site_gtag_manager',
		'site_gtag_manager_main_section'
	);

	add_settings_field(
		'production_domain',
		__( 'Production Domain', 'site-gtag-manager' ),
		'site_gtag_manager_render_production_domain_field',
		'site_gtag_manager',
		'site_gtag_manager_main_section'
	);

	add_settings_field(
		'tracking_scope',
		__( 'Tracking Scope', 'site-gtag-manager' ),
		'site_gtag_manager_render_tracking_scope_field',
		'site_gtag_manager',
		'site_gtag_manager_main_section'
	);

	add_settings_field(
		'verification_scope',
		__( 'Verification Scope', 'site-gtag-manager' ),
		'site_gtag_manager_render_verification_scope_field',
		'site_gtag_manager',
		'site_gtag_manager_main_section'
	);
}
add_action( 'admin_init', 'site_gtag_manager_register_settings' );

function site_gtag_manager_add_admin_menu() {
	add_menu_page(
		__( 'Site Tracking', 'site-gtag-manager' ),
		__( 'Site Tracking', 'site-gtag-manager' ),
		'manage_options',
		'site-gtag-manager',
		'site_gtag_manager_render_settings_page',
		'dashicons-chart-area'
	);
}
add_action( 'admin_menu', 'site_gtag_manager_add_admin_menu' );

function site_gtag_manager_sanitize_settings( $input ) {
	$defaults  = site_gtag_manager_get_settings_defaults();
	$sanitized = $defaults;
	$input     = is_array( $input ) ? $input : array();

	$measurement_id = isset( $input['measurement_id'] ) ? strtoupper( trim( (string) $input['measurement_id'] ) ) : '';
	if ( '' !== $measurement_id ) {
		if ( preg_match( '/^G-[A-Z0-9]+$/', $measurement_id ) ) {
			$sanitized['measurement_id'] = $measurement_id;
		} else {
			add_settings_error(
				'site_gtag_manager_settings',
				'site_gtag_manager_invalid_measurement_id',
				__( 'Die Google Measurement ID ist ungueltig. Erwartet wird ein Wert wie G-XXXXXXXXXX.', 'site-gtag-manager' ),
				'error'
			);
		}
	}

	$sanitized['site_verification'] = isset( $input['site_verification'] ) ? trim( sanitize_text_field( (string) $input['site_verification'] ) ) : '';
	$sanitized['production_domain'] = isset( $input['production_domain'] ) ? site_gtag_manager_normalize_host( (string) $input['production_domain'] ) : '';

	if ( isset( $input['tracking_scope'] ) ) {
		$sanitized['tracking_scope'] = site_gtag_manager_sanitize_scope( $input['tracking_scope'] );
	}

	if ( isset( $input['verification_scope'] ) ) {
		$sanitized['verification_scope'] = site_gtag_manager_sanitize_scope( $input['verification_scope'] );
	}

	return $sanitized;
}

function site_gtag_manager_sanitize_scope( $scope ) {
	$scope = is_string( $scope ) ? $scope : '';

	return array_key_exists( $scope, site_gtag_manager_get_scope_options() ) ? $scope : 'production_only';
}

function site_gtag_manager_render_settings_intro() {
	echo '<p>' . esc_html__( 'Pflege hier Tracking, Verification und die Production-Domain fuer diese WordPress-Instanz.', 'site-gtag-manager' ) . '</p>';
}

function site_gtag_manager_render_measurement_id_field() {
	$settings = site_gtag_manager_get_settings();
	?>
	<input
		type="text"
		name="site_gtag_manager_settings[measurement_id]"
		value="<?php echo esc_attr( $settings['measurement_id'] ); ?>"
		class="regular-text"
		placeholder="G-XXXXXXXXXX"
	/>
	<p class="description"><?php esc_html_e( 'Beispiel: G-XXXXXXXXXX', 'site-gtag-manager' ); ?></p>
	<?php
}

function site_gtag_manager_render_site_verification_field() {
	$settings = site_gtag_manager_get_settings();
	?>
	<input
		type="text"
		name="site_gtag_manager_settings[site_verification]"
		value="<?php echo esc_attr( $settings['site_verification'] ); ?>"
		class="regular-text"
	/>
	<?php
}

function site_gtag_manager_render_production_domain_field() {
	$settings = site_gtag_manager_get_settings();
	?>
	<input
		type="text"
		name="site_gtag_manager_settings[production_domain]"
		value="<?php echo esc_attr( $settings['production_domain'] ); ?>"
		class="regular-text"
		placeholder="example.com"
	/>
	<p class="description"><?php esc_html_e( 'Nur Hostname, ohne Protokoll, Pfad oder Slash.', 'site-gtag-manager' ); ?></p>
	<?php
}

function site_gtag_manager_render_tracking_scope_field() {
	site_gtag_manager_render_scope_select( 'tracking_scope' );
}

function site_gtag_manager_render_verification_scope_field() {
	site_gtag_manager_render_scope_select( 'verification_scope' );
}

function site_gtag_manager_render_scope_select( $field_name ) {
	$settings      = site_gtag_manager_get_settings();
	$scope_options = site_gtag_manager_get_scope_options();
	?>
	<select name="site_gtag_manager_settings[<?php echo esc_attr( $field_name ); ?>]">
		<?php foreach ( $scope_options as $scope_value => $scope_label ) : ?>
			<option value="<?php echo esc_attr( $scope_value ); ?>" <?php selected( $settings[ $field_name ], $scope_value ); ?>>
				<?php echo esc_html( $scope_label ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php
}

function site_gtag_manager_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings = site_gtag_manager_get_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Site Tracking', 'site-gtag-manager' ); ?></h1>
		<?php settings_errors( 'site_gtag_manager_settings' ); ?>
		<?php site_gtag_manager_render_status_block( $settings ); ?>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'site_gtag_manager' );
			do_settings_sections( 'site_gtag_manager' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

function site_gtag_manager_render_status_block( $settings ) {
	$current_host         = site_gtag_manager_get_current_host();
	$is_production        = site_gtag_manager_is_production( $settings );
	$tracking_is_enabled  = site_gtag_manager_should_output_tracking( $settings );
	$verification_enabled = site_gtag_manager_should_output_verification( $settings );
	?>
	<div class="notice notice-info inline">
		<p><strong><?php esc_html_e( 'Aktueller Host:', 'site-gtag-manager' ); ?></strong> <?php echo esc_html( $current_host ?: 'n/a' ); ?></p>
		<p><strong><?php esc_html_e( 'Erkannte Umgebung:', 'site-gtag-manager' ); ?></strong> <?php echo esc_html( $is_production ? 'Production' : 'Nicht-Production' ); ?></p>
		<p><strong><?php esc_html_e( 'Tracking aktiv:', 'site-gtag-manager' ); ?></strong> <?php echo esc_html( $tracking_is_enabled ? 'Ja' : 'Nein' ); ?></p>
		<p><strong><?php esc_html_e( 'Verification aktiv:', 'site-gtag-manager' ); ?></strong> <?php echo esc_html( $verification_enabled ? 'Ja' : 'Nein' ); ?></p>
		<p><strong><?php esc_html_e( 'Tracking Scope:', 'site-gtag-manager' ); ?></strong> <?php echo esc_html( $settings['tracking_scope'] ); ?></p>
		<p><strong><?php esc_html_e( 'Verification Scope:', 'site-gtag-manager' ); ?></strong> <?php echo esc_html( $settings['verification_scope'] ); ?></p>
	</div>
	<?php
}
