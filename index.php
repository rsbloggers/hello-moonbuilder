<?php
/**
 * The site's entry point.
 *
 * Loads the relevant template part based on the WordPress query context.
 *
 * @package HelloMoonBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

$is_moonbuilder_template = false;
if ( is_singular() && class_exists( '\\MoonBuilder\\Admin\\BuilderScreen' ) ) {
	$is_moonbuilder_template = \MoonBuilder\Admin\BuilderScreen::isBuiltWithMoonBuilder( get_the_ID() );
}

if ( is_singular() ) {
	get_template_part( 'template-parts/single' );
} elseif ( is_archive() || is_home() ) {
	get_template_part( 'template-parts/archive' );
} elseif ( is_search() ) {
	get_template_part( 'template-parts/search' );
} else {
	get_template_part( 'template-parts/404' );
}

get_footer();
