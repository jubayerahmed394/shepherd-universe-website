<?php
/**
 * Story card. Variants: card, lead, horizontal, overlay, mini, text.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_post    = $args['post'];
$sue_variant = $args['variant'];
$sue_opts    = $args['opts'];
$sue_link    = get_permalink( $sue_post );
$sue_title   = get_the_title( $sue_post );
$sue_tag     = tag_escape( $sue_opts['tag'] );
?>
<article class="card card--<?php echo esc_attr( $sue_variant ); ?>">
	<?php if ( 'text' !== $sue_variant ) : ?>
		<a class="card__media" href="<?php echo esc_url( $sue_link ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo sue_image( $sue_post, $sue_opts['size'], array( 'loading' => $sue_opts['loading'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
	<?php endif; ?>
	<div class="card__body">
		<?php sue_kicker( $sue_post, 'overlay' !== $sue_variant ); ?>
		<<?php echo $sue_tag; // phpcs:ignore ?> class="card__title"><a href="<?php echo esc_url( $sue_link ); ?>"><?php echo esc_html( $sue_title ); ?></a></<?php echo $sue_tag; // phpcs:ignore ?>>
		<?php if ( $sue_opts['dek'] ) : ?>
			<p class="card__dek"><?php echo esc_html( sue_dek( $sue_post, 'lead' === $sue_variant ? 34 : 22 ) ); ?></p>
		<?php endif; ?>
		<?php if ( 'mini' !== $sue_variant ) : ?>
			<?php sue_byline( $sue_post, in_array( $sue_variant, array( 'lead', 'overlay' ), true ) ); ?>
		<?php endif; ?>
	</div>
</article>
