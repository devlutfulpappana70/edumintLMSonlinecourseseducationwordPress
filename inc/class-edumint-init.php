<?php

/**
 * theme init class
 * */
if (!defined('ABSPATH')) {
	exit(); //exit if access directly
}

if (!class_exists('Edumint_Init')) {

	class Edumint_Init
	{

		private static $instance;

		public function __construct()
		{
			//theme setup
			add_action('after_setup_theme', array($this, 'theme_setup'));
			//widget init
			add_action('widgets_init', array($this, 'widgets_init'));
			//theme assets
			add_action('wp_enqueue_scripts', array($this, 'theme_assets'));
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
		 * theme setup
		 * @since 1.0.0
		 * */
		public function theme_setup()
		{
			/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on edumint, use a find and replace
		 * to change 'edumint' to the name of your theme in all the template files.
		 */
			load_theme_textdomain('edumint', get_template_directory() . '/languages');

			// Add default posts and comments RSS feed links to head.
			add_theme_support('automatic-feed-links');

			/*
			 * Let WordPress manage the document title.
			 * By adding theme support, we declare that this theme does not use a
			 * hard-coded <title> tag in the document head, and expect WordPress to
			 * provide it for us.
			 */
			add_theme_support('title-tag');

			/*
			 * Enable support for Post Thumbnails on posts and pages.
			 *
			 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
			 */
			add_theme_support('post-thumbnails');

			/*
			* image size
			*/

			add_image_size('edumint-blog-details', 1155, 592, true);

			add_image_size('edumint-archive', 365, 365, true);

			add_image_size('edumint_blog_350×236', 350, 236, true);

			add_image_size('edumint_instructor_443×500', 443, 500, true);

			add_image_size('edumint_instructor_350×395', 350, 395, true);

			add_image_size('edumint_course_348×188', 348, 188, true);

			add_image_size('edumint_course_233×120', 233, 120, true);

			add_image_size('edumint_event_730×475', 730, 475, true);

			// This theme uses wp_nav_menu() in one location.
			register_nav_menus(array(
				'main-menu' => esc_html__('Primary Menu', 'edumint'),
			));
			// editor style
			add_editor_style();

			/*
			 * Switch default core markup for search form, comment form, and comments
			 * to output valid HTML5.
			 */
			add_theme_support('html5', array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
			));

			// Set up the WordPress core custom background feature.
			add_theme_support('custom-background', apply_filters('edumint_custom_background_args', array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)));

			// Add theme support for selective refresh for widgets.
			add_theme_support('customize-selective-refresh-widgets');

			/**
			 * Add support for core custom logo.
			 *
			 * @link https://codex.wordpress.org/Theme_Logo
			 */
			add_theme_support('custom-logo', array(
				'height'      => 150,
				'width'       => 300,
				'flex-width'  => true,
				'flex-height' => true,
			));

			// This variable is intended to be overruled from themes.
			// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
			$GLOBALS['content_width'] = apply_filters('edumint_content_width', 640);

			//post formats
			add_theme_support('post-formats', array('image', 'video', 'quote', 'link', 'gallery'));

			//load theme dependency files
			self::include_files();
		}


		/**
		 * widgets_init
		 * @since 1.0.0
		 * */
		public function widgets_init()
		{

			register_sidebar(array(
				'name'          => esc_html__('Sidebar', 'edumint'),
				'id'            => 'sidebar-1',
				'description'   => esc_html__('Add Sidebar widgets here.', 'edumint'),
				'before_widget' => '<div id="%1$s" class="widget %2$s widget-border">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4 class="widget-title">',
				'after_title'   => '</h4>',
			));
		}

		/**
		 * include files
		 * @since 1.0.0
		 * */
		public function include_files()
		{

			$includes_files = array(
				array(
					'file-name' => 'breadcrumb',
					'file-path' => EDUMINT_INC
				),
				array(
					'file-name' => 'class-edumint-excerpt',
					'file-path' => EDUMINT_INC
				),
				array(
					'file-name' => 'comments-modification',
					'file-path' => EDUMINT_INC
				),
				array(
					'file-name' => 'class-edumint-general-hooks',
					'file-path' => EDUMINT_INC
				),
				array(
					'file-name' => 'class-edumint-blog-hooks',
					'file-path' => EDUMINT_INC
				),
				array(
					'file-name' => 'activate',
					'file-path' => EDUMINT_INC . '/plugins/tgma'
				),
				array(
					'file-name' => 'theme-customize-styles',
					'file-path' => EDUMINT_THEME_STYLESHEETS
				),

			);

			if (is_array($includes_files) && !empty($includes_files)) {
				foreach ($includes_files as $file) {
					if (file_exists($file['file-path'] . '/' . $file['file-name'] . '.php')) {
						require_once $file['file-path'] . '/' . $file['file-name'] . '.php';
					}
				}
			}
		}

		/**
		 * theme assets
		 * @since 1.0.0
		 * */
		public function theme_assets()
		{
			self::theme_css();
			self::theme_js();
		}

		/*
		*edumint load font
		*/
		public static function edumint_fonts_url()
		{
			$font_url = '';
			if ('off' !== esc_html_x('on', 'Google font: on or off', 'edumint')) :
				$font_url = add_query_arg(
					array(
						'family' => urlencode('Rubik:400,400i,500,600,700,800display=swap"'),
					),
					"//fonts.googleapis.com/css"
				);
			endif;

			return apply_filters('edumint_google_font_url', esc_url($font_url));
		}

		/**
		 * theme css
		 * @since 1.0.0
		 * */
		public function theme_css()
		{

			wp_enqueue_style('edumint-font', self::edumint_fonts_url(), array(), EDUMINT_VERSION, 'all');

			wp_enqueue_style('edumint-line-awesome', EDUMINT_CSS . '/line-awesome.css', array(), EDUMINT_VERSION, 'all');
			wp_enqueue_style('font-awesome', EDUMINT_CSS . '/font-awesome.css', array(), EDUMINT_VERSION, 'all');
			wp_enqueue_style('meanmenu', EDUMINT_CSS . '/meanmenu.css', array(), EDUMINT_VERSION, 'all');

			$edumint_dynamic_rtl_mode_status = isset($_GET['rtl']) ? $_GET['rtl'] : 'no';

			if (1 == edumint_switcher_option('rtl_enable') || ('yes' == $edumint_dynamic_rtl_mode_status)) {
				wp_enqueue_style('bootstrap-rtl', EDUMINT_CSS . '/bootstrap-rtl.min.css', array(), EDUMINT_VERSION, 'all');
				wp_enqueue_style('edumint-main-rtl-style', EDUMINT_CSS . '/style-rtl.css', array(), EDUMINT_VERSION, 'all');
				wp_enqueue_style('edumint-rtl-style', get_theme_file_uri() . '/style-rtl.css', array(), EDUMINT_VERSION, 'all');
				wp_enqueue_style('edumint-rtl-responsive', EDUMINT_CSS . '/responsive-rtl.css', array(), EDUMINT_VERSION, 'all');
				wp_enqueue_style('edumint-custom-rtl', EDUMINT_CSS . '/custom-rtl.css', array(), EDUMINT_VERSION, 'all');
			} else {
				wp_enqueue_style('bootstrap', EDUMINT_CSS . '/bootstrap.min.css', array(), EDUMINT_VERSION, 'all');
				wp_enqueue_style('edumint-main-style', EDUMINT_CSS . '/style.css', array(), EDUMINT_VERSION, 'all');
				wp_enqueue_style('edumint-style', get_stylesheet_uri());
				wp_enqueue_style('edumint-responsive', EDUMINT_CSS . '/responsive.css', array(), EDUMINT_VERSION, 'all');
			}
		}

		/**
		 * theme js
		 * @since 1.0.0
		 * */
		public function theme_js()
		{

			wp_enqueue_script('bootstrap-bundle',  EDUMINT_JS . '/bootstrap.bundle.min.js', array('jquery'), EDUMINT_VERSION, true);
			wp_enqueue_script('meanmenu',  EDUMINT_JS . '/meanmenu.js', array('jquery'), EDUMINT_VERSION, true);
			wp_enqueue_script('edumint-main-script',  EDUMINT_JS . '/main.js', array('jquery'), EDUMINT_VERSION, true);

			if (is_singular() && comments_open() && get_option('thread_comments')) {
				wp_enqueue_script('comment-reply');
			}
		}
	} //end class

	Edumint_Init::getInstance();
}
