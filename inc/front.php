<?php
/**
 * Front-page modules.
 *
 * The front page is a sequence of full-bleed bands, each with one job, in the
 * manner of the Abrahamic theme. Every module here renders from live data, so
 * the page fills as the archive grows and never shows a hard-coded count.
 *
 * @package BestOfIslam
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the front-page blocks.
 *
 * @return void
 */
function boi_register_front_blocks() {
	$blocks = array(
		'hero-stack'   => 'boi_render_hero_stack',
		'stats'        => 'boi_render_stats',
		'picks'        => 'boi_render_picks',
		'objections'   => 'boi_render_objections',
		'start-here'   => 'boi_render_start_here',
		'html-sitemap' => 'boi_render_html_sitemap',
	);

	foreach ( $blocks as $name => $callback ) {
		register_block_type( 'bestofislam/' . $name, array( 'render_callback' => $callback ) );
	}
}
add_action( 'init', 'boi_register_front_blocks' );

/**
 * The first three entries of a listicle, as hero cards.
 *
 * @param WP_Post $post Listicle.
 * @return array{title: string, url: string, cards: array}|null
 */
function boi_hero_stack_set( $post ) {
	$entries = array();

	foreach ( boi_find_listicles( parse_blocks( $post->post_content ) ) as $listicle ) {
		foreach ( $listicle['innerBlocks'] as $inner ) {
			if ( 'bestofislam/entry' === $inner['blockName'] && ! empty( $inner['attrs']['title'] ) ) {
				$entries[] = $inner['attrs'];
			}

			if ( count( $entries ) >= 3 ) {
				break 2;
			}
		}
	}

	if ( count( $entries ) < 3 ) {
		return null;
	}

	$url   = get_permalink( $post );
	$cards = array();

	foreach ( $entries as $entry ) {
		$cards[] = array(
			'href'  => $url . '#' . boi_entry_anchor( $entry ),
			'title' => wp_strip_all_tags( $entry['title'] ),
		);
	}

	$set = array(
		'title' => get_the_title( $post ),
		'url'   => $url,
		'cards' => $cards,
	);

	// The background changes with the cards, to the article's own image.
	$image = boi_hero_image_for( $post );

	if ( $image && '' !== $image['source'] ) {
		$set['img'] = array(
			'large'  => $image['large'],
			'small'  => $image['small'],
			'credit' => sprintf( /* translators: 1: artist, 2: licence. */ __( 'Background: %1$s. %2$s,', 'bestofislam' ), $image['artist'], $image['licence'] ),
			'source' => $image['source'],
		);
	}

	return $set;
}

/**
 * The listicles the hero cycles through: the opening of the reading order,
 * then a changing selection of other published listicles. Cached for an hour,
 * so the selection changes through the day.
 *
 * @return array[] Sets from boi_hero_stack_set().
 */
function boi_hero_stack_sets() {
	$cached = get_transient( 'boi_hero_sets_v3' );

	if ( is_array( $cached ) && $cached ) {
		return $cached;
	}

	$posts = array();

	if ( function_exists( 'boi_reading_positions' ) ) {
		foreach ( array_keys( boi_reading_positions() ) as $slug ) {
			$candidate = get_page_by_path( $slug, OBJECT, 'post' );

			if ( $candidate && 'publish' === $candidate->post_status && empty( $candidate->post_password ) && ! boi_is_unlisted_anywhere( $candidate ) ) {
				$posts[ $candidate->ID ] = $candidate;
				break;
			}
		}
	}

	$more = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'orderby'        => 'rand',
			'meta_query'     => array(
				array(
					'key'     => BOI_LISTICLE_META,
					'compare' => 'EXISTS',
				),
			),
		)
	);

	foreach ( $more as $candidate ) {
		if ( ! isset( $posts[ $candidate->ID ] ) && empty( $candidate->post_password ) && ! boi_is_unlisted_anywhere( $candidate ) ) {
			$posts[ $candidate->ID ] = $candidate;
		}
	}

	$sets = array();

	foreach ( $posts as $post ) {
		$set = boi_hero_stack_set( $post );

		if ( $set ) {
			$sets[] = $set;
		}

		if ( count( $sets ) >= 8 ) {
			break;
		}
	}

	// While JPEGs are being converted to AVIF (inc/avif-only.php) the sets
	// are not cached, so no cached set names a JPEG the conversion deletes.
	if ( $sets && get_option( 'boi_jpeg_done' ) === BOI_VERSION ) {
		set_transient( 'boi_hero_sets_v3', $sets, HOUR_IN_SECONDS );
	}

	return $sets;
}

