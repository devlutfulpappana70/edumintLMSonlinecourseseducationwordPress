<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package edumint
 */
get_header();
$edumint_single_page_layout = edumint_Function( 'Functions' )->page_layout();
if ( 'blank' == $edumint_single_page_layout['edumint_sidebar_activity'] ) {  //if blank select from page
	while ( have_posts() ) :
		the_post();

		get_template_part( 'template-parts/content-page-blank' );

		// If comments are open or we have at least one comment, load up the comment template.
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;

	endwhile; // End of the loop.
} else { ?>

    <div id="primary" class="content-area">
        <main id="main" class="site-main">
            <div class="blog-area pd-top-120 pd-bottom-120">
                <div class="container">
                    <div class="row">
                        <div class="<?php echo esc_attr( $edumint_single_page_layout['content_column_class'] ); ?>">
                            <div class="blog-details-page-inner">
								<?php
								while ( have_posts() ) :
									the_post();

									get_template_part( 'template-parts/content', 'page' );

									// If comments are open or we have at least one comment, load up the comment template.
									if ( comments_open() || get_comments_number() ) :
										comments_template();
									endif;

								endwhile; // End of the loop.
								?>
                            </div>
                        </div>
						<?php if ( 'full-width' != $edumint_single_page_layout['edumint_sidebar_activity'] ) : ?>
                            <div class="col-lg-4 <?php echo esc_attr( $edumint_single_page_layout['sidebar_column_class'] ); ?>">
								<?php get_sidebar(); ?>
                            </div>
						<?php endif; ?>
                    </div>
                </div>
            </div>
        </main><!-- #main -->
    </div><!-- #primary -->
<?php } ?>

<?php get_footer();