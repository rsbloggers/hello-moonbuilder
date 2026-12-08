<?php
/**
 * The template for displaying archive pages.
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
			<?php
			the_archive_title( '<h1 class="entry-title">', '</h1>' );
			the_archive_description( '<p class="archive-description">', '</p>' );
			?>
		</header>
	<?php endif; ?>

	<div class="page-content">
		<?php if ( have_posts() ) : ?>
			<div class="hm-posts-list">
				<?php
				while ( have_posts() ) :
					the_post();
					$post_link = get_permalink();
					?>
					<article <?php post_class( 'hm-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="hm-post-card-thumb" href="<?php echo esc_url( $post_link ); ?>">
								<?php the_post_thumbnail( 'medium_large' ); ?>
							</a>
						<?php endif; ?>
						<div class="hm-post-card-body">
							<h2 class="hm-post-card-title">
								<a href="<?php echo esc_url( $post_link ); ?>">
									<?php
									$post_title = get_the_title();
									echo $post_title ? wp_kses_post( $post_title ) : esc_html__( '(Untitled)', 'hello-moonbuilder' );
									?>
								</a>
							</h2>
							<div class="hm-post-card-excerpt">
								<?php the_excerpt(); ?>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php
			the_posts_pagination(
				[
					'prev_text' => '&larr; ' . esc_html__( 'Older', 'hello-moonbuilder' ),
					'next_text' => esc_html__( 'Newer', 'hello-moonbuilder' ) . ' &rarr;',
				]
			);
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'No posts found.', 'hello-moonbuilder' ); ?></p>
		<?php endif; ?>
	</div>
</main>