/**
 * Hero visual: the first three entries of a listicle, stacked as numbered
 * cards, so the format shows before the reader has scrolled. The first set
 * is rendered here; assets/js/hero-stack.js cycles through the others, which
 * travel in a data attribute.
 *
 * @return string
 */
function boi_render_hero_stack() {
	$sets = boi_hero_stack_sets();

	if ( ! $sets ) {
		return '';
	}

	$cards = '';

	foreach ( $sets[0]['cards'] as $i => $card ) {
		$cards .= sprintf(
			'<a class="boi-stack__card" href="%1$s" style="--i:%2$d"><span class="boi-stack__num">%3$s</span><span class="boi-stack__title">%4$s</span></a>',
			esc_url( $card['href'] ),
			(int) $i,
			esc_html( number_format_i18n( $i + 1 ) ),
			esc_html( $card['title'] )
		);
	}

	return sprintf(
		'<div class="boi-stack" data-sets="%5$s" aria-live="polite"><p class="boi-stack__from">%1$s <a href="%2$s">%3$s</a></p>%4$s</div>',
		esc_html__( 'From', 'bestofislam' ),
		esc_url( $sets[0]['url'] ),
		esc_html( $sets[0]['title'] ),
		$cards,
		esc_attr( wp_json_encode( $sets ) )
	);
}

/**
 * Counts published listicles, entries and sections. Cached for twelve hours
 * and cleared whenever a post is saved.
 *
 * @return array
 */
function boi_site_counts() {
	$cached = get_transient( 'boi_site_counts' );

	if ( is_array( $cached ) ) {
		return $cached;
	}

	$ids = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	$entries   = 0;
	$listicles = 0;

	foreach ( $ids as $id ) {
		$n = substr_count( (string) get_post_field( 'post_content', $id ), '<!-- wp:bestofislam/entry ' );

		if ( $n > 0 ) {
			++$listicles;
			$entries += $n;
		}
	}

	$sections = get_terms(
		array(
			'taxonomy'   => 'listicle-topic',
			'hide_empty' => false,
			'parent'     => 0,
			'fields'     => 'count',
		)
	);

	$counts = array(
		'pieces'   => count( $ids ),
		'lists'    => $listicles,
		'entries'  => $entries,
		'sections' => is_wp_error( $sections ) ? 0 : (int) $sections,
	);

	set_transient( 'boi_site_counts', $counts, 12 * HOUR_IN_SECONDS );

	return $counts;
}

/**
 * Clears the counts cache.
 *
 * @return void
 */
function boi_flush_site_counts() {
	delete_transient( 'boi_site_counts' );
	delete_transient( 'boi_hero_sets_v3' );
	delete_transient( 'boi_reading_urls' );
}
add_action( 'save_post_post', 'boi_flush_site_counts' );
add_action( 'deleted_post', 'boi_flush_site_counts' );
// The section total counts top-level terms, so changing the terms changes it.
add_action( 'created_listicle-topic', 'boi_flush_site_counts' );
add_action( 'edited_listicle-topic', 'boi_flush_site_counts' );
add_action( 'delete_listicle-topic', 'boi_flush_site_counts' );

/**
 * Renders the strip under the hero: four facts of the faith, each linked to
 * the page that explains it. A link whose page is not published is left
 * plain.
 *
 * @return string
 */
