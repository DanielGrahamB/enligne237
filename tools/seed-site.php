<?php
/**
 * Idempotent local starter-content seeder.
 *
 * Run with: wp eval-file wp-content/themes/enligne237/tools/seed-site.php
 *
 * @package Enligne237
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	wp_die( 'This utility is available through WP-CLI only.' );
}

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'Activate WooCommerce before running the starter seeder.' );
}

WP_CLI::log( 'Starting Enligne 237 starter setup…' );

/**
 * Create or update a page by slug.
 *
 * @param string $title Page title.
 * @param string $slug Page slug.
 * @param string $content Block content.
 * @param string $excerpt Page excerpt.
 */
function enligne237_seed_page( string $title, string $slug, string $content, string $excerpt = '' ): int {
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$data     = array(
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => wp_slash( $content ),
		'post_excerpt' => $excerpt,
		'post_status'  => 'publish',
		'post_type'    => 'page',
	);
	if ( $existing instanceof WP_Post ) {
		$data['ID'] = $existing->ID;
		$result     = wp_update_post( $data, true );
	} else {
		$result = wp_insert_post( $data, true );
	}
	if ( is_wp_error( $result ) ) {
		WP_CLI::warning( $result->get_error_message() );
		return 0;
	}
	return (int) $result;
}

/**
 * Import a theme product image into the media library once.
 *
 * @param string $filename Theme image filename.
 * @param string $title Accessible media title.
 */
function enligne237_seed_image( string $filename, string $title ): int {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'meta_key'       => '_enligne237_seed_asset', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $filename, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'fields'         => 'ids',
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}

	$source = get_template_directory() . '/assets/images/' . $filename;
	if ( ! file_exists( $source ) ) {
		return 0;
	}
	$upload = wp_upload_bits( basename( $filename ), null, file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		WP_CLI::warning( (string) $upload['error'] );
		return 0;
	}

	$file_type     = wp_check_filetype( $upload['file'] );
	$mime_type     = ! empty( $file_type['type'] ) ? $file_type['type'] : 'image/webp';
	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => $mime_type,
			'post_title'     => $title,
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
	wp_update_attachment_metadata( $attachment_id, $metadata );
	update_post_meta( $attachment_id, '_enligne237_seed_asset', $filename );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $title );
	return (int) $attachment_id;
}

/**
 * Create one starter product without inventing price or technical claims.
 *
 * @param array<string, mixed> $data Product data.
 */
function enligne237_seed_product( array $data ): int {
	$existing = get_page_by_path( (string) $data['slug'], OBJECT, 'product' );
	$product  = $existing instanceof WP_Post ? wc_get_product( $existing->ID ) : new WC_Product_Simple();
	if ( ! $product instanceof WC_Product ) {
		$product = new WC_Product_Simple();
	}
	$product->set_name( (string) $data['name'] );
	$product->set_slug( (string) $data['slug'] );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_description( wp_kses_post( (string) $data['description'] ) );
	$product->set_short_description( wp_kses_post( (string) $data['short'] ) );
	$product->set_sku( (string) $data['sku'] );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( (int) $data['stock'] );
	$product->set_stock_status( (int) $data['stock'] > 0 ? 'instock' : 'outofstock' );
	$product->set_featured( (bool) $data['featured'] );
	$product->set_reviews_allowed( true );
	$product->set_image_id( (int) $data['image_id'] );
	$product->update_meta_data( '_enligne_quality', (string) $data['quality'] );
	$product->update_meta_data( '_enligne_warranty', (string) $data['warranty'] );
	$product->update_meta_data( '_enligne_quality_proof', (string) $data['proof'] );
	$product->update_meta_data( '_enligne237_starter_product', '1' );
	$product_id = $product->save();
	wp_set_object_terms( $product_id, (string) $data['category'], 'product_cat' );
	return $product_id;
}

WP_CLI::log( 'Creating core pages…' );
if ( ! function_exists( 'enligne237_get_homepage_content' ) ) {
	WP_CLI::error( 'Activate Enligne237 Components before running the starter seeder.' );
}

