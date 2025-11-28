<?php

/**
 * Asset +  Block Template.
 *
 */

$id = 'asset-text-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

if ( $is_preview && ! empty( $block['data'] && ! empty( $block['data']['preview_image_help'] ) ) ) :
  echo '<img src="' . $block['data']['preview_image_help'] . '" style="width: 100%">';
  return;
endif;


$text = get_field('text') ?: 0;

?>

<div id="<?php echo esc_attr($id); ?>" class="asset-text">
  
  
</div>
