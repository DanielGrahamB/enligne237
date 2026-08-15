<?php
/**
 * Shared storefront helpers.
 *
 * @package Enligne237
 */

declare(strict_types=1);

namespace Enligne237;

use WC_Product;

defined( 'ABSPATH' ) || exit;

/**
 * Theme settings with reusable defaults.
 *
 * @return array<string, mixed>
 */
function get_store_settings(): array {
	$defaults = array(
		'whatsapp'     => '',
		'phone'        => '',
		'email'        => '',
		'address'      => 'Maroua, Extrême-Nord, Cameroun',
		'hours'        => 'Lun–Sam · 8h–18h',
		'ga4_id'       => '',
		'inquiry_mode' => true,
	);

	$options  = get_option( 'enligne237_options', array() );
	$settings = wp_parse_args( is_array( $options ) ? $options : array(), $defaults );

	/*
	 * Configuration123 becomes the single public source of truth when active.
	 * An unselected field stays private even if an older theme option exists.
	 */
	if ( function_exists( 'configuration123_get_public' ) ) {
		$settings['whatsapp'] = (string) configuration123_get_public( 'owner_whatsapp', '' );
		$settings['phone']    = (string) configuration123_get_public( 'owner_phone', '' );
		$settings['email']    = (string) configuration123_get_public( 'owner_email', '' );
		$settings['hours']    = (string) configuration123_get_public( 'business_hours', '' );
		$settings['address']  = get_public_location();
	}

	return $settings;
}

/**
 * Return selected Configuration123 address parts as one readable line.
 */
function get_public_location(): string {
	if ( ! function_exists( 'configuration123_get_public' ) ) {
		return '';
	}

	$parts = array();
	foreach ( array( 'street_address', 'city', 'region', 'postal_code', 'country' ) as $field ) {
		$value = trim( (string) configuration123_get_public( $field, '' ) );
		if ( '' !== $value ) {
			$parts[] = $value;
		}
	}

	return implode( ' · ', array_unique( $parts ) );
}

/**
 * Get a single setting.
 *
 * @param string $key Setting key.
 * @param mixed  $fallback Fallback value.
 * @return mixed
 */
function get_setting( string $key, mixed $fallback = '' ): mixed {
	$settings = get_store_settings();
	return $settings[ $key ] ?? $fallback;
}

/**
 * Whether catalog inquiry mode is enabled.
 */
function inquiry_mode_enabled(): bool {
	return (bool) get_setting( 'inquiry_mode', true );
}

/**
 * Normalize a phone number for tel/WhatsApp URLs.
 *
 * @param string $phone Human-readable phone number.
 */
function phone_digits( string $phone ): string {
	return preg_replace( '/[^0-9]/', '', $phone ) ?? '';
}

/**
 * Build a product-aware WhatsApp inquiry URL.
 *
 * @param int $product_id Product ID. Zero creates a general inquiry.
 */
function get_whatsapp_url( int $product_id = 0 ): string {
	$number = phone_digits( (string) get_setting( 'whatsapp' ) );
	if ( '' === $number ) {
		return '';
	}

	$message = __( 'Bonjour, je souhaite obtenir des informations sur vos produits.', 'enligne237' );
	if ( $product_id > 0 ) {
		$title   = get_the_title( $product_id );
		$url     = get_permalink( $product_id );
		$sku     = '';
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : false;
		if ( $product ) {
			$sku = $product->get_sku();
		}
		/* translators: 1: product title, 2: SKU, 3: product URL. */
		$message = sprintf( __( 'Bonjour, je suis intéressé(e) par « %1$s »%2$s. Pouvez-vous confirmer le prix et la disponibilité ? %3$s', 'enligne237' ), $title, $sku ? ' — Réf. ' . $sku : '', $url );
	}

	return 'https://wa.me/' . rawurlencode( $number ) . '?text=' . rawurlencode( $message );
}

/**
 * Prevent unresolved integration shortcodes from appearing if the companion
 * plugin is temporarily inactive during a deployment.
 */
function register_configuration_fallback_shortcodes(): void {
	if ( ! shortcode_exists( 'configuration123_location' ) ) {
		add_shortcode(
			'configuration123_location',
			static fn(): string => esc_html( (string) get_setting( 'address' ) )
		);
	}

	if ( ! shortcode_exists( 'configuration123_owner_card' ) ) {
		add_shortcode( 'configuration123_owner_card', '__return_empty_string' );
	}

	if ( ! shortcode_exists( 'configuration123_contact' ) ) {
		add_shortcode( 'configuration123_contact', '__return_empty_string' );
	}

	if ( ! shortcode_exists( 'configuration123_attribution' ) ) {
		add_shortcode( 'configuration123_attribution', '__return_empty_string' );
	}

	if ( ! shortcode_exists( 'configuration123_copyright' ) ) {
		add_shortcode(
			'configuration123_copyright',
			static fn(): string => esc_html( '© ' . wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) . '. ' . __( 'Tous droits réservés.', 'enligne237' ) )
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\\register_configuration_fallback_shortcodes', 20 );

/**
 * Render a native WooCommerce product card.
 *
 * @param WC_Product $product WooCommerce product.
 */
function render_product_card( WC_Product $product ): void {
	$product_id = $product->get_id();
	$terms      = wc_get_product_category_list( $product_id, ', ' );
	$quality    = $product->get_meta( '_enligne_quality', true );
	$badge      = $quality ? $quality : __( 'Qualité vérifiée', 'enligne237' );
	if ( $product->is_on_sale() ) {
		$badge = __( 'Prix spécial', 'enligne237' );
	}
	$image = $product->get_image(
		'enligne237-product-card',
		array(
			'loading'  => 'lazy',
			'decoding' => 'async',
			'sizes'    => '(max-width: 560px) calc(100vw - 2.9rem), (max-width: 1000px) calc(50vw - 3rem), (max-width: 1240px) 31vw, 360px',
		)
	);
	?>
	<article <?php wc_product_class( 'enligne-product-card', $product ); ?>>
		<a class="enligne-product-card__media" href="<?php echo esc_url( $product->get_permalink() ); ?>" aria-label="<?php /* translators: %s: product name. */ echo esc_attr( sprintf( __( 'Voir %s', 'enligne237' ), $product->get_name() ) ); ?>">
			<span class="enligne-product-card__badge"><?php echo esc_html( (string) $badge ); ?></span>
			<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce returns escaped core attachment markup, including responsive attributes. ?>
		</a>
		<div class="enligne-product-card__body">
			<?php if ( $terms ) : ?>
				<div class="enligne-product-card__category"><?php echo wp_kses_post( $terms ); ?></div>
			<?php endif; ?>
			<h3 class="enligne-product-card__title"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
			<div class="enligne-product-card__meta">
				<div class="enligne-product-card__price"><?php echo $product->get_price_html() ? wp_kses_post( $product->get_price_html() ) : esc_html__( 'Prix sur demande', 'enligne237' ); ?></div>
				<span class="enligne-stock <?php echo esc_attr( $product->is_in_stock() ? 'is-in-stock' : 'is-out-of-stock' ); ?>">
					<?php echo esc_html( $product->is_in_stock() ? __( 'En stock', 'enligne237' ) : __( 'Sur commande', 'enligne237' ) ); ?>
				</span>
			</div>
			<a class="enligne-text-link" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php esc_html_e( 'Voir les détails', 'enligne237' ); ?> <span aria-hidden="true">→</span></a>
		</div>
	</article>
	<?php
}
