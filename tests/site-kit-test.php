<?php
/** Verify Site Kit can only lose permission to load its tag. */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
define( 'ABSPATH', __DIR__ . '/' );
class WP_Post {
	public $post_status = 'publish';
	public $post_password = '';
	public $post_content = '<p>Editorial text</p>';
}
function add_filter( $hook, $fn ) { $GLOBALS['hooks'][ $hook ] = $fn; }
function is_404() { return '404' === $GLOBALS['view']; }
function is_search() { return 'search' === $GLOBALS['view']; }
function is_preview() { return 'preview' === $GLOBALS['view']; }
function is_feed() { return 'feed' === $GLOBALS['view']; }
function is_embed() { return 'embed' === $GLOBALS['view']; }
function is_singular( $types ) { return in_array( $GLOBALS['type'], $types, true ); }
function is_home() { return 'reflections' === $GLOBALS['view']; }
function is_page( $slugs ) { return in_array( $GLOBALS['view'], $slugs, true ); }
function is_privacy_policy() { return 'custom-privacy' === $GLOBALS['view']; }
function is_front_page() { return 'home' === $GLOBALS['view']; }
function boi_is_questions_page() { return 'faq' === $GLOBALS['view']; }
function get_queried_object() { return $GLOBALS['post']; }
function boi_is_unlisted_anywhere() { return 'unlisted' === $GLOBALS['view']; }
function has_block( $name, $post ) { return str_contains( $post->post_content, 'wp:' . $name . ' ' ); }
function wp_strip_all_tags( $text ) { return strip_tags( $text ); }
require dirname( __DIR__ ) . '/inc/site-kit.php';

foreach ( array( 'googlesitekit_adsense_tag_blocked', 'googlesitekit_adsense_tag_amp_blocked' ) as $hook ) {
	$allow = array( 'home', 'faq', 'article', 'definition', 'sources' );
	$block = array( '404', 'search', 'preview', 'feed', 'embed', 'reflections', 'archive', 'attachment', 'unlisted',
		'private', 'locked', 'empty', 'image', 'custom-form', 'glossary', 'contact', 'sitemap', 'memes', 'privacy', 'custom-privacy' );
	foreach ( array_merge( $allow, $block ) as $view ) {
		$post = new WP_Post();
		$type = array( 'article' => 'post', 'archive' => '', 'attachment' => 'attachment' )[ $view ] ?? 'page';
		if ( in_array( $view, array( 'faq', 'home', 'empty' ), true ) ) {
			$post->post_content = '<!-- wp:group /-->';
		}
		if ( 'image' === $view ) {
			$post->post_content = '<p>&nbsp;</p><img src="example.avif">';
		}
		if ( 'custom-form' === $view ) {
			$post->post_content = '<p>Ask a question</p><!-- wp:bestofislam/contact-form /-->';
		}
		if ( 'private' === $view ) {
			$post->post_status = 'private';
		}
		if ( 'locked' === $view ) {
			$post->post_password = 'locked';
		}
		if ( ! $hooks[ $hook ]( true ) || $hooks[ $hook ]( false ) !== in_array( $view, $block, true ) ) {
			throw new RuntimeException( "$hook failed on $view" );
		}
	}
}
echo "OK: Site Kit AdSense tags on web and AMP\n";
