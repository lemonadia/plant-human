<?php get_header(); ?>

<?php
  $title = get_the_title();
  $featured_image_id = get_post_thumbnail_id($post->ID);
  $excerpt = get_the_excerpt();
  ?>

<div class="sg-prelegent">

  <div class="sg-prelegent__inner container-narrow two-cols-layout">

    <a href="<?php echo esc_url(wp_get_referer()); ?>"class="back">
      <svg width="24" height="22" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M6.32244 11.5L7.0767 10.7521L2.62784 6.30966H13.75V5.2358H2.62784L7.0767 0.793323L6.32244 0.0454547L0.59517 5.77273L6.32244 11.5Z"
          fill="#202220" />
      </svg>
    </a>

    <div class="first-column">
      <h1 class="t-20 lh-30 fw-700 mb-60 small-line"><?php echo $title;?></h1>

      <?php if ($featured_image_id): ?>
      <?php
            $args = array(
              'image' => $featured_image_id,
              'class' => 'sg-prelegent__image',
            );

            get_template_part('template-parts/asset', false, $args);
          ?>
      <?php endif; ?>

    </div>
    <div class="second-column">
      <div class="sg-prelegent__content t-16 lh-24 mt-60 mt-dt-0 small-line">
        <?php 
            the_content();
          ?>
      </div>

    </div>

  </div>

  <div class="prelegents pb-100">
    <div class="container-narrow">
      <h2 class="t-20 lh-30 fw-700 mb-60 small-line">Prelegentx</h2>
    </div>
    <sp-lide class="splide prelegents__slider" data-splide='{
          "autoWidth": true,
          "gap": "2rem",
          "pagination": true,
          "arrows": false,
          "mediaQuery": "min",
          "breakpoints": {
            "1180": {
              "type": "slider"
            }
          }
        }'>
      <div class="splide__track">
        <ul class="splide__list unstyled-list">
          <?php
      $prelegents = new WP_Query(array(
          'post_type' => 'prelegent',
          'posts_per_page' => -1
      ));

      if ($prelegents->have_posts()) :
          while ($prelegents->have_posts()) : $prelegents->the_post();
      ?>
          <a href="<?php the_permalink(); ?>" class="splide__slide prelegents__item">
          <div class="prelegents__inner">

              <?php if (has_post_thumbnail()): ?>
              <div class="prelegents__image">
                <?php the_post_thumbnail('full'); ?>
              </div>
              <?php endif; ?>

              <div class="prelegents__content">
                <h2 class="prelegents__title t-16 lh-24 mb-30 fw-700"><?php the_title(); ?></h2>

                <div class="prelegents__excerpt t-14 lh-24">
                  <?php the_excerpt(); ?>
                </div>
              </div>


            </div>
              </a>
          <?php
          endwhile;
          wp_reset_postdata();
      endif;
      ?>
        </ul>
      </div>
      <ul class="splide__pagination"></ul>


    </sp-lide>

  </div>

</div>

<?php get_footer();