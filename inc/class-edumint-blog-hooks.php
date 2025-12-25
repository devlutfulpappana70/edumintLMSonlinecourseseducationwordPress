<?php

/**
 * theme Hook class
 * */
if (!defined('ABSPATH')) {
	exit(); //exit if access directly
}

if (!class_exists('edumint_blog_hook')) {

	class edumint_blog_hook
	{

		public $edumintTag;

		public $edumintFunctions;

		private static $instance;

		public function __construct()
		{

			//Tags class init
			$this->edumintTag = edumint_Function('Tags');

			$this->edumintFunctions = edumint_Function('Functions');

			//display blog meta
			add_action('edumint_single_post_before_content', array($this, 'author_meta'));

			add_action('edumint_single_post_before_content', array($this, 'posted_on'));

			add_action('edumint_single_post_before_content', array($this, 'category'));

			//tag and social share display from here
			add_action('edumint_after_content_in_single_page', array($this, 'tag_and_cats'));

			//blog page meta
			add_action('edumint_blog_page_meta', array($this, 'author_meta'));

			add_action('edumint_blog_page_meta', array($this, 'posted_on'));

			add_action('edumint_blog_page_meta', array($this, 'category'));

			add_action('edumint_blog_page_meta', array($this, 'comment_count'));
		}


		/**
		 * getInstance();
		 * @since 1.0.0
		 * */
		public static function getInstance()
		{
			if (null == self::$instance) {
				self::$instance = new self();
			}

			return self::$instance;
		}


		/**
		 * display blog meta
		 * @since 1.0.0
		 *
		 */
		public function single_page_top()
		{
		}

		/**
		 * tag and social share
		 * @since 1.0.0
		 *
		 */
		public function tag_and_cats()
		{
			if ('post' === get_post_type()) : ?>
				<?php if (!empty(get_the_tag_list() || get_the_category_list())) : ?>
					<div class="tag-and-cat">
						<div class="tag-and-cat_wrapper">
							<?php if (!empty(get_the_category_list())) : ?>
								<div class="edumint_cats">
									<span><?php echo esc_html__('Categories:', 'edumint'); ?></span>
									<?php echo get_the_category_list(esc_html__(' ', 'edumint')); ?>

								</div>
							<?php endif; ?>
							<?php if (!empty(get_the_tag_list())) : ?>
								<div class="edumint_tags">
									<span><?php echo esc_html__('Related Tags:', 'edumint'); ?> </span>
									<?php echo get_the_tag_list('', esc_html_x(' ', 'list item separator', 'edumint')); ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>
			<?php
			endif;
		}


		/**
		 * author name
		 * @since 1.0.0
		 *
		 */
		public function author_meta()
		{
			if (edumint_get_option('blog_author_enable', 1)) : ?>
				<li>
					<?php $this->edumintTag->posted_by(); //author name 
					?>
				</li>
			<?php endif;
		}

		/**
		 * post date
		 * @since 1.0.0
		 *
		 */
		public function posted_on()
		{
			if (edumint_get_option('blog_date_enable', 1)) : ?>
				<li>
					<?php $this->edumintTag->posted_on(); //post date 
					?>
				</li>
			<?php endif;
		}

		/**
		 * post date
		 * @since 1.0.0
		 *
		 */
		public function category()
		{
			if (edumint_get_option('blog_category_enable', 1)) :
			?>
				<?php $categories =  get_the_terms(get_the_ID(), 'category'); ?>
				<li><span><i class="fa fa-folder-open"></i><a href="<?php echo esc_url(get_tag_link($categories[0]->term_id)); ?>"><?php echo esc_html($categories[0]->name); ?></a></span></li>
			<?php endif;
		}

		/**
		 * Comment count
		 * @since 1.0.0
		 *
		 */
		public function comment_count()
		{
			if (edumint_get_option('blog_commnet_enable', 0)) :
			?>
				<li>
					<span class="comments">
						<i class="fa fa-comments"></i>
						<?php comments_popup_link(); ?>
					</span>
				</li>
<?php endif;
		}
	} //end class

	edumint_blog_hook::getInstance();
} //endif