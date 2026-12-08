<?php
/**
 * The template for displaying singular post-types: posts, pages, and custom post types.
 *
 * @package HelloMoonBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

while ( have_posts() ) :
	the_post();
	?>
	<main id="content" <?php post_class( 'site-main' ); ?>>
		<?php if ( hello_moonbuilder_show_page_title() ) : ?>
			<header class="page-header">
				<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
			</header>
		<?php endif; ?>

		<div class="page-content">
			<?php the_content(); ?>
			<?php
			wp_link_pages(
				[
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'hello-moonbuilder' ),
					'after'  => '</div>',
				]
			);
			?>

			<?php if ( has_tag() ) : ?>
				<div class="post-tags">
					<?php the_tags( '<span class="tag-links">' . esc_html__( 'Tagged ', 'hello-moonbuilder' ), ', ', '</span>' ); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php
		if ( is_singular( 'post' ) ) {
			the_post_navigation(
				[
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'hello-moonbuilder' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'hello-moonbuilder' ) . '</span> <span class="nav-title">%title</span>',
				]
			);
		}

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</main>
	<?php
endwhile;
