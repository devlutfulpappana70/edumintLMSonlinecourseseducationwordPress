<?php
// Control core classes for avoid errors
if ( class_exists( 'CSF' ) ) {
	$edumint_allowed_html = edumint_Function( 'Functions' )->kses_allowed_html( array( 'mark' ) );

	//
	// Set a unique slug-like ID
	$edumint_prefix = 'edumint';

	//
	// Create options
	CSF::createOptions( $edumint_prefix . '_theme_options', array(
		'menu_title'      => 'Theme Option',
		'menu_slug'       => 'edumint-theme-option',
		'menu_type'       => 'submenu',
		'enqueue_webfont' => true,
		'show_footer'     => false,
		'show_in_customizer'      => true,
		'footer_text'             => '',
		'footer_after'            => '',
		'footer_credit'           => '',
		'framework_title' => EDUMINT_NAME . ' <small>V- ' . esc_html( EDUMINT_VERSION ) . esc_html__( ' By ', 'edumint' ) . '<a href="' . esc_url( EDUMINT_AUTHOR_URI ) . '" target="_blank">' . EDUMINT_AUTHOR . '</a> </small>',
	) );

	//
	// Create a section
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'title'  => 'General',
		'icon'   => 'fa fa-wrench',
		'fields' => array(

			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( 'Preloader Options', 'edumint' ) . '</h3>'
			),
			array(
				'id'      => 'preloader_enable',
				'title'   => esc_html__( 'Preloader', 'edumint' ),
				'type'    => 'switcher',
				'desc'    => wp_kses( __( 'you can set <mark>Yes / No</mark> to enable/disable preloader', 'edumint' ), $edumint_allowed_html ),
				'default' => true,
			),
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( 'Back Top Options', 'edumint' ) . '</h3>'
			),
			array(
				'id'      => 'back_top_enable',
				'title'   => esc_html__( 'Back Top', 'edumint' ),
				'type'    => 'switcher',
				'desc'    => wp_kses( __( 'you can set <mark>Yes / No</mark> to show/hide back to top', 'edumint' ), $edumint_allowed_html ),
				'default' => true,
			),

		)
	) );

	/*-------------------------------------------------------
	   ** Entire Site Header  Options
	 --------------------------------------------------------*/
	CSF::createSection( $edumint_prefix . '_theme_options', array(
			'title' => esc_html__( 'Header Option', 'edumint' ),
			'id'    => 'entire_site_header_options',
			'icon'  => 'fa fa-header'
		)
	);
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'title'  => esc_html__( 'Theme Logos', 'edumint' ),
		'id'     => 'logo_options',
		'icon'   => 'fa fa-ellipsis-h',
		'parent' => 'entire_site_header_options',
		'fields' => array(
			array(
				'id'      => 'header_style', // Header Style
				'type'    => 'button_set',
				'title'   => esc_html__( 'Header Style', 'edumint' ),
				'options' => array(
					'premade-header' => esc_html__( 'Pre Made Header', 'edumint' ),
					'header-builder' => esc_html__( 'Header Builder', 'edumint' ),
				),
				'default' => 'premade-header',
			),
			array(
				'type'       => 'subheading',
				'content'    => '<h3>' . esc_html__( 'Premade Header Options', 'edumint' ) . '</h3>',
				'dependency' => array( 'header_style', '==', 'premade-header' ),
			),
			//
			// nav select
			array(
				'id'         => 'nav_menu',
				'type'       => 'image_select',
				'dependency' => array( 'header_style', '==', 'premade-header' ),
				'title'      => esc_html__( 'Select Header Style', 'edumint' ),
				'options'    => array(
					'header-one' => EDUMINT_THEME_OPTIONS_IMG . '/nav/nav-01.png',
					'header-two' => EDUMINT_THEME_OPTIONS_IMG . '/nav/nav-02.png',
					'header-three' => EDUMINT_THEME_OPTIONS_IMG . '/nav/nav-03.png',
					'header-four' => EDUMINT_THEME_OPTIONS_IMG . '/nav/nav-04.png',
				),
				'default'    => 'header-one'
			),
			array(
				'id'         => 'logo_nav_one',
				'title'      => esc_html__( 'Upload Logo ', 'edumint' ),
				'type'       => 'media',
				'library'    => 'image',
				'desc'       => wp_kses( __( ' NT: this logo will overwrite <mark>Customizer>Site Identity</mark> uploaded logo', 'edumint' ), $edumint_allowed_html ),
				'dependency' =>
					array(
						array( 'header_style', '==', 'premade-header' ),
						array( 'nav_menu', '==', 'header-one' ),
					),
			),
			array(
				'id'         => 'logo_nav_two',
				'title'      => esc_html__( 'Upload Logo', 'edumint' ),
				'type'       => 'media',
				'library'    => 'image',
				'desc'       => wp_kses( __( ' NT: this logo will overwrite <mark>Customizer>Site Identity</mark> uploaded logo', 'edumint' ), $edumint_allowed_html ),
				'dependency' =>
					array(
						array( 'header_style', '==', 'premade-header' ),
						array( 'nav_menu', '==', 'header-two' ),
					),
			),
			array(
				'id'         => 'search_enable_menu_one',
				'title'      => esc_html__( 'Display Search ', 'edumint' ),
				'type'       => 'switcher',
				'desc'       => wp_kses( __( 'you can set <mark>Yes / No</mark> to enable/disable search in menu', 'edumint' ), $edumint_allowed_html ),
				'dependency' =>
					array(
						array( 'header_style', '==', 'premade-header' ),
						array( 'nav_menu', '==', 'header-one' ),
					),
			),
			array(
				'id'         => 'search_enable_menu_two',
				'title'      => esc_html__( 'Display Search', 'edumint' ),
				'type'       => 'switcher',
				'desc'       => wp_kses( __( 'you can set <mark>Yes / No</mark> to enable/disable search in menu', 'edumint' ), $edumint_allowed_html ),
				'dependency' =>
					array(
						array( 'header_style', '==', 'premade-header' ),
						array( 'nav_menu', '==', 'header-two' ),
					),
			),
			array(
				'id'         => 'custom-button',
				'type'       => 'repeater',
				'title'      => esc_html__( 'Custom Nav Button', 'edumint' ),
				'dependency' =>
					array(
						array( 'header_style', '==', 'premade-header' ),
						array( 'nav_menu', '==', 'header-one',  'header-two' ),
					),
				'fields'     => array(
					array(
						'id'    => 'btn_txt',
						'type'  => 'text',
						'title' => esc_html__( 'Button Text', 'edumint' ),
					),
					array(
						'id'    => 'btn_url',
						'type'  => 'text',
						'title' => esc_html__( 'Button Url', 'edumint' ),
					),
					array(
						'id'         => 'active_status',
						'title'      => esc_html__( 'Is Active ?', 'edumint' ),
						'type'       => 'switcher',
						'desc'       => wp_kses( __( 'you can set <mark>Yes / No</mark> to Show Active Color In Your Button', 'edumint' ), $edumint_allowed_html ),
						'default'    => false,
					),

				),
			),
			array(
				'id'    => 'call_text',
				'type'  => 'text',
				'title' => esc_html__( 'Call Text', 'edumint' ),
				'dependency' =>
					array(
						array( 'nav_menu', '==', 'header-three' ),
					)
			),
			array(
				'id'    => 'call_number',
				'type'  => 'text',
				'title' => esc_html__( 'Call Number', 'edumint' ),
				'dependency' =>
					array(
						array( 'nav_menu', '==', 'header-three' ),
					)
			),
			array(
				'type'       => 'subheading',
				'content'    => '<h3>' . esc_html__( 'Top Bar Option', 'edumint' ) . '</h3>',
				'dependency' => array( 'header_style', '==', 'premade-header' ),
			),
			array(
				'id'         => 'top_bar_enable',
				'title'      => esc_html__( 'Enable Top Bar', 'edumint' ),
				'type'       => 'switcher',
				'desc'       => wp_kses( __( 'you can set <mark>Yes / No</mark> to enable/disable top bar', 'edumint' ), $edumint_allowed_html ),
				'default'    => true,
				'dependency' => array( 'header_style', '==', 'premade-header' ),
			),
			array(
				'id'         => 'topbar-left-info',
				'type'       => 'repeater',
				'title'      => esc_html__( 'Top Bar Left Info', 'edumint' ),
				'dependency' =>
					array(
						array( 'header_style', '==', 'premade-header' ),
						array( 'top_bar_enable', '==', true )
					),
				'fields'     => array(
					array(
						'id'    => 'icon',
						'type'  => 'icon',
						'title' => esc_html__( 'Pick Up Your Icon', 'edumint' ),
					),
					array(
						'id'    => 'text',
						'type'  => 'text',
						'title' => esc_html__( 'Enter Info Text', 'edumint' ),
					),

				),
			),
			array(
				'id'         => 'topbar-social-icon',
				'type'       => 'repeater',
				'title'      => esc_html__( 'Social Profile', 'edumint' ),
				'dependency' =>
					array(
						array( 'header_style', '==', 'premade-header' ),
						array( 'top_bar_enable', '==', true )
					),
				'fields'     => array(
					array(
						'id'    => 'icon',
						'type'  => 'icon',
						'title' => esc_html__( 'Pick Up Your Icon', 'edumint' ),
					),
					array(
						'id'    => 'link',
						'type'  => 'text',
						'title' => esc_html__( 'Enter Social Url', 'edumint' ),
					),

				),
			),
			array(
				'id'          => 'header-builder',
				'type'        => 'select',
				'title'       => esc_html__( 'Select Header', 'edumint' ),
				'placeholder' => esc_html__( 'Select a Header', 'edumint' ),
				'options'     => edumint_Function( 'Functions' )->get_header_builder_library(),
				'dependency'  => array( 'header_style', '==', 'header-builder' ),
				'desc'        => esc_html__( "You need to create first header from header builder", 'edumint' )

			),
		)
	) );
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'title'  => esc_html__( 'Breadcrumb', 'edumint' ),
		'id'     => 'breadcrumb_options',
		'icon'   => 'fa fa-ellipsis-h',
		'parent' => 'entire_site_header_options',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( 'Breadcrumb Options', 'edumint' ) . '</h3>'
			),
			array(
				'id'      => 'breadcrumb_enable',
				'title'   => esc_html__( 'Breadcrumb', 'edumint' ),
				'type'    => 'switcher',
				'desc'    => wp_kses( __( 'you can set <mark>Yes / No</mark> to show/hide breadcrumb', 'edumint' ), $edumint_allowed_html ),
				'default' => true,
			),
		)
	) );

	/*-------------------------------------------------------
	   ** Pages and Template
	 --------------------------------------------------------*/
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'id'    => 'pages_and_template',
		'title' => esc_html__( 'Pages & Template', 'edumint' ),
		'icon'  => 'fa fa-files-o'
	) );

	// blog optoins
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'title'  => esc_html__( 'Blog Page', 'edumint' ),
		'id'     => 'blog_page',
		'icon'   => 'fa fa-ellipsis-h',
		'parent' => 'pages_and_template',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( 'Blog Page Option', 'edumint' ) . '</h3>'
			),
			array(
				'id'      => $edumint_prefix . '_blog_layout',
				'type'    => 'image_select',
				'title'   => esc_html__( 'Select Page Layout', 'edumint' ),
				'options' => array(
					'full-width'    => EDUMINT_THEME_OPTIONS_IMG . '/page/D.png',
					'left-sidebar'  => EDUMINT_THEME_OPTIONS_IMG . '/page/L.png',
					'right-sidebar' => EDUMINT_THEME_OPTIONS_IMG . '/page/R.png',
				),
				'default' => 'right-sidebar'
			),
			array(
				'type'  => 'switcher',
				'id'    => 'blog_author_enable',
				'title' => esc_html__( 'Display Author Name', 'edumint' ),
				'default' => true,
			),
			array(
				'type'  => 'switcher',
				'id'    => 'blog_date_enable',
				'title' => esc_html__( 'Display Date', 'edumint' ),
				'default' => true,
			),
			array(
				'type'  => 'switcher',
				'id'    => 'blog_category_enable',
				'title' => esc_html__( 'Display Category', 'edumint' ),
				'default' => true,
			),
			array(
				'type'  => 'switcher',
				'id'    => 'blog_commnet_enable',
				'title' => esc_html__( 'Display Comment Count', 'edumint' ),
				'default' => true,
			),
			array(
				'type'    => 'switcher',
				'id'      => 'blog_spacing_enable',
				'title'   => esc_html__( 'Blog Page Spacing', 'edumint' ),
				'desc'    => wp_kses( __( 'you can set <mark>yes</mark> to enable blog page spacing', 'edumint' ), $edumint_allowed_html ),
				'default' => false
			),
			array(
				'id'         => 'blog_top_padding',
				'title'      => esc_html__( 'Blog Page Spacing Top', 'edumint' ),
				'type'       => 'slider',
				'desc'       => wp_kses( __( 'you can set <mark>Padding Top</mark> for Blog Page container.', 'edumint' ), $edumint_allowed_html ),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'default'    => 20,
				'dependency' => array( 'blog_spacing_enable', '==', 'true' )
			),
			array(
				'id'         => 'blog_bottom_padding',
				'title'      => esc_html__( 'Blog Page Spacing Bottom', 'edumint' ),
				'type'       => 'slider',
				'desc'       => wp_kses( __( 'you can set <mark>Padding Bottom</mark> for Blog page container.', 'edumint' ), $edumint_allowed_html ),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'default'    => 20,
				'dependency' => array( 'blog_spacing_enable', '==', 'true' )
			),
		)
	) );

	// blog single optoins
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'title'  => esc_html__( 'Blog Single Page', 'edumint' ),
		'id'     => 'single_page',
		'icon'   => 'fa fa-ellipsis-h',
		'parent' => 'pages_and_template',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( 'Blog Single Page Option', 'edumint' ) . '</h3>'
			),
			array(
				'id'      => $edumint_prefix . '_single_page_layout',
				'type'    => 'image_select',
				'title'   => esc_html__( 'Select Page Layout', 'edumint' ),
				'options' => array(
					'full-width'    => EDUMINT_THEME_OPTIONS_IMG . '/page/D.png',
					'left-sidebar'  => EDUMINT_THEME_OPTIONS_IMG . '/page/L.png',
					'right-sidebar' => EDUMINT_THEME_OPTIONS_IMG . '/page/R.png',
				),
				'default' => 'right-sidebar'
			),
			array(
				'type'    => 'switcher',
				'id'      => 'social_share',
				'title'   => esc_html__( 'Display Social Share', 'edumint' ),
				'default' => false
			),
			array(
				'type'    => 'switcher',
				'id'      => 'blog_details_spacing_enable',
				'title'   => esc_html__( 'Blog Details Page Spacing', 'edumint' ),
				'desc'    => wp_kses( __( 'you can set <mark>yes</mark> to enable blog details page spacing', 'edumint' ), $edumint_allowed_html ),
				'default' => false
			),
			array(
				'id'         => 'single_top_padding',
				'title'      => esc_html__( 'Blog Single Page Spacing Top', 'edumint' ),
				'type'       => 'slider',
				'desc'       => wp_kses( __( 'you can set <mark>Padding Top</mark> for Blog Single Page container.', 'edumint' ), $edumint_allowed_html ),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'default'    => 20,
				'dependency' => array( 'blog_details_spacing_enable', '==', 'true' )
			),
			array(
				'id'         => 'single_bottom_padding',
				'title'      => esc_html__( 'Blog Single Page Spacing Bottom', 'edumint' ),
				'type'       => 'slider',
				'desc'       => wp_kses( __( 'you can set <mark>Padding Bottom</mark> for Blog Single page container.', 'edumint' ), $edumint_allowed_html ),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'default'    => 20,
				'dependency' => array( 'blog_details_spacing_enable', '==', 'true' )
			),
		)
	) );

	// archive page optoins
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'title'  => esc_html__( 'Archive  Page', 'edumint' ),
		'id'     => 'archive_page',
		'icon'   => 'fa fa-ellipsis-h',
		'parent' => 'pages_and_template',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( 'Archive Page Option', 'edumint' ) . '</h3>'
			),
			array(
				'id'      => $edumint_prefix . '_archive_layout',
				'type'    => 'image_select',
				'title'   => esc_html__( 'Select Page Layout', 'edumint' ),
				'options' => array(
					'full-width'    => EDUMINT_THEME_OPTIONS_IMG . '/page/D.png',
					'left-sidebar'  => EDUMINT_THEME_OPTIONS_IMG . '/page/L.png',
					'right-sidebar' => EDUMINT_THEME_OPTIONS_IMG . '/page/R.png',
				),
				'default' => 'right-sidebar'
			),
			array(
				'type'    => 'switcher',
				'id'      => 'archive_page_spacing_enable',
				'title'   => esc_html__( 'Archive Page Spacing', 'edumint' ),
				'desc'    => wp_kses( __( 'you can set <mark>yes</mark> to enable archive page spacing', 'edumint' ), $edumint_allowed_html ),
				'default' => false
			),
			array(
				'id'         => 'archive_top_padding',
				'title'      => esc_html__( 'Archive  Page Spacing Top', 'edumint' ),
				'type'       => 'slider',
				'desc'       => wp_kses( __( 'you can set <mark>Padding Top</mark> for  Archive page  container.', 'edumint' ), $edumint_allowed_html ),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'default'    => 220,
				'dependency' => array( 'archive_page_spacing_enable', '==', 'true' )
			),
			array(
				'id'         => 'archive_bottom_padding',
				'title'      => esc_html__( 'Archive Page Spacing Bottom', 'edumint' ),
				'type'       => 'slider',
				'desc'       => wp_kses( __( 'you can set <mark>Padding Bottom</mark> for Archive page container.', 'edumint' ), $edumint_allowed_html ),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'default'    => 220,
				'dependency' => array( 'archive_page_spacing_enable', '==', 'true' )
			),
		)
	) );

	// search page optoins
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'title'  => esc_html__( 'Search  Page', 'edumint' ),
		'id'     => 'search_page',
		'icon'   => 'fa fa-ellipsis-h',
		'parent' => 'pages_and_template',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( 'Search Page Option', 'edumint' ) . '</h3>'
			),
			array(
				'id'      => $edumint_prefix . '_search_layout',
				'type'    => 'image_select',
				'title'   => esc_html__( 'Select Page Layout', 'edumint' ),
				'options' => array(
					'full-width'    => EDUMINT_THEME_OPTIONS_IMG . '/page/D.png',
					'left-sidebar'  => EDUMINT_THEME_OPTIONS_IMG . '/page/L.png',
					'right-sidebar' => EDUMINT_THEME_OPTIONS_IMG . '/page/R.png',
				),
				'default' => 'right-sidebar'
			),
			array(
				'type'    => 'switcher',
				'id'      => 'search_page_spacing_enable',
				'title'   => esc_html__( 'Search Page Spacing', 'edumint' ),
				'desc'    => wp_kses( __( 'you can set <mark>yes</mark> to enable search page spacing', 'edumint' ), $edumint_allowed_html ),
				'default' => false
			),
			array(
				'id'         => 'search_top_padding',
				'title'      => esc_html__( 'Search  Page Spacing Top', 'edumint' ),
				'type'       => 'slider',
				'desc'       => wp_kses( __( 'you can set <mark>Padding Top</mark> for search page container.', 'edumint' ), $edumint_allowed_html ),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'default'    => 20,
				'dependency' => array( 'search_page_spacing_enable', '==', 'true' )
			),
			array(
				'id'         => 'search_bottom_padding',
				'title'      => esc_html__( 'Search Page Spacing Bottom', 'edumint' ),
				'type'       => 'slider',
				'desc'       => wp_kses( __( 'you can set <mark>Padding Bottom</mark> for search page container.', 'edumint' ), $edumint_allowed_html ),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'default'    => 20,
				'dependency' => array( 'search_page_spacing_enable', '==', 'true' )
			),
		)
	) );


	/*  404 page options */
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'id'     => '404_page',
		'title'  => esc_html__( '404 Page', 'edumint' ),
		'parent' => 'pages_and_template',
		'icon'   => 'fa fa-exclamation-triangle',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( '404 Page Options', 'edumint' ) . '</h3>',
			),
			array(
				'id'         => '404_title',
				'title'      => esc_html__( 'Title', 'edumint' ),
				'type'       => 'text',
				'info'       => wp_kses( __( 'you can change <mark>title</mark> of 404 page', 'edumint' ), $edumint_allowed_html ),
				'attributes' => array( 'placeholder' => esc_html__( '404', 'edumint' ) )
			),
			array(
				'id'         => '404_subtitle',
				'title'      => esc_html__( 'Sub Title', 'edumint' ),
				'type'       => 'text',
				'info'       => wp_kses( __( 'you can change <mark>sub title</mark> of 404 page', 'edumint' ), $edumint_allowed_html ),
				'attributes' => array( 'placeholder' => esc_html__( 'Sorry. we couldn\'t find that page', 'edumint' ) )
			),
			array(
				'id'         => '404_button_text',
				'title'      => esc_html__( 'Button Text', 'edumint' ),
				'type'       => 'text',
				'info'       => wp_kses( __( 'you can change <mark>button text</mark> of 404 page', 'edumint' ), $edumint_allowed_html ),
				'attributes' => array( 'placeholder' => esc_html__( 'Go Back', 'edumint' ) )
			)
		)
	) );

	/*-------------------------------------------------------
	   ** Typography  Options
  --------------------------------------------------------*/
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'id'     => 'typography',
		'title'  => esc_html__( 'Typography', 'edumint' ),
		'icon'   => 'fa fa-text-width',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( 'Body Font Options', 'edumint' ) . '</h3>',
			),
			array(
				'type'    => 'switcher',
				'id'      => 'body_font_enable',
				'title'   => esc_html__( 'Body Font', 'edumint' ),
				'desc'    => wp_kses( __( 'you can set <mark>yes</mark> to select different body font', 'edumint' ), $edumint_allowed_html ),
				'default' => false
			),
			array(
				'type'           => 'typography',
				'title'          => esc_html__( 'Typography', 'edumint' ),
				'id'             => 'edumint_body_font',
				'default'        => array(
					'font-family' => 'Rubik',
					'font-size'   => '16',
					'line-height' => '26',
					'unit'        => 'px',
					'type'        => 'google',
				),
				'color'          => false,
				'subset'         => false,
				'text_align'     => false,
				'text_transform' => false,
				'letter_spacing' => false,
				'desc'           => wp_kses( __( 'you can set <mark>font</mark> for all html tags (if not use different heading font)', 'edumint' ), $edumint_allowed_html ),
				'dependency'     => array( 'body_font_enable', '==', 'true' )
			),
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( 'Heading Font Options', 'edumint' ) . '</h3>',
			),
			array(
				'type'    => 'switcher',
				'id'      => 'heading_font_enable',
				'title'   => esc_html__( 'Heading Font', 'edumint' ),
				'desc'    => wp_kses( __( 'you can set <mark>yes</mark> to select different heading font', 'edumint' ), $edumint_allowed_html ),
				'default' => false
			),
			array(
				'type'           => 'typography',
				'title'          => esc_html__( 'Typography', 'edumint' ),
				'id'             => 'heading_font',
				'default'        => array(
					'font-family' => 'Rubik',
					'type'        => 'google',
				),
				'color'          => false,
				'subset'         => false,
				'text_align'     => false,
				'text_transform' => false,
				'letter_spacing' => false,
				'font_size'      => false,
				'line_height'    => false,
				'desc'           => wp_kses( __( 'you can set <mark>font</mark> for  for heading tag .eg: h1,h2mh3,h4,h5,h6', 'edumint' ), $edumint_allowed_html ),
				'dependency'     => array( 'heading_font_enable', '==', 'true' )
			),
		)
	) );

		/*-------------------------------------------------------
		 ** Footer  Options
	--------------------------------------------------------*/
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'title'  => esc_html__( 'Footer', 'edumint' ),
		'id'     => 'footer_options',
		'icon'   => 'fa fa-copyright',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__( 'Footer Options', 'edumint' ) . '</h3>'
			),
			array(
				'id'         => 'enable_footer_builder',
				'title'      => esc_html__( 'Enable Footer Builder', 'edumint' ),
				'type'       => 'switcher',
				'desc'       => wp_kses( __( 'You can set <mark>Yes / No</mark> to use footer builder', 'edumint' ), $edumint_allowed_html ),
				'default'    => false,
			),
			array(
				'id'          => 'footer-builder-id',
				'type'        => 'select',
				'title'       => esc_html__( 'Select Footer', 'edumint' ),
				'placeholder' => esc_html__( 'Select a Footer', 'edumint' ),
				'options'     => Edumint_Function( 'Functions' )->get_footer_builder_library(),
				'desc'        => esc_html__( "You need to create first footer from footer builder", 'edumint' ),
				'dependency'  => array( 'enable_footer_builder', '==', true )
			),
			array(
				'id'         => 'copyright_text',
				'title'      => esc_html__( 'Copyright Area Text', 'edumint' ),
				'type'       => 'text',
				'desc'       => wp_kses( __( 'enter copyright text', 'edumint' ), $edumint_allowed_html ),
				'dependency' => array( 'enable_footer_builder', '==', false )
			),
			array(
				'id'         => 'copyright_area_spacing',
				'title'      => esc_html__( 'Copyright Area Spacing', 'edumint' ),
				'type'       => 'switcher',
				'desc'       => wp_kses( __( 'you can set <mark>Yes / No</mark> to set copyright area spacing', 'edumint' ), $edumint_allowed_html ),
				'default'    => false,
				'dependency' => array( 'enable_footer_builder', '==', false )
			),
			array(
				'id'         => 'copyright_area_top_spacing',
				'title'      => esc_html__( 'Copyright Area Top Spacing', 'edumint' ),
				'type'       => 'slider',
				'desc'       => wp_kses( __( 'you can set <mark>padding</mark> for copyright area top', 'edumint' ), $edumint_allowed_html ),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'dependency' => array(
					array( 'enable_footer_builder', '==', false ),
					array( 'copyright_area_spacing', '==', true )
				)
			),
			array(
				'id'         => 'copyright_area_bottom_spacing',
				'title'      => esc_html__( 'Copyright Area Bottom Spacing', 'edumint' ),
				'type'       => 'slider',
				'desc'       => wp_kses( __( 'you can set <mark>padding</mark> for copyright area bottom', 'edumint' ), $edumint_allowed_html ),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'dependency' => array(
					array( 'enable_footer_builder', '==', false ),
					array( 'copyright_area_spacing', '==', true )
				)
			),
		)
	) );

	// Backup section
	CSF::createSection( $edumint_prefix . '_theme_options', array(
		'title'  => esc_html__( 'Backup', 'edumint' ),
		'id'     => 'backup_options',
		'icon'   => 'fa fa-window-restore',
		'fields' => array(
			array(
				'type' => 'backup',
			),
		)
	) );



}