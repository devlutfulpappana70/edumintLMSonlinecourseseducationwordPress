<?php 
/*
* @package edumint
* since 1.0.0
*/

  $edumint_copyright = !empty( edumint_get_option( 'copyright_text' ) ) ?  edumint_get_option( 'copyright_text' ) : esc_html__( 'Copyright ©2024 Edumint WordPress Theme','edumint' );

?>



<footer class="footer-area bg-gray default-footer-area">
	<div class="footer-bottom">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<p class="text-center"><?php echo esc_html( $edumint_copyright ); ?></p>
				</div>
			</div>
		</div>
	</div>
</footer>