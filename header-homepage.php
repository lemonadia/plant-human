<?php
/**
 * The header
 *
 * @package Bathe
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,200..900;1,7..72,200..900&display=swap"
    rel="stylesheet">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <header class="header">
    <div class="header__inner container">

      <a href="<?php echo get_home_url(); ?>" class="header__logo">
        <?php 
       
                  get_template_part('template-parts/svg/logo-en');
            ?> </a>

      <div class="header__left">
        <?php do_action('wpml_add_language_selector'); ?>
        <button class="header__hamburger unstyled-button" data-menu-toggler>
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>


      <?php
				wp_nav_menu(array(
					'theme_location' => 'main',
					'menu_class' => 'header__nav unstyled-list',
					'container' => false,
					'depth' => 1,
				));
			?>

    </div>
  </header>

  <main id="primary" class="main" role="main">