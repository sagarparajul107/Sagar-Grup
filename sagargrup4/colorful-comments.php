<?php
/**
 * Custom comment template with colorful and mobile-friendly design
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area colorful-comments">

	<?php
	if ( have_comments() ) :
		?>
		<h2 class="comments-title colorful-comments-title">
			<?php
			$comment_count = get_comments_number();
			if ( '1' === $comment_count ) {
				printf(
					esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'sagargrup' ),
					'<span>' . get_the_title() . '</span>'
				);
			} else {
				printf( 
					esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $comment_count, 'comments title', 'sagargrup' ) ),
					number_format_i18n( $comment_count ),
					'<span>' . get_the_title() . '</span>'
				);
			}
			?>
		</h2>

		<ol class="comment-list colorful-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'callback'   => 'sagargrup_colorful_comment_callback',
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation();

		if ( ! comments_open() ) :
			?>
			<p class="no-comments colorful-no-comments"><?php esc_html_e( 'Comments are closed.', 'sagargrup' ); ?></p>
			<?php
		endif;

	endif;

	comment_form(
		array(
			'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title colorful-reply-title">',
			'title_reply_after'    => '</h3>',
			'class_form'           => 'comment-form colorful-comment-form',
			'class_submit'         => 'submit colorful-submit-btn',
			'comment_field'        => '<div class="comment-form-comment colorful-comment-field"><label for="comment" class="colorful-label">' . _x( 'Comment', 'noun', 'sagargrup' ) . '</label><textarea id="comment" name="comment" class="colorful-textarea" rows="6" required></textarea></div>',
			'fields'               => array(
				'author' => '<div class="comment-form-author colorful-comment-field"><label for="author" class="colorful-label">' . __( 'Name', 'sagargrup' ) . ' <span class="required">*</span></label><input id="author" name="author" type="text" class="colorful-input" required></div>',
				'email'  => '<div class="comment-form-email colorful-comment-field"><label for="email" class="colorful-label">' . __( 'Email', 'sagargrup' ) . ' <span class="required">*</span></label><input id="email" name="email" type="email" class="colorful-input" required></div>',
				'url'    => '<div class="comment-form-url colorful-comment-field"><label for="url" class="colorful-label">' . __( 'Website', 'sagargrup' ) . '</label><input id="url" name="url" type="url" class="colorful-input"></div>',
			),
		)
	);
	?>
</div>

<?php
/**
 * Custom callback for displaying individual comments
 */
function sagargrup_colorful_comment_callback( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	$add_below = 'div' === $args['style'] ? 'comment' : 'div-comment';
	?>
	<<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'colorful-comment-item' ); ?>>
		<article class="comment-body colorful-comment-body">
			<footer class="comment-meta colorful-comment-meta">
				<div class="comment-author vcard colorful-comment-author">
					<?php
					if ( 0 != $args['avatar_size'] ) {
						echo get_avatar( $comment, $args['avatar_size'], '', '', array( 'class' => 'colorful-avatar' ) );
					}
					?>
					<?php
					printf(
						'<b class="fn colorful-author-name">%s</b> <span class="says colorful-says">%s</span>',
						get_comment_author_link(),
						esc_html__( 'says:', 'sagargrup' )
					);
					?>
				</div>

				<div class="comment-metadata colorful-comment-metadata">
					<a href="<?php echo htmlspecialchars( get_comment_link( $comment->comment_ID ) ); ?>">
						<time datetime="<?php comment_time( 'c' ); ?>" class="colorful-comment-time">
							<?php
							printf(
								'%1$s at %2$s',
								get_comment_date(),
								get_comment_time()
							);
							?>
						</time>
					</a>
					<?php edit_comment_link( __( 'Edit', 'sagargrup' ), '<span class="edit-link colorful-edit-link">', '</span>' ); ?>
				</div>

				<?php if ( '0' == $comment->comment_approved ) : ?>
				<p class="comment-awaiting-moderation colorful-awaiting"><?php esc_html_e( 'Your comment is awaiting moderation.', 'sagargrup' ); ?></p>
				<?php endif; ?>
			</footer>

			<div class="comment-content colorful-comment-content">
				<?php comment_text(); ?>
			</div>

			<div class="reply colorful-reply">
				<?php
				comment_reply_link(
					array_merge(
						$args,
						array(
							'add_below' => $add_below,
							'depth'     => $depth,
							'max_depth' => $args['max_depth'],
							'before'    => '<div class="reply-button-wrapper">',
							'after'     => '</div>',
							'class'     => 'colorful-reply-button'
						)
					)
				);
				?>
			</div>
		</article>
	<?php
}
?>
