<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package edumint
 */
$edumint_page_meta = get_post_meta(get_queried_object_id(), 'edumint_page_meta', true);

if (is_page() && isset($edumint_page_meta['enable_footer_builder']) && 1 == $edumint_page_meta['enable_footer_builder']) {
    $edumint_footer_builder_id = (!empty($edumint_page_meta['footer-builder-id']) ? $edumint_page_meta['footer-builder-id'] : edumint_get_option('footer-builder-id'));
} else {
    $edumint_footer_builder_id = edumint_get_option('footer-builder-id');
}



?>

<div class="edumint-footer-builder">
    <?php

    $edumint_footer_builder = \Elementor\Plugin::instance();
    $edumint_footer_builder_content = $edumint_footer_builder->frontend->get_builder_content($edumint_footer_builder_id);
    echo sprintf(__('%s', 'edumint'), $edumint_footer_builder_content); // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
    ?>
</div>