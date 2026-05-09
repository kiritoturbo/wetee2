<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package wetee
 */

?>

<!-- 	<?php wetee_post_thumbnail(); ?> -->

	<div class="entry-content">
		<img src="<?php echo get_the_post_thumbnail_url(); ?>" class="thumbnail">
		<h1 class="granstander-font mb-8"><?php the_title(); ?></h1>
		<div class="content">
			<?php the_content();
			?>
		</div>
		<?php
// 		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'wetee' ),
				'after'  => '</div>',
			)
		);
		?>
	</div><!-- .entry-content -->

	<?php if ( get_edit_post_link() ) : ?>
		<!-- <footer class="entry-footer">
			<?php
			edit_post_link(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Edit <span class="screen-reader-text">%s</span>', 'wetee' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				),
				'<span class="edit-link">',
				'</span>'
			);
			?>
		</footer>.entry-footer -->
	<?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->
