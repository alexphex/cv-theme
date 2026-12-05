<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	$path = get_stylesheet_directory() . '/style.css';
	wp_enqueue_style( 'cv-theme-style', get_stylesheet_uri(), array(), filemtime( $path ) );
} );


add_action( 'after_setup_theme', function () {
	add_editor_style( 'style.css' );
} );


// Register every block built into build/blocks/*.
add_action( 'init', function () {
	foreach ( glob( get_theme_file_path( 'build/blocks/*/block.json' ) ) as $file ) {
		register_block_type( dirname( $file ) );
	}
} );


// Contact Form 7: no automatic <p> and <br> around fields.
add_filter( 'wpcf7_autop_or_not', '__return_false' );


// Buttons linking to a PDF: force download instead of opening in the browser.
add_filter( 'render_block_core/button', function ( $content ) {
	$p = new WP_HTML_Tag_Processor( $content );
	if ( $p->next_tag( 'a' ) ) {
		$href = (string) $p->get_attribute( 'href' );
		if ( preg_match( '/\.pdf($|\?)/i', $href ) ) {
			$p->set_attribute( 'download', '' );
		}
	}
	return $p->get_updated_html();
} );