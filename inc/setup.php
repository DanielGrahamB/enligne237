<?php
/**
 * Theme setup, assets, patterns, and block registration.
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
 *
 * The browser otherwise treats the lazy image's intrinsic 720px width as its
 * initial auto size, which can select the full source on narrow layouts.
 */
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

/**
 * Register the storefront block category.
 *
 * @param array<int, array<string, mixed>> $categories Existing block categories.
 * @return array<int, array<string, mixed>>
 */
function block_categories( array $categories ): array {
	array_unshift(
		$categories,
		array(
			'slug'  => 'enligne237',
			'title' => esc_html__( 'Enligne 237', 'enligne237' ),
			'icon'  => 'store',
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', __NAMESPACE__ . '\\block_categories' );

/**
 * Register dynamic product blocks.
 */
function register_blocks(): void {
	$script_path = get_template_directory() . '/assets/js/blocks.js';

	wp_register_script(
		'enligne237-blocks',
		get_template_directory_uri() . '/assets/js/blocks.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : wp_get_theme()->get( 'Version' ),
		true
	);

	$blocks = array( 'product-grid', 'product-summary', 'product-reviews', 'configuration123' );
	foreach ( $blocks as $block ) {
		register_block_type(
			get_template_directory() . '/blocks/' . $block,
			array( 'editor_script' => 'enligne237-blocks' )
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\\register_blocks' );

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
	$classes[] = inquiry_mode_enabled() ? 'enligne-inquiry-mode' : 'enligne-commerce-mode';
	return $classes;
}
add_filter( 'body_class', __NAMESPACE__ . '\\body_classes' );

/**
 * Keep launch-mode navigation focused on browsing and inquiries.
 * WooCommerce adds account and mini-cart blocks to block-theme headers by hook.
 *
 * @param string[] $hooked_blocks Hooked block names.
 * @return string[]
 */
function remove_inquiry_mode_commerce_blocks( array $hooked_blocks ): array {
	if ( ! inquiry_mode_enabled() ) {
		return $hooked_blocks;
	}

	return array_values(
		array_diff(
			$hooked_blocks,
			array( 'woocommerce/mini-cart', 'woocommerce/customer-account' )
		)
	);
}
add_filter( 'hooked_block_types', __NAMESPACE__ . '\\remove_inquiry_mode_commerce_blocks', 100 );
