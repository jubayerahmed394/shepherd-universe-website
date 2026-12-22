<?php
/**
 * Community stories: Dog of the Week and owner stories. Never invented testimonials.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_dotw    = get_posts( array( 'posts_per_page' => 1, 'tag' => 'dog-of-the-week', 'no_found_rows' => true ) );
$sue_stories = sue_posts( array( 'posts_per_page' => 3, 'category_name' => 'stories' ) );
?>
<section class="section community" aria-labelledby="community-title">
	<div class="container">
		<?php sue_section_head( 'community-title', __( 'From the community', 'shepherd-editorial' ), __( 'Stories from the <em>Shepherd Club</em>', 'shepherd-editorial' ), sue_url( 'community' ), __( 'Join the Club', 'shepherd-editorial' ) ); ?>
		<div class="community__grid">
			<div class="dotw">
				<?php if ( $sue_dotw ) : ?>
					<?php sue_card( $sue_dotw[0], 'overlay', array( 'size' => 'sue-portrait' ) ); ?>
				<?php else : ?>
					<div class="dotw__invite">
						<img src="<?php echo esc_url( SUE_URI . '/assets/img/dotw.jpg' ); ?>" alt="<?php esc_attr_e( 'A German Shepherd puppy lying on grass', 'shepherd-editorial' ); ?>" loading="lazy" width="640" height="820">
						<div class="dotw__copy">
							<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Dog of the Week', 'shepherd-editorial' ); ?></p>
							<h3><?php esc_html_e( 'Your dog could be next.', 'shepherd-editorial' ); ?></h3>
							<p><?php esc_html_e( 'Send a photo and a short story. Every week we feature one dog from the community.', 'shepherd-editorial' ); ?></p>
							<a class="btn btn--light btn--sm" href="<?php echo esc_url( sue_url( 'dog-of-the-week' ) ); ?>"><?php esc_html_e( 'Nominate your dog', 'shepherd-editorial' ); ?></a>
						</div>
					</div>
				<?php endif; ?>
			</div>
			<div class="community__stories">
				<?php foreach ( $sue_stories as $sue_p ) : ?>
					<?php sue_card( $sue_p, 'horizontal', array( 'size' => 'sue-card' ) ); ?>
				<?php endforeach; ?>
				<?php if ( count( $sue_stories ) < 2 ) : ?>
					<div class="club-links">
						<a class="club-link club-link--slate" href="<?php echo esc_url( sue_url( 'quiz' ) ); ?>">
							<span class="eyebrow eyebrow--light"><?php esc_html_e( '60-second quiz', 'shepherd-editorial' ); ?></span>
							<span class="club-link__title"><?php esc_html_e( 'Guardian, Velcro Dog, Athlete or Clown?', 'shepherd-editorial' ); ?></span>
							<span class="link-arrow"><?php esc_html_e( 'Take the quiz', 'shepherd-editorial' ); ?><span aria-hidden="true">→</span></span>
						</a>
						<a class="club-link club-link--moss" href="<?php echo esc_url( sue_url( 'reset' ) ); ?>">
							<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Starts 11 January', 'shepherd-editorial' ); ?></span>
							<span class="club-link__title"><?php esc_html_e( 'Do the 30-Day Reset with other owners', 'shepherd-editorial' ); ?></span>
							<span class="link-arrow"><?php esc_html_e( 'Join free', 'shepherd-editorial' ); ?><span aria-hidden="true">→</span></span>
						</a>
					</div>
				<?php endif; ?>
				<div class="share-box">
					<?php echo sue_icon( 'paw' ); // phpcs:ignore ?>
					<div>
						<h3><?php esc_html_e( 'Have a story worth telling?', 'shepherd-editorial' ); ?></h3>
						<p><?php esc_html_e( 'Rescues, rescues-in-reverse, senior years, first walks. We read every one.', 'shepherd-editorial' ); ?></p>
					</div>
					<a class="btn btn--forest btn--sm" href="<?php echo esc_url( sue_url( 'dog-of-the-week' ) ); ?>"><?php esc_html_e( 'Share your story', 'shepherd-editorial' ); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>
