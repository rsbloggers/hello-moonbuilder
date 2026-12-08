<?php
/**
 * The template for displaying the default site footer.
 *
 * @package HelloMoonBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<footer id="site-footer" class="site-footer">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<aside class="footer-widgets" aria-label="<?php echo esc_attr__( 'Footer Widgets', 'hello-moonbuilder' ); ?>">
			<?php dynamic_sidebar( 'sidebar-1' ); ?>
		</aside>
	<?php endif; ?>

	<div class="site-info">
		<?php
		printf(
			/* translators: 1: Current year, 2: Site name */
			esc_html__( '&copy; %1$s %2$s', 'hello-moonbuilder' ),
			esc_html( date_i18n( 'Y' ) ),
			esc_html( get_bloginfo( 'name' ) )
		);
		?>
	</div>

	<?php if ( has_nav_menu( 'menu-2' ) ) : ?>
		<nav class="footer-navigation" aria-label="<?php echo esc_attr__( 'Footer Menu', 'hello-moonbuilder' ); ?>">
			<?php
			wp_nav_menu(
				[
					'theme_location' => 'menu-2',
					'container'      => false,
					'menu_class'     => 'menu',
				]
			);
			?>
		</nav>
	<?php endif; ?>
</footer>
