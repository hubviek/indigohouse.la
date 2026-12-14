<?php
/**
 * Comments template
 *
 * @package indigohouse-blog
 */

if ( post_password_required() ) {
	return;
}
?>

<section class="comments-area" id="comments">

	<?php if ( have_comments() ) : ?>

	<h2 class="comments-title">
		<?php
		$comments_count = get_comments_number();
		if ( '1' === $comments_count ) {
			printf(
				/* translators: %1$s: post title */
				esc_html__( 'One Comment on &#8220;%1$s&#8221;', 'indigohouse-blog' ),
				'<span>' . esc_html( get_the_title() ) . '</span>'
			);
		} else {
			printf(
				/* translators: %1$s: number of comments, %2$s: post title */
				esc_html( _nx( '%1$s Comment on &#8220;%2$s&#8221;', '%1$s Comments on &#8220;%2$s&#8221;', $comments_count, 'comments title', 'indigohouse-blog' ) ),
				esc_html( number_format_i18n( $comments_count ) ),
				'<span>' . esc_html( get_the_title() ) . '</span>'
			);
		}
		?>
	</h2>

	<ol class="comment-list">
		<?php
		wp_list_comments( array(
			'style'      => 'ol',
			'short_ping' => true,
			'callback'   => 'indigo_blog_comment_callback',
		) );
		?>
	</ol>

	<?php
	/* Comments pagination */
	if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
	?>
	<nav class="indigo-pagination comments-pagination" aria-label="<?php esc_attr_e( 'Comments navigation', 'indigohouse-blog' ); ?>">
		<?php
		the_comments_pagination( array(
			'prev_text'  => '&larr; ' . esc_html__( 'Older comments', 'indigohouse-blog' ),
			'next_text'  => esc_html__( 'Newer comments', 'indigohouse-blog' ) . ' &rarr;',
			'class'      => 'indigo-pagination comments-pagination',
		) );
		?>
	</nav>
	<?php endif; ?>

	<?php endif; /* have_comments() */ ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
	<p class="no-comments" style="color:var(--smoke);font-size:.875rem;margin-top:1.5rem;">
		<?php esc_html_e( 'Comments are closed.', 'indigohouse-blog' ); ?>
	</p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'          => esc_html__( 'Leave a comment or ask a question', 'indigohouse-blog' ),
		'title_reply_before'   => '<h2 id="reply-title" class="comment-reply-title">',
		'title_reply_after'    => '</h2>',
		'title_reply_to'       => esc_html__( 'Reply to %s', 'indigohouse-blog' ),
		'cancel_reply_link'    => esc_html__( 'Cancel reply', 'indigohouse-blog' ),
		'label_submit'         => esc_html__( 'Post Comment', 'indigohouse-blog' ),
		'class_submit'         => 'submit',
		'comment_notes_before' => '',
		'comment_notes_after'  => '',
	) );
	?>

</section><!-- .comments-area -->

<?php
/**
 * Custom comment callback
 */
function indigo_blog_comment_callback( WP_Comment $comment, array $args, int $depth ): void {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment', $comment ); ?>>

		<div class="comment-meta">
			<?php echo get_avatar( $comment, 36, '', '', array( 'class' => 'avatar' ) ); ?>
			<div>
				<span class="comment-author-name"><?php echo esc_html( get_comment_author( $comment ) ); ?></span>
				<div class="comment-date">
					<a href="<?php echo esc_url( get_comment_link( $comment ) ); ?>">
						<time datetime="<?php echo esc_attr( get_comment_date( DATE_W3C, $comment ) ); ?>">
							<?php echo esc_html( get_comment_date( '', $comment ) ); ?>
						</time>
					</a>
				</div>
			</div>
		</div>

		<div class="comment-body">
			<?php comment_text(); ?>
			<?php if ( '0' === $comment->comment_approved ) : ?>
			<p class="comment-awaiting" style="font-size:.78rem;color:var(--smoke);">
				<?php esc_html_e( 'Your comment is awaiting moderation.', 'indigohouse-blog' ); ?>
			</p>
			<?php endif; ?>
			<?php
			comment_reply_link( array_merge( $args, array(
				'depth'     => $depth,
				'max_depth' => $args['max_depth'],
				'before'    => '<div class="reply" style="margin-top:.5rem;">',
				'after'     => '</div>',
			) ) );
			?>
		</div>

	</<?php echo esc_attr( $tag ); ?>>
	<?php
}
