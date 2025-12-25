<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package edumint
 */
$edumintTag = edumint_Function('Tags'); //template tag class  init

$edumintFunc = edumint_Function('Functions'); //template function class init

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="single-blog-inner style-border">

		<?php $edumintTag->post_thumbnail(); //featured image 
		?>

		<div class="details">
			<?php if (get_post_type() === 'post') : ?>
				<ul class="blog-meta">
					<?php
					/*
					 * edumint blog meta
					 *
					 * @hooked author_meta
					 *
					 * @hooked posted_on
					 * */

					do_action('edumint_blog_page_meta');

					?>
				</ul>
			<?php endif; ?>
			<h3 class="title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<?php edumint_excerpt('55'); //post excerpt
			?>
			<?php if (get_post_type() === 'post') : ?>
				<a class="read-more-text" href="<?php the_permalink(); ?>">
					<?php esc_html_e('READ MORE', 'edumint'); ?> <i class="fa fa-angle-right"></i>
				</a>
			<?php endif; ?>
		</div>
	</div>
</article>