<?php
/**
 * Plugin Name: MHBA staging mail catcher
 * Description: On the staging site, logs every email instead of sending it. See wp-content/mu-plugins/README.md in the mhba-website repo.
 */

if ( 'staging' !== wp_get_environment_type() ) {
	return;
}

add_filter(
	'pre_wp_mail',
	// $short_circuit is unused: the pre_wp_mail filter passes it first.
	static function ( $short_circuit, $atts ) {
		$to = is_array( $atts['to'] ) ? implode( ', ', $atts['to'] ) : $atts['to'];
		error_log( sprintf( 'mhba-staging-mail: caught, not sent: to %s, subject "%s"', $to, $atts['subject'] ) );
		return true;
	},
	PHP_INT_MAX,
	2
);
