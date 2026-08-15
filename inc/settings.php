<?php
/**
 * Store contact, launch-mode, and analytics settings.
 *
 * @package Enligne237
 */

declare(strict_types=1);

namespace Enligne237;

defined( 'ABSPATH' ) || exit;

/**
 * Register the settings page.
 */
function add_settings_page(): void {
	add_theme_page(
		esc_html__( 'Réglages de la boutique', 'enligne237' ),
		esc_html__( 'Réglages boutique', 'enligne237' ),
		'manage_options',
		'enligne237-settings',
		__NAMESPACE__ . '\\render_settings_page'
	);
}
add_action( 'admin_menu', __NAMESPACE__ . '\\add_settings_page' );

/**
 * Sanitize the complete settings payload.
 *
 * @param mixed $input Untrusted settings input.
 * @return array<string, mixed>
 */
function sanitize_settings( mixed $input ): array {
	$input = is_array( $input ) ? $input : array();
	$ga4   = strtoupper( sanitize_text_field( (string) ( $input['ga4_id'] ?? '' ) ) );

	if ( $ga4 && ! preg_match( '/^G-[A-Z0-9]{5,15}$/', $ga4 ) ) {
		add_settings_error( 'enligne237_options', 'invalid_ga4', esc_html__( 'L’identifiant GA4 doit ressembler à G-XXXXXXXXXX.', 'enligne237' ) );
		$ga4 = '';
	}

	return array(
		'whatsapp'     => sanitize_text_field( (string) ( $input['whatsapp'] ?? '' ) ),
		'phone'        => sanitize_text_field( (string) ( $input['phone'] ?? '' ) ),
		'email'        => sanitize_email( (string) ( $input['email'] ?? '' ) ),
		'address'      => sanitize_text_field( (string) ( $input['address'] ?? '' ) ),
		'hours'        => sanitize_text_field( (string) ( $input['hours'] ?? '' ) ),
		'ga4_id'       => $ga4,
		'inquiry_mode' => ! empty( $input['inquiry_mode'] ),
	);
}

/**
 * Register settings through the WordPress Settings API.
 */
function register_settings(): void {
	register_setting(
		'enligne237_settings',
		'enligne237_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => __NAMESPACE__ . '\\sanitize_settings',
			'default'           => get_store_settings(),
		)
	);

	add_settings_section(
		'enligne237_contact',
		esc_html__( 'Contact et localisation', 'enligne237' ),
		function (): void {
			echo '<p>' . esc_html__( 'Ces informations alimentent les boutons de contact et les données locales comprises par Google.', 'enligne237' ) . '</p>';
		},
		'enligne237-settings'
	);

	$fields = array(
		'whatsapp' => array( __( 'WhatsApp', 'enligne237' ), __( 'Format international, par ex. +237…', 'enligne237' ), 'tel' ),
		'phone'    => array( __( 'Téléphone', 'enligne237' ), __( 'Numéro affiché aux visiteurs.', 'enligne237' ), 'tel' ),
		'email'    => array( __( 'E-mail', 'enligne237' ), __( 'Adresse publique de la boutique.', 'enligne237' ), 'email' ),
		'address'  => array( __( 'Adresse / zone desservie', 'enligne237' ), __( 'Ville, région et pays.', 'enligne237' ), 'text' ),
		'hours'    => array( __( 'Horaires', 'enligne237' ), __( 'Par ex. Lun–Sam · 8h–18h.', 'enligne237' ), 'text' ),
		'ga4_id'   => array( __( 'Identifiant Google Analytics 4', 'enligne237' ), __( 'Laisser vide tant que la propriété GA4 n’est pas créée.', 'enligne237' ), 'text' ),
	);

	foreach ( $fields as $key => $field ) {
		add_settings_field(
			'enligne237_' . $key,
			esc_html( (string) $field[0] ),
			__NAMESPACE__ . '\\render_text_setting',
			'enligne237-settings',
			'enligne237_contact',
			array(
				'key'         => $key,
				'description' => $field[1],
				'type'        => $field[2],
			)
		);
	}

	add_settings_field(
		'enligne237_inquiry_mode',
		esc_html__( 'Mode catalogue', 'enligne237' ),
		__NAMESPACE__ . '\\render_checkbox_setting',
		'enligne237-settings',
		'enligne237_contact'
	);
}
add_action( 'admin_init', __NAMESPACE__ . '\\register_settings' );

/**
 * Render one text setting.
 *
 * @param array<string, string> $args Field arguments.
 */
function render_text_setting( array $args ): void {
	$value = (string) get_setting( $args['key'] );
	?>
	<input class="regular-text" type="<?php echo esc_attr( $args['type'] ); ?>" id="enligne237_<?php echo esc_attr( $args['key'] ); ?>" name="enligne237_options[<?php echo esc_attr( $args['key'] ); ?>]" value="<?php echo esc_attr( $value ); ?>">
	<p class="description"><?php echo esc_html( $args['description'] ); ?></p>
	<?php
}

/**
 * Render the launch mode checkbox.
 */
function render_checkbox_setting(): void {
	?>
	<label for="enligne237_inquiry_mode">
		<input type="checkbox" id="enligne237_inquiry_mode" name="enligne237_options[inquiry_mode]" value="1" <?php checked( inquiry_mode_enabled() ); ?>>
		<?php esc_html_e( 'Désactiver l’achat en ligne et orienter les visiteurs vers WhatsApp / téléphone.', 'enligne237' ); ?>
	</label>
	<?php
}

/**
 * Render the protected settings screen.
 */
function render_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Vous n’avez pas accès à cette page.', 'enligne237' ) );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Réglages de la boutique', 'enligne237' ); ?></h1>
		<p><?php esc_html_e( 'Configurez les coordonnées, la mesure d’audience et le passage futur du catalogue à la vente en ligne.', 'enligne237' ); ?></p>
		<?php settings_errors( 'enligne237_options' ); ?>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'enligne237_settings' );
			do_settings_sections( 'enligne237-settings' );
			submit_button( esc_html__( 'Enregistrer', 'enligne237' ) );
			?>
		</form>
	</div>
	<?php
}
