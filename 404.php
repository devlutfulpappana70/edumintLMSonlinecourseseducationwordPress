<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package edumint
 */

get_header();
$edumint_404_title    = ! empty( edumint_get_option( '404_title' ) ) ? edumint_get_option( '404_title' ) : esc_html__( '404', 'edumint' );
$edumint_404_subtitle = ! empty( edumint_get_option( '404_subtitle' ) ) ? edumint_get_option( '404_subtitle' ) : esc_html__( 'Sorry, This Page Doesn\'t Exist.', 'edumint' );
$edumint_back_home    = ! empty( edumint_get_option( '404_button_text' ) ) ? edumint_get_option( '404_button_text' ) : esc_html__( 'Back To Homepage', 'edumint' );
?>
    <div class="blog-page-area">
    <div class="container">
        <div class="error-area-inner text-center">
            <h2><?php echo esc_html( $edumint_404_title ); ?></h2>
            <h3><?php echo esc_html( $edumint_404_subtitle ); ?></h3>
            <a class="btn btn-base"
               href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $edumint_back_home ); ?></a>
        </div>
    </diV>
<?php
get_footer();
