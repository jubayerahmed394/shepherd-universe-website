<?php
/**
 * Academy: a course (overview and lesson list) or one of its lessons.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();
$sue_id      = get_the_ID();
$sue_course  = sup_course_of( $sue_id );
$sue_lessons = sup_lessons( $sue_course );
$sue_lesson  = $sue_id !== $sue_course;
$sue_ids     = wp_list_pluck( $sue_lessons, 'ID' );
$sue_pos     = (int) array_search( $sue_id, $sue_ids, true );
$sue_labels  = array( 'free' => __( 'Free course', 'shepherd-editorial' ), 'members' => __( 'For Club members', 'shepherd-editorial' ), 'product' => __( 'Course', 'shepherd-editorial' ) );
/** The lesson list, with a tick once a lesson is done. */
$sue_list = static function ( $current ) use ( $sue_lessons ) {
	echo '<ol class="lessons" data-lessons>';
	foreach ( $sue_lessons as $i => $l ) {
		printf(
			'<li data-lesson="%1$d"><a href="%2$s"%3$s><span class="lessons__no" aria-hidden="true">%4$d</span><span class="lessons__text"><strong>%5$s</strong>%6$s<span class="lessons__done" hidden>%7$s</span></span></a></li>',
			(int) $l->ID,
			esc_url( get_permalink( $l ) ),
			$current === $l->ID ? ' aria-current="page"' : '',
			(int) $i + 1,
			esc_html( get_the_title( $l ) ),
			$current ? '' : '<span>' . esc_html( get_post_field( 'post_excerpt', $l ) ) . '</span>',
			esc_html__( 'Done', 'shepherd-editorial' )
		);
	}
	echo '</ol>';
};
?>
<article <?php post_class( 'course' ); ?> data-course="<?php echo (int) $sue_course; ?>">
	<header class="hub-hero hub-hero--olive">
		<div class="container hub-hero__grid">
			<div class="hub-hero__copy">
				<?php sue_breadcrumbs(); ?>
				<p class="eyebrow eyebrow--light"><?php echo esc_html( $sue_lesson ? sprintf( /* translators: 1: lesson number, 2: number of lessons */ __( 'Lesson %1$d of %2$d', 'shepherd-editorial' ), $sue_pos + 1, count( $sue_ids ) ) : $sue_labels[ sup_course_access( $sue_course ) ] ); ?></p>
				<h1 class="hub-hero__title"><?php the_title(); ?></h1>
				<p class="hub-hero__dek"><?php echo esc_html( get_post_field( 'post_excerpt', $sue_id ) ); ?></p>
				<?php if ( ! $sue_lesson && $sue_lessons ) : ?>
					<a class="btn btn--olive" href="<?php echo esc_url( get_permalink( $sue_lessons[0] ) ); ?>" data-course-start data-continue="<?php esc_attr_e( 'Continue the course', 'shepherd-editorial' ); ?>"><?php esc_html_e( 'Start lesson 1', 'shepherd-editorial' ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( ! $sue_lesson && has_post_thumbnail() ) : ?>
				<div class="hub-hero__media"><?php the_post_thumbnail( 'sue-card', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></div>
			<?php endif; ?>
		</div>
	</header>
	<?php if ( $sue_lesson ) : ?>
		<div class="container breed__layout course__layout">
			<nav class="breed__facts" aria-label="<?php esc_attr_e( 'Lessons in this course', 'shepherd-editorial' ); ?>">
				<h2><a href="<?php echo esc_url( get_permalink( $sue_course ) ); ?>"><?php echo esc_html( get_the_title( $sue_course ) ); ?></a></h2>
				<?php $sue_list( $sue_id ); ?>
			</nav>
			<div>
				<div class="prose"><?php the_content(); ?></div>
				<?php if ( sup_can_read( $sue_id ) ) : ?>
					<div class="course__next">
						<button class="btn btn--line" type="button" data-done="<?php echo (int) $sue_id; ?>" aria-pressed="false" hidden data-off="<?php esc_attr_e( 'Mark as done', 'shepherd-editorial' ); ?>" data-on="<?php esc_attr_e( 'Done', 'shepherd-editorial' ); ?>"><?php esc_html_e( 'Mark as done', 'shepherd-editorial' ); ?></button>
						<?php if ( isset( $sue_lessons[ $sue_pos + 1 ] ) ) : ?>
							<a class="btn" data-next href="<?php echo esc_url( get_permalink( $sue_lessons[ $sue_pos + 1 ] ) ); ?>"><?php esc_html_e( 'Next:', 'shepherd-editorial' ); ?> <?php echo esc_html( get_the_title( $sue_lessons[ $sue_pos + 1 ] ) ); ?></a>
						<?php else : ?>
							<a class="btn" data-next href="<?php echo esc_url( sue_url( 'academy' ) ); ?>"><?php esc_html_e( 'Back to the Academy', 'shepherd-editorial' ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	<?php else : ?>
		<div class="container course__layout course__layout--home">
			<div class="prose"><?php the_content(); ?></div>
			<section aria-labelledby="lessons-title">
				<h2 class="section-head__title" id="lessons-title"><?php esc_html_e( 'The lessons', 'shepherd-editorial' ); ?></h2>
				<p class="course__progress" data-progress data-text="<?php /* translators: 1: lessons done, 2: all lessons */ esc_attr_e( '%1 of %2 lessons done', 'shepherd-editorial' ); ?>" hidden></p>
				<?php $sue_list( 0 ); ?>
			</section>
		</div>
	<?php endif; ?>
</article>
<?php
get_footer();