$home_id       = enligne237_seed_page( 'Accueil', 'accueil', enligne237_get_homepage_content(), 'Équipements et accessoires choisis pour leur fiabilité, disponibles à Maroua.' );
$posts_page_id = enligne237_seed_page( 'Conseils', 'conseils', '', 'Guides simples pour acheter les bons équipements et les garder plus longtemps.' );
enligne237_seed_page(
	'Notre exigence',
	'notre-exigence',
	'<!-- wp:paragraph {"className":"enligne-kicker"} --><p class="enligne-kicker">Notre méthode</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">La qualité n’est pas un slogan. C’est une série de choix.</h2><!-- /wp:heading --><!-- wp:paragraph {"fontSize":"lead"} --><p class="has-lead-font-size">Nous cherchons des produits capables de rendre service plus longtemps. Cela implique parfois un prix d’achat plus élevé, mais aussi moins de remplacements, moins de pannes et une meilleure expérience au quotidien.</p><!-- /wp:paragraph --><!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">1. Comprendre l’usage</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Un équipement pour un étudiant, une boutique ou un bureau ne subit pas les mêmes contraintes. Nous partons du besoin réel.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">2. Vérifier la valeur</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Finition, composants, capacité, confort et réparabilité : les caractéristiques doivent justifier le prix.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">3. Expliquer clairement</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Chaque fiche doit vous aider à comprendre ce que vous achetez, sans promesse floue ni jargon inutile.</p><!-- /wp:paragraph --></div><!-- /wp:column --></div><!-- /wp:columns --><!-- wp:pattern {"slug":"enligne237/contact-cta"} /-->',
	'Pourquoi nous privilégions la durabilité, la fiabilité et le conseil plutôt que le prix le plus bas.'
);
enligne237_seed_page(
	'Contact',
	'contact',
	'<!-- wp:columns {"verticalAlignment":"top"} --><div class="wp-block-columns are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","width":"58%"} --><div class="wp-block-column is-vertically-aligned-top" style="flex-basis:58%"><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Parlons de ce qu’il vous faut.</h2><!-- /wp:heading --><!-- wp:paragraph {"fontSize":"lead"} --><p class="has-lead-font-size">Décrivez le produit, l’usage et votre budget. Nous confirmerons les options disponibles, le prix et les modalités de remise ou de livraison.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>Avant d’envoyer un message</strong><br>Notez si possible la quantité, la localité et le délai souhaité. Pour un produit du catalogue, copiez sa référence.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column {"verticalAlignment":"top","width":"42%","backgroundColor":"sky","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|l","bottom":"var:preset|spacing|l","left":"var:preset|spacing|l"}},"border":{"radius":"24px"}}} --><div class="wp-block-column is-vertically-aligned-top has-sky-background-color has-background" style="border-radius:24px;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--l);flex-basis:42%"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Coordonnées publiques</h3><!-- /wp:heading --><!-- wp:configuration123/display {"view":"owner-card"} /--></div><!-- /wp:column --></div><!-- /wp:columns -->',
	'Contactez Enligne 237 pour confirmer un produit, une quantité ou une livraison.'
);
enligne237_seed_page( 'Conditions', 'conditions', '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Informations importantes</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Cette page doit être adaptée aux conditions réelles de vente, de garantie, de retour, de livraison et de paiement de l’entreprise avant la mise en ligne publique.</p><!-- /wp:paragraph -->', 'Conditions commerciales de la boutique.' );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );
update_option( 'page_for_posts', $posts_page_id );
update_option( 'default_comment_status', 'open' );
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_store_pages_only', 'no' );

$shop = get_page_by_path( 'shop', OBJECT, 'page' );
if ( $shop instanceof WP_Post ) {
	wp_update_post(
		array(
			'ID'          => $shop->ID,
			'post_title'  => 'Boutique',
			'post_name'   => 'boutique',
			'post_status' => 'publish',
		)
	);
	update_option( 'woocommerce_shop_page_id', $shop->ID );
} else {
	$shop_id = enligne237_seed_page( 'Boutique', 'boutique', '', 'Découvrez les produits sélectionnés par Enligne 237.' );
	update_option( 'woocommerce_shop_page_id', $shop_id );
}

