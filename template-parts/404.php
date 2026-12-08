<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package HelloMoonBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<main id="content" class="site-main">
	<?php if ( hello_moonbuilder_show_page_title() ) : ?>
		<header class="page-header">
			<h1 class="entry-title"><?php esc_html_e( 'The page cannot be found.', 'hello-moonbuilder' ); ?></h1>
		</header>
	<?php endif; ?>

	<div class="page-content">
		<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'hello-moonbuilder' ); ?></p>
		<?php get_search_form(); ?>
	</div>
</main>
