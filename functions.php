<?php
/**
 * Enligne 237 theme bootstrap and setup.
 *
 * @package Enligne237
 */

declare(strict_types=1);

namespace Enligne237;

defined( 'ABSPATH' ) || exit;

/**
 * Configure WordPress and WooCommerce theme support.
 */
function setup_theme(): void {
	load_theme_textdomain( 'enligne237', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support(
		'html5',
		array( 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 720,
			'single_image_width'    => 1200,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'max_rows'        => 8,
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_image_size( 'enligne237-product-mobile', 480, 480, true );
	add_image_size( 'enligne237-product-card', 720, 720, true );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\\setup_theme' );

/**
 * Enqueue lean theme assets.
 */
function enqueue_assets(): void {
	$version     = wp_get_theme()->get( 'Version' );
	$style_path  = get_template_directory() . '/assets/css/site.css';
	$script_path = get_template_directory() . '/assets/js/site.js';

	wp_enqueue_style(
		'enligne237-site',
		get_template_directory_uri() . '/assets/css/site.css',
		array(),
		file_exists( $style_path ) ? (string) filemtime( $style_path ) : $version
	);

	wp_enqueue_script(
		'enligne237-site',
		get_template_directory_uri() . '/assets/js/site.js',
		array(),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : $version,
		true
	);

	wp_localize_script(
		'enligne237-site',
		'Enligne237',
		array(
			'copyLabel'   => esc_html__( 'Copier la référence', 'enligne237' ),
			'copiedLabel' => esc_html__( 'Référence copiée', 'enligne237' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_assets' );

/**
 * Keep explicit responsive image sizes predictable in product grids.
 */
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

/**
 * Register the pattern category.
 */
function register_pattern_categories(): void {
	register_block_pattern_category(
		'enligne237',
		array( 'label' => esc_html__( 'Enligne 237', 'enligne237' ) )
	);
}
add_action( 'init', __NAMESPACE__ . '\\register_pattern_categories' );

/**
 * Add useful body context classes.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function body_classes( array $classes ): array {
	$inquiry_mode = function_exists( __NAMESPACE__ . '\\inquiry_mode_enabled' )
		? inquiry_mode_enabled()
		: true;
	$classes[] = $inquiry_mode ? 'enligne-inquiry-mode' : 'enligne-commerce-mode';
	return $classes;
}
add_filter( 'body_class', __NAMESPACE__ . '\\body_classes' );

/**
 * Render the code-owned brand in every Site Title block.
 *
 * The header uses the adaptive wordmark while the dark footer always uses the
 * inverse asset. Keeping this in the theme makes deployments independent of a
 * media-library attachment ID.
 *
 * @param string              $block_content Original Site Title markup.
 * @param array<string,mixed> $block Parsed block data.
 */
function render_brand_wordmark( string $block_content, array $block ): string {
	$attributes = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
	$is_inverse = 'white' === ( $attributes['textColor'] ?? '' );
	$modifier   = $is_inverse ? 'enligne-wordmark--inverse' : 'enligne-wordmark--adaptive';
	$label      = sprintf(
		/* translators: %s: site name. */
		esc_attr__( '%s — Accueil', 'enligne237' ),
		get_bloginfo( 'name' )
	);

	return sprintf(
		'<div class="wp-block-site-title enligne-wordmark %1$s"><a href="%2$s" rel="home" aria-label="%3$s"><span class="enligne-wordmark__image" aria-hidden="true"></span></a></div>',
		esc_attr( $modifier ),
		esc_url( home_url( '/' ) ),
		esc_attr( $label )
	);
}
add_filter( 'render_block_core/site-title', __NAMESPACE__ . '\\render_brand_wordmark', 10, 2 );

/**
 * Use the bundled E mark as the browser, bookmark, and mobile site icon.
 *
 * @param string|false $url Existing WordPress icon URL.
 */
function site_icon_url( $url, int $size, int $blog_id ): string { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	return get_template_directory_uri() . '/assets/images/brand/enligne237-icon-512.png';
}
add_filter( 'get_site_icon_url', __NAMESPACE__ . '\\site_icon_url', 10, 3 );

/**
 * Advertise the scalable icon and matching browser chrome colors.
 */
function output_brand_head_assets(): void {
	$icon = get_template_directory_uri() . '/assets/images/brand/enligne237-icon.svg';
	?>
	<link rel="icon" href="<?php echo esc_url( $icon ); ?>" type="image/svg+xml">
	<meta name="theme-color" content="#FFFFFF">
	<?php
}
add_action( 'wp_head', __NAMESPACE__ . '\\output_brand_head_assets', 2 );

/**
 * Explain the required component plugin without breaking the public site.
 */
function component_plugin_notice(): void {
	if ( function_exists( __NAMESPACE__ . '\\get_store_settings' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	echo '<div class="notice notice-warning"><p>'
		. wp_kses_post(
			sprintf(
				/* translators: %s: plugin name. */
				esc_html__( 'The %s plugin is inactive. The theme will stay online, but Enligne 237 components and store controls are unavailable.', 'enligne237' ),
				'<strong>Enligne237 Components</strong>'
			)
		)
		. '</p></div>';
}
add_action( 'admin_notices', __NAMESPACE__ . '\\component_plugin_notice' );

/**
 * Render a block-based template file, stripping the FSE header and footer parts.
 *
 * @param string $template_name Template name (e.g. 'page.html').
 */
function render_block_template( string $template_name ): void {
	$template_path = get_template_directory() . '/templates/' . $template_name;
	if ( ! file_exists( $template_path ) ) {
		$template_path = get_template_directory() . '/legacy-block-theme/templates/' . $template_name;
	}

	if ( file_exists( $template_path ) ) {
		if ( is_singular() && have_posts() ) {
			the_post();
		}
		$content = file_get_contents( $template_path );
		// Strip FSE header/footer block comments.
		$content = preg_replace( '/<!--\s*wp:template-part\s*{"slug":"header"[^>]*}\s*\/-->/i', '', $content );
		$content = preg_replace( '/<!--\s*wp:template-part\s*{"slug":"footer"[^>]*}\s*\/-->/i', '', $content );
		echo do_blocks( $content );
	} else {
		// Fallback
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	}
}
