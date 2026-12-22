<?php
/**
 * Academy & guides: the paid guide, free resources and upcoming courses.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_items = array(
	array(
		'tag'   => __( 'Digital guide', 'shepherd-editorial' ),
		'title' => __( 'The German Shepherd Owner’s Guide', 'shepherd-editorial' ),
		'text'  => __( 'Puppy to senior in one practical PDF: routines, training plans, coat care, health checklists.', 'shepherd-editorial' ),
		'cta'   => __( 'See what’s inside', 'shepherd-editorial' ),
		'url'   => sue_url( 'owners-guide' ),
		'img'   => 'academy-guide.jpg',
		'tone'  => 'feature',
	),
	array(
		'tag'   => __( 'Free PDF', 'shepherd-editorial' ),
		'title' => __( '10 Mistakes New Shepherd Owners Make', 'shepherd-editorial' ),
		'text'  => __( 'The short guide we wish every new owner had on day one.', 'shepherd-editorial' ),
		'cta'   => __( 'Get it free', 'shepherd-editorial' ),
		'url'   => sue_url( 'free-guide' ),
		'img'   => 'academy-free.jpg',
	),
	array(
		'tag'   => __( 'Free challenge', 'shepherd-editorial' ),
		'title' => __( 'The 30-Day Shepherd Reset', 'shepherd-editorial' ),
		'text'  => __( 'Ten minutes a day for a calmer, more focused dog.', 'shepherd-editorial' ),
		'cta'   => __( 'Start the Reset', 'shepherd-editorial' ),
		'url'   => sue_url( 'reset' ),
		'img'   => 'academy-reset.jpg',
	),
	array(
		'tag'   => __( 'Academy · coming soon', 'shepherd-editorial' ),
		'title' => __( 'Video courses for real-life dogs', 'shepherd-editorial' ),
		'text'  => __( 'Puppy foundations, calm walks and reliable recall. Join the waitlist for early access.', 'shepherd-editorial' ),
		'cta'   => __( 'Join the waitlist', 'shepherd-editorial' ),
		'url'   => sue_url( 'academy' ),
		'img'   => 'academy-course.jpg',
	),
);
?>
<section class="section section--parchment" aria-labelledby="academy-title">
	<div class="container">
		<?php sue_section_head( 'academy-title', __( 'Academy & guides', 'shepherd-editorial' ), __( 'Learn it once, <em>live it daily</em>', 'shepherd-editorial' ), sue_url( 'academy' ), __( 'Visit the Academy', 'shepherd-editorial' ) ); ?>
		<div class="academy-grid">
			<?php foreach ( $sue_items as $sue_i ) : ?>
				<a class="academy-card<?php echo isset( $sue_i['tone'] ) ? ' academy-card--feature' : ''; ?>" href="<?php echo esc_url( $sue_i['url'] ); ?>">
					<span class="academy-card__media"><img src="<?php echo esc_url( SUE_URI . '/assets/img/' . $sue_i['img'] ); ?>" alt="" loading="lazy" width="800" height="560"></span>
					<span class="academy-card__body">
						<span class="academy-card__tag"><?php echo esc_html( $sue_i['tag'] ); ?></span>
						<span class="academy-card__title"><?php echo esc_html( $sue_i['title'] ); ?></span>
						<span class="academy-card__text"><?php echo esc_html( $sue_i['text'] ); ?></span>
						<span class="link-arrow"><?php echo esc_html( $sue_i['cta'] ); ?><span aria-hidden="true">→</span></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
