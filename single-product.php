<?php
/**
 * WooCommerce single-product template fallback.
 *
 * @package Enligne237
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

get_header();

\Enligne237\render_block_template( 'single-product.html' );

get_footer();
