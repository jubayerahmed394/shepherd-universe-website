<?php
/**
 * Article template.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$sue_reviewer = get_post_meta( get_the_ID(), 'su_reviewed_by', true );
	$sue_caption  = get_post_meta( get_the_ID(), '_su_hero_caption', true ) ?: ( has_post_thumbnail() ? wp_get_attachment_caption( get_post_thumbnail_id() ) : '' );
	$sue_content  = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	$sue_toc      = sue_toc( $sue_content );
	$sue_content  = function_exists( 'su_mid_article' ) ? su_mid_article( $sue_content ) : $sue_content;
	$sue_side     = function_exists( 'su_spot' ) ? su_spot( 'sidebar' ) : '';
	$sue_sourced  = (bool) preg_match( '/<h2[^>]*>Sources<\/h2>/', $sue_content );
	$sue_medical  = $sue_sourced || has_category( array( 'wellness', 'nutrition', 'puppies' ) );
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="article__header container container--narrow">
			<?php sue_breadcrumbs(); ?>
			<?php sue_kicker(); ?>
			<h1 class="article__title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="article__dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<div class="article__meta">
				<?php echo '<span class="article__avatar" aria-hidden="true">' . sue_icon( 'paw' ) . '</span>'; ?>
				<div>
					<p class="article__author"><?php esc_html_e( 'By', 'shepherd-editorial' ); ?> <?php the_author(); ?></p>
					<?php sue_byline( null, false ); ?>
				</div>
				<?php get_template_part( 'template-parts/sections/share' ); ?>
			</div>
			<?php if ( $sue_medical ) : ?>
				<p class="review-note">
					<?php if ( ! $sue_reviewer ) : ?><span class="pill-tag"><?php esc_html_e( 'Owner Care Guide', 'shepherd-editorial' ); ?></span><?php endif; ?>
					<?php
					if ( $sue_reviewer ) {
						/* translators: %s: reviewer name and credentials */
						printf( esc_html__( 'Medically reviewed by %s.', 'shepherd-editorial' ), esc_html( $sue_reviewer ) );
					} else {
						echo esc_html( $sue_sourced ? __( 'A research-backed care guide for owners, not a substitute for veterinary advice.', 'shepherd-editorial' ) : __( 'A care guide for owners, not a substitute for veterinary advice.', 'shepherd-editorial' ) );
						// Sports guides aren't health advice, so they get the short note.
						if ( ! has_category( 'sports' ) ) {
							echo ' ' . esc_html__( 'No vet has reviewed this article. If you’re worried about your dog, call your vet.', 'shepherd-editorial' );
						}
					}
					?>
				</p>
			<?php endif; ?>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="article__hero container container--wide">
				<?php the_post_thumbnail( 'sue-wide', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 1000px) 100vw, 928px' ) ); ?>
				<?php $sue_credit = function_exists( 'su_photo_credit' ) ? su_photo_credit( get_post_thumbnail_id() ) : ''; ?>
				<?php if ( $sue_caption || $sue_credit ) : ?><figcaption><?php echo esc_html( $sue_caption ) . ' ' . wp_kses_post( $sue_credit ); ?></figcaption><?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="article__layout container">
			<aside class="article__aside" aria-label="<?php esc_attr_e( 'In this article', 'shepherd-editorial' ); ?>">
				<?php if ( $sue_toc ) : ?>
					<nav class="toc">
						<p class="toc__title"><?php esc_html_e( 'In this article', 'shepherd-editorial' ); ?></p>
						<?php echo $sue_toc; // phpcs:ignore ?>
					</nav>
				<?php endif; ?>
				<div class="aside-cta">
					<p class="aside-cta__title"><?php esc_html_e( 'Free: 10 Mistakes New Shepherd Owners Make', 'shepherd-editorial' ); ?></p>
					<a class="btn btn--sm" href="<?php echo esc_url( sue_url( 'free-guide' ) ); ?>"><?php esc_html_e( 'Get the PDF', 'shepherd-editorial' ); ?></a>
				</div>
			</aside>
			<div class="article__body prose">
				<?php echo $sue_content; // phpcs:ignore ?>
				<?php
				wp_link_pages( array( 'before' => '<nav class="page-links">', 'after' => '</nav>' ) );
				$sue_tags = get_the_tag_list( '<ul class="tag-list"><li>', '</li><li>', '</li></ul>' );
				if ( $sue_tags && ! is_wp_error( $sue_tags ) ) {
					echo wp_kses_post( $sue_tags );
				}
				?>
			</div>
			<?php if ( $sue_side ) : ?><div class="article__rail"><?php echo $sue_side; // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
		</div>

		<div class="container container--narrow">
			<?php echo function_exists( 'su_spot' ) ? su_spot( 'article' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php get_template_part( 'template-parts/sections/inline-signup' ); ?>
			<div class="author-box">
				<?php echo '<span class="author-box__mark" aria-hidden="true">' . sue_icon( 'paw' ) . '</span>'; ?>
				<div>
					<p class="eyebrow"><?php esc_html_e( 'Written by', 'shepherd-editorial' ); ?></p>
					<p class="author-box__name"><?php the_author(); ?></p>
					<p><?php echo esc_html( get_the_author_meta( 'description' ) ?: __( 'The Shepherd Universe editorial team writes practical guides for dog owners. Read our editorial policy to see how we research and review.', 'shepherd-editorial' ) ); ?></p>
					<a class="link-arrow" href="<?php echo esc_url( sue_url( 'editorial-policy' ) ); ?>"><?php esc_html_e( 'Editorial policy', 'shepherd-editorial' ); ?><span aria-hidden="true">→</span></a>
				</div>
			</div>
		</div>
	</article>

	<?php get_template_part( 'template-parts/sections/related' ); ?>

	<?php if ( get_comments_number() || ( comments_open() && ( is_user_logged_in() || ! get_option( 'comment_registration' ) || get_option( 'users_can_register' ) ) ) ) : ?>
		<div class="container container--narrow comments-wrap"><?php comments_template(); ?></div>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
