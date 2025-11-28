<?php /* Template Name: About */ 
  $heading = get_field('naglowek') ?: 0;
?>


<?php get_header(); ?>

<div class="about">
  <div class="about__inner container-narrow two-cols-layout">
    <div class="first-column">

      <?php if ($heading) : ?>
      <h1 class="fw-700 t-20 lh-30 small-line mb-60 mb-dt-0"><?php echo $heading;?></h1>
      <?php endif; ?>

    </div>
    <div class="second-column">
      <?php if (have_rows('sections')): ?>
      <?php while (have_rows('sections')): the_row(); 
            $big = get_sub_field('big') ?: 0;
            $small = get_sub_field('small') ?: 0;
          ?>
      <div class="about__item mb-60 small-line">
        <?php if ($big): ?>
        <div class="fw-700 t-20 lh-30 mb-30">
          <?php echo $big; ?>
        </div>
        <?php endif; ?>

        <?php if ($small): ?>
        <div class="t-16 lh-24">
          <?php echo $small; ?>
        </div>
        <?php endif; ?>
      </div>

      <?php endwhile; ?>
      <?php endif; ?>

    </div>

  </div>

  <?php if (have_rows('zdjecia')): ?>
  <?php 
    $counter = 1; 
    $classes = ['first', 'second', 'third']; // Array of classes
  ?>
  <?php while (have_rows('zdjecia')): the_row(); 
        $image = get_sub_field('zdjecie') ?: 0;
        $class = isset($classes[$counter - 1]) ? $classes[$counter - 1] : '';
      ?>
  <img src="<?php echo $image; ?>" class="about__image <?php echo $class; ?>" alt>
  <?php $counter++; // Increment the counter ?>
  <?php endwhile; ?>
  <?php endif; ?>
</div>

<?php get_footer();