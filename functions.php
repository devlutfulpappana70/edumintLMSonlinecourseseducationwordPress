<?php

/**
 * edumint functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package edumint
 */

/**
 * Define Const for theme Dir
 * @since 1.0.0
 * */
define('edumint_ROOT_PATH', get_template_directory());
define('EDUMINT_ROOT_URL', get_template_directory_uri());
define('EDUMINT_CSS', EDUMINT_ROOT_URL . '/assets/css');
define('EDUMINT_JS', EDUMINT_ROOT_URL . '/assets/js');
define('EDUMINT_INC', edumint_ROOT_PATH . '/inc');
define('EDUMINT_THEME_OPTIONS', EDUMINT_INC . '/theme-options');
define('EDUMINT_THEME_STYLESHEETS', EDUMINT_INC . '/theme-stylesheets');
define('EDUMINT_THEME_OPTIONS_IMG', EDUMINT_ROOT_URL . '/inc/theme-options/img');

/**
 * define theme info
 * @since 1.0.0
 * */
if (is_child_theme()) {
	$edumint_theme        = wp_get_theme();
	$edumint_parent_theme = $edumint_theme->Template;
	$edumint_theme_info   = wp_get_theme($edumint_parent_theme);
} else {
	$edumint_theme_info = wp_get_theme();
}
define('EDUMINT_DEV_MODE', true);
$edumint_version = EDUMINT_DEV_MODE ? time() : $edumint_theme_info->get('Version');
define('EDUMINT_NAME', $edumint_theme_info->get('Name'));
define('EDUMINT_VERSION', $edumint_version);
define('EDUMINT_AUTHOR', $edumint_theme_info->get('Author'));
define('EDUMINT_AUTHOR_URI', $edumint_theme_info->get('AuthorURI'));


/*
 * include theme helper function
 * @since 1.0.0
 * */
if (file_exists(EDUMINT_INC . '/template-functions.php') && EDUMINT_INC . '/template-tags.php') {
	require_once EDUMINT_INC . '/template-functions.php';
	require_once EDUMINT_INC . '/template-tags.php';

	function edumint_Function($instance)
	{
		$new_instance = false;
		switch ($instance) {
			case ("Functions"):
				$new_instance = class_exists('edumint_Functions') ? edumint_Functions::getInstance() : false;
				break;
			case ("Tags"):
				$new_instance = class_exists('Edumint_Tags') ? Edumint_Tags::getInstance() : false;
				break;
			default:
				$new_instance = false;
				break;
		}

		return $new_instance;
	}
}
/*
* Include codester helper functions
* @since 1.0.0
*/
if (file_exists(EDUMINT_INC . '/get-theme-options.php')) {
	require_once EDUMINT_INC . '/get-theme-options.php';
}

/*
* Include theme init file
* @since 1.0.0
*/
if (file_exists(EDUMINT_INC . '/class-edumint-init.php')) {
	require_once EDUMINT_INC . '/class-edumint-init.php';
}


function edumint_move_comment_field_to_bottom($fields)
{
	$comment_field   = $fields['comment'];
	$comment_cookies = $fields['cookies'];
	unset($fields['comment']);
	unset($fields['cookies']);
	$fields['comment'] = $comment_field;
	$fields['cookies'] = $comment_cookies;

	return $fields;
}

add_filter('comment_form_fields', 'edumint_move_comment_field_to_bottom', 99, 1);
