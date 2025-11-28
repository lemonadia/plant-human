<?php get_header(); ?>

<?php
  $title = get_the_title();
  $featured_image_id = get_post_thumbnail_id($post->ID);
  $excerpt = get_the_excerpt();
  ?>

<div class="post">

  <div class="post__inner container-narrow two-cols-layout">
    <div class="first-column">
      <h1 class="t-20 lh-30 fw-700 mb-60 small-line"><?php echo $title;?></h1>
    </div>

    <div class="second-column">
      <div class="post__content t-16 lh-24 mt-60 mt-dt-0 small-line">
        <?php 
            the_content();
          ?>
      </div>
    </div>
  </div>

  <?php if (have_rows('galeria')): ?>

  <sp-lide class="splide post__slider mt-60" data-splide='{
          "autoWidth": true,
          "gap": "2rem",
          "pagination": true,
          "arrows": false,
          "mediaQuery": "min",
          "type": "slide"
        }'>
    <div class="splide__track post__wrapper">
      <ul class="splide__list unstyled-list">
        <?php while (have_rows('galeria')): the_row(); 
        $image = get_sub_field('obraz') ?: 0;      
   ?>
        <li class="splide__slide">
          <?php echo wp_get_attachment_image( $image, "full", false, ["class" => 'post__image'] ); ?>
        </li>
        <?php
          endwhile;?>
      </ul>
    </div>
    <ul class="splide__pagination"></ul>
  </sp-lide>
  <?php endif; ?>


  <div class="post__navigation fs-16 lh-20 mt-100">
    <?php 
      $prev_post = get_previous_post();
      if (!empty($prev_post)): ?>
    <button class="post__prev-button unstyled-button"
      onclick="window.location.href='<?php echo get_permalink($prev_post->ID); ?>'">
      <span>⎯</span><span> <?php echo get_the_title($prev_post->ID); ?>
      </span>
    </button>
    <?php endif; ?>

    <?php 
      $next_post = get_next_post();
      if (!empty($next_post)): ?>
    <button class="post__next-button unstyled-button"
      onclick="window.location.href='<?php echo get_permalink($next_post->ID); ?>'">
      <span> <?php echo get_the_title($next_post->ID); ?></span><span>⎯</span>
    </button>
    <?php endif; ?>
  </div>

</div>


</div>

<?php get_footer();