<?php
/**
 * Magazine URL structure.
 *
 * Spec: categories at /magazine/{category}/ and articles at
 * /magazine/{category}/{article}/. WordPress's category rule
 * (magazine/(.+?)/?$) would otherwise swallow article URLs, because the
 * category base and the permalink prefix are the same. Magazine categories
 * are flat, so a two-segment URL under /magazine/ is always an article,
 * except for WordPress's own feed/page/embed endpoints.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class MagazineRoutes {

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'add_rules' ) );
	}

	/** WordPress endpoints that must keep their normal meaning (matched without trailing slash). */
	private const RESERVED = '(?!(?:feed|rdf|rss|rss2|atom|page|embed|trackback)(?:/|$)|comment-page-)';

	public static function add_rules(): void {
		add_rewrite_rule(
			'^magazine/([^/]+)/' . self::RESERVED . '([^/]+)/?$',
			'index.php?category_name=$matches[1]&name=$matches[2]',
			'top'
		);
		add_rewrite_rule(
			'^magazine/([^/]+)/' . self::RESERVED . '([^/]+)/comment-page-([0-9]{1,})/?$',
			'index.php?category_name=$matches[1]&name=$matches[2]&cpage=$matches[3]',
			'top'
		);
	}
}
