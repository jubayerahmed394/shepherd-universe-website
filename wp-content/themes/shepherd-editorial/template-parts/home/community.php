<?php
/**
 * Submit your story, plus the quiz. Never invented testimonials.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_dotw = get_posts( array( 'posts_per_page' => 1, 'tag' => 'dog-of-the-week', 'no_found_rows' => true ) );
?>
<section class="section section--tight" aria-labelledby="story-title">
	<div class="container">
		<div class="story-grid">
			<div class="story-grid__main">
				<p class="eyebrow"><?php esc_html_e( 'From the community', 'shepherd-editorial' ); ?></p>
				<h2 class="section-head__title" id="story-title"><?php esc_html_e( 'Submit your story', 'shepherd-editorial' ); ?></h2>
				<p><?php esc_html_e( 'A rescue, a senior, a first walk, one very strange habit. Send a photo or video and a few lines in your own words. We plan to feature one dog a week.', 'shepherd-editorial' ); ?></p>
				<a class="btn btn--split" href="<?php echo esc_url( sue_url( 'dog-of-the-week' ) . '#nominate' ); ?>"><span><?php esc_html_e( 'Submit your story', 'shepherd-editorial' ); ?></span><?php echo sue_icon( 'camera' ); // phpcs:ignore ?></a>
				<a class="fb-link" href="<?php echo esc_url( sue_facebook_url() ); ?>" target="_blank" rel="noopener me"><?php echo sue_icon( 'facebook' ); // phpcs:ignore ?><?php esc_html_e( 'Join the conversation on Facebook', 'shepherd-editorial' ); ?></a>
			</div>
			<ol class="story-grid__steps">
				<li><strong>01</strong><span><?php esc_html_e( 'Choose one clear photo or video', 'shepherd-editorial' ); ?></span></li>
				<li><strong>02</strong><span><?php esc_html_e( 'Tell us one real moment', 'shepherd-editorial' ); ?></span></li>
				<li><strong>03</strong><span><?php esc_html_e( 'We email you before we publish', 'shepherd-editorial' ); ?></span></li>
			</ol>
			<?php if ( $sue_dotw ) : ?>
				<div class="story-grid__media"><?php sue_card( $sue_dotw[0], 'overlay', array( 'size' => 'sue-portrait' ) ); ?></div>
			<?php else : ?>
				<a class="story-grid__media story-grid__quiz" href="<?php echo esc_url( sue_url( 'quiz' ) ); ?>">
					<img src="<?php echo esc_url( SUE_URI . '/assets/img/spotlight.jpg' ); ?>" alt="" loading="lazy" width="640" height="820">
					<span class="story-grid__quiz-text"><?php esc_html_e( '60-second quiz', 'shepherd-editorial' ); ?><strong><?php esc_html_e( 'Guardian, Velcro Dog, Athlete or Clown?', 'shepherd-editorial' ); ?></strong></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
