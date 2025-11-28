<?php /* Template Name: Text Page */ 
?>


<?php get_header(); ?>

<div class="text pt-120">
  <div class="container-narrow">
    <h1 class="t-20 lh-30 fw-700"><?php the_title();?></h1>

    <div class="text__content t-16 lh-24 mt-60">
      <?php 
            the_content();
          ?>
    </div>
  </div>


</div>

<?php get_footer();