<?php /* Template Name: Conference */ 
  $info = get_field('informacje') ?: 0;
  $text = get_field('tekst') ?: 0;
  $heading = get_field('naglowek') ?: 0;
  $scheldue = get_field('harmonogram') ?: 0;
  $image = get_field('zdjecie') ?: 0;
  $form_text = get_field('form_text') ?: 0;
  $heading2 = get_field('naglowek_pre') ?: 0;

?>


<?php get_header(); ?>

<div class="conference">
  <div class="conference__inner container-narrow two-cols-layout">
    <div class="first-column">

      <?php if ($info) : ?>
      <div class="conference__info t-20 lh-30 small-line"><?php echo $info ?></div>
      <?php endif; ?>
      <a href="#form" class="conference__sign  t-20 lh-30"> <span>
        <?php 
            if(ICL_LANGUAGE_CODE == 'en') {
                echo 'Sign in <br>- Form';
            } else {
                echo 'Zapisz się <br>- formularz';
            }
        ?>
    </span></a>

    </div>
    <div class="second-column mt-80 mt-dt-0">
      <?php if ($text) : ?>
      <div class="t-20 lh-30 fw-700 mb-40 small-line"><?php echo $text['wstep']?></div>
      <div class="conference__content t-16 lh-24">
        <?php echo $text['tresc']?>
      </div>
      <?php endif; ?>
    </div>

  </div>

  <div class="conference__gallery pt-40 pb-40 mt-80">
    
  </div>

  <?php if (have_rows('harmonogram')): ?>

  <div class="conference__scheldue container-narrow pt-80 pb-100">
    <?php if ($heading): ?>
    <h3 class="t-20 lh-30 fw-700 small-line mb-80"><?php echo $heading;?></h3>
    <?php endif; ?>

    <?php while (have_rows('harmonogram')): the_row(); 
                    $hour = get_sub_field('godzina') ?: 0;
                    $text = get_sub_field('tekst') ?: '';
                  ?>
    <div class="conference__item">

      <?php if ($hour): ?>
      <span><?php echo $hour;?></span>
      <?php endif; ?>

      <?php if ($text): ?>
      <div><?php echo $text;?></div>
      <?php endif; ?>

    </div>
    <?php endwhile; ?>

  </div>
  <?php endif; ?>

  <div class="prelegents pb-40">
    <div class="container-narrow">
      <h2 class="t-20 lh-30 fw-700 mb-60 small-line"><?php echo $heading2;?></h2>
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

  <?php if ($image) : ?>
  <?php echo wp_get_attachment_image( $image, "full", false, ["class" => 'conference__image'] ); ?>
  <?php endif; ?>


</div>

<?php get_footer();