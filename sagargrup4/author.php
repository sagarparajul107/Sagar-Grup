<?php
/**
 * The template for displaying author pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SagarGrup
 */

get_header();
?>

	<div id="primary" class="content-area container mx-auto mt-8 mb-8 px-4">
		<main id="main" class="site-main">

		<?php if ( have_posts() ) : ?>

			<header class="author-header colorful-author-header mb-8">
				<?php
				// Get author data
				$curauth = (isset($_GET['author_name'])) ? get_user_by('slug', $author_name) : get_userdata(intval($author));
				
				if ( $curauth ) :
				?>
					<div class="author-profile-card colorful-author-profile-card">
						<div class="author-avatar-round">
							<?php echo get_avatar( $curauth->ID, 120, '', '', array( 'class' => 'author-avatar colorful-author-avatar' ) ); ?>
						</div>
						<div class="author-name-section">
							<h1 class="author-name colorful-author-name">
								<?php echo esc_html( $curauth->display_name ); ?>
							</h1>
							<p class="author-role colorful-author-role">Administrator</p>
						</div>
						<div class="author-bio-section">
							<p class="author-bio colorful-author-bio">
								<?php echo wpautop( wp_kses_post( $curauth->description ) ); ?>
							</p>
						</div>
						<div class="author-stats colorful-author-stats">
							<div class="stat-card colorful-stat-card">
								<span class="stat-number colorful-stat-number"><?php echo count_user_posts( $curauth->ID ); ?></span>
								<span class="stat-label colorful-stat-label"><?php echo _n( 'Post', 'Posts', count_user_posts( $curauth->ID ), 'sagargrup' ); ?></span>
							</div>
							<?php if ( $curauth->user_url ) : ?>
								<div class="stat-card colorful-stat-card">
									<a href="<?php echo esc_url( $curauth->user_url ); ?>" target="_blank" class="website-link colorful-website-link">
										Website
									</a>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>
			</header><!-- .author-header -->

			<div class="author-posts-section">
				<h2 class="posts-section-title colorful-posts-title">
					<?php printf( esc_html__( 'Posts by %s', 'sagargrup' ), esc_html( $curauth->display_name ) ); ?>
				</h2>
				
				<div class="posts-grid-container colorful-posts-grid">
				<?php
				/* Start the Loop */
				while ( have_posts() ) :
					the_post();
					?>
					<article class="post-tile-card colorful-post-tile">
						<div class="tile-header colorful-tile-header">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="tile-thumbnail-wrapper colorful-tile-thumbnail">
									<a href="<?php the_permalink(); ?>" class="tile-thumbnail-link">
										<?php the_post_thumbnail( 'medium', array( 'class' => 'tile-thumbnail colorful-tile-thumbnail' ) ); ?>
									</a>
								</div>
							<?php else : ?>
								<div class="tile-thumbnail-placeholder colorful-tile-placeholder">
									<span class="placeholder-icon">📄</span>
								</div>
							<?php endif; ?>
						</div>
						
						<div class="tile-content colorful-tile-content">
							<div class="tile-category colorful-tile-category">
								<?php
								$categories = get_the_category();
								if ( ! empty( $categories ) ) {
									echo '<span class="category-badge colorful-category-badge">' . esc_html( $categories[0]->name ) . '</span>';
								}
								?>
							</div>
							
							<h3 class="tile-title colorful-tile-title">
								<a href="<?php the_permalink(); ?>">
									<?php echo wp_trim_words( get_the_title(), 8, '...' ); ?>
								</a>
							</h3>
							
							<div class="tile-excerpt colorful-tile-excerpt">
								<?php echo wp_trim_words( get_the_excerpt(), 15, '...' ); ?>
							</div>
							
							<div class="tile-meta colorful-tile-meta">
								<span class="tile-date colorful-tile-date">
									<?php echo esc_html( get_the_date() ); ?>
								</span>
							</div>
							
							<div class="tile-footer colorful-tile-footer">
								<a href="<?php the_permalink(); ?>" class="tile-read-more colorful-tile-read-more">
									Read More →
								</a>
							</div>
						</div>
					</article>
					<?php
				endwhile;
				?>
				</div>
			</div>

			<?php
			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();
