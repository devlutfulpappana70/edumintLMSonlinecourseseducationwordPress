<?php

/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package edumint
 */

get_header();
?>
<!-- course-single area start -->
<div class="course-single-area pd-top-120 pd-bottom-110">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 order-lg-12">
                <div class="event-detaila-inner">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="thumb mb-4">
                            <?php the_post_thumbnail('edumint_event_730×475'); ?>
                        </div>
                    <?php endif; ?>
                    <ul class="event-meta">
                        <li><i class="fa fa-clock-o"></i>
                            <?php echo esc_html(get_post_meta(get_the_ID(), 'edumint_event_start_time', true)); ?>
                            <?php echo esc_html__('To', 'edumint'); ?>
                            <?php echo esc_html(get_post_meta(get_the_ID(), 'edumint_event_start_time', true)); ?>
                        </li>
                        <li><i class="fa fa-map-marker"></i> <?php echo esc_html(get_post_meta(get_the_ID(), 'edumint_location', true)); ?></li>
                    </ul>
                    <?php the_content(); ?>
                </div>
            </div>
            <div class="col-lg-4 order-lg-first">
                <div class="td-sidebar">
                    <div class="widget widget_event">
                        <h4 class="widget-title text-white"><?php echo esc_html__('Event Info', 'edumint'); ?> :</h4>
                        <ul>
                            <li><i class="fa fa-calendar"></i><?php echo esc_html__('Start Date', 'edumint') ?>: <?php echo esc_html(get_post_meta(get_the_ID(), 'edumint_event_start_date', true)); ?></li>
                            <li><i class="fa fa-clock-o"></i><?php echo esc_html__('Start Time', 'edumint') ?> : <?php echo esc_html(get_post_meta(get_the_ID(), 'edumint_event_start_time', true)); ?></li>
                            <li><i class="fa fa-calendar"></i><?php echo esc_html__('End Date', 'edumint') ?> <?php echo esc_html(get_post_meta(get_the_ID(), 'edumint_event_end_date', true)); ?></li>
                            <li><i class="fa fa-clock-o"></i><?php echo esc_html__('End Time', 'edumint') ?>: <?php echo esc_html(get_post_meta(get_the_ID(), 'edumint_event_end_time', true)); ?></li>
                            <li><i class="fa fa-ticket"></i><?php echo esc_html__('Number of Participants', 'edumint') ?> : <?php echo esc_html(get_post_meta(get_the_ID(), 'edumint_participants', true)); ?></li>
                            <li><i class="fa fa-map-marker"></i><?php echo esc_html__('Location', 'edumint') ?> : <?php echo esc_html(get_post_meta(get_the_ID(), 'edumint_location', true)); ?></li>
                        </ul>
                    </div>
                    <div class="widget widget_catagory">
                        <h4 class="widget-title"><?php echo esc_html__('Location', 'edumint'); ?></h4>
                        <div class="widget-g-map">
                            <?php $map =  get_post_meta(get_the_ID(), 'edumint_map', true); ?>
                            <?php
                            $url = 'https://maps.google.com/maps?q=%1$s&amp;t=m&amp;z=%2$d&amp;output=embed&amp;iwloc=near';
                            $params = [
                                rawurlencode($map['address']),
                                absint($map['zoom']),
                            ];

                            ?>
                            <iframe src="<?php echo esc_url(vsprintf($url, $params)); ?>"></iframe>
                        </div>
                    </div>
                    <div class="widget widget-contact">
                        <h4 class="widget-title"><?php echo esc_html__('Get a Quote', 'edumint') ?></h4>
                        <?php echo do_shortcode('[contact-form-7 id="' . get_post_meta(get_the_ID(), 'edumint_event_contact_form', true) . '" ]'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- course-single area end -->

<?php get_footer();
