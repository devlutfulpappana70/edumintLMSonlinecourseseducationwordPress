<?php
/*
 * Theme Metabox Options
 * @package edumint
 * @since 1.0.0
 * */

if (!defined('ABSPATH')) {
	exit(); // exit if access directly
}

if (class_exists('CSF')) {


	$edumint_prefix = 'edumint';


	//video meta
	CSF::createMetabox($edumint_prefix . '_post_video', array(
		'title'     => esc_html__('Add Video', 'edumint'),
		'post_type' => 'post',
	));

	CSF::createSection($edumint_prefix . '_post_video', array(
		'fields' => array(
			array(
				'id'      => 'videoid',
				'type'    => 'text',
				'title'   => esc_html__('Enter Youtube Video Id', 'edumint'),
				'desc'    => esc_html__('Keep blank to hide video section in post details', 'edumint'),
				'default' => 'WwvNiN2_Jlk'
			),
			array(
				'id'      => 'videotitle',
				'type'    => 'text',
				'title'   => esc_html__('Enter Youtube Video Title', 'edumint'),
				'default' => esc_html__('Expression in New Human Rights Policy', 'edumint')
			),
			array(
				'id'      => 'videocontent',
				'type'    => 'textarea',
				'title'   => esc_html__('Enter Youtube Video Content', 'edumint'),
				'default' => esc_html__('No one rejects, dislikes, or avoids pleasure itself, because it is pleasure, but because those who do not know how to pursue pleasure rationally encounter consequences that are extremely painful. Nor again is there anyone who loves or pursues or desires to obtain pain of itself, because it is pain, but because occasionally circumstances occur in which toil and pain can procure him some great pleasure.', 'edumint')
			),
			array(
				'id'    => 'videoimage',
				'type'  => 'media',
				'title' => esc_html__('Video Background Image', 'edumint'),
			),
		)
	));


	/*-------------------------------------
	   Page Options
   -------------------------------------*/
	$edumint_group_meta = 'edumint_page_meta';
	CSF::createMetabox($edumint_group_meta, array(
		'title'     => 'Page Options',
		'post_type' => 'page',
	));

	//
	// Create a section
	CSF::createSection($edumint_group_meta, array(
		'title'  => esc_html__('Header Option', 'edumint'),
		'fields' => array(
			array(
				'id'      => 'header_style', // Header Style
				'type'    => 'button_set',
				'title'   => esc_html__('Header Style', 'edumint'),
				'options' => array(
					'premade-header' => esc_html__('Pre Made Header', 'edumint'),
					'header-builder' => esc_html__('Header Builder', 'edumint'),
				),
				'default' => 'premade-header',
			),
			array(
				'type'       => 'subheading',
				'content'    => esc_html__('Header Option', 'edumint'),
				'dependency' => array('header_style', '==', 'premade-header'),
			),
			//
			// nav select
			array(
				'id'         => $edumint_prefix . '_nav_menu',
				'type'       => 'image_select',
				'title'      => esc_html__('Select Header', 'edumint'),
				'dependency' => array('header_style', '==', 'premade-header'),
				'options'    => array(
					'header-one' => EDUMINT_THEME_OPTIONS_IMG . '/nav/nav-01.png',
					'header-two' => EDUMINT_THEME_OPTIONS_IMG . '/nav/nav-02.png',
					'header-three' => EDUMINT_THEME_OPTIONS_IMG . '/nav/nav-03.png',
					'header-four' => EDUMINT_THEME_OPTIONS_IMG . '/nav/nav-04.png',
				),
				'default'    => 'header-one'
			),
			array(
				'id'          => 'header-builder',
				'type'        => 'select',
				'title'       => esc_html__('Select Header', 'edumint'),
				'placeholder' => esc_html__('Select a Header', 'edumint'),
				'options'     => edumint_Function('Functions')->get_header_builder_library(),
				'dependency'  => array('header_style', '==', 'header-builder'),
				'desc'        => esc_html__("You need to create first header from header builder", 'edumint')

			),

		)
	));

	//
	// layout select
	CSF::createSection($edumint_group_meta, array(
		'title'  => esc_html__('Page Layout', 'edumint'),
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => esc_html__('Select Page Layout', 'edumint'),
			),
			array(
				'id'      => $edumint_prefix . '_layout',
				'type'    => 'image_select',
				'title'   => esc_html__('Select Page Layout', 'edumint'),
				'options' => array(
					'full-width'    => EDUMINT_THEME_OPTIONS_IMG . '/page/D.png',
					'left-sidebar'  => EDUMINT_THEME_OPTIONS_IMG . '/page/L.png',
					'right-sidebar' => EDUMINT_THEME_OPTIONS_IMG . '/page/R.png',
					'blank'         => EDUMINT_THEME_OPTIONS_IMG . '/page/B.png',
				),
				'default' => 'full-width'
			),

		)
	));

	//
	// breadcrumb
	CSF::createSection($edumint_group_meta, array(
		'title'  => esc_html__('Breadcrumb', 'edumint'),
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => esc_html__('Breadcrumb', 'edumint'),
			),
			array(
				'id'      => $edumint_prefix . '_breadcrumb',
				'title'   => esc_html__('Breadcrumb', 'edumint'),
				'type'    => 'select',
				'options' => array(
					'show' => esc_html__('Show', 'edumint'),
					'hide' => esc_html__('Hide', 'edumint'),
				),
				'default' => 'show'
			),
		)

	));

	// Create a section
	CSF::createSection($edumint_group_meta, array(
		'title'  => esc_html__('Footer Option', 'edumint'),
		'fields' => array(
			array(
				'id'         => 'enable_footer_builder',
				'title'      => esc_html__('Enable Footer Builder', 'edumint'),
				'type'       => 'switcher',
				'desc'       => wp_kses(__('You can set <mark>Yes / No</mark> to use footer builder', 'edumint'), $edumint_allowed_html),
				'default'    => false,
			),
			array(
				'id'          => 'footer-builder-id',
				'type'        => 'select',
				'title'       => esc_html__('Select Footer', 'edumint'),
				'placeholder' => esc_html__('Select a Footer', 'edumint'),
				'options'     => Edumint_Function('Functions')->get_footer_builder_library(),
				'desc'        => esc_html__("You need to create first footer from footer builder", 'edumint'),
				'dependency'  => array('enable_footer_builder', '==', true)
			),
		)
	));


	/*-------------------------------------
	  event Meta
   -------------------------------------*/
	$edumint_group_meta = 'edumint_event_meta';
	CSF::createMetabox($edumint_group_meta, array(
		'title'     => esc_html__('Event Option', 'edumint'),
		'post_type' => 'event',
		'data_type'          => 'unserialize',
	));

	//
	// Create a section
	CSF::createSection($edumint_group_meta, array(
		'title'  => esc_html__('Event Info', 'edumint'),
		'fields' => array(
			array(
				'id'    => $edumint_prefix . '_event_start_date',
				'type'  => 'date',
				'title' => esc_html__('Start Date', 'edumint'),
			),
			array(
				'id'    => $edumint_prefix . '_event_start_time',
				'type'  => 'text',
				'title' => esc_html__('Start Time', 'edumint'),
			),
			array(
				'id'    => $edumint_prefix . '_event_end_date',
				'type'  => 'date',
				'title' => esc_html__('End Date', 'edumint'),
			),
			array(
				'id'    => $edumint_prefix . '_event_end_time',
				'type'  => 'text',
				'title' => esc_html__('End Time', 'edumint'),
			),
			array(
				'id'    => $edumint_prefix . '_participants',
				'type'  => 'text',
				'title' => esc_html__('Total Participants', 'edumint'),
			),
			array(
				'id'    => $edumint_prefix . '_location',
				'type'  => 'text',
				'title' => esc_html__('Location', 'edumint'),
			),
			array(
				'id'    => $edumint_prefix . '_map',
				'type'  => 'map',
				'title' => esc_html__('Map', 'edumint'),
			),
			array(
				'id'          => $edumint_prefix . '_event_contact_form',
				'type'        => 'select',
				'title'       => esc_html__('Select Form', 'edumint'),
				'placeholder' => esc_html__('Select Contact Form', 'edumint'),
				'options'     => edumint_core_post_query('wpcf7_contact_form'),
			),
		)
	));

	/*-------------------------------------
	  course Meta
   -------------------------------------*/
	$edumint_course_meta = 'edumint_course_meta';
	CSF::createMetabox($edumint_course_meta, array(
		'post_type' => 'courses',
		'title'     => esc_html__('Course Logo', 'edumint'),
		'data_type'          => 'unserialize',
	));

	//
	// Create a section
	CSF::createSection($edumint_course_meta, array(
		'fields' => array(
			array(
				'id'    => $edumint_prefix . '_course_icon',
				'type'  => 'upload',
				'title' => esc_attr__('Upload Course Logo', 'edumint'),
			),

		)
	));
}//endif