<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Bootscore
 *
 * @version 5.2.0.0
 */

?>

<footer>

  <div class="bootscore-footer pt-3 pb-3">
    <div class="container">

<div class="row">

<div class="md-col-12">
  <a href="">USCS Home</a> - <a href="/about-uscs">About USCS</a> - <a href="/forms-library">Forms Library</a> - <a href="/contact-us">Contact Us</a>
</div>


</div>
      <!-- Bootstrap 5 Nav Walker Footer Menu -->

      <!-- Bootstrap 5 Nav Walker Footer Menu End -->

    </div>
  </div>

  <div class="bootscore-info bg-light text-muted border-top py-2 text-center">
    <div class="container">
      <small>&copy;&nbsp;<?php echo Date('Y'); ?> - <?php bloginfo('name'); ?></small>
    </div>
  </div>

</footer>


</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>
