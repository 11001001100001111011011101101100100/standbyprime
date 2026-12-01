<?php
/**
 * StandbyPRIME theme bootstrap.
 * Block theme: patterns in /patterns are auto-registered (WP 6.0+).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'responsive-embeds' );
		add_editor_style( 'style.css' );
	}
);

add_action(
	'init',
	static function () {
		register_block_pattern_category( 'standbyprime', array( 'label' => 'StandbyPRIME' ) );
	}
);

// Load style.css on the front end (holds the brand/card/form classes).
add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style(
			'standbyprime-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
);