function boi_render_stats() {
	$items = array(
		array( 114, __( 'surahs in the Quran', 'bestofislam' ), 'glossary/quran' ),
		array( 6236, __( 'verses, in the Kufan count', 'bestofislam' ), 'glossary/aya' ),
		array( 25, __( 'prophets named in the Quran', 'bestofislam' ), 'shared-prophets' ),
		array( 5, __( 'pillars of Islam', 'bestofislam' ), 'five-pillars-explained' ),
	);

	$html = '';

	foreach ( $items as $item ) {
		$num   = '<span class="boi-stats__num">' . esc_html( number_format_i18n( $item[0] ) ) . '</span><span class="boi-stats__label">' . esc_html( $item[1] ) . '</span>';
		$type  = 0 === strpos( $item[2], 'glossary/' ) ? 'page' : 'post';
		$found = get_page_by_path( $item[2], OBJECT, $type );

		if ( $found && 'publish' === $found->post_status ) {
			$num = '<a class="boi-stats__link" href="' . esc_url( get_permalink( $found ) ) . '">' . $num . '</a>';
		}

		$html .= '<li class="boi-stats__item">' . $num . '</li>';
	}

	return '<ul class="boi-stats">' . $html . '</ul>';
}

/**
 * Keep hand-picked articles in the requested order. The default list
 * includes reserves in case a piece is unpublished or locally unlisted.
 */
function boi_front_picks() {
	$options = boi_get_options();
	$slugs   = array_filter( array_map( 'sanitize_title', explode( ',', (string) $options['picks'] ) ) );
	$default = array(
		'bill-warner-political-islam-claims',
		'second-peter',
		'fastest-growing-religion',
		'matthew-fulfilment-quotations-checked',
		'dome-inscriptions',
		'jizya',
	);
	foreach ( array( $slugs, $default ) as $group ) {
		$posts = array();
		foreach ( array_unique( $group ) as $slug ) {
			$post = get_page_by_path( $slug, OBJECT, array( 'post' ) );
			if ( $post && 'publish' === $post->post_status && empty( $post->post_password ) && ! boi_is_unlisted_anywhere( $post ) ) {
				$posts[ $post->ID ] = $post;
			}
			if ( 3 === count( $posts ) ) {
				break;
			}
		}
		if ( $posts ) {
			return array_values( $posts );
		}
	}

	return array();
}

/** Render the selected investigations with their own short introductions. */
function boi_render_picks() {
	$posts = boi_front_picks();

	if ( empty( $posts ) ) {
		return '';
	}

	$items = '';

	foreach ( array_slice( $posts, 0, 3 ) as $i => $post ) {
		$terms = get_the_terms( $post->ID, 'listicle-topic' );
		$term  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
		$n     = substr_count( $post->post_content, '<!-- wp:bestofislam/entry ' );

		$items .= sprintf(
			'<li class="boi-picks__item"><span class="boi-picks__rank">%1$s</span><div class="boi-picks__body"><p class="boi-picks__term">%2$s</p><a class="boi-picks__title" href="%3$s">%4$s</a>%6$s<p class="boi-picks__meta">%5$s</p></div></li>',
			esc_html( '0' . ( $i + 1 ) ),
			esc_html( $term ),
			esc_url( get_permalink( $post ) ),
			esc_html( get_the_title( $post ) ),
			esc_html( sprintf( /* translators: %d: entries. */ _n( '%d entry', '%d entries', $n, 'bestofislam' ), $n ) ),
			'' === trim( $post->post_excerpt ) ? '' : '<p class="boi-picks__summary">' . esc_html( wp_strip_all_tags( $post->post_excerpt ) ) . '</p>'
		);
	}

	return '<ol class="boi-picks">' . $items . '</ol>';
}

/**
 * A three-step path for a first visit: the opening articles of the first
 * three parts of the reading order, where the rest of each part follows by
 * way of the Read next card. The steps tell the start of the site's story:
 * that God is, who He is, and the man who brought His word.
 *
 * @return string
 */
