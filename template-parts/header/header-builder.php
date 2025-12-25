<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package edumint
 */

$edumint_page_meta = get_post_meta(get_queried_object_id(), 'edumint_page_meta', true);

$edumint_header_builder_id = (!empty($edumint_page_meta['header-builder']) ? $edumint_page_meta['header-builder'] : edumint_get_option('header-builder'));

?>
<div class="edumint-header-builder">
    <?php

    $edumint_header_builder = \Elementor\Plugin::instance();
    $edumint_header_builder_content = $edumint_header_builder->frontend->get_builder_content($edumint_header_builder_id);

    echo sprintf(__('%s', 'edumint'), $edumint_header_builder_content); // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
    ?>
</div>