<?php
/**
 * Plugin Name: MHBA staging mail catcher
 * Description: On the staging site, catches every email WordPress sends and writes a line to the PHP error log instead. Does nothing anywhere else.
 * Version: 0.1.0
 *
 * The staging site is a copy of the live site, members included, and must
 * never email them. It counts as the staging site when WP_ENVIRONMENT_TYPE is
 * "staging"; see docs/staging.md.
 */

if ( 'staging' !== wp_get_environment_type() ) {
	return;
}

add_filter(
	'pre_wp_mail',
	static function ( $short_circuit, $atts ) {
		$to = is_array( $atts['to'] ) ? implode( ', ', $atts['to'] ) : $atts['to'];
		error_log( sprintf( 'mhba-staging-mail: caught, not sent: to %s, subject "%s"', $to, $atts['subject'] ) );
		return true;
	},
	PHP_INT_MAX,
	2
);