WP_CLI::log( 'Creating product categories…' );
$categories = array(
	'Informatique'             => 'informatique',
	'Téléphones & accessoires' => 'telephones-accessoires',
	'Énergie'                  => 'energie',
	'Bureau & impression'      => 'bureau-impression',
	'Bagagerie'                => 'bagagerie',
);
foreach ( $categories as $name => $slug ) {
	if ( ! term_exists( $slug, 'product_cat' ) ) {
		wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
	}
}

WP_CLI::log( 'Importing optimized product photography…' );
$image_ids = array(
	'printer'   => enligne237_seed_image( 'products/printer-studio.webp', 'Imprimante laser compacte, vue de trois quarts' ),
	'powerbank' => enligne237_seed_image( 'products/powerbank-studio.webp', 'Batterie externe renforcée, vue de trois quarts' ),
	'backpack'  => enligne237_seed_image( 'products/backpack-studio.webp', 'Sac à dos renforcé brun, vue de face' ),
	'mouse'     => enligne237_seed_image( 'products/mouse-studio.webp', 'Souris sans fil ergonomique, vue de trois quarts' ),
	'usb'       => enligne237_seed_image( 'products/usb-studio.webp', 'Clé USB en métal brossé, vue de trois quarts' ),
	'laptop'    => enligne237_seed_image( 'products/laptop-studio.webp', 'Ordinateur portable professionnel ouvert' ),
);

