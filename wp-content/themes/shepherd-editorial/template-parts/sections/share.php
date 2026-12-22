<?php
/**
 * Share links (no third-party scripts).
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_u = rawurlencode( get_permalink() );
$sue_t = rawurlencode( get_the_title() );
?>
<div class="share" aria-label="<?php esc_attr_e( 'Share', 'shepherd-editorial' ); ?>">
	<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $sue_u; // phpcs:ignore ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on Facebook', 'shepherd-editorial' ); ?>"><?php echo sue_icon( 'facebook' ); // phpcs:ignore ?></a>
	<a href="https://pinterest.com/pin/create/button/?url=<?php echo $sue_u; // phpcs:ignore ?>&amp;description=<?php echo $sue_t; // phpcs:ignore ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Save to Pinterest', 'shepherd-editorial' ); ?>"><?php echo sue_icon( 'pinterest' ); // phpcs:ignore ?></a>
	<a href="mailto:?subject=<?php echo $sue_t; // phpcs:ignore ?>&amp;body=<?php echo $sue_u; // phpcs:ignore ?>" aria-label="<?php esc_attr_e( 'Share by email', 'shepherd-editorial' ); ?>"><?php echo sue_icon( 'mail' ); // phpcs:ignore ?></a>
	<button type="button" class="share__copy" data-copy="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Copy link', 'shepherd-editorial' ); ?></button>
</div>
