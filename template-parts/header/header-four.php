<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package edumint
 */

// logo from theme option
$edumint_logo = edumint_get_option('logo_nav_one');  //desktop logo

$edumint_top_social_icon =  edumint_get_option('topbar-social-icon'); //check social icon

$edumint_tobar_left_info =  edumint_get_option('topbar-left-info'); //top bar left info

$edumint_custom_nav_button =  edumint_get_option('custom-button'); //custom nav button

?>

<!-- navbar start -->
<div class="navbar-area">
    <?php if (1 == edumint_get_option('top_bar_enable', 0)) : ?>
        <!-- navbar top start -->
        <?php if (is_array($edumint_tobar_left_info)) : ?>
            <div class="navbar-top">
                <div class="container">
                    <div class="row">
                        <?php if (is_array($edumint_tobar_left_info)) : ?>
                            <div class="col-md-8 text-md-start text-center">
                                <ul>
                                    <?php foreach ($edumint_tobar_left_info as $info) : ?>
                                        <li>
                                            <p><i class="<?php echo esc_attr($info['icon']); ?>"></i><?php echo esc_html($info['text']); ?></p>
                                        </li>
                                    <?php endforeach;  ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <?php if (is_array($edumint_top_social_icon)) : ?>
                            <div class="col-md-4">
                                <ul class="topbar-right text-md-end text-center">
                                    <li class="social-area">
                                        <?php foreach ($edumint_top_social_icon as $info) : ?>
                                            <a href="<?php echo esc_url($info['link']); ?>"><i class="<?php echo esc_attr($info['icon']); ?>" aria-hidden="true"></i></a>
                                        <?php endforeach;  ?>
                                    </li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    <nav class="navbar navbar-area-1 navbar-area navbar-expand-lg">
        <div class="container nav-container">
            <div class="responsive-mobile-menu">
                <button class="side-toggle-btn edumint_side_nav menu toggle-btn d-block d-lg-none">
                    <i class="fa fa-bars" aria-hidden="true"></i>
                </button>
            </div>
            <div class="logo">
                <?php
                if (has_custom_logo() || !empty($edumint_logo['url'])) {

                    if (isset($edumint_logo['url']) && !empty($edumint_logo['url'])) {
                ?>
                        <a href="<?php echo esc_url(site_url('/')) ?>" class="main-logo">
                            <img src="<?php echo esc_url($edumint_logo['url']); ?>" alt="<?php echo esc_attr($edumint_logo['alt']); ?>">
                        </a>
                <?php
                    } else {
                        the_custom_logo();
                    }
                } else {
                    printf('<div class="site-title"><a href="%1$s">%2$s</a></div>', esc_url(site_url('/')), esc_html(get_bloginfo('name')));
                }
                ?>
            </div>
            <div class="nav-right-part nav-right-part-mobile">
                <?php if (is_array($edumint_custom_nav_button)) : ?>
                    <?php foreach ($edumint_custom_nav_button as $info) : ?>
                        <?php $edumint_btn_class = ($info['active_status'] == true ? 'btn btn-base' : 'signin-btn');  ?>
                        <a class="<?php echo esc_attr($edumint_btn_class); ?>" href="<?php echo esc_url($info['btn_url']); ?>"><?php echo esc_html($info['btn_txt']); ?></a>
                    <?php endforeach;  ?>
                <?php endif; ?>
                <?php if (true == edumint_get_option('search_enable_menu_one')) : ?>
                    <a class="search-bar" href="#"><i class="fa fa-search"></i></a>
                <?php endif; ?>
            </div>
            <div class="collapse navbar-collapse" id="edumint_main_menu">
                <?php
                if (has_nav_menu('main-menu')) {
                    wp_nav_menu(array(
                        'theme_location'  => 'main-menu',
                        'items_wrap'      => '<ul class="navbar-nav menu-open">%3$s</ul>',
                        'container'      => '',
                        'container_class' => '',
                        'menu_class'      => 'menu',
                    ));
                } else {
                    wp_nav_menu(array(
                        'menu_id'        => 'primary-menu',
                        'menu_class'        => 'navbar-nav',
                        'container'        => false,
                    ));
                } ?>
            </div>
            <div class="nav-right-part nav-right-part-desktop">
                <?php if (is_array($edumint_custom_nav_button)) : ?>
                    <?php foreach ($edumint_custom_nav_button as $info) : ?>

                        <?php $edumint_btn_class = ($info['active_status'] == true ? 'btn btn-base' : 'signin-btn');  ?>
                        <a class="<?php echo esc_attr($edumint_btn_class); ?>" href="<?php echo esc_url($info['btn_url']); ?>"><?php echo esc_html($info['btn_txt']); ?></a>
                    <?php endforeach;  ?>
                <?php endif; ?>
                <?php if (true == edumint_get_option('search_enable_menu_one')) : ?>
                    <a class="search-bar" href="#"><i class="fa fa-search"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</div>
<!-- navbar end -->

<!-- navbar end -->
<div class="offcanvas__area">
    <div class="offcanvas__wrapper">
        <div class="offcanvas__content">
            <div class="offcanvas__close text-end">
                <button class="offcanvas__close-btn">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </button>
            </div>
            <div class="offcanvas__top mb-40">
                <div class="offcanvas__logo mb-40">
                    <div class="logo bg-white d-inline-block">
                        <?php
                        if (has_custom_logo() || !empty($edumint_logo['url'])) {

                            if (isset($edumint_logo['url']) && !empty($edumint_logo['url'])) {
                        ?>
                                <a href="<?php echo esc_url(site_url('/')) ?>" class="main-logo">
                                    <img src="<?php echo esc_url($edumint_logo['url']); ?>" alt="<?php echo esc_attr($edumint_logo['alt']); ?>">
                                </a>
                        <?php
                            } else {
                                the_custom_logo();
                            }
                        } else {
                            printf('<div class="site-title"><a href="%1$s">%2$s</a></div>', esc_url(site_url('/')), esc_html(get_bloginfo('name')));
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="mobile-menu fix mb-40"></div>
        </div>
    </div>
</div>