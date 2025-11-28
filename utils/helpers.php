<?php

// Remove Unnecessary Elements In WordPress Header
remove_action('wp_head', 'rsd_link'); //removes EditURI/RSD (Really Simple Discovery) link.
remove_action('wp_head', 'wlwmanifest_link'); //removes wlwmanifest (Windows Live Writer) link.
remove_action('wp_head', 'wp_generator'); //removes meta name generator.
remove_action('wp_head', 'wp_shortlink_wp_head'); //removes shortlink.
remove_action('wp_head', 'feed_links', 2); //removes feed links.
remove_action('wp_head', 'feed_links_extra', 3);  //removes comments feed.
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head'); // removes prev and next links

// Disable gutenberg style in Front
function con_deregister_styles() {
  wp_dequeue_style('wp-block-library');
}
add_action('wp_print_styles', 'con_deregister_styles', 100);

// remove duotones

remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );

/**
 * Disable colors
 */
add_theme_support( 'editor-color-palette', [] );
add_theme_support( 'disable-custom-colors' );
add_theme_support( 'disable-custom-gradients' );
add_theme_support( 'editor-gradient-presets', [] );

/**
 * Disable font sizes.
 */
add_theme_support( 'editor-font-sizes', [] );
add_theme_support( 'disable-custom-font-sizes' );

/**
 * Emojicons disable
 */
function con_disable_wp_emojicons() {
  // all actions related to emojis
  remove_action('admin_print_styles', 'print_emoji_styles');
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
  remove_filter('the_content_feed', 'wp_staticize_emoji');
  remove_filter('comment_text_rss', 'wp_staticize_emoji');

  // filter to remove TinyMCE emojis
  add_filter('tiny_mce_plugins', 'con_disable_emojicons_tinymce');
}
add_action('init', 'con_disable_wp_emojicons');


function con_disable_emojicons_tinymce($plugins) {
  if (is_array($plugins)) {
      return array_diff($plugins, array('wpemoji'));
  } else {
      return array();
  }
}

// Remove post
// add_action('admin_menu', 'remove_posts_menu');
// function remove_posts_menu() 
// {
//   remove_menu_page('edit.php');
// }

// function as_register_inv_cat() {
// 	register_taxonomy_for_object_type( 'inventory_category', 'inventory' );
// }

// add_action( 'init', 'as_register_inv_cat' );

// Removes tags from blog posts and add them to media
function con_move_tags()
{
  unregister_taxonomy_for_object_type('post_tag', 'post');
}
add_action('init', 'con_move_tags');

// Move Yoast to bottom
function yoasttobottom() {
	return 'low';
}
add_filter( 'wpseo_metabox_prio', 'yoasttobottom');