function boi_render_start_here() {
	$steps = array(
		array( __( 'Start with whether there is a God', 'bestofislam' ), __( 'Every answer here rests on one claim, that God is one. First, the case that the claim stands on reason.', 'bestofislam' ) ),
		array( __( 'Then meet the God Islam describes', 'bestofislam' ), __( 'Who He is, what He asks, and the worship and the life that follow from His oneness.', 'bestofislam' ) ),
		array( __( 'Then test the man who brought the message', 'bestofislam' ), __( 'The charges against the Prophet, set against the sources one by one.', 'bestofislam' ) ),
	);

	$order = function_exists( 'boi_reading_order' ) ? boi_reading_order() : array();
	$items = '';

	foreach ( $steps as $i => $step ) {
		$url   = home_url( '/' );
		$first = '';

		if ( isset( $order[ $i ] ) ) {
			foreach ( $order[ $i ]['slugs'] as $slug ) {
				$post = get_page_by_path( $slug, OBJECT, 'post' );

				if ( $post && 'publish' === $post->post_status && empty( $post->post_password ) && ! boi_is_unlisted_anywhere( $post ) ) {
					$url   = get_permalink( $post );
					$first = get_the_title( $post );
					break;
				}
			}
		}

		$items .= sprintf(
			'<li class="boi-path__step"><span class="boi-path__num">%1$s</span><h3 class="boi-path__title"><a href="%2$s">%3$s</a></h3><p class="boi-path__text">%4$s</p>%5$s</li>',
			esc_html( number_format_i18n( $i + 1 ) ),
			esc_url( $url ),
			esc_html( $step[0] ),
			esc_html( $step[1] ),
			'' !== $first ? '<p class="boi-path__first">' . esc_html( sprintf( /* translators: %s: article title. */ __( 'Begins with: %s', 'bestofislam' ), $first ) ) . '</p>' : ''
		);
	}

	return '<ol class="boi-path">' . $items . '</ol>';
}

/**
 * Whether the current view is the page that carries the HTML sitemap.
 *
 * @return bool
 */
function boi_is_sitemap_page() {
	if ( ! is_page() ) {
		return false;
	}

	$post = get_queried_object();

	return $post instanceof WP_Post && has_block( 'bestofislam/html-sitemap', $post );
}

/**
 * A sitemap section's articles, grouped by subcategory in reading order.
 *
 * Each group is array( 'term' => WP_Term|null, 'posts' => WP_Post[] ); a
 * section whose articles carry no subcategory has one group with no term.
 * Groups and the articles inside them follow the reading order, so the
 * sitemap reads in the same sequence as the site; articles outside the
 * order follow, newest first.
 *
 * @param WP_Post[] $posts Articles in the section.
 * @return array
 */
function boi_sitemap_groups( $posts ) {
	$order = function_exists( 'boi_reading_positions' ) ? boi_reading_positions() : array();
	$rank  = static function ( $post ) use ( $order ) {
		return isset( $order[ $post->post_name ] ) ? (int) $order[ $post->post_name ][0] : PHP_INT_MAX;
	};

	usort(
		$posts,
		static function ( $a, $b ) use ( $rank ) {
			$diff = $rank( $a ) <=> $rank( $b );

			return 0 !== $diff ? $diff : strcmp( $b->post_date, $a->post_date );
		}
	);

	$groups = array();

	foreach ( $posts as $post ) {
		$term = null;

		foreach ( get_the_category( $post->ID ) as $cat ) {
			if ( $cat->parent ) {
				$term = $cat;
				break;
			}
		}

		$key = $term ? 't' . $term->term_id : 'none';

		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = array(
				'term'  => $term,
				'posts' => array(),
			);
		}

		$groups[ $key ]['posts'][] = $post;
	}

	// Articles with no subcategory read best after the named groups.
	if ( isset( $groups['none'] ) && count( $groups ) > 1 ) {
		$none = $groups['none'];
		unset( $groups['none'] );
		$groups['none'] = $none;
	}

	return array_values( $groups );
}

/**
 * An ordered list of article links.
 *
 * @param WP_Post[] $posts Articles.
 * @return string
 */
