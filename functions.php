<?php

require( get_template_directory() . '/utils/helpers.php' );

add_action('after_setup_theme', 'cg_theme_setup');

/**
 * Load translations for wpdocs_theme
 */
function cg_theme_setup(){
    load_theme_textdomain('qz', get_template_directory() . '/languages');
    add_theme_support( 'post-thumbnails' );

		register_nav_menus(array(
      'main'    => __('Main Menu', 'qz'),
      'footer'    => __('Footer menu', 'qz'),
    ));
}


/**
 * Gutenberg options
 */
function load_custom_wp_admin_style() {
  // $cache_buster_css = date("YmdHi", filemtime(get_stylesheet_directory() . '/assets/css/main.css'));
  // wp_enqueue_style( 'custom_wp_admin_css', get_bloginfo('template_url').'/assets/css/main.css', array(), $cache_buster_css, 'all');

	 $cache_buster_css = date("YmdHi", filemtime(get_stylesheet_directory() . '/assets/css/admin.css'));
  wp_enqueue_style( 'custom_wp_admin_css', get_bloginfo('template_url').'/assets/css/admin.css', array(), $cache_buster_css, 'all');
}
add_action( 'admin_enqueue_scripts', 'load_custom_wp_admin_style' );


/*
 *  SCRIPTS AND STYLES
 */

function cg_scripts()
{

  global $wp_query;

  $cache_buster_css = date("YmdHi", filemtime(get_stylesheet_directory() . '/assets/css/main.css'));
  $cache_buster_script = date("YmdHi", filemtime(get_stylesheet_directory() . '/assets/js/main.js'));

  // CSS
  wp_enqueue_style('styles', get_theme_file_uri('assets/css/main.css'), array(), $cache_buster_css, 'all');
	// wp_enqueue_style('aos', 'https://unpkg.com/aos@next/dist/aos.css', array(), false, 'all');


  // JavaScript
  wp_register_script('scripts', get_theme_file_uri('assets/js/main.js'), array(), $cache_buster_script, true);
	wp_enqueue_script('scripts');

	wp_localize_script( 'scripts', 'params', array( 
    'ajaxurl' => admin_url( 'admin-ajax.php' )
  ));
	wp_localize_script( 'scripts', 'cg_params', array(
		'ajaxurl' => site_url() . '/wp-admin/admin-ajax.php',
		'current_page' => get_query_var( 'paged' ) ? get_query_var('paged') : 1,
	));

}
add_action('wp_enqueue_scripts', 'cg_scripts');

function themeslug_query_vars( $qvars ) {
	$qvars[] = 'f';
	$qvars[] = 'paged';
	return $qvars;
}
add_filter( 'query_vars', 'themeslug_query_vars' );


/**
 * Simple acf wysiwyg toolbar
 */

add_filter( 'acf/fields/wysiwyg/toolbars' , 'my_toolbars' );

function my_toolbars( $toolbars ) {

  $toolbars['Simple'] = array();
  $toolbars['Simple'][1] = array('link', 'pastetext');

  return $toolbars;
}


// Contact form 7 – remove breaks
add_filter( 'wpcf7_autop_or_not', '__return_false' );



// Add id to ACF blocks
add_filter(
	'acf/pre_save_block',
	function( $attributes ) {
			if ( empty( $attributes['id'] ) ) {
					$attributes['id'] = 'block_' . uniqid();
			}
			return $attributes;
	}
);

// Is first block
/**
 * Get ID of the first ACF block on the page
 */
function is_this_the_first_block($block_id) {
	$post = get_post(); 
	
	if (has_blocks($post->post_content)) {
		$blocks = parse_blocks($post->post_content);
		$first_block_attrs = $blocks[0]['attrs'];

		if (array_key_exists('id', $first_block_attrs)) {
				return $first_block_attrs['id'] == $block_id;
		}
	}
}







