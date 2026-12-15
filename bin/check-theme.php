<?php
/**
 * Asserts the MHBA theme's design tokens and editor lock inside a running
 * WordPress. Run through bin/check-theme (wp eval-file). Exits non-zero on
 * any failure.
 *
 * Token slugs are permanent (patterns and saved pages refer to them), so
 * they are pinned here. Token values are not checked: they are the Board's.
 */

$failures = array();
$check    = static function ( $ok, $what ) use ( &$failures ) {
	echo ( $ok ? 'ok   ' : 'FAIL ' ), $what, "\n";
	if ( ! $ok ) {
		$failures[] = $what;
	}
};

$theme = wp_get_theme();
$check( 'mhba' === $theme->get_stylesheet() && ! $theme->parent(), 'mhba is the active theme and has no parent' );

$s     = wp_get_global_settings();
$slugs = static function ( $path ) use ( $s ) {
	$node = _wp_array_get( $s, $path, array() );
	return wp_list_pluck( isset( $node['theme'] ) ? $node['theme'] : array(), 'slug' );
};

$expected_slugs = array(
	'color palette'  => array( array( 'color', 'palette' ), array( 'base', 'contrast', 'primary', 'secondary', 'accent', 'muted', 'subtle' ) ),
	'font sizes'     => array( array( 'typography', 'fontSizes' ), array( 'small', 'medium', 'large', 'x-large', 'xx-large' ) ),
	'font families'  => array( array( 'typography', 'fontFamilies' ), array( 'heading', 'body' ) ),
	'spacing sizes'  => array( array( 'spacing', 'spacingSizes' ), array( '20', '30', '40', '50', '60', '70', '80' ) ),
);
foreach ( $expected_slugs as $label => list( $path, $want ) ) {
	$got = $slugs( $path );
	$check( $got === $want, "$label slugs are " . implode( ',', $want ) . ( $got === $want ? '' : ' (got ' . implode( ',', $got ) . ')' ) );
}

$locked = array(
	array( 'color', 'custom' ),
	array( 'color', 'customGradient' ),
	array( 'color', 'customDuotone' ),
	array( 'color', 'defaultPalette' ),
	array( 'color', 'defaultGradients' ),
	array( 'color', 'defaultDuotone' ),
	array( 'typography', 'customFontSize' ),
	array( 'typography', 'defaultFontSizes' ),
	array( 'typography', 'lineHeight' ),
	array( 'typography', 'letterSpacing' ),
	array( 'spacing', 'customSpacingSize' ),
	array( 'spacing', 'defaultSpacingSizes' ),
	array( 'border', 'color' ),
	array( 'border', 'radius' ),
	array( 'border', 'style' ),
	array( 'border', 'width' ),
	array( 'shadow', 'defaultPresets' ),
);
foreach ( $locked as $path ) {
	$check( false === _wp_array_get( $s, $path, null ), implode( '.', $path ) . ' is false' );
}

$patterns = wp_list_pluck( WP_Block_Patterns_Registry::get_instance()->get_all_registered(), 'name' );
$foreign  = array_filter( $patterns, static fn( $name ) => 0 !== strpos( $name, 'mhba/' ) );
$check( in_array( 'mhba/hero', $patterns, true ), 'mhba/hero pattern is registered' );
$check( ! $foreign, 'only mhba/ patterns are registered' . ( $foreign ? ' (also: ' . implode( ',', $foreign ) . ')' : '' ) );
$check( false === apply_filters( 'should_load_remote_block_patterns', true ), 'remote patterns are off' );

if ( $failures ) {
	echo "\n", count( $failures ), " check(s) failed.\n";
	exit( 1 );
}
echo "\nTokens and patterns passed; more checks follow.\n";
