<?php
/**
 * Review security and presentation.
 *
 * @package Enligne237
 */

declare(strict_types=1);

namespace Enligne237;

defined( 'ABSPATH' ) || exit;

/**
 * Add a CSRF token to WooCommerce review forms.
 */
function review_nonce_field(): void {
	if ( is_singular( 'product' ) ) {
		wp_nonce_field( 'enligne237_submit_review', 'enligne237_review_nonce' );
	}
}
add_action( 'comment_form_after_fields', __NAMESPACE__ . '\\review_nonce_field' );
add_action( 'comment_form_logged_in_after', __NAMESPACE__ . '\\review_nonce_field' );

/**
 * Verify the product-review CSRF token before WordPress stores a comment.
 *
 * @param array<string, mixed> $commentdata Submitted comment data.
 * @return array<string, mixed>
 */
function verify_review_nonce( array $commentdata ): array {
	$post_id = absint( $commentdata['comment_post_ID'] ?? 0 );
	if ( 'product' !== get_post_type( $post_id ) ) {
		return $commentdata;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['enligne237_review_nonce'] ?? '' ) );
	if ( ! wp_verify_nonce( $nonce, 'enligne237_submit_review' ) ) {
		wp_die(
			esc_html__( 'La vérification de sécurité a échoué. Rechargez la page et réessayez.', 'enligne237' ),
			esc_html__( 'Avis non envoyé', 'enligne237' ),
			array(
				'response'  => 403,
				'back_link' => true,
			)
		);
	}

	return $commentdata;
}
add_filter( 'preprocess_comment', __NAMESPACE__ . '\\verify_review_nonce' );

/**
 * Improve the customer-facing review form language.
 *
 * @param array<string, mixed> $args WooCommerce comment form arguments.
 * @return array<string, mixed>
 */
function review_form_args( array $args ): array {
	$args['title_reply']          = esc_html__( 'Partagez votre expérience', 'enligne237' );
	$args['label_submit']         = esc_html__( 'Publier mon avis', 'enligne237' );
	$args['comment_notes_before'] = '<p class="comment-notes">' . esc_html__( 'Votre avis aide d’autres clients à choisir un produit durable.', 'enligne237' ) . '</p>';
	return $args;
}
add_filter( 'woocommerce_product_review_comment_form_args', __NAMESPACE__ . '\\review_form_args' );
