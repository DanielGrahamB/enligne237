<?php
/**
 * WooCommerce taxonomy-product_cat template fallback.
 *
 * @package Enligne237
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

get_header();

\Enligne237\render_block_template( 'taxonomy-product_cat.html' );

get_footer();