function boi_sitemap_list( $posts ) {
	$items = '';

	foreach ( $posts as $post ) {
		$items .= sprintf( '<li class="boi-sitemap__item"><a href="%1$s">%2$s</a></li>', esc_url( get_permalink( $post ) ), esc_html( get_the_title( $post ) ) );
	}

	return '<ol class="boi-sitemap__list">' . $items . '</ol>';
}

/**
 * HTML sitemap, as the Search Engine Optimization Starter Guide recommends:
 * an index of the sections, then every section with its articles grouped by
 * subcategory in reading order, then the standing pages.
 *
 * @return string
 */
function boi_render_html_sitemap() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'listicle-topic',
			'hide_empty' => false,
			'parent'     => 0,
			'orderby'    => 'term_id',
		)
	);

	$index    = '';
	$sections = '';
	// Distinct articles: a post filed under two sections is listed in both
	// but counted once in the summary.
	$seen     = array();

	if ( ! is_wp_error( $terms ) ) {
		$terms = function_exists( 'boi_sort_sections' ) ? boi_sort_sections( $terms ) : $terms;

		foreach ( $terms as $term ) {
			$posts = get_posts(
				array(
					'post_type'      => 'post',
					'posts_per_page' => -1,
					'tax_query'      => array(
						array(
							'taxonomy'         => 'listicle-topic',
							'field'            => 'term_id',
							'terms'            => $term->term_id,
							'include_children' => true,
						),
					),
				)
			);

			$count  = count( $posts );
			foreach ( $posts as $p ) {
				$seen[ (int) $p->ID ] = true;
			}
			$anchor = 'sitemap-' . $term->slug;
			$link   = get_term_link( $term );
			$link   = is_wp_error( $link ) ? '' : $link;
			/* translators: %s: number of articles. */
			$label = sprintf( _n( '%s article', '%s articles', $count, 'bestofislam' ), number_format_i18n( $count ) );

			$index .= sprintf(
				'<li><a class="boi-sitemap__jump" href="#%1$s"><span class="boi-sitemap__jump-name">%2$s</span><span class="boi-sitemap__jump-count">%3$s</span></a></li>',
				esc_attr( $anchor ),
				esc_html( $term->name ),
				esc_html( $label )
			);

			$body = '';

			if ( ! $posts ) {
				$body = '<p class="boi-sitemap__empty">' . esc_html__( 'First pieces coming.', 'bestofislam' ) . '</p>';
			} else {
				$groups = boi_sitemap_groups( $posts );

				foreach ( $groups as $group ) {
					if ( 1 === count( $groups ) ) {
						$body .= '<div class="boi-sitemap__group boi-sitemap__group--only">' . boi_sitemap_list( $group['posts'] ) . '</div>';
						continue;
					}

					$name = $group['term'] ? $group['term']->name : __( 'More in this section', 'bestofislam' );
					$url  = $group['term'] ? get_term_link( $group['term'] ) : '';
					$name = ( $url && ! is_wp_error( $url ) ) ? sprintf( '<a href="%1$s">%2$s</a>', esc_url( $url ), esc_html( $name ) ) : esc_html( $name );

					$body .= sprintf(
						'<div class="boi-sitemap__group"><h3 class="boi-sitemap__sub">%1$s <span class="boi-sitemap__n">%2$s</span></h3>%3$s</div>',
						$name,
						esc_html( number_format_i18n( count( $group['posts'] ) ) ),
						boi_sitemap_list( $group['posts'] )
					);
				}
			}

			$desc = trim( wp_strip_all_tags( term_description( $term ) ) );

			$sections .= sprintf(
				'<section class="boi-sitemap__section" id="%1$s" aria-labelledby="%1$s-title"><header class="boi-sitemap__head"><h2 class="boi-sitemap__title" id="%1$s-title">%2$s</h2><span class="boi-sitemap__count">%3$s</span>%4$s</header>%5$s<div class="boi-sitemap__body">%6$s</div></section>',
				esc_attr( $anchor ),
				$link ? sprintf( '<a href="%1$s">%2$s</a>', esc_url( $link ), esc_html( $term->name ) ) : esc_html( $term->name ),
				esc_html( $label ),
				$link ? sprintf(
					'<a class="boi-sitemap__open" href="%1$s">%2$s</a>',
					esc_url( $link ),
					/* translators: %s: section name. */
					esc_html( sprintf( __( 'Open %s', 'bestofislam' ), $term->name ) )
				) : '',
				'' !== $desc ? '<p class="boi-sitemap__desc">' . esc_html( $desc ) . '</p>' : '',
				$body
			);
		}
	}

	// get_pages() does not run the page-list exclusion filter, so pass the
	// unlisted identifiers directly.
	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'exclude'     => function_exists( 'boi_unlist_enabled' ) && boi_unlist_enabled() ? boi_unlisted_ids() : array(),
		)
	);
	$list  = '';

	// Glossary entries have their own index on the Glossary page; listing
	// several hundred of them here would bury the standing pages.
	$glossary = function_exists( 'boi_glossary_parent' ) ? boi_glossary_parent() : null;
	$current  = get_queried_object_id();

	foreach ( $pages as $page ) {
		if ( ( $glossary && in_array( $glossary->ID, get_post_ancestors( $page ), true ) ) || (int) $page->ID === (int) $current ) {
			continue;
		}

		$list .= sprintf( '<li><a href="%1$s">%2$s</a></li>', esc_url( get_permalink( $page ) ), esc_html( get_the_title( $page ) ) );
	}

	$index .= sprintf(
		'<li><a class="boi-sitemap__jump" href="#sitemap-pages"><span class="boi-sitemap__jump-name">%1$s</span><span class="boi-sitemap__jump-count">%2$s</span></a></li>',
		esc_html__( 'Pages', 'bestofislam' ),
		esc_html__( 'About, sources, glossary', 'bestofislam' )
	);

	$sections .= sprintf(
		'<section class="boi-sitemap__section boi-sitemap__section--pages" id="sitemap-pages" aria-labelledby="sitemap-pages-title"><header class="boi-sitemap__head"><h2 class="boi-sitemap__title" id="sitemap-pages-title">%1$s</h2></header><ul class="boi-sitemap__pages">%2$s</ul></section>',
		esc_html__( 'Pages', 'bestofislam' ),
		$list
	);

	$summary = sprintf(
		/* translators: 1: number of articles, 2: number of sections. */
		__( '%1$s articles in %2$s sections, each listed in reading order.', 'bestofislam' ),
		number_format_i18n( count( $seen ) ),
		number_format_i18n( is_wp_error( $terms ) ? 0 : count( $terms ) )
	);

	return sprintf(
		'<div class="boi-sitemap"><nav class="boi-sitemap__index" aria-label="%1$s"><p class="boi-sitemap__summary">%2$s</p><ol>%3$s</ol></nav>%4$s</div>',
		esc_attr__( 'Sections of the sitemap', 'bestofislam' ),
		esc_html( $summary ),
		$index,
		$sections
	);
}

