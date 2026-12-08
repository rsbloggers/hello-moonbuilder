<?php
/**
 * The template for displaying the default site header.
 *
 * @package HelloMoonBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$site_name = get_bloginfo( 'name' );
$tagline   = get_bloginfo( 'description', 'display' );
?>

<header id="site-header" class="site-header">
	<div class="site-branding">
		<?php
		if ( has_custom_logo() ) {
			the_custom_logo();
		} elseif ( $site_name ) {
			?>
			<div class="site-title">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr__( 'Home', 'hello-moonbuilder' ); ?>" rel="home">
					<?php echo esc_html( $site_name ); ?>
				</a>
			</div>
			<?php if ( $tagline ) : ?>
				<p class="site-description">
					<?php echo esc_html( $tagline ); ?>
				</p>
			<?php endif; ?>
		<?php } ?>
	</div>

	<?php if ( has_nav_menu( 'menu-1' ) ) : ?>
		<nav id="site-navigation" class="site-navigation" aria-label="<?php echo esc_attr__( 'Main Menu', 'hello-moonbuilder' ); ?>">
			<button type="button" class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
				<?php esc_html_e( 'Menu', 'hello-moonbuilder' ); ?>
			</button>
			<?php
			wp_nav_menu(
				[
					'theme_location' => 'menu-1',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'menu_class'     => 'menu',
				]
			);
			?>
		</nav>
	<?php endif; ?>
</header>

<?php if ( has_header_image() ) : ?>
	<div class="site-header-image">
		<?php the_header_image_tag(); ?>
	</div>
<?php endif; ?>
