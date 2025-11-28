<?php
  
  /*

    get_template_part(
      'template-parts/asset',
      false,
      array(
        'image' => String, // image ID
        'image_mob' => String, // image ID
        'video' => String, // video URL
        'video_mob' => String, // video URL for mob
        'video_poster' => Integer, // image ID
        'video_poster_mob_mob' => Integer, // image ID
        'class' => String,
        'caption' => String,

      )
    )

  */

  $image = isset($args['image']) ? $args['image'] : false;
  $image_mob = isset($args['image_mob']) ? $args['image_mob'] : false;
  $video = isset($args['video']) ? $args['video'] : false;
  $video_mob = isset($args['video_mob']) ? $args['video_mob'] : false;
  $video_poster = isset($args['video_poster']) ? $args['video_poster'] : false;
  $video_poster_mob = isset($args['video_poster_mob']) ? $args['video_poster_mob'] : false;
  $class = isset($args['class']) ? $args['class'] : '';
  $caption = isset($args['caption']) ? $args['caption'] : 0;
  $sizes = isset($args['sizes']) ? $args['sizes'] : false;

?>

<div class="asset <?php echo $class; ?>">

  <?php if ($video): ?>

    <video class="asset__video <?php if ($video_mob): ?>
      dt-only
    <?php endif; ?>" autoplay muted loop playsinline poster="<?php echo wp_get_attachment_image_url($video_poster, 'full'); ?>">
      <source src="<?php echo $video; ?>" type="video/mp4">
    </video>

    <?php if ($video_mob): ?>
      <video class="asset__video asset__video--mob mob-only" autoplay muted loop playsinline poster="<?php echo wp_get_attachment_image_url($video_poster_mob, 'full'); ?>">
        <source src="<?php echo $video_mob; ?>" type="video/mp4">
      </video>
     
    <?php endif; ?>
  
  <?php else: ?>

    <?php
      $img_classes = 'asset__image';
      if ($image_mob) {
        $img_classes .= ' dt-only';
      }
      if ($sizes) {
        $img_attr['sizes'] = $sizes;
      }
      $img_attr['class'] = $img_classes;
      echo wp_get_attachment_image( $image, "full", false, $img_attr );
    ?>

    <?php if ($image_mob): 
      if ($sizes) {
        $img_attr_mob['sizes'] = $sizes;
      }
      $img_attr_mob['class'] = 'asset__image asset__image--mob mob-only';
      ?>
      <?php echo wp_get_attachment_image( $image_mob, "full", false, $img_attr_mob ); ?>  
    <?php endif; ?>



  <?php endif; ?>

  <?php if ($caption): ?>
    <div class="t-16 pt-5">
      <?php echo $caption; ?>
    </div>
  <?php endif; ?>

</div>
