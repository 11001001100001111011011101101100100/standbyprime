<?php
/**
 * StandbyPRIME sandbox seed.
 * Creates the 5 starter pages from the theme's patterns, sets the front page,
 * site title, permalinks and discourages indexing.
 * Idempotent: safe to run again (updates pages in place).
 * Works in WordPress Playground (runPHP) and via `wp eval-file seed.php`.
 */
if ( ! defined( 'ABSPATH' ) ) {
	require_once '/wordpress/wp-load.php';
}

wp_set_current_user( 1 );   // admin, so block markup is not run through kses
kses_remove_filters();

$pages = array(
	array( 'slug' => 'home',              'title' => 'Home',              'pattern' => 'home' ),
	array( 'slug' => 'services',          'title' => 'Services',          'pattern' => 'services' ),
	array( 'slug' => 'plans',             'title' => 'PrimeGuard Maintenance Plans', 'pattern' => 'plans' ),
	array( 'slug' => 'about',             'title' => 'About',             'pattern' => 'about' ),
	array( 'slug' => 'contact',           'title' => 'Contact',           'pattern' => 'contact' ),
);

$frontId = 0;
foreach ( $pages as $order => $p ) {
	$file = get_theme_file_path( 'patterns/' . $p['pattern'] . '.php' );
	if ( ! file_exists( $file ) ) {
		error_log( 'StandbyPRIME seed: missing pattern file ' . $file );
		continue;
	}
	ob_start();
	include $file;
	$html = ob_get_clean();
	$html = trim( preg_replace( '/^<\?php.*?\?>\s*/s', '', $html ) );

	$existing = get_page_by_path( $p['slug'], OBJECT, 'page' );
	$args     = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $p['title'],
		'post_name'    => $p['slug'],
		'post_content' => wp_slash( $html ),
		'menu_order'   => $order,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id         = wp_update_post( $args, true );
	} else {
		$id = wp_insert_post( $args, true );
	}
	if ( is_wp_error( $id ) ) {
		error_log( 'StandbyPRIME seed: ' . $p['slug'] . ' failed: ' . $id->get_error_message() );
		continue;
	}
	if ( 'home' === $p['slug'] ) {
		$frontId = (int) $id;
	}
}

// Remove WordPress starter content.
$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
if ( $hello ) { wp_delete_post( $hello->ID, true ); }
$sample = get_page_by_path( 'sample-page', OBJECT, 'page' );
if ( $sample ) { wp_delete_post( $sample->ID, true ); }

update_option( 'blogname', 'StandbyPRIME' );
update_option( 'blogdescription', 'Generator repair and maintenance in Richmond, VA' );   // matches live (set by David 2026-12-03)
update_option( 'show_on_front', 'page' );
if ( $frontId ) { update_option( 'page_on_front', $frontId ); }
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'blog_public', '0' );   // sandbox/staging: discourage indexing. Set to 1 at launch.
flush_rewrite_rules( false );
