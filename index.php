<?php get_header(); ?>

<div class="archiwum">
  <div class="container-narrow">
    <div class="first-column">
      <h1 class="t-20 lh-30 fw-700 small-line mb-40">Archiwum</h1>
    </div>
  </div>
  <div class="container">
    <div class="archiwum__grid second-column">
      <?php if ( have_posts() ) : 
        $classes = array('leaf', 'egg', 'square', 'circle'); // Tablica z klasami
        $index = 0; 

        while ( have_posts() ) : the_post(); 
          $current_class = $classes[$index]; 
      ?>
      <a class="tile-post <?php echo $current_class; ?>" href="<?php the_permalink(); ?>">
        <?php if ( has_post_thumbnail() ): ?>
        <?php the_post_thumbnail( 'full', array('class' => 'tile-resource__media', 'sizes' => '
                (min-width: 1200px) 33vw,
                (min-width: 768px) 50vw,
                100vw
              ') ); ?>

        <?php endif; ?>

        <h3 class="t-20 lh-28 mt-20"><?php the_title(); ?></h3>
      </a>
      <?php
          $index = ($index + 1) % count($classes);
        endwhile;
      ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php get_footer(); ?>