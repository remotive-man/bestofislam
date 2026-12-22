<?php
/** Editor order, exclusion rules and safe presentation. */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
define( 'ABSPATH', __DIR__ );
define( 'OBJECT', 'OBJECT' );
function add_filter() {}
function add_action() {}
function boi_get_options() { return array( 'picks' => $GLOBALS['selection'] ); }
function sanitize_title( $s ) { return trim( $s ); }
function boi_is_unlisted_anywhere( $p ) { return 4 === $p->ID; }
function get_page_by_path( $slug, $output, $type ) { return $GLOBALS['articles'][ $slug ] ?? null; }
function get_the_terms() { return array(); }
function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return $s; }
function get_permalink( $p ) { return '/' . $p->ID . '/'; }
function get_the_title( $p ) { return $p->post_title; }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function _n( $one, $many, $n ) { return 1 === $n ? $one : $many; }
require dirname( __DIR__ ) . '/inc/front.php';

$articles = array();
foreach ( array( 'bill-warner-political-islam-claims', 'second-peter', 'fastest-growing-religion', 'hidden', 'future', 'locked', 'custom', 'dome-inscriptions' ) as $i => $slug ) {
	$articles[ $slug ] = (object) array(
		'ID'            => $i + 1,
		'post_content'  => '<!-- wp:bestofislam/entry {} -->',
		'post_status'   => 'future' === $slug ? 'future' : 'publish',
		'post_password' => 'locked' === $slug ? 'key' : '',
		'post_excerpt'  => '<b>Read</b> A & B.',
		'post_title'    => $slug,
	);
}
function check_picks( $choice, $expected ) {
	$GLOBALS['selection'] = $choice;
	if ( $expected !== array_column( boi_front_picks(), 'ID' ) ) {
		throw new RuntimeException( $choice );
	}
}
check_picks( '', array( 1, 2, 3 ) );
check_picks( 'custom,hidden,custom,locked,future,missing', array( 7 ) );
check_picks( 'custom,second-peter,dome-inscriptions,bill-warner-political-islam-claims', array( 7, 2, 8 ) );
$articles['fastest-growing-religion']->post_status = 'draft';
check_picks( 'missing', array( 1, 2, 8 ) );
if ( 3 !== substr_count( boi_render_picks(), 'Read A &amp; B.' ) ) {
	throw new RuntimeException( 'Excerpt missing or unescaped' );
}
$articles = array();
check_picks( '', array() );
echo "Front-page checks passed.\n";