/**
 * The article whose image sits behind the hero, or null for none.
 *
 * The Display tab chooses the source: a named article's featured image, the
 * newest article's, or none. The default is the Birmingham Quran leaves from
 * "Manuscript transmission", chosen because the script sits quietly under the
 * overlay and keeps the headline legible.
 *
 * @return WP_Post|null
 */
function boi_hero_post() {
	$options = boi_get_options();
	$choice  = isset( $options['hero_image'] ) ? (string) $options['hero_image'] : '';

	if ( 'none' === $choice ) {
		return null;
	}

	if ( 'newest' === $choice ) {
		$posts = get_posts( array( 'post_type' => 'post', 'posts_per_page' => 1 ) );

		return $posts ? $posts[0] : null;
	}

	$post = get_page_by_path( '' !== $choice ? $choice : 'manuscript-transmission', OBJECT, 'post' );

	// The query hook cannot filter this direct lookup, so check it here: an
	// unlisted article must not supply the front page's image.
	return ( $post && 'publish' === $post->post_status && empty( $post->post_password ) && ! boi_is_unlisted_anywhere( $post ) ) ? $post : null;
}

/**
 * The hero background: image URLs for wide and narrow screens, and a credit.
 * Uses the attached featured image when there is one, and the image bundled
 * with the theme when there is not yet.
 *
 * @return array|null Image URLs, post ID and credit, or null.
 */
