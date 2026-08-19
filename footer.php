<?php
/**
 * Classic theme footer template.
 *
 * @package Enligne237
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

// Render the footer block template part.
$footer_path = get_template_directory() . '/parts/footer.html';
if ( ! file_exists( $footer_path ) ) {
	$footer_path = get_template_directory() . '/legacy-block-theme/parts/footer.html';
}
if ( file_exists( $footer_path ) ) {
	echo do_blocks( file_get_contents( $footer_path ) );
}

wp_footer();
?>
</body>
</html>
