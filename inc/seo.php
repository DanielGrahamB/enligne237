<?php
/**
 * Lightweight local SEO, social metadata, and optional GA4.
 *
 * @package Enligne237
 */

declare(strict_types=1);

namespace Enligne237;

defined( 'ABSPATH' ) || exit;

/**
 * Build a concise page description.
 */
function get_meta_description(): string {
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof \WP_Post && has_excerpt( $post ) ) {
			return wp_strip_all_tags( get_the_excerpt( $post ) );
		}
	}

	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$description = term_description();
		if ( $description ) {
			return wp_strip_all_tags( $description );
		}
	}

	return __( 'Équipements électroniques et accessoires de qualité sélectionnée à Maroua, Cameroun : informatique, téléphones, énergie et fournitures durables.', 'enligne237' );
}

/**
 * Output canonical social metadata and local-business structured data.
 */
function output_head_metadata(): void {
	if ( is_admin() || is_feed() ) {
		return;
	}

	$description = wp_trim_words( get_meta_description(), 30, '…' );
	$title       = wp_get_document_title();
	$url         = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
	$image       = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : get_template_directory_uri() . '/assets/images/social-card.svg';
	?>
	<meta name="description" content="<?php echo esc_attr( $description ); ?>">
	<meta property="og:locale" content="fr_CM">
	<meta property="og:type" content="<?php echo esc_attr( is_singular( 'product' ) ? 'product' : 'website' ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $description ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $url ); ?>">
	<meta property="og:image" content="<?php echo esc_url( (string) $image ); ?>">
	<meta name="twitter:card" content="summary_large_image">
	<?php

	if ( is_front_page() ) {
		$settings = get_store_settings();
		$schema   = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'ElectronicsStore',
			'name'        => get_bloginfo( 'name' ),
			'url'         => home_url( '/' ),
			'image'       => get_template_directory_uri() . '/assets/images/social-card.svg',
			'description' => $description,
			'address'     => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Maroua',
				'addressRegion'   => 'Extrême-Nord',
				'addressCountry'  => 'CM',
				'streetAddress'   => (string) $settings['address'],
			),
		);

		if ( $settings['phone'] ) {
			$schema['telephone'] = (string) $settings['phone'];
		}
		if ( $settings['email'] ) {
			$schema['email'] = (string) $settings['email'];
		}
		?>
		<script type="application/ld+json"><?php echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></script>
		<?php
	}
}
add_action( 'wp_head', __NAMESPACE__ . '\\output_head_metadata', 4 );

/**
 * Enqueue Google Analytics only after an owner supplies a valid GA4 ID.
 */
function enqueue_analytics(): void {
	$measurement_id = (string) get_setting( 'ga4_id' );
	if ( '' === $measurement_id || is_admin() || current_user_can( 'manage_options' ) ) {
		return;
	}

	wp_enqueue_script( 'enligne237-ga4', 'https://www.googletagmanager.com/gtag/js?id=' . rawurlencode( $measurement_id ), array(), wp_get_theme()->get( 'Version' ), false );
	wp_add_inline_script(
		'enligne237-ga4',
		'window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config",' . wp_json_encode( $measurement_id ) . ',{"anonymize_ip":true});',
		'after'
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_analytics', 20 );
