<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package edumint
 */


?>

</div><!-- #content -->

<?php edumint_Function( 'Functions' )->footer(); //footer  ?>

<?php do_action( 'edumint_before_footer' ); ?>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
