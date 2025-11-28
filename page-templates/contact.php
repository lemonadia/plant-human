<?php /* Template Name: Contact */ 
  $finance = get_field('dofinansowanie') ?: 0;


?>


<?php get_header(); ?>

<div class="contact">
  <div class="contact__inner container-narrow two-cols-layout">
    <div class="first-column small-line">
      <h1 class="t-20 lh-30 fw-700 mb-20"> <?php 
          the_title();
          ?></h1>
          <a href="https://www.instagram.com/plant_human_dictionary/" target="_blank">Instagram</a>
    </div>
    <div class="second-column small-line t-16 lh-24 mt-40 mt-dt-0">

      <?php if (have_rows('zespol')): ?>
      <h3>Zespół badawczy:</h3>
      <?php while (have_rows('zespol')): the_row(); 
            $name = get_sub_field('imie_nazwisko') ?: 0;
            $place = get_sub_field('miejsce') ?: 0;
          ?>
      <div class="fw-700 t-16 lh-25">
        <span><?php echo $name;?></span>, <span><?php echo $place?></span>
      </div>

      <?php endwhile; ?>
      <?php endif; ?>

      <div class="contact__content pt-20">
        <?php 
            the_content();
          ?>
      </div>

      <?php if (have_rows('zespol')): ?>
    <?php 
    $counter = 1; // Initialize counter
    while (have_rows('zespol')): the_row(); 
        $name = get_sub_field('imie_nazwisko') ?: 0;
        $opis = get_sub_field('opis') ?: 0;
        $image = get_sub_field('zdjecie') ?: 0;

        // Determine the class based on the counter value
        $class = '';
        if ($counter == 1) {
            $class = 'first';
        } elseif ($counter == 2) {
            $class = 'second';
        } elseif ($counter == 3) {
            $class = 'third';
        }
    ?>
        <div class="contact__person <?php echo $class; ?>">
            <h3 class="fw-700 pb-20 pt-40"><?php echo $name; ?></h3>
            <div><?php echo $opis; ?></div>
            <?php echo wp_get_attachment_image($image, "full", false, ["class" => 'contact__image mt-20 mt-0-dt']); ?>
        </div>
    <?php 
        $counter++; // Increment the counter
    endwhile; 
    ?>
<?php endif; ?>


      <?php if (have_rows('logotypy')): ?>
      <div class="contact__logos pt-100">
        <?php while (have_rows('logotypy')): the_row(); 
            $link = get_sub_field('link') ?: 0;
            $logo = get_sub_field('logo') ?: 0;
          ?>
        <a href="<?php echo $link['url']?>" class="contact__logo">
          <?php echo wp_get_attachment_image( $logo, "full", false, ["class" => ''] ); ?>
        </a>

        <?php endwhile; ?>
        </div>
        <?php endif; ?>

        <p class="pt-20"><?php echo $finance;?></p>

      </div>

    </div>


  </div>

  <?php get_footer();