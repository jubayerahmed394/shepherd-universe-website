<?php
/**
 * Comments.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php echo esc_html( sprintf( /* translators: %d: comments */ _n( '%d comment', '%d comments', get_comments_number(), 'shepherd-editorial' ), get_comments_number() ) ); ?></h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'avatar_size' => 44,
					'short_ping'  => true,
				)
			);
			?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php
	comment_form(
		array(
			'title_reply'  => __( 'Join the conversation', 'shepherd-editorial' ),
			'class_submit' => 'btn btn--forest',
		)
	);
	?>
</section>