function boi_hero_image() {
	static $hero = false;

	if ( false === $hero ) {
		$post = boi_hero_post();
		$hero = $post ? boi_hero_image_for( $post ) : null;
	}

	return $hero;
}

/**
 * The largest rendition of an image no wider than $max, preferring AVIF
 * (1.212.0). The background sits under a dark tint, so 1536 pixels is sharp
 * enough on any screen; the original (up to 2560 pixels, and 475 KB for one
 * older JPEG) was what GTmetrix flagged. A JPEG rendition is used only while
 * no AVIF one exists yet, and the original only when there is no rendition.
 *
 * @param int $id  Attachment ID.
 * @param int $max Widest rendition wanted, in pixels.
 * @return string|false URL.
 */
function boi_hero_rendition( $id, $max ) {
	$meta  = wp_get_attachment_metadata( $id );
	$sizes = is_array( $meta ) && ! empty( $meta['sizes'] ) ? $meta['sizes'] : array();
	$best  = null;

	foreach ( $sizes as $name => $size ) {
		if ( empty( $size['width'] ) || (int) $size['width'] > $max ) {
			continue;
		}
		$avif = isset( $size['mime-type'] ) && 'image/avif' === $size['mime-type'];
		$rank = array( $avif ? 1 : 0, (int) $size['width'] );
		if ( null === $best || $rank > $best['rank'] ) {
			$best = array( 'rank' => $rank, 'name' => $name );
		}
	}

	if ( $best ) {
		$url = wp_get_attachment_image_url( $id, $best['name'] );
		if ( $url ) {
			return $url;
		}
	}

	return wp_get_attachment_image_url( $id, 'full' );
}

/**
 * An article's featured image as a hero background, with its credit, or the
 * image bundled with the theme when none is attached yet.
 *
 * @param WP_Post $post Article.
 * @return array|null Image URLs, post ID and credit, or null.
 */
function boi_hero_image_for( $post ) {
	$id    = (int) get_post_thumbnail_id( $post );
	$large = $id ? boi_hero_rendition( $id, 1536 ) : false;

	if ( $large ) {
		$credit = get_post_meta( $id, '_boi_credit', true );

		return array(
			'post_id' => (int) $post->ID,
			'large'   => $large,
			'small'   => boi_hero_rendition( $id, 768 ) ?: $large,
			'artist'  => is_array( $credit ) && ! empty( $credit['artist'] ) ? $credit['artist'] : '',
			'licence' => is_array( $credit ) && ! empty( $credit['licence'] ) ? $credit['licence'] : '',
			'source'  => is_array( $credit ) && ! empty( $credit['source'] ) ? $credit['source'] : '',
		);
	}

	$bundled = function_exists( 'boi_bundled_image' ) ? boi_bundled_image( $post ) : null;

	if ( $bundled ) {
		return array(
			'post_id' => (int) $post->ID,
			'large'   => $bundled['url'],
			'small'   => $bundled['url'],
			'artist'  => $bundled['artist'],
			'licence' => $bundled['licence'],
			'source'  => $bundled['source'],
		);
	}

	return null;
}

/**
 * Sets the hero background as a custom property on the front page, with a
 * smaller file for narrow screens where one exists.
 *
 * @return void
 */
function boi_print_hero_background() {
	if ( ! is_front_page() ) {
		return;
	}

	$hero = boi_hero_image();

	if ( ! $hero ) {
		return;
	}

	printf(
		"<style id=\"boi-hero-bg\">:root{--boi-hero-img:url(%1\$s)}@media (max-width:781px){:root{--boi-hero-img:url(%2\$s)}}</style>\n",
		esc_url( $hero['large'] ),
		esc_url( $hero['small'] )
	);
}
add_action( 'wp_head', 'boi_print_hero_background', 20 );

