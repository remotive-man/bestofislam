<?php
/**
 * Best of Islam child theme bootstrap.
 *
 * @package BestOfIslam
 */

defined( 'ABSPATH' ) || exit;

define( 'BOI_VERSION', '1.225.0' );
define( 'BOI_DIR', get_stylesheet_directory() );
define( 'BOI_URI', get_stylesheet_directory_uri() );

// Every file the theme loads. An FTP upload sends them one at a time, so for
// a while some are missing; the guard then shows visitors a 503 "updating"
// page instead of a fatal error, and nothing below loads.
$boi_load = array(
	BOI_DIR . '/inc/util.php',
	BOI_DIR . '/inc/taxonomy.php',
	BOI_DIR . '/inc/blocks.php',
	BOI_DIR . '/inc/schema.php',
	BOI_DIR . '/inc/voting.php',
	BOI_DIR . '/inc/settings.php',
	BOI_DIR . '/inc/setup.php',
	BOI_DIR . '/inc/schedule.php',
	BOI_DIR . '/inc/content-sync.php',
	BOI_DIR . '/inc/appearance.php',
	BOI_DIR . '/inc/reflections.php',
	BOI_DIR . '/inc/search.php',
	BOI_DIR . '/inc/sections.php',
	BOI_DIR . '/inc/seo.php',
	BOI_DIR . '/inc/icons.php',
	BOI_DIR . '/inc/features.php',
	BOI_DIR . '/inc/lead-list.php',
	BOI_DIR . '/inc/contact.php',
	BOI_DIR . '/inc/front.php',
	BOI_DIR . '/inc/inline-images.php',
	BOI_DIR . '/inc/images.php',
	BOI_DIR . '/inc/avif-only.php',
	BOI_DIR . '/inc/questions.php',
	BOI_DIR . '/inc/reading.php',
	BOI_DIR . '/inc/anatomy.php',
	BOI_DIR . '/inc/endmark.php',
	BOI_DIR . '/inc/abstract.php',
	BOI_DIR . '/inc/basmala.php',
	BOI_DIR . '/inc/honorific-guard.php',
	BOI_DIR . '/inc/structured-data.php',
	BOI_DIR . '/inc/schema-graph.php',
	BOI_DIR . '/inc/social-meta.php',
	BOI_DIR . '/inc/rank-math.php',
	BOI_DIR . '/inc/unlist.php',
	BOI_DIR . '/inc/site-kit.php',
	BOI_DIR . '/inc/search-permalinks.php',
	BOI_DIR . '/inc/reading-progress.php',
	BOI_DIR . '/inc/login.php',
	BOI_DIR . '/inc/login-screen.php',
	BOI_DIR . '/inc/favicon.php',
	BOI_DIR . '/inc/glossary.php',
	BOI_DIR . '/inc/glossary-links.php',
	BOI_DIR . '/inc/memes.php',
	BOI_DIR . '/inc/renamed-slugs.php',
	BOI_DIR . '/inc/slugs.php',
	BOI_DIR . '/inc/rank-math-redirects.php',
	BOI_DIR . '/inc/error-pages.php',
	BOI_DIR . '/inc/error-page-static.php',
	BOI_DIR . '/inc/lock.php',
	BOI_DIR . '/inc/dev-files.php',
	BOI_DIR . '/inc/llms.php',
	BOI_DIR . '/inc/security-headers.php',
	BOI_DIR . '/inc/security.php',
);
$boi_need = array_merge(
	$boi_load,
	array(
		BOI_DIR . '/inc/glossary-data.php',
		BOI_DIR . '/assets/error-pages/page.html',
		BOI_DIR . '/assets/error-pages/page.css',
		BOI_DIR . '/inc/security-detector.php',
		BOI_DIR . '/inc/contextual-links.php',
		BOI_DIR . '/inc/data/image-credits.json',
		BOI_DIR . '/inc/data/network-links.json',
		BOI_DIR . '/inc/data/memes.json',
		BOI_DIR . '/inc/data/questions.json',
		BOI_DIR . '/inc/data/abstracts.json',
		BOI_DIR . '/inc/data/schema-entities.json',
		BOI_DIR . '/inc/data/seed.json',
		BOI_DIR . '/inc/glossary-data/a.json',
		BOI_DIR . '/inc/glossary-data/b.json',
		BOI_DIR . '/inc/glossary-data/c.json',
		BOI_DIR . '/inc/glossary-data/d.json',
		BOI_DIR . '/inc/glossary-data/e.json',
		BOI_DIR . '/inc/glossary-data/f.json',
		BOI_DIR . '/inc/glossary-data/g.json',
		BOI_DIR . '/inc/glossary-data/h.json',
		BOI_DIR . '/inc/glossary-data/i.json',
		BOI_DIR . '/inc/glossary-data/j.json',
		BOI_DIR . '/inc/glossary-data/k.json',
		BOI_DIR . '/inc/glossary-data/l.json',
		BOI_DIR . '/inc/glossary-data/m.json',
		BOI_DIR . '/inc/glossary-data/n.json',
		BOI_DIR . '/inc/glossary-data/o.json',
		BOI_DIR . '/inc/glossary-data/p.json',
		BOI_DIR . '/inc/glossary-data/q.json',
		BOI_DIR . '/inc/glossary-data/r.json',
		BOI_DIR . '/inc/glossary-data/s.json',
		BOI_DIR . '/inc/glossary-data/t.json',
		BOI_DIR . '/inc/glossary-data/u.json',
		BOI_DIR . '/inc/glossary-data/w.json',
		BOI_DIR . '/inc/glossary-data/y.json',
		BOI_DIR . '/inc/glossary-data/z.json',
	)
);

