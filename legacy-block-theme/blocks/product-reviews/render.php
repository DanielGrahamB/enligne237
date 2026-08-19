<?php
/**
 * Product reviews render callback.
 *
 * @package Enligne237
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_singular( 'product' ) || ! comments_open() ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'enligne-product-reviews' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php comments_template(); ?>
</section>

