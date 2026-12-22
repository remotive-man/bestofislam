<?php
/**
 * Limit the AdSense tag inserted by Google's Site Kit plugin.
 *
 * @package BestOfIslam
 */

defined( 'ABSPATH' ) || exit;

/**
 * Leave Site Kit and consent settings in control on editorial pages.
 * Its tag filters run on template_redirect, after the main query.
 */
function boi_site_kit_block_adsense( $blocked ) {
	if ( $blocked || is_404() || is_search() || is_preview() || is_feed() || is_embed() ) {
		return true;
	}

	// Archives, paginated listings, attachments and other navigation screens.
	if ( ! is_singular( array( 'post', 'page' ) ) || is_home() ) {
		return true;
	}

	$post = get_queried_object();
	if ( ! $post instanceof WP_Post || 'publish' !== $post->post_status || ! empty( $post->post_password )
		|| boi_is_unlisted_anywhere( $post ) ) {
		return true;
	}

	// The A to Z and its letter views share one page. Individual entries
	// have their own slugs and carry the definitions and source material.
	if ( is_page( array( 'glossary', 'contact', 'sitemap', 'memes', 'privacy' ) ) || is_privacy_policy() ) {
		return true;
	}

	// Recognise these blocks even on pages with customised permalinks.
	foreach ( array( 'contact-form', 'html-sitemap', 'memes', 'glossary-index' ) as $block ) {
		if ( has_block( 'bestofislam/' . $block, $post ) ) {
			return true;
		}
	}

	// The front page and FAQ supply their text through theme blocks.
	if ( is_front_page() || boi_is_questions_page() ) {
		return false;
	}

	$text = html_entity_decode( wp_strip_all_tags( $post->post_content ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return ! preg_match( '/[^\s\p{Z}\p{Cf}]/u', $text );
}
add_filter( 'googlesitekit_adsense_tag_blocked', 'boi_site_kit_block_adsense' );
add_filter( 'googlesitekit_adsense_tag_amp_blocked', 'boi_site_kit_block_adsense' );