/**
 * The short 503 page for a request that finds the theme half uploaded: a
 * file there but half written (a ParseError), inc/maintenance.php itself
 * included. The log gets one line per problem and ten minutes. The login
 * screen (by its path, not a query that holds the word), AJAX, cron and
 * WP-CLI go on; the admin gets the page too, since the theme is half set up.
 *
 * @param string $what What is wrong, for the log.
 */
function boi_incomplete_theme( $what ) {
	$key = 'boi_incomplete_' . md5( $what );
	if ( ! get_transient( $key ) ) {
		set_transient( $key, 1, 10 * MINUTE_IN_SECONDS );
		error_log( 'Best of Islam: the theme is incomplete or being uploaded (' . $what . '); visitors see the maintenance notice until it is whole.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
	$path = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( wp_doing_ajax() || wp_doing_cron() || 'cli' === PHP_SAPI || 'wp-login.php' === basename( $path ) || 'wp-login.php' === ( $GLOBALS['pagenow'] ?? '' ) ) {
		return;
	}
	if ( function_exists( 'boi_maintenance_send' ) ) {
		boi_maintenance_send();
	}
	if ( ! headers_sent() ) {
		header( 'HTTP/1.1 503 Service Unavailable', true, 503 );
		header( 'Content-Type: text/html; charset=utf-8' );
		header( 'Retry-After: 120' );
		header( 'Cache-Control: no-store, max-age=0' );
		header( 'X-Robots-Tag: noindex' );
	}
	echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="robots" content="noindex"><title>Updating</title></head><body><h1>Updating, back in a minute</h1><p>Please try again shortly.</p></body></html>';
	exit;
}

try {
	$boi_guard = is_readable( BOI_DIR . '/inc/maintenance.php' );
	if ( $boi_guard ) {
		require_once BOI_DIR . '/inc/maintenance.php';
	}
} catch ( Throwable $boi_error ) {
	boi_incomplete_theme( $boi_error->getMessage() . ' in ' . basename( $boi_error->getFile() ) );
	unset( $boi_load, $boi_need, $boi_error, $boi_guard );
	return;
}

// A guard file that loaded but is cut short (empty, or "<?php" alone) defines
// nothing: the theme is half uploaded all the same.
if ( $boi_guard && ! function_exists( 'boi_maintenance_guard' ) ) {
	boi_incomplete_theme( 'inc/maintenance.php is incomplete' );
	unset( $boi_load, $boi_need, $boi_guard );
	return;
}

if ( $boi_guard ) {
	if ( ! boi_maintenance_guard( $boi_need, BOI_DIR ) ) {
		unset( $boi_load, $boi_need, $boi_guard );
		return;
	}
} else {
	// The guard itself has not arrived yet: load nothing rather than fail.
	foreach ( $boi_need as $boi_file ) {
		if ( ! is_readable( $boi_file ) ) {
			unset( $boi_load, $boi_need, $boi_file, $boi_guard );
			return;
		}
	}
}

// A file that is there but half written (an upload caught mid-file) throws a
// ParseError: the same 503 page as for a missing one.
try {
	foreach ( $boi_load as $boi_file ) {
		require_once $boi_file;
	}
} catch ( Throwable $boi_error ) {
	boi_incomplete_theme( $boi_error->getMessage() . ' in ' . basename( $boi_error->getFile() ) );
	unset( $boi_load, $boi_need, $boi_file, $boi_error, $boi_guard );
	return;
}
unset( $boi_load, $boi_need, $boi_file, $boi_guard );

/**
 * Version string for an asset: BOI_VERSION plus the file's modification
 * time, so a changed file is fetched afresh. A file that is missing (an
 * upload in progress) gives BOI_VERSION alone, with no warning.
 *
 * @param string $relative Path under the theme directory, with a leading slash.
 * @return string
 */
function boi_asset_version( $relative ) {
	$file  = BOI_DIR . $relative;
	$mtime = is_file( $file ) ? @filemtime( $file ) : false; // phpcs:ignore WordPress.PHP.NoSilencedErrors

	return false === $mtime ? BOI_VERSION : BOI_VERSION . '.' . (int) $mtime;
}

/**
 * Enqueues front-end assets, conditionally where possible.
 *
 * The parent theme stylesheet is loaded by Twenty Twenty-Five itself, so the
 * child only registers its own files.
 *
 * @return void
 */
function boi_enqueue_assets() {
	wp_enqueue_style(
		'boi-theme-toggle',
		BOI_URI . '/assets/css/theme-toggle.css',
		array(),
		BOI_VERSION
	);

	wp_enqueue_style(
		'boi-navigation',
		BOI_URI . '/assets/css/navigation.css',
		array(),
		BOI_VERSION
	);

	wp_enqueue_style(
		'boi-front',
		BOI_URI . '/assets/css/front.css',
		array( 'boi-navigation' ),
		boi_asset_version( '/assets/css/front.css' )
	);

	wp_enqueue_script(
		'boi-nav-state',
		BOI_URI . '/assets/js/nav-state.js',
		array(),
		BOI_VERSION,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'boi-questions-rotate',
			BOI_URI . '/assets/js/questions-rotate.js',
			array(),
			BOI_VERSION,
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
		wp_enqueue_script(
			'boi-hero-stack',
			BOI_URI . '/assets/js/hero-stack.js',
			array(),
			BOI_VERSION,
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
	}

	if ( is_front_page() || ( function_exists( 'boi_is_questions_page' ) && boi_is_questions_page() ) ) {
		wp_enqueue_script(
			'boi-questions',
			BOI_URI . '/assets/js/questions.js',
			array(),
			BOI_VERSION,
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
	}

	wp_enqueue_style(
		'boi-footer',
		BOI_URI . '/assets/css/footer.css',
		array(),
		BOI_VERSION
	);

	wp_enqueue_style(
		'boi-print',
		BOI_URI . '/assets/css/print.css',
		array(),
		BOI_VERSION,
		'print'
	);

	wp_enqueue_style(
		'boi-header-search',
		BOI_URI . '/assets/css/header-search.css',
		array( 'boi-scripts' ),
		boi_asset_version( '/assets/css/header-search.css' )
	);

	wp_enqueue_script(
		'boi-header-search',
		BOI_URI . '/assets/js/header-search.js',
		array(),
		boi_asset_version( '/assets/js/header-search.js' ),
		true
	);

	wp_enqueue_style(
		'boi-back-to-top',
		BOI_URI . '/assets/css/back-to-top.css',
		array( 'boi-scripts' ),
		boi_asset_version( '/assets/css/back-to-top.css' )
	);

	wp_enqueue_script(
		'boi-back-to-top',
		BOI_URI . '/assets/js/back-to-top.js',
		array(),
		boi_asset_version( '/assets/js/back-to-top.js' ),
		true
	);

	wp_enqueue_script(
		'boi-theme-toggle',
		BOI_URI . '/assets/js/theme-toggle.js',
		array(),
		BOI_VERSION,
		true
	);

	if ( is_search() ) {
		wp_enqueue_style(
			'boi-search',
			BOI_URI . '/assets/css/search.css',
			array(),
			BOI_VERSION
		);
	}

	// The header and footer parts use these classes, so the layout stylesheet
	// is needed on every view rather than only where a listicle appears.
	$has_listicle = is_singular() && has_block( 'bestofislam/listicle' );

	wp_enqueue_style(
		'boi-scripts',
		BOI_URI . '/assets/css/scripts.css',
		array(),
		boi_asset_version( '/assets/css/scripts.css' )
	);

	wp_enqueue_style(
		'boi-listicle',
		BOI_URI . '/assets/css/listicle.css',
		array( 'boi-scripts' ),
		BOI_VERSION
	);

	// The front page is a page, but none of the article rules apply to it.
	if ( is_singular() && ! is_front_page() ) {
		wp_enqueue_style(
			'boi-article',
			BOI_URI . '/assets/css/article.css',
			array( 'boi-listicle' ),
			boi_asset_version( '/assets/css/article.css' )
		);
	}

	if ( function_exists( 'boi_is_glossary_page' ) && boi_is_glossary_page() ) {
		wp_enqueue_style(
			'boi-glossary',
			BOI_URI . '/assets/css/glossary.css',
			array( 'boi-article' ),
			boi_asset_version( '/assets/css/glossary.css' )
		);

		wp_enqueue_script(
			'boi-glossary',
			BOI_URI . '/assets/js/glossary.js',
			array(),
			boi_asset_version( '/assets/js/glossary.js' ),
			true
		);
	}

	if ( ! $has_listicle ) {
		return;
	}

	if ( ! boi_voting_enabled() ) {
		return;
	}

	wp_enqueue_style(
		'boi-voting',
		BOI_URI . '/assets/css/voting.css',
		array( 'boi-listicle' ),
		BOI_VERSION
	);

	wp_enqueue_script(
		'boi-voting',
		BOI_URI . '/assets/js/voting.js',
		array(),
		BOI_VERSION,
		true
	);

	wp_localize_script(
		'boi-voting',
		'boiVoting',
		array(
			'endpoint'  => esc_url_raw( rest_url( 'bestofislam/v1/vote' ) ),
			'nonce'     => wp_create_nonce( 'wp_rest' ),
			'postId'    => get_the_ID(),
			'loginOnly' => boi_voting_requires_login(),
			'loggedIn'  => is_user_logged_in(),
			'userId'    => get_current_user_id(),
			'strings'   => array(
				'error'     => __( 'Your vote could not be recorded. Please try again.', 'bestofislam' ),
				'duplicate' => __( 'You have already voted on this entry.', 'bestofislam' ),
				'loginOnly' => __( 'Please log in to vote.', 'bestofislam' ),
				'throttled' => __( 'Too many votes in a short period. Please wait a moment.', 'bestofislam' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'boi_enqueue_assets' );

/**
 * Stylesheets for what is never on screen when a page first paints: the
 * Back to top button (hidden until the reader scrolls) and, on the long
 * views, the footer. They load without blocking the first paint and are
 * switched on by assets/js/deferred-styles.js, with a noscript fallback.
 *
 * @return string[] Style handles.
 */
function boi_deferred_style_handles() {
	// The reading progress bar starts at zero width, so its rules can wait too.
	$handles = array( 'boi-back-to-top', 'boi-reading-progress' );

	if ( is_front_page() || is_singular( 'post' ) ) {
		$handles[] = 'boi-footer';
	}

	return (array) apply_filters( 'boi_deferred_style_handles', $handles );
}

/**
 * Loads a deferred stylesheet as media="print", marked for the switch.
 *
 * @param string $tag    Link tag.
 * @param string $handle Style handle.
 * @return string
 */
function boi_defer_style_tag( $tag, $handle ) {
	if ( is_admin() || ! in_array( $handle, boi_deferred_style_handles(), true ) ) {
		return $tag;
	}

	$deferred = preg_replace( "/\\smedia=(['\"])all\\1/", ' media="print" data-boi-defer', $tag, 1 );

	if ( null === $deferred || $deferred === $tag ) {
		return $tag;
	}

	return $deferred . '<noscript>' . trim( $tag ) . '</noscript>' . "\n";
}
add_filter( 'style_loader_tag', 'boi_defer_style_tag', 10, 2 );

/**
 * The switch for the deferred stylesheets.
 *
 * @return void
 */
function boi_enqueue_deferred_styles_script() {
	wp_enqueue_script(
		'boi-deferred-styles',
		BOI_URI . '/assets/js/deferred-styles.js',
		array(),
		BOI_VERSION,
		array( 'in_footer' => false, 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'boi_enqueue_deferred_styles_script' );

/**
 * Theme supports and translations.
 *
 * The parent theme and core add these for block themes already; declaring
 * them here keeps the child theme correct on its own. Translations load
 * from the theme's languages folder when one is shipped, and from
 * wp-content/languages/themes otherwise.
 *
 * @return void
 */
function boi_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	load_child_theme_textdomain( 'bestofislam', BOI_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'boi_theme_setup' );

/**
 * Adds the listicle editor stylesheet.
 *
 * @return void
 */
function boi_editor_style() {
	add_editor_style( array( 'assets/css/scripts.css', 'assets/css/theme-toggle.css', 'assets/css/navigation.css', 'assets/css/editor-listicle.css', 'assets/css/editor-typography.css' ) );
}
add_action( 'after_setup_theme', 'boi_editor_style' );

/**
 * A 640-wide rendition for the front page's lead card, which shows its image
 * at about 560 to 610 pixels; without it the browser has only 768 or 1024.
 * Applies to images added or regenerated after this release.
 *
 * @return void
 */
function boi_image_sizes() {
	add_image_size( 'boi-lead', 640, 0 );
}
add_action( 'after_setup_theme', 'boi_image_sizes' );

/**
 * Registers the block pattern category used by the listicle starter pattern.
 *
 * @return void
 */
function boi_register_pattern_category() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	register_block_pattern_category(
		'bestofislam-listicles',
		array( 'label' => __( 'Listicles', 'bestofislam' ) )
	);
}
add_action( 'init', 'boi_register_pattern_category' );

/**
 * Creates or updates the votes table on activation and on version change.
 *
 * @return void
 */
function boi_maybe_install() {
	if ( get_option( 'boi_db_version' ) === BOI_VERSION ) {
		return;
	}

	// One request migrates; the others skip and try again on a later request.
	// Without the lock two requests arriving together after an update would
	// both run the migration, and the second could overwrite an edit saved
	// after the first one checked the article.
	boi_with_lock(
		'migrate',
		function () {
			// Another request may have finished while this one waited.
			if ( get_option( 'boi_db_version' ) === BOI_VERSION ) {
				return;
			}

			// Without the seed list the migrations below would be skipped for
			// good once the version is recorded, so wait for a later request.
			if ( function_exists( 'boi_seed_ready' ) && ! boi_seed_ready() ) {
				return;
			}

			boi_install_votes_table();

			// Population is idempotent and migrates its own earlier records, so an
			// update carries every seed fix to an existing site without a reinstall.
			if ( get_option( 'boi_content_populated' ) && function_exists( 'boi_populate_content' ) ) {
				boi_populate_content();
			}

			// Rewrite rules (the search base among them) are rebuilt once per
			// version, on the next load, never on every request.
			update_option( 'boi_flush_rewrites', 1, false );

			update_option( 'boi_db_version', BOI_VERSION );
		},
		true
	);
}
add_action( 'after_switch_theme', 'boi_maybe_install' );
add_action( 'admin_init', 'boi_maybe_install' );
add_action( 'init', 'boi_maybe_install', 20 );

/**
 * Enqueues the typography rules last, after every other stylesheet, so that
 * justified running text and 1.5 line spacing hold throughout.
 *
 * @return void
 */
function boi_enqueue_typography() {
	wp_enqueue_style(
		'boi-typography',
		BOI_URI . '/assets/css/typography.css',
		array(),
		BOI_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'boi_enqueue_typography', 100 );

/**
 * Small stylesheets every view needs at first paint, printed inline by
 * WordPress (wp_maybe_inline_styles(), within its styles_inline_size_limit)
 * rather than fetched as separate render-blocking files. The files in
 * assets/css stay the source; none of them carries a url(), so nothing has
 * to be rewritten when inlined.
 *
 * @return void
 */
function boi_inline_small_styles() {
	foreach ( array( 'theme-toggle', 'navigation', 'header-search', 'typography' ) as $name ) {
		if ( wp_style_is( 'boi-' . $name, 'enqueued' ) ) {
			wp_style_add_data( 'boi-' . $name, 'path', BOI_DIR . '/assets/css/' . $name . '.css' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'boi_inline_small_styles', 101 );

/* Contextual in-content links. */
require_once BOI_DIR . '/inc/contextual-links.php';
