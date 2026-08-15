<?php
/**
 * Configuration123 placement block render callback.
 *
 * @var array<string, mixed> $attributes Block attributes.
 *
 * @package Enligne237
 */

defined( 'ABSPATH' ) || exit;

$view    = sanitize_key( (string) ( $attributes['view'] ?? 'location' ) );
$compact = ! empty( $attributes['compact'] );
$views   = array(
	'location'    => '[configuration123_location]',
	'owner-card'  => '[configuration123_owner_card' . ( $compact ? ' compact="true"' : '' ) . ']',
	'contact'     => '[configuration123_contact' . ( $compact ? ' compact="true"' : '' ) . ']',
	'attribution' => '[configuration123_attribution]',
	'copyright'   => '[configuration123_copyright]',
	'services'    => '[configuration123_services]',
	'socials'     => '[configuration123_socials]',
);

if ( ! isset( $views[ $view ] ) ) {
	return;
}

$content = do_shortcode( $views[ $view ] );
if ( '' === trim( $content ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array( 'class' => 'enligne-configuration enligne-configuration--' . $view )
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo wp_kses_post( $content ); ?></div>