WP_CLI::log( 'Creating starter products…' );
$products = array(
	array(
		'name'        => 'Imprimante laser compacte',
		'slug'        => 'imprimante-laser-compacte',
		'sku'         => 'E237-IMP-01',
		'stock'       => 7,
		'featured'    => true,
		'category'    => 'bureau-impression',
		'image_id'    => $image_ids['printer'],
		'quality'     => 'Qualité professionnelle',
		'warranty'    => 'Garantie à préciser selon arrivage',
		'proof'       => 'Pensée pour un usage régulier en bureau, commerce ou établissement.',
		'short'       => 'Une base fiable pour les besoins d’impression quotidiens, avec un format adapté aux petits espaces.',
		'description' => '<h2>Une fiche prête à recevoir les caractéristiques réelles</h2><p>Ajoutez ici la vitesse d’impression, la connectivité, le format accepté, la référence du toner et le volume mensuel conseillé.</p><h3>À vérifier avant publication définitive</h3><ul><li>Modèle et marque exacts</li><li>Contenu de la boîte</li><li>Garantie et consommables disponibles</li></ul>',
	),
	array(
		'name'        => 'Batterie externe haute capacité',
		'slug'        => 'batterie-externe-haute-capacite',
		'sku'         => 'E237-ENE-01',
		'stock'       => 12,
		'featured'    => true,
		'category'    => 'energie',
		'image_id'    => $image_ids['powerbank'],
		'quality'     => 'Performance premium',
		'warranty'    => 'Garantie à préciser selon arrivage',
		'proof'       => 'Sélection axée sur la stabilité, la capacité utile et la qualité des cellules.',
		'short'       => 'Une réserve d’énergie pensée pour les journées longues, les déplacements et les coupures.',
		'description' => '<h2>De l’autonomie quand elle compte</h2><p>Complétez cette fiche avec la capacité réelle, la puissance de sortie, les ports, les protocoles de charge et le temps de recharge.</p><h3>Bon à savoir</h3><p>Une capacité élevée ne suffit pas : la qualité des cellules et de l’électronique de protection compte tout autant.</p>',
	),
	array(
		'name'        => 'Sac à dos renforcé',
		'slug'        => 'sac-a-dos-renforce',
		'sku'         => 'E237-SAC-01',
		'stock'       => 18,
		'featured'    => true,
		'category'    => 'bagagerie',
		'image_id'    => $image_ids['backpack'],
		'quality'     => 'Sélection durable',
		'warranty'    => '',
		'proof'       => 'Coutures, poignées et zones de charge privilégiées pour un usage quotidien.',
		'short'       => 'Un sac structuré pour protéger les affaires d’école, de travail ou de déplacement.',
		'description' => '<h2>Conçu autour des points qui s’usent vraiment</h2><p>Précisez les dimensions, le volume, les matières, les compartiments, la taille maximale d’ordinateur et la résistance à l’eau.</p><p>Les photos réelles doivent montrer les fermetures, coutures, bretelles et renforts.</p>',
	),
	array(
		'name'        => 'Souris sans fil ergonomique',
		'slug'        => 'souris-sans-fil-ergonomique',
		'sku'         => 'E237-INF-02',
		'stock'       => 24,
		'featured'    => false,
		'category'    => 'informatique',
		'image_id'    => $image_ids['mouse'],
		'quality'     => 'Sélection durable',
		'warranty'    => '',
		'proof'       => 'Choisie pour le confort de prise en main et une utilisation régulière.',
		'short'       => 'Un périphérique simple, confortable et adapté au travail quotidien.',
		'description' => '<h2>Pour travailler avec plus de confort</h2><p>Ajoutez la technologie de connexion, l’autonomie, la sensibilité, le nombre de boutons et la compatibilité.</p>',
	),
	array(
		'name'        => 'Clé USB métal',
		'slug'        => 'cle-usb-metal',
		'sku'         => 'E237-USB-01',
		'stock'       => 40,
		'featured'    => false,
		'category'    => 'informatique',
		'image_id'    => $image_ids['usb'],
		'quality'     => 'Qualité professionnelle',
		'warranty'    => '',
		'proof'       => 'Boîtier robuste et capacité à confirmer avant chaque mise en vente.',
		'short'       => 'Un stockage portable avec un boîtier conçu pour mieux résister aux déplacements.',
		'description' => '<h2>Une fiche claire évite les mauvaises surprises</h2><p>Indiquez la capacité, la norme USB, les débits mesurés, la compatibilité et les conditions de garantie.</p>',
	),
	array(
		'name'        => 'Ordinateur portable professionnel',
		'slug'        => 'ordinateur-portable-professionnel',
		'sku'         => 'E237-INF-01',
		'stock'       => 4,
		'featured'    => true,
		'category'    => 'informatique',
		'image_id'    => $image_ids['laptop'],
		'quality'     => 'Performance premium',
		'warranty'    => 'Garantie à préciser selon modèle',
		'proof'       => 'Configuration à documenter selon les besoins de travail, d’étude et de mobilité.',
		'short'       => 'Une base de travail mobile à configurer selon l’usage et le budget.',
		'description' => '<h2>Le bon ordinateur dépend du travail demandé</h2><p>Renseignez le processeur, la mémoire, le stockage, l’écran, la batterie, le clavier, les ports et l’état exact de chaque unité.</p><h3>Notre conseil</h3><p>Expliquez dans cette section pourquoi la configuration proposée est adaptée à un profil précis.</p>',
	),
);

foreach ( $products as $product ) {
	enligne237_seed_product( $product );
}

