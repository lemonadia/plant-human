<?php

  /*

    get_template_part(
      'template-parts/tile-resource',
      false,
      array(
        'post' => $post | Object
        'class' => $class | String
      )
    )

  */

  $post = isset($args['post']) ? $args['post'] : null;

  if(!empty($post)) :

    $post_id = isset($post->ID) ? $post->ID : $post;


?>


<a class="tile-post" href="<?php the_permalink(); ?>">
  <?php if (has_post_thumbnail()): ?>
  <?php the_post_thumbnail('full', null, array('class'=>'')) ?>
  <?php else: ?>
  <?php get_template_part( 'template-parts/svg/signet', null, array('class'=>'tile-resource__signet') ); ?>
  <?php endif ?>

  <h3 class="t-20 lh-28"><?php the_title() ?></h3>
</a>


<?php endif; ?>