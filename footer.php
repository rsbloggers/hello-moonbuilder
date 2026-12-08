<?php
/**
 * The template for displaying the footer.
 *
 * @package HelloMoonBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( hello_moonbuilder_display_header_footer() && ! hello_moonbuilder_has_moonbuilder_footer() ) {
	get_template_part( 'template-parts/footer' );
}
?>

<?php wp_footer(); ?>

</body>
</html>