/**
 * Preloads the hero background, the front page's largest paint. As a CSS
 * custom property it is found only once the stylesheets have loaded; the
 * preload, with the same media split as boi_print_hero_background(), lets the
 * browser fetch it at once.
 *
 * @return void
 */
function boi_preload_hero_background() {
	if ( ! is_front_page() ) {
		return;
	}

	$hero = boi_hero_image();

	if ( ! $hero ) {
		return;
	}

	$small = $hero['small'];

	if ( $small === $hero['large'] ) {
		printf( "<link rel=\"preload\" as=\"image\" href=\"%s\" fetchpriority=\"high\">\n", esc_url( $hero['large'] ) );
		return;
	}

	printf( "<link rel=\"preload\" as=\"image\" href=\"%s\" media=\"not all and (max-width: 781px)\" fetchpriority=\"high\">\n", esc_url( $hero['large'] ) );
	printf( "<link rel=\"preload\" as=\"image\" href=\"%s\" media=\"(max-width: 781px)\" fetchpriority=\"high\">\n", esc_url( $small ) );
}
add_action( 'wp_head', 'boi_preload_hero_background', 1 );

/**
 * Preloads the three font files every page paints first: the header menu face
 * (Ysabeau Office), the body face (EB Garamond Regular) and the headings face
 * (Platypi). Without it the menu is measured in the fallback face, then again
 * in the real one, and on wide screens the header changes height and moves the
 * page. The files are the ones theme.json declares; the crossorigin attribute
 * is required for font preloads.
 *
 * @return void
 */
function boi_preload_fonts() {
	if ( is_admin() ) {
		return;
	}
	$files = array(
		'ysabeau-office/YsabeauOffice-VariableFont_wght.woff2',
		'eb-garamond/EBGaramond-Regular.woff2',
		'platypi/Platypi-VariableFont_wght.woff2',
	);
	foreach ( $files as $file ) {
		printf(
			"<link rel=\"preload\" as=\"font\" type=\"font/woff2\" href=\"%s\" crossorigin>\n",
			esc_url( BOI_URI . '/assets/fonts/' . $file )
		);
	}
}
add_action( 'wp_head', 'boi_preload_fonts', 1 );

/**
 * Flags the front page when the hero has an image.
 *
 * @param array $classes Body classes.
 * @return array
 */
function boi_hero_body_class( $classes ) {
	if ( is_front_page() && boi_hero_image() ) {
		$classes[] = 'boi-has-hero-image';
	}

	return $classes;
}
add_filter( 'body_class', 'boi_hero_body_class' );

/**
 * Registers the hero credit block.
 *
 * @return void
 */
function boi_register_hero_credit() {
	register_block_type( 'bestofislam/hero-credit', array( 'render_callback' => 'boi_render_hero_credit' ) );
}
add_action( 'init', 'boi_register_hero_credit' );

/**
 * A small credit for the hero image, in the band's lower corner, taken from
 * the same record as the credit beneath the image on its article.
 *
 * @return string
 */
function boi_render_hero_credit() {
	$hero = boi_hero_image();

	if ( ! $hero || '' === $hero['source'] ) {
		return '';
	}

	return sprintf(
		'<p class="boi-hero__credit">%1$s <a href="%2$s" rel="noopener">%3$s</a></p>',
		esc_html( sprintf( /* translators: 1: artist, 2: licence. */ __( 'Background: %1$s. %2$s,', 'bestofislam' ), $hero['artist'], $hero['licence'] ) ),
		esc_url( $hero['source'] ),
		esc_html__( 'Wikimedia Commons', 'bestofislam' )
	);
}

/**
 * Drops WordPress's emoji detection script and its styles from the front end
 * (1.212.0). Every browser the theme supports draws emoji itself, so the
 * script only cost an inline block in the head and a request for
 * wp-emoji-release.min.js on every page, which PageSpeed Insights listed among
 * the first-load requests. The feed and e-mail filters stay, so emoji in
 * those still become images where a reader needs them.
 *
 * @return void
 */
function boi_remove_emoji_script() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'boi_remove_emoji_script' );
