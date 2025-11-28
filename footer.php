<?php
/**
 * The footer
 *
 * @package Bathe
 */


?>

<?php 

$footer_links = get_field('footer', 'option');
?>
</main>

<footer class="footer">
  <div class="container">
    <ul class="footer__nav unstyled-list">
      <?php if ($footer_links): ?>
      <?php foreach ($footer_links as $link): ?>
      <?php if (!empty($link['link'])): ?>
      <li>
        <a href="<?php echo esc_url($link['link']['url']); ?>">
          <?php echo esc_html($link['link']['title']); ?>
        </a>
      </li>
      <?php endif; ?>
      <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </div>
</footer>


<?php wp_footer(); ?>
</body>

</html>