<?php /* Template Name: Homepage */ 


  $image = get_field('obraz') ?: 0;
  $link = get_field('link') ?: 0;


?>


<?php get_header('homepage'); ?>

<div class="homepage">

  <random-image>
    <a href="<?php echo esc_url( $link['url'] ); ?>" <?php if ( $link['target'] ) : ?>
      target="<?php echo esc_attr( $link['target'] ); ?>" <?php endif; ?> class="homepage__link">
      <?php if (have_rows('images')): ?>
      <?php while (have_rows('images')): the_row();  $image = get_sub_field('image') ?: 0; ?>
      <?php echo wp_get_attachment_image( $image, "full", false, ["class" => 'homepage__image'] ); ?>
      <?php endwhile; ?>
      <?php endif; ?>
    </a>
  </random-image>

</div>

<?php get_footer('blank');