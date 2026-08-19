<?php
/**
 * Product summary render callback.
 *
 * @package Enligne237
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_product' ) ) {
	return;
}

$product_id = get_the_ID();
$product    = wc_get_product( $product_id );
if ( ! $product ) {
	return;
}

$gallery_ids = $product->get_gallery_image_ids();
$quality     = $product->get_meta( '_enligne_quality', true );
$proof       = $product->get_meta( '_enligne_quality_proof', true );
$warranty    = $product->get_meta( '_enligne_warranty', true );
$whatsapp    = \Enligne237\get_whatsapp_url( $product_id );
$phone       = (string) \Enligne237\get_setting( 'phone' );
$wrapper     = get_block_wrapper_attributes( array( 'class' => 'enligne-product-summary' ) );
$main_image  = $product->get_image(
	'enligne237-product-mobile',
	array(
		'decoding'      => 'async',
		'fetchpriority' => 'high',
		'loading'       => 'eager',
		'sizes'         => '(max-width: 560px) calc(100vw - 2.9rem), (max-width: 781px) calc(100vw - 3.8rem), (max-width: 1240px) 48vw, 560px',
	)
);
if ( ! $quality ) {
	$quality = __( 'Qualité vérifiée', 'enligne237' );
}
$proof_text = $proof ? $proof : __( 'Produit choisi pour sa fiabilité et son usage durable.', 'enligne237' );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="enligne-product-summary__gallery">
		<div class="enligne-product-summary__main-image">
			<?php echo $main_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce returns escaped core attachment markup, including responsive attributes. ?>
		</div>
		<?php if ( $gallery_ids ) : ?>
			<div class="enligne-product-summary__thumbs" aria-label="<?php esc_attr_e( 'Autres vues du produit', 'enligne237' ); ?>">
				<?php foreach ( array_slice( $gallery_ids, 0, 4 ) as $image_id ) : ?>
					<?php echo wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress returns escaped attachment markup. ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="enligne-product-summary__content">
		<?php woocommerce_breadcrumb( array( 'delimiter' => '<span aria-hidden="true">/</span>' ) ); ?>
		<div class="enligne-kicker"><?php echo esc_html( (string) $quality ); ?></div>
		<h1 class="enligne-product-summary__title"><?php echo esc_html( $product->get_name() ); ?></h1>
		<?php if ( $product->get_average_rating() > 0 ) : ?>
			<a class="enligne-product-rating" href="#reviews">
				<?php echo wp_kses_post( wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() ) ); ?>
				<span><?php /* translators: %s: number of product reviews. */ echo esc_html( sprintf( _n( '%s avis', '%s avis', $product->get_review_count(), 'enligne237' ), number_format_i18n( $product->get_review_count() ) ) ); ?></span>
			</a>
		<?php endif; ?>
		<div class="enligne-product-summary__price"><?php echo $product->get_price_html() ? wp_kses_post( $product->get_price_html() ) : esc_html__( 'Prix sur demande', 'enligne237' ); ?></div>
		<?php if ( $product->get_short_description() ) : ?>
			<div class="enligne-product-summary__excerpt"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
		<?php endif; ?>

		<div class="enligne-proof-list">
			<div><span aria-hidden="true">✓</span><p><strong><?php esc_html_e( 'Sélection exigeante', 'enligne237' ); ?></strong><?php echo esc_html( $proof_text ); ?></p></div>
			<div><span aria-hidden="true">✓</span><p><strong><?php esc_html_e( 'Disponibilité', 'enligne237' ); ?></strong><?php echo esc_html( $product->is_in_stock() ? __( 'Disponible — confirmez la quantité avant déplacement.', 'enligne237' ) : __( 'Disponible sur commande — contactez-nous pour le délai.', 'enligne237' ) ); ?></p></div>
			<?php if ( $warranty ) : ?>
				<div><span aria-hidden="true">✓</span><p><strong><?php esc_html_e( 'Garantie', 'enligne237' ); ?></strong><?php echo esc_html( (string) $warranty ); ?></p></div>
			<?php endif; ?>
		</div>

		<?php if ( \Enligne237\inquiry_mode_enabled() ) : ?>
			<div class="enligne-inquiry-panel">
				<p><?php esc_html_e( 'Confirmez le prix, la disponibilité et la livraison avec un conseiller.', 'enligne237' ); ?></p>
				<div class="enligne-inquiry-panel__actions">
					<?php
					if ( $whatsapp ) :
						?>
						<a class="enligne-button enligne-button--primary" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Demander sur WhatsApp', 'enligne237' ); ?></a><?php endif; ?>
					<?php
					if ( $phone ) :
						?>
						<a class="enligne-button enligne-button--secondary" href="tel:<?php echo esc_attr( \Enligne237\phone_digits( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><?php endif; ?>
					<?php
					if ( ! $whatsapp && ! $phone ) :
						?>
						<a class="enligne-button enligne-button--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Nous contacter', 'enligne237' ); ?></a><?php endif; ?>
				</div>
			</div>
		<?php else : ?>
			<div class="enligne-cart-panel"><?php woocommerce_template_single_add_to_cart(); ?></div>
		<?php endif; ?>

		<div class="enligne-product-reference">
			<?php
			if ( $product->get_sku() ) :
				?>
				<button type="button" class="enligne-copy-sku" data-copy="<?php echo esc_attr( $product->get_sku() ); ?>"><?php esc_html_e( 'Réf.', 'enligne237' ); ?> <?php echo esc_html( $product->get_sku() ); ?></button><?php endif; ?>
			<span><?php echo wp_kses_post( wc_get_product_category_list( $product_id, ', ', '<span>' . esc_html__( 'Catégorie : ', 'enligne237' ), '</span>' ) ); ?></span>
		</div>
	</div>
</section>
