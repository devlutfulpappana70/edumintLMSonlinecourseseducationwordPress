<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package edumint
 */

get_header();
$edumint_single_page_layout = edumint_Function( 'Functions' )->page_layout(); //check which layout selected from theme option
?>

    <div id="primary" class="content-area edumint-blog-details">
        <main id="main" class="site-main">
            <div class="blog-area pd-top-120 pd-bottom-120">
                <div class="container">
                    <div class="row">
                        <div class="<?php echo esc_attr( $edumint_single_page_layout['content_column_class'] ); ?>">
                            <div class="blog-details-page-content">
								<?php
								while ( have_posts() ) :
									the_post();

									get_template_part( 'template-parts/content', 'single' );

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
<?php get_footer();
