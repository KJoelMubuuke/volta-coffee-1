<?php
/**
 * Site footer.
 *
 * @package Volta_Coffee
 */

?>
<footer id="colophon" class="site-footer" role="contentinfo">
	<div class="footer-inner">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'volta-coffee' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
