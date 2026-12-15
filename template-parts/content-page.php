<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Global-360-Theme
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>


	<?php global_360_theme_post_thumbnail(); ?>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'global-360-theme' ),
				'after'  => '</div>',
			)
		);
		?>
		<?php
		$site_context = global360_theme_site_context();
		$treatment_page_id = absint( $site_context['primary_treatment_page'] ?? 0 ) ?: absint( $site_context['treatment_page'] ?? 0 );
		$is_treatment_page = $treatment_page_id ? get_the_ID() === $treatment_page_id : is_page( 'treatments' );
		$directory_page = $is_treatment_page ? get_page_by_path( 'find-a-doctor' ) : null;

		if ( $directory_page && 'publish' === $directory_page->post_status ) :
			?>
			<section class="treatment-specialist-callout has-text-align-center">
				<div class="max_width_content_body">
					<h2><?php esc_html_e( 'Find a specialist near you', 'cpt360' ); ?></h2>
					<p><?php esc_html_e( 'Browse practices by state to see office locations and get directions.', 'cpt360' ); ?></p>
					<a class="btn btn_green" href="<?php echo esc_url( get_permalink( $directory_page ) ); ?>">
						<?php esc_html_e( 'Find a Specialist', 'cpt360' ); ?>
					</a>
				</div>
			</section>
			<?php
		endif;
		?>
	</div><!-- .entry-content -->


</article><!-- #post-<?php the_ID(); ?> -->
