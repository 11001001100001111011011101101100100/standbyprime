<?php
/**
 * Plugin Name: StandbyPRIME Sandbox Link Shim (mu-plugin)
 * Description: Sandbox only. Playground serves WordPress under a sub-path (/scope:name),
 *              so root-relative links like /contact/ would break. This prefixes them with
 *              the site path at render time. At a domain root it does nothing.
 *              NOT part of the theme and NOT needed (or migrated) on the real host.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'render_block',
	static function ( $html ) {
		$base = rtrim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
		if ( '' === $base || ! is_string( $html ) || false === strpos( $html, 'href="/' ) ) {
			return $html;
		}
		return preg_replace( '~href="/(?!/)~', 'href="' . $base . '/', $html );
	},
	10,
	1
);
