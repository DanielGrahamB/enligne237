<?php
/**
 * Theme archive template fallback.
 *
 * @package Enligne237
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

get_header();

\Enligne237\render_block_template( 'archive.html' );

get_footer();
