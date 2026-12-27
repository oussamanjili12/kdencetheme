<?php
/**
 * Single post comments template.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}

$comment_count = get_comments_number();
$in_panel      = ! empty( $GLOBALS['fgg_comments_in_panel'] );
?>
<?php
/*
 * When Disqus is active it renders in an iframe: set Roboto, #333333 text,
 * #075A98 links and #F2A000 accent in Disqus Admin → Appearance. Theme CSS
 * here only controls the container, header row toggle and spacing.
 */
?>
<section class="wr-comments" id="comments" aria-labelledby="wr-comments-title">
	<?php if ( $in_panel ) : ?>
		<h2 class="section-title" id="wr-comments-title"><?php esc_html_e( 'Comments', 'kdencetheme' ); ?></h2>
	<?php else : ?>
		<div class="wr-comments__header">
			<button type="button" class="wr-comments__toggle comments__toggle" aria-expanded="true" aria-controls="wr-comments-body">
				<span class="wr-comments__label" id="wr-comments-title"><?php esc_html_e( 'Comments', 'kdencetheme' ); ?></span>
				<span class="wr-comments__count comments__badge"><?php echo esc_html( number_format_i18n( $comment_count ) ); ?></span>
				<i class="bi bi-chevron-up wr-comments__chevron comments__chev" aria-hidden="true"></i>
			</button>
		</div>
	<?php endif; ?>

	<div class="wr-comments__body" id="wr-comments-body">
		<div class="wr-comments__form-card">
			<?php
			$commenter = wp_get_current_commenter();

			comment_form( array(
				'title_reply'          => esc_html__( 'Add new comment', 'kdencetheme' ),
				'title_reply_before'   => '<h3 class="wr-comments__form-title" id="reply-title">',
				'title_reply_after'    => '</h3>',
				'title_reply_to'       => esc_html__( 'Leave a Reply to %s', 'kdencetheme' ),
				'cancel_reply_link'    => esc_html__( 'Cancel reply', 'kdencetheme' ),
				'comment_notes_before' => '',
				'comment_notes_after'  => '',
				'logged_in_as'         => '',
				'label_submit'         => esc_html__( 'Post', 'kdencetheme' ),
				'class_submit'         => 'btn wr-comments__submit',
				'class_form'           => 'wr-comments__form',
				'id_form'              => 'commentform',
				'fields'               => array(
					'author' => '<div class="wr-comments__field-wrap"><label for="author" class="wr-comments__label">' . esc_html__( 'Name', 'kdencetheme' ) . '</label>'
						. '<input id="author" name="author" type="text" class="wr-comments__input" value="' . esc_attr( $commenter['comment_author'] ) . '" placeholder="' . esc_attr__( 'Type your name', 'kdencetheme' ) . '" size="30" maxlength="245" autocomplete="name" required="required"></div>',
					'email'  => '<div class="wr-comments__field-wrap"><label for="email" class="wr-comments__label">' . esc_html__( 'Email ID', 'kdencetheme' ) . '</label>'
						. '<input id="email" name="email" type="email" class="wr-comments__input" value="' . esc_attr( $commenter['comment_author_email'] ) . '" placeholder="' . esc_attr__( 'Type your email', 'kdencetheme' ) . '" size="30" maxlength="100" autocomplete="email" required="required"></div>',
				),
				'comment_field'        => '<div class="wr-comments__field-wrap wr-comments__field-wrap--full"><textarea id="comment" name="comment" class="wr-comments__textarea" placeholder="' . esc_attr__( 'Share your thoughts', 'kdencetheme' ) . '" rows="3" maxlength="65525" required="required"></textarea></div>',
				'format'               => 'html5',
			) );
			?>
		</div>

		<?php if ( have_comments() ) : ?>
			<ol class="wr-comments__list">
				<?php
				wp_list_comments( array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
					'reply_text'  => '<i class="bi bi-reply" aria-hidden="true"></i> ' . esc_html__( 'Reply', 'kdencetheme' ),
				) );
				?>
			</ol>

			<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
				<nav class="wr-comments__nav" aria-label="<?php esc_attr_e( 'Comment navigation', 'kdencetheme' ); ?>">
					<div class="wr-comments__nav-prev"><?php previous_comments_link( '&larr; ' . esc_html__( 'Older Comments', 'kdencetheme' ) ); ?></div>
					<div class="wr-comments__nav-next"><?php next_comments_link( esc_html__( 'Newer Comments', 'kdencetheme' ) . ' &rarr;' ); ?></div>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<p class="wr-comments__empty"><?php esc_html_e( 'No comments yet.', 'kdencetheme' ); ?></p>
		<?php endif; ?>
	</div>
</section>