WP_CLI::log( 'Creating buying guides…' );
$articles = array(
	array(
		'title'   => 'Comment reconnaître une bonne batterie externe ?',
		'slug'    => 'reconnaitre-bonne-batterie-externe',
		'image'   => $image_ids['powerbank'],
		'excerpt' => 'Capacité, puissance, cellules et protections : les points qui comptent vraiment avant d’acheter.',
		'content' => '<!-- wp:paragraph {"fontSize":"lead"} --><p class="has-lead-font-size">Le chiffre imprimé sur une batterie externe ne raconte pas toute l’histoire. La capacité réellement disponible, la puissance et la qualité des protections déterminent l’expérience.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">1. Regardez la capacité utile</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Une partie de l’énergie est perdue lors de la conversion. Comparez des produits testés dans des conditions similaires et méfiez-vous des capacités irréalistes dans un très petit boîtier.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">2. Vérifiez la puissance de sortie</h2><!-- /wp:heading --><!-- wp:paragraph --><p>La puissance influence la vitesse de charge et les appareils compatibles. Le câble utilisé compte également.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">3. Ne négligez pas les protections</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Surchauffe, surcharge et court-circuit doivent être gérés par une électronique sérieuse. C’est l’une des raisons pour lesquelles deux produits de même capacité peuvent avoir des prix très différents.</p><!-- /wp:paragraph -->',
	),
	array(
		'title'   => 'Imprimante : 5 questions à poser avant d’acheter',
		'slug'    => 'questions-avant-acheter-imprimante',
		'image'   => $image_ids['printer'],
		'excerpt' => 'Le vrai coût d’une imprimante inclut les consommables, la disponibilité des pièces et votre volume mensuel.',
		'content' => '<!-- wp:paragraph {"fontSize":"lead"} --><p class="has-lead-font-size">Une imprimante bon marché peut devenir coûteuse si son toner est rare ou si elle n’est pas conçue pour votre volume de travail.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">Quel volume imprimez-vous ?</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Estimez le nombre de pages par semaine, le besoin de couleur et la fréquence des copies. Ajoutez ensuite la connectivité, le recto-verso et le format du papier.</p><!-- /wp:paragraph --><!-- wp:list --><ul><li>Le toner est-il disponible localement ?</li><li>Combien de pages produit-il réellement ?</li><li>La machine accepte-t-elle plusieurs utilisateurs ?</li><li>Les pièces d’usure sont-elles remplaçables ?</li><li>La garantie correspond-elle à votre usage ?</li></ul><!-- /wp:list -->',
	),
	array(
		'title'   => 'Pourquoi un produit durable coûte parfois plus cher',
		'slug'    => 'pourquoi-produit-durable-plus-cher',
		'image'   => $image_ids['backpack'],
		'excerpt' => 'Comparer le prix d’achat ne suffit pas : durée de vie, confort et fréquence de remplacement changent le calcul.',
		'content' => '<!-- wp:paragraph {"fontSize":"lead"} --><p class="has-lead-font-size">Deux produits peuvent sembler identiques sur une photo tout en utilisant des matériaux, composants et contrôles très différents.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">Calculez le coût par année d’usage</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Un produit payé 20 000 FCFA et gardé trois ans peut revenir moins cher qu’un produit à 15 000 FCFA remplacé chaque année. Ajoutez le temps perdu, les réparations et l’inconfort.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">Demandez des preuves concrètes</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Une promesse de qualité doit s’appuyer sur des détails observables : renforts, type de composant, garantie, test ou caractéristiques mesurables.</p><!-- /wp:paragraph -->',
	),
);

foreach ( $articles as $article ) {
	$existing   = get_page_by_path( $article['slug'], OBJECT, 'post' );
	$article_id = wp_insert_post(
		array(
			'ID'           => $existing instanceof WP_Post ? $existing->ID : 0,
			'post_title'   => $article['title'],
			'post_name'    => $article['slug'],
			'post_excerpt' => $article['excerpt'],
			'post_content' => wp_slash( $article['content'] ),
			'post_status'  => 'publish',
			'post_type'    => 'post',
		),
		true
	);
	if ( ! is_wp_error( $article_id ) ) {
		set_post_thumbnail( $article_id, (int) $article['image'] );
	}
}

update_option(
	'enligne237_options',
	array(
		'whatsapp'     => '',
		'phone'        => '',
		'email'        => '',
		'address'      => 'Maroua, Extrême-Nord, Cameroun',
		'hours'        => 'Lun–Sam · 8h–18h',
		'ga4_id'       => '',
		'inquiry_mode' => true,
	)
);

wp_cache_flush();
flush_rewrite_rules();
WP_CLI::success( 'Starter pages, catalog products, editorial content, and media created.' );
