<?php
/**
 * WooCommerce catalog and product-quality integration.
 *
 * @package Enligne237
 */

declare(strict_types=1);

namespace Enligne237;

defined( 'ABSPATH' ) || exit;

/**
 * Show a clear dependency notice instead of failing when WooCommerce is inactive.
 */
function woocommerce_dependency_notice(): void {
	if ( class_exists( 'WooCommerce' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	echo '<div class="notice notice-warning"><p>' . esc_html__( 'Enligne 237 utilise WooCommerce pour les produits, le stock et les avis. Activez WooCommerce pour afficher le catalogue.', 'enligne237' ) . '</p></div>';
}
add_action( 'admin_notices', __NAMESPACE__ . '\\woocommerce_dependency_notice' );

/**
 * Add the quality promise fields to WooCommerce's own product editor.
 */
function render_quality_fields(): void {
	if ( ! function_exists( 'woocommerce_wp_select' ) ) {
		return;
	}

	echo '<div class="options_group">';
	woocommerce_wp_select(
		array(
			'id'          => '_enligne_quality',
			'label'       => esc_html__( 'Niveau de qualité', 'enligne237' ),
			'description' => esc_html__( 'Promesse courte affichée sur la fiche et la carte produit.', 'enligne237' ),
			'desc_tip'    => true,
			'options'     => array(
				''                        => esc_html__( 'Qualité vérifiée', 'enligne237' ),
				'Sélection durable'       => esc_html__( 'Sélection durable', 'enligne237' ),
				'Qualité professionnelle' => esc_html__( 'Qualité professionnelle', 'enligne237' ),
				'Performance premium'     => esc_html__( 'Performance premium', 'enligne237' ),
			),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_enligne_warranty',
			'label'       => esc_html__( 'Garantie / assistance', 'enligne237' ),
			'placeholder' => esc_attr__( 'Ex. Garantie 6 mois', 'enligne237' ),
			'description' => esc_html__( 'Laisser vide si aucune garantie spécifique ne s’applique.', 'enligne237' ),
			'desc_tip'    => true,
		)
	);
	woocommerce_wp_textarea_input(
		array(
			'id'          => '_enligne_quality_proof',
			'label'       => esc_html__( 'Preuve de qualité', 'enligne237' ),
			'placeholder' => esc_attr__( 'Ex. Testé avant mise en vente, matériaux renforcés…', 'enligne237' ),
			'description' => esc_html__( 'Une phrase concrète expliquant pourquoi ce produit vaut son prix.', 'enligne237' ),
			'desc_tip'    => true,
		)
	);
	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', __NAMESPACE__ . '\\render_quality_fields', 35 );

/**
 * Save quality fields through the WooCommerce product object.
 *
 * @param \WC_Product $product Product being saved.
 */
function save_quality_fields( \WC_Product $product ): void {
	if (
		! current_user_can( 'edit_post', $product->get_id() ) ||
		empty( $_POST['woocommerce_meta_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woocommerce_meta_nonce'] ) ), 'woocommerce_save_data' )
	) {
		return;
	}

	$allowed_quality = array( '', 'Sélection durable', 'Qualité professionnelle', 'Performance premium' );
	$quality         = sanitize_text_field( wp_unslash( $_POST['_enligne_quality'] ?? '' ) );
	$quality         = in_array( $quality, $allowed_quality, true ) ? $quality : '';
	$warranty        = sanitize_text_field( wp_unslash( $_POST['_enligne_warranty'] ?? '' ) );
	$proof           = sanitize_textarea_field( wp_unslash( $_POST['_enligne_quality_proof'] ?? '' ) );

	$product->update_meta_data( '_enligne_quality', $quality );
	$product->update_meta_data( '_enligne_warranty', $warranty );
	$product->update_meta_data( '_enligne_quality_proof', $proof );
}
add_action( 'woocommerce_admin_process_product_object', __NAMESPACE__ . '\\save_quality_fields' );

/**
 * Disable payment actions while the owner is launching in inquiry mode.
 *
 * @param bool $purchasable Current product state.
 */
function maybe_disable_purchasing( bool $purchasable ): bool {
	return inquiry_mode_enabled() ? false : $purchasable;
}
add_filter( 'woocommerce_is_purchasable', __NAMESPACE__ . '\\maybe_disable_purchasing', 50 );
add_filter( 'woocommerce_variation_is_purchasable', __NAMESPACE__ . '\\maybe_disable_purchasing', 50 );

/**
 * Keep launch-mode visitors out of empty commerce flows.
 */
function maybe_redirect_commerce_pages(): void {
	if ( ! inquiry_mode_enabled() || is_admin() || wp_doing_ajax() || ! function_exists( 'is_cart' ) ) {
		return;
	}

	if ( is_cart() || is_checkout() || is_account_page() ) {
		$target = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
		wp_safe_redirect( $target );
		exit;
	}
}
add_action( 'template_redirect', __NAMESPACE__ . '\\maybe_redirect_commerce_pages' );

/**
 * Make WooCommerce use FCFA labels that are familiar locally.
 *
 * @param string $symbol Currency symbol.
 * @param string $currency Currency code.
 */
function xaf_currency_symbol( string $symbol, string $currency ): string {
	return 'XAF' === $currency ? 'FCFA' : $symbol;
}
add_filter( 'woocommerce_currency_symbol', __NAMESPACE__ . '\\xaf_currency_symbol', 10, 2 );

/**
 * Add an admin stock column that is quick to scan.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function product_columns( array $columns ): array {
	$columns['enligne_quality'] = esc_html__( 'Qualité', 'enligne237' );
	return $columns;
}
add_filter( 'manage_edit-product_columns', __NAMESPACE__ . '\\product_columns', 30 );

/**
 * Render custom product admin columns.
 *
 * @param string $column Column key.
 * @param int    $post_id Product ID.
 */
function render_product_column( string $column, int $post_id ): void {
	if ( 'enligne_quality' !== $column ) {
		return;
	}

	$product = wc_get_product( $post_id );
	$quality = $product ? $product->get_meta( '_enligne_quality', true ) : '';
	echo esc_html( $product ? ( $quality ? $quality : __( 'Vérifiée', 'enligne237' ) ) : '—' );
}
add_action( 'manage_product_posts_custom_column', __NAMESPACE__ . '\\render_product_column', 30, 2 );
