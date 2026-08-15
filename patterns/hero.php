<?php
/**
 * Title: Accueil — promesse principale
 * Slug: enligne237/hero
 * Categories: enligne237, featured, banner
 * Keywords: accueil, hero, qualité
 * Viewport Width: 1440
 *
 * @package Enligne237
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"enligne-hero","backgroundColor":"paper","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull enligne-hero has-paper-background-color has-background"><!-- wp:columns {"align":"wide","verticalAlignment":"center","className":"enligne-hero__columns"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center enligne-hero__columns"><!-- wp:column {"verticalAlignment":"center","width":"55%","className":"enligne-hero__copy"} -->
<div class="wp-block-column is-vertically-aligned-center enligne-hero__copy" style="flex-basis:55%"><!-- wp:paragraph {"className":"enligne-kicker"} -->
<p class="enligne-kicker"><?php esc_html_e( 'Sélection premium · Maroua', 'enligne237' ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"hero"} -->
<h1 class="wp-block-heading has-hero-font-size"><?php esc_html_e( 'Achetez mieux.', 'enligne237' ); ?><br><mark class="has-inline-color has-coral-color"><?php esc_html_e( 'Gardez plus longtemps.', 'enligne237' ); ?></mark></h1>
<!-- /wp:heading --><!-- wp:paragraph {"fontSize":"lead","textColor":"slate"} -->
<p class="has-slate-color has-text-color has-lead-font-size"><?php esc_html_e( 'Électronique, informatique et accessoires importés pour leur fiabilité — pas seulement pour afficher le prix le plus bas.', 'enligne237' ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"enligne-hero__actions"} -->
<div class="wp-block-buttons enligne-hero__actions"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/boutique/"><?php esc_html_e( 'Voir la sélection', 'enligne237' ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/notre-exigence/"><?php esc_html_e( 'Pourquoi nos produits durent', 'enligne237' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:group {"className":"enligne-mini-proof","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group enligne-mini-proof"><!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size"><strong>✓</strong> Produits contrôlés</p><!-- /wp:paragraph --><!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size"><strong>✓</strong> Conseil humain</p><!-- /wp:paragraph --><!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size"><strong>✓</strong> Stock local</p><!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --><!-- wp:column {"verticalAlignment":"center","width":"45%","className":"enligne-hero__visual"} -->
<div class="wp-block-column is-vertically-aligned-center enligne-hero__visual" style="flex-basis:45%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"enligne-hero__image"} -->
<figure class="wp-block-image size-full enligne-hero__image"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-electronics.svg' ); ?>" alt="<?php esc_attr_e( 'Illustration de produits électroniques de qualité', 'enligne237' ); ?>"></figure>
<!-- /wp:image --><div class="enligne-floating-note"><span>01</span><strong><?php esc_html_e( 'Choisi pour durer', 'enligne237' ); ?></strong><small><?php esc_html_e( 'Chaque référence a une raison d’être.', 'enligne237' ); ?></small></div></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

