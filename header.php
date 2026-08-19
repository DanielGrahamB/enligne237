<?php
/**
 * Classic theme header template.
 *
 * @package Enligne237
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
// Render the header block template part.
$header_path = get_template_directory() . '/parts/header.html';
if ( ! file_exists( $header_path ) ) {
	$header_path = get_template_directory() . '/legacy-block-theme/parts/header.html';
}
if ( file_exists( $header_path ) ) {
	echo do_blocks( file_get_contents( $header_path ) );
}
?>
