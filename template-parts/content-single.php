<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package edumint
 */
$edumintTag = edumint_Function( 'Tags' ); //template tag class  init

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

   <div class="single-blog-inner">

            <?php $edumintTag->post_thumbnail(); //featured image ?>

            <div class="details">
                <ul class="blog-meta">
                    <?php do_action( 'edumint_single_post_before_content' ); ?>
                </ul>

                <?php the_content(); ?>

            </div>
	
        <div class="link-page"><?php edumint_Functions::link_pages(); //link pages ?></div>

		<?php

		/**
		 * edumint_after_content_in_single_page hook.
		 *
		 * @hooked tag_and_cats
		 *
		 *
		 * @hooked related_post
		 */

		do_action( 'edumint_after_content_in_single_page' );

		?>

    </div>

</article>