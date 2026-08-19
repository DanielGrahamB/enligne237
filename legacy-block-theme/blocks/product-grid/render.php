<?php
/**
 * Product grid render callback.
 *
 * @var array<string, mixed> $attributes Block attributes.
 *
 * @package Enligne237
 */

defined( 'ABSPATH' ) || exit;

$count        = max( 1, min( 24, absint( $attributes['count'] ?? 6 ) ) );
$columns      = max( 2, min( 4, absint( $attributes['columns'] ?? 3 ) ) );
$category     = sanitize_title( (string) ( $attributes['category'] ?? '' ) );
$paginate     = ! empty( $attributes['paginate'] );
$catalog_page = $paginate ? max( 1, absint( get_query_var( 'paged', 1 ) ) ) : 1;
$message      = sanitize_text_field( (string) ( $attributes['emptyMessage'] ?? '' ) );
$wrapper      = get_block_wrapper_attributes(
	array(
		'class' => 'enligne-product-grid enligne-product-grid--cols-' . $columns,
	)
);

if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_products' ) ) {
	if ( current_user_can( 'activate_plugins' ) ) {
		echo '<div ' . $wrapper . '><p class="enligne-empty-state">' . esc_html__( 'Activez WooCommerce pour afficher les produits.', 'enligne237' ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	return;
}

if ( '' === $category && ( is_product_category() || is_product_tag() ) ) {
	$catalog_term = get_queried_object();
	if ( $catalog_term instanceof WP_Term ) {
		$category = $catalog_term->slug;
	}
}

$query_args = array(
	'status'   => 'publish',
	'limit'    => $count,
	'page'     => $catalog_page,
	'paginate' => $paginate,
	'orderby'  => 'date',
	'order'    => 'DESC',
);

if ( $category ) {
	$query_args['category'] = array( $category );
}
if ( ! empty( $attributes['featuredOnly'] ) ) {
	$query_args['featured'] = true;
}
if ( ! empty( $attributes['onSaleOnly'] ) ) {
	$query_args['include'] = wc_get_product_ids_on_sale();
}

$result        = wc_get_products( $query_args );
$products      = $paginate && is_object( $result ) ? $result->products : $result;
$total_pages   = $paginate && is_object( $result ) ? absint( $result->max_num_pages ) : 1;
$empty_message = $message ? $message : __( 'Ajoutez ou publiez des produits dans WooCommerce.', 'enligne237' );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! empty( $products ) ) : ?>
		<div class="enligne-product-grid__items">
			<?php
			foreach ( $products as $product ) {
				if ( $product instanceof WC_Product ) {
					\Enligne237\render_product_card( $product );
				}
			}
			?>
		</div>
		<?php if ( $total_pages > 1 ) : ?>
			<nav class="enligne-pagination" aria-label="<?php esc_attr_e( 'Pagination du catalogue', 'enligne237' ); ?>">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'total'     => $total_pages,
							'current'   => $catalog_page,
							'prev_text' => __( '← Précédent', 'enligne237' ),
							'next_text' => __( 'Suivant →', 'enligne237' ),
						)
					)
				);
				?>
			</nav>
		<?php endif; ?>
	<?php else : ?>
		<div class="enligne-empty-state">
			<strong><?php esc_html_e( 'La sélection arrive.', 'enligne237' ); ?></strong>
			<p><?php echo esc_html( $empty_message ); ?></p>
		</div>
	<?php endif; ?>
</div>
