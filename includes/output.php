<?php
/**
 * Frontend output for Site Gtag Manager.
 *
 * @package Site_Gtag_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function site_gtag_manager_output_head_tags() {
	if ( is_admin() ) {
		return;
	}

	$settings = site_gtag_manager_get_settings();

	if ( site_gtag_manager_should_output_verification( $settings ) ) {
		printf(
			'<meta name="google-site-verification" content="%s" />' . "\n",
			esc_attr( $settings['site_verification'] )
		);
	}

	if ( ! site_gtag_manager_should_output_tracking( $settings ) ) {
		return;
	}

	$measurement_id = $settings['measurement_id'];
	$script_url     = sprintf(
		'https://www.googletagmanager.com/gtag/js?id=%s',
		rawurlencode( $measurement_id )
	);
	?>
	<script async src="<?php echo esc_url( $script_url ); ?>"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', '<?php echo esc_js( $measurement_id ); ?>');
	</script>
	<?php
}
add_action( 'wp_head', 'site_gtag_manager_output_head_tags' );
