<?php
/**
 * Redirects belong to Rank Math alone.
 *
 * The owner's rule of 2026-12-09: every redirect on the site is handled by
 * the Rank Math plugin, and the theme sends none. The theme still knows
 * which of its own addresses have moved (renamed articles and Glossary
 * entries in inc/renamed-slugs.php, the old dated addresses, and articles a
 * newer one replaced in inc/data/supersedes.json), so it hands that list to
 * Rank Math's Redirections module once and again whenever the list changes.
 * Rank Math then answers those addresses, counts the hits and lets the owner
 * edit or delete each rule under Rank Math, Redirections.
 *
 * Without Rank Math's Redirections module the old addresses answer 404 and a
 * notice on the dashboard says how many are waiting and what to switch on.
 *
 * @package BestOfIslam
 */

defined( 'ABSPATH' ) || exit;

/** Option that records the list last handed to Rank Math. */
const BOI_RM_REDIRECTS_OPTION = 'boi_rank_math_redirects';

/**
 * Whether Rank Math's Redirections module is there to take the rules.
 *
 * @return bool
 */
function boi_rank_math_redirections_active() {
	if ( ! function_exists( 'boi_rank_math_active' ) || ! boi_rank_math_active() ) {
		return false;
	}

	if ( ! class_exists( '\RankMath\Redirections\Redirection' ) ) {
		return false;
	}

	if ( class_exists( '\RankMath\Helper' ) && method_exists( '\RankMath\Helper', 'is_module_active' ) ) {
		return (bool) \RankMath\Helper::is_module_active( 'redirections' );
	}

	return true;
}

/**
 * The theme's moved addresses as Rank Math rules.
 *
 * Each rule is array( 'from' => path, 'to' => path or URL, 'comparison' =>
 * 'exact'|'regex' ). Paths carry no slash at either end.
 *
 * @return array[]
 */
function boi_theme_redirect_rules() {
	$rules = array();

	if ( function_exists( 'boi_renamed_paths' ) ) {
		foreach ( boi_renamed_paths() as $old => $new ) {
			$rules[] = array(
				'from'       => trim( (string) $old, '/' ),
				'to'         => '/' . trim( (string) $new, '/' ) . '/',
				'comparison' => 'exact',
			);
		}
	}

	if ( function_exists( 'boi_glossary_merge_rules' ) ) {
		$rules = array_merge( $rules, boi_glossary_merge_rules() );
	}

	// The old footer used the seed key as a path. Do not take over a
	// real page or post that owns the short address.
	if ( function_exists( 'boi_questions_page' ) && boi_questions_page() && ! get_page_by_path( 'faq', OBJECT, array( 'page', 'post' ) ) ) {
		$rules[] = array(
			'from'       => 'faq',
			'to'         => boi_questions_url(),
			'comparison' => 'exact',
		);
	}

	// The old dated permalinks, /YYYY/MM/DD/<slug>/, go to /<slug>/. A slug
	// renamed since then takes a second hop through its own rule above.
	$rules[] = array(
		'from'       => '^\d{4}/\d{2}/\d{2}/([a-z0-9][a-z0-9_-]*)/?$',
		'to'         => '/$1/',
		'comparison' => 'regex',
	);

	if ( function_exists( 'boi_supersedes' ) && ! ( function_exists( 'boi_sync_disabled' ) && boi_sync_disabled() ) ) {
		foreach ( boi_supersedes() as $old => $new ) {
			$rules[] = array(
				'from'       => $old,
				'to'         => '/' . $new . '/',
				'comparison' => 'exact',
			);
		}
	}

	return (array) apply_filters( 'boi_theme_redirect_rules', $rules );
}

/**
 * A fingerprint of the rules, so they are handed over only when they change.
 *
 * @param array[] $rules Rules from boi_theme_redirect_rules().
 * @return string
 */
function boi_theme_redirect_rules_fp( $rules ) {
	return md5( (string) wp_json_encode( $rules ) );
}

/**
 * Hands the rules to Rank Math when they have changed since the last time.
 *
 * Rank Math's own save matches an existing rule by its source and updates it
 * in place, so running this twice makes no second copy.
 *
 * @return int Rules written, or 0.
 */
function boi_rank_math_push_redirects() {
	if ( ! boi_rank_math_redirections_active() || ! current_user_can( 'manage_options' ) ) {
		return 0;
	}

	$rules = boi_theme_redirect_rules();
	$fp    = boi_theme_redirect_rules_fp( $rules );

	if ( get_option( BOI_RM_REDIRECTS_OPTION ) === $fp ) {
		return 0;
	}

	$done   = 0;
	$failed = 0;

	foreach ( $rules as $rule ) {
		$redirection = \RankMath\Redirections\Redirection::from(
			array(
				'sources'     => array(
					array(
						'pattern'    => $rule['from'],
						'comparison' => $rule['comparison'],
					),
				),
				'url_to'      => $rule['to'],
				'header_code' => 301,
			)
		);

		$saved = is_callable( array( $redirection, 'save' ) ) ? $redirection->save() : false;
		if ( $saved && ! is_wp_error( $saved ) && ( ! function_exists( 'boi_glossary_archive_merge' ) || boi_glossary_archive_merge( $rule ) ) ) {
			++$done;
		} else {
			++$failed;
		}
	}

	// Record the set only when every rule went in, so a failed save is
	// retried on the next admin request.
	if ( 0 === $failed ) {
		update_option( BOI_RM_REDIRECTS_OPTION, $fp, false );
	}

	return $done;
}
add_action( 'admin_init', 'boi_rank_math_push_redirects', 30 );

/**
 * Tells the owner when moved addresses are waiting for Rank Math.
 *
 * @return void
 */
function boi_rank_math_redirects_notice() {
	if ( boi_rank_math_redirections_active() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && ! in_array( $screen->id, array( 'dashboard', 'themes', 'appearance_page_boi-settings', 'plugins' ), true ) ) {
		return;
	}

	$count = count( boi_theme_redirect_rules() );

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html(
			sprintf(
				/* translators: %d: number of redirect rules */
				_n(
					'Best of Islam leaves every redirect to Rank Math. %d moved address answers 404 until Rank Math is active with its Redirections module switched on (Rank Math, Dashboard, Modules).',
					'Best of Islam leaves every redirect to Rank Math. %d moved addresses answer 404 until Rank Math is active with its Redirections module switched on (Rank Math, Dashboard, Modules).',
					$count,
					'bestofislam'
				),
				$count
			)
		)
	);
}
add_action( 'admin_notices', 'boi_rank_math_redirects_notice' );
