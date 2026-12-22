<?php
/**
 * Glossary: an A to Z of the terms that come up when Islam is discussed.
 *
 * Built from ordinary pages, a Glossary page with one child page per term, so
 * an editor can add or change an entry like any other page. The theme adds
 * what pages lack: a generated A to Z index, a related-links block, structured
 * data for the terms, and a first set of entries, created once and updated
 * only while the owner has not edited them.
 *
 * @package BestOfIslam
 */

defined( 'ABSPATH' ) || exit;

require_once BOI_DIR . '/inc/glossary-data.php';

const BOI_GLOSSARY_VERSION = '39';

/** Entries created or refreshed per request, so a large glossary seeds in steps. */
const BOI_GLOSSARY_BATCH = 30;

/**
 * Pages have no excerpt by default; each term keeps its one-line definition
 * there, and the index and meta description draw on it.
 *
 * @return void
 */
function boi_glossary_support() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'boi_glossary_support' );

/**
 * The Glossary page, or null.
 *
 * @return WP_Post|null
 */
function boi_glossary_parent() {
	$page = get_page_by_path( 'glossary', OBJECT, 'page' );

	return ( $page && 'trash' !== $page->post_status ) ? $page : null;
}

/**
 * Whether the current view is the Glossary page or one of its terms.
 *
 * @return bool
 */
function boi_is_glossary_page() {
	if ( ! is_page() ) {
		return false;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post ) {
		return false;
	}

	if ( 'glossary' === $post->post_name && ! $post->post_parent ) {
		return true;
	}

	$parent = $post->post_parent ? get_post( $post->post_parent ) : null;

	return $parent && 'glossary' === $parent->post_name && ! $parent->post_parent;
}

/**
 * Builds a term's page content as block markup.
 *
 * @param array $t Term.
 * @return string
 */
function boi_glossary_content( $t ) {
	$p = function ( $text, $class = '' ) {
		$attr = '' !== $class ? ' {"className":"' . $class . '"}' : '';
		$cls  = '' !== $class ? ' class="' . $class . '"' : '';
		return '<!-- wp:paragraph' . $attr . " -->\n<p" . $cls . '>' . $text . "</p>\n<!-- /wp:paragraph -->\n\n";
	};
	$h = function ( $text ) {
		return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $text . "</h2>\n<!-- /wp:heading -->\n\n";
	};

	$types = boi_glossary_types();
	$kind  = isset( $t['type'], $types[ $t['type'] ] ) ? $types[ $t['type'] ] : '';

	$out  = "<!-- wp:group {\"className\":\"boi-term\"} -->\n<div class=\"wp-block-group boi-term\">";
	if ( ! empty( $t['ar'] ) ) {
		// A handful of entries quote actual Quranic text (verified against
		// the Uthmani text, not just claimed) rather than a name, term or
		// non-Quranic formula; those alone get the Uthmanic Quran face.
		$script_class = ! empty( $t['quran_ref'] ) ? 'boi-term__script boi-script-quran' : 'boi-term__script';
		$out         .= '<p class="' . $script_class . '" lang="ar" dir="rtl">' . $t['ar'] . boi_glossary_epithet_html( $t ) . '</p>';
	} elseif ( '' !== boi_glossary_epithet_html( $t, false ) ) {
		$out .= '<p class="boi-term__script" lang="ar" dir="rtl">' . boi_glossary_epithet_html( $t, false ) . '</p>';
	}
	if ( ! empty( $t['tr'] ) ) {
		$out .= '<p class="boi-term__translit">' . $t['tr'] . '</p>';
	}
	if ( 'term' !== $t['type'] && '' !== $kind ) {
		$out .= '<p class="boi-term__kind">' . $kind . '</p>';
	}
	$out .= "</div>\n<!-- /wp:group -->\n\n";

	$out .= $p( $t['def'], 'boi-term__def' );

	$out .= $h( 'What it means' );
	foreach ( $t['what'] as $para ) {
		$out .= $p( $para );
	}

	if ( ! empty( $t['misread'] ) ) {
		$out .= "<!-- wp:group {\"className\":\"boi-term__misread\"} -->\n<div class=\"wp-block-group boi-term__misread\">";
		$out .= boi_add_heading_icon( '<p class="boi-term__label">Often misunderstood as</p>' );
		$out .= '<p>' . $t['misread'] . '</p>';
		$out .= "</div>\n<!-- /wp:group -->\n\n";
	}

	if ( ! empty( $t['sources'] ) ) {
		$out .= $h( 'What the sources say' );
		foreach ( $t['sources'] as $para ) {
			$out .= $p( $para );
		}
	}

	// Longer entries carry further sections, each a heading with paragraphs
	// and an optional list, and questions shown as FAQ-style Details blocks.
	foreach ( isset( $t['sections'] ) ? (array) $t['sections'] : array() as $sec ) {
		$out .= $h( $sec['h'] );
		foreach ( (array) ( isset( $sec['p'] ) ? $sec['p'] : array() ) as $para ) {
			$out .= $p( $para );
		}
		if ( ! empty( $sec['ul'] ) ) {
			$out .= "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
			foreach ( (array) $sec['ul'] as $item ) {
				$out .= "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->\n";
			}
			$out .= "</ul>\n<!-- /wp:list -->\n\n";
		}
	}

	if ( ! empty( $t['faq'] ) ) {
		$out .= $h( 'Questions people ask' );
		foreach ( (array) $t['faq'] as $qa ) {
			$out .= "<!-- wp:details {\"className\":\"is-style-faq\"} -->\n<details class=\"wp-block-details is-style-faq\"><summary>" . $qa['q'] . "</summary><!-- wp:paragraph -->\n<p>" . $qa['a'] . "</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->\n\n";
		}
	}

	$out .= boi_glossary_lexicon_section( $t );
	$out .= boi_glossary_faruqi_note( $t );

	$attrs = wp_json_encode(
		array(
			'terms'    => array_values( isset( $t['terms'] ) ? $t['terms'] : array() ),
			'articles' => array_values( isset( $t['articles'] ) ? $t['articles'] : array() ),
		)
	);

	return $out . '<!-- wp:bestofislam/term-related ' . $attrs . " /-->\n";
}

/**
 * The "In the classical dictionaries" section: short Arabic excerpts from the
 * classical word-books, each with an English paraphrase and a link to the
 * entry on the Arabic Lexicon (arabiclexicon.hawramani.com). The excerpts are
 * copied from the lexicon, never retyped, and the English is the site's own
 * wording. An entry carries a "lexicon" record: root, and notes of src, ar,
 * gloss and url.
 *
 * @param array $t Entry.
 * @return string Block markup.
 */
function boi_glossary_lexicon_section( $t ) {
	if ( empty( $t['lexicon']['notes'] ) ) {
		return '';
	}

	$out = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">In the classical dictionaries</h2>\n<!-- /wp:heading -->\n\n";

	if ( ! empty( $t['lexicon']['root'] ) ) {
		$out .= "<!-- wp:paragraph {\"className\":\"boi-term__root\"} -->\n<p class=\"boi-term__root\">Root: <span lang=\"ar\" dir=\"rtl\">" . esc_html( $t['lexicon']['root'] ) . "</span></p>\n<!-- /wp:paragraph -->\n\n";
	}

	foreach ( $t['lexicon']['notes'] as $note ) {
		if ( empty( $note['ar'] ) || empty( $note['gloss'] ) || empty( $note['src'] ) ) {
			continue;
		}

		$out .= "<!-- wp:paragraph -->\n<p>" . $note['gloss'] . "</p>\n<!-- /wp:paragraph -->\n\n";

		$cite = esc_html( $note['src'] );
		if ( ! empty( $note['url'] ) ) {
			$cite .= ' (<a href="' . esc_url( $note['url'] ) . '" rel="noopener">read in the Arabic Lexicon</a>)';
		}

		$out .= "<!-- wp:group {\"className\":\"boi-term__lexicon\"} -->\n<div class=\"wp-block-group boi-term__lexicon\"><p class=\"boi-term__lexicon-ar\" lang=\"ar\" dir=\"rtl\">" . esc_html( $note['ar'] ) . '</p><p class="boi-term__lexicon-src">' . $cite . "</p></div>\n<!-- /wp:group -->\n\n";
	}

	return $out;
}

/**
 * The note naming where an entry's term and Arabic come from: the lists in
 * Ismail al Faruqi's Toward Islamic English. An entry written first from other
 * sources and later found in the book carries a list of its book entries.
 *
 * @param array $t Entry.
 * @return string Block markup.
 */
function boi_glossary_faruqi_note( $t ) {
	if ( empty( $t['faruqi'] ) ) {
		return '';
	}

	$items = isset( $t['faruqi'][0] ) ? $t['faruqi'] : array( $t['faruqi'] );
	$bits  = array();

	foreach ( $items as $item ) {
		if ( empty( $item['page'] ) ) {
			continue;
		}

		$bits[] = sprintf( 'p. %d', (int) $item['page'] ) . ( ! empty( $item['term'] ) ? ', listed as ' . esc_html( $item['term'] ) : '' );
	}

	if ( ! $bits ) {
		return '';
	}

	return "<!-- wp:paragraph {\"className\":\"boi-term__source\"} -->\n<p class=\"boi-term__source\">" . 'Term and Arabic as listed in ' . boi_glossary_faruqi_name() . ', <em>Toward Islamic English</em> (International Institute of Islamic Thought, 1995), ' . implode( '; ', $bits ) . ". The definition is restated here.</p>\n<!-- /wp:paragraph -->\n\n";
}

/**
 * The address of a Glossary entry, by slug, or an empty string.
 *
 * @param string $slug Entry slug.
 * @return string
 */
function boi_glossary_entry_url( $slug ) {
	static $cache = array();

	if ( isset( $cache[ $slug ] ) ) {
		return $cache[ $slug ];
	}

	$url    = '';
	$parent = boi_glossary_parent();

	if ( $parent ) {
		// Pages are found by their path, parent included.
		$found = get_page_by_path( get_page_uri( $parent ) . '/' . $slug, OBJECT, array( 'page' ) );
		$url   = boi_glossary_public_link( $found ) ? get_permalink( $found ) : '';
	}

	$cache[ $slug ] = $url;

	return $url;
}

/**
 * Ismail al Faruqi's name, linked to his Glossary entry when it exists.
 *
 * @return string HTML.
 */
function boi_glossary_faruqi_name() {
	// Built from the Glossary's own address, so the link is right even when
	// it is written into an entry before his entry exists in the sync.
	$parent = boi_glossary_parent();
	$url    = $parent ? trailingslashit( get_permalink( $parent ) ) . user_trailingslashit( 'ismail-raji-al-faruqi' ) : '';

	return $url ? '<a href="' . esc_url( $url ) . '">Ismail al Faruqi</a>' : 'Ismail al Faruqi';
}

/**
 * The Glossary page's own content.
 *
 * @return string
 */
function boi_glossary_parent_content() {
	return "<!-- wp:paragraph -->\n<p>Plain explanations of the words that come up most often when Islam is discussed: what each one means, how Muslims understand it, and what the sources say. Every entry sets a common misunderstanding beside the answer to it.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:bestofislam/glossary-index /-->\n";
}

/**
 * Creates the Glossary and its entries, and refreshes entries the owner has
 * not edited. A large glossary is seeded in steps of BOI_GLOSSARY_BATCH
 * entries, each step scheduling the next, so no single request has to create
 * hundreds of pages.
 *
 * @return void
 */
function boi_glossary_sync() {
	$progress = (array) get_option( 'boi_glossary_progress', array() );

	if ( isset( $progress['version'], $progress['done'] ) && BOI_GLOSSARY_VERSION === $progress['version'] && ! empty( $progress['complete'] ) ) {
		return;
	}

	$next = boi_with_lock(
		'glossary',
		function () use ( $progress ) {
			$cursor = ( isset( $progress['version'] ) && BOI_GLOSSARY_VERSION === $progress['version'] ) ? (int) $progress['done'] : 0;
			$terms  = boi_glossary_terms();
			$author = function_exists( 'boi_seed_author' ) ? boi_seed_author() : 0;
			$parent = boi_glossary_parent();

			if ( ! $parent ) {
				$parent_id = boi_insert_post(
					array(
						'post_title'   => 'Glossary',
						'post_name'    => 'glossary',
						'post_content' => boi_glossary_parent_content(),
						'post_excerpt' => 'The words, people and places that come up most often when Islam is discussed: what they mean, how Muslims understand them, and what the sources say.',
						'post_status'  => 'publish',
						'post_author'  => $author,
						'post_type'    => 'page',
					)
				);
				$parent    = is_wp_error( $parent_id ) || ! $parent_id ? null : get_post( $parent_id );
			}

			if ( ! $parent ) {
				return false;
			}

			// A Glossary page that already existed gets the index block it lacks, once.
			if ( 'trash' !== $parent->post_status && false === strpos( $parent->post_content, 'bestofislam/glossary-index' ) ) {
				boi_update_post( array( 'ID' => $parent->ID, 'post_content' => rtrim( $parent->post_content ) . "\n\n<!-- wp:bestofislam/glossary-index /-->\n" ) );
			}

			$hashes = (array) get_option( 'boi_glossary_hashes', array() );

			if ( 0 === $cursor ) {
				boi_glossary_migrate_slugs( $hashes );
			}

			$batch = array_slice( $terms, $cursor, BOI_GLOSSARY_BATCH );

			$failed = isset( $progress['failed'] ) && BOI_GLOSSARY_VERSION === $progress['version'] ? (int) $progress['failed'] : 0;

			foreach ( $batch as $t ) {
				if ( ! boi_glossary_write_entry( $t, $parent, $author, $hashes ) ) {
					++$failed;
				}
			}

			$cursor += count( $batch );
			$passes  = isset( $progress['passes'] ) && BOI_GLOSSARY_VERSION === $progress['version'] ? (int) $progress['passes'] : 0;

			// Every entry was tried; if some failed, go round again (at most three times).
			if ( $cursor >= count( $terms ) && $failed && $passes < 3 ) {
				$cursor = 0;
				$failed = 0;
				++$passes;
			}

			update_option( 'boi_glossary_hashes', $hashes, false );
			update_option(
				'boi_glossary_progress',
				array(
					'version'  => BOI_GLOSSARY_VERSION,
					'done'     => $cursor,
					'failed'   => $failed,
					'passes'   => $passes,
					'complete' => $cursor >= count( $terms ) ? 1 : 0,
				),
				false
			);

			return $cursor < count( $terms );
		},
		true
	);

	if ( $next ) {
		if ( ! wp_next_scheduled( 'boi_glossary_continue' ) ) {
			wp_schedule_single_event( time() + 10, 'boi_glossary_continue' );
		}
	} else {
		delete_transient( 'boi_site_counts' );
	}
}
add_action( 'admin_init', 'boi_glossary_sync' );
add_action( 'after_switch_theme', 'boi_glossary_sync' );
add_action( 'boi_glossary_continue', 'boi_glossary_sync' );

/**
 * Fingerprint of what the theme writes for an entry: its content and excerpt.
 *
 * @param WP_Post $post Page.
 * @return string
 */
function boi_glossary_fingerprint( $post ) {
	return boi_content_fingerprint( $post->post_content . "\n" . $post->post_excerpt );
}

/** Only offer destinations readers can open without a password. */
function boi_glossary_public_link( $post ) {
	return $post && 'publish' === $post->post_status && empty( $post->post_password )
		&& ! boi_is_unlisted_anywhere( $post );
}

/**
 * A spelling merge is reversible. Never send these entries through the old
 * slug migration, which permanently deletes a duplicate. Wait until the
 * entire batch has finished and the destination holds the merged text.
 */
function boi_glossary_merge_rules() {
	$progress = get_option( 'boi_glossary_progress', array() );
	if ( BOI_GLOSSARY_VERSION !== ( $progress['version'] ?? '' ) || empty( $progress['complete'] ) || ! empty( $progress['failed'] ) ) {
		return array();
	}

	$rules  = array();
	$hashes = get_option( 'boi_glossary_hashes', array() );
	foreach ( boi_read_data( 'glossary-merges' ) as $old => $merge ) {
		$new    = $merge['target'];
		$term   = boi_glossary_term_by_slug( $new );
		$target = get_page_by_path( 'glossary/' . $new, OBJECT, array( 'page' ) );
		if ( ! $term || ! boi_glossary_public_link( $target ) || $term['title'] !== $target->post_title
			|| ( $hashes[ $new ] ?? '' ) !== boi_glossary_fingerprint( $target )
			|| $hashes[ $new ] !== boi_content_fingerprint( boi_glossary_content( $term ) . "\n" . $term['def'] ) ) {
			continue;
		}

		$source = get_page_by_path( 'glossary/' . $old, OBJECT, array( 'page' ) );
		if ( $source && ( ! in_array( $source->post_status, array( 'publish', 'draft' ), true )
			|| boi_is_unlisted_anywhere( $source ) || $source->post_title !== $merge['title'] || ! empty( $source->post_password )
			|| ( $hashes[ $old ] ?? '' ) !== boi_glossary_fingerprint( $source ) ) ) {
			continue;
		}

		$rules[] = array(
			'from'       => 'glossary/' . $old,
			'to'         => '/glossary/' . $new . '/',
			'comparison' => 'exact',
		);
	}
	return $rules;
}

/**
 * A successful Rank Math save must precede withdrawal of the old page.
 * Recheck the fingerprint in case an editor changed it during the save.
 */
function boi_glossary_archive_merge( $rule ) {
	$old   = substr( $rule['from'], strlen( 'glossary/' ) );
	$merge = boi_read_data( 'glossary-merges' )[ $old ] ?? null;
	if ( ! $merge || 'glossary/' . $old !== $rule['from'] || '/glossary/' . $merge['target'] . '/' !== $rule['to'] ) {
		return true;
	}
	$page = get_page_by_path( $rule['from'], OBJECT, array( 'page' ) );
	if ( ! $page || 'draft' === $page->post_status ) {
		return true;
	}
	if ( ! boi_glossary_public_link( $page ) || $page->post_title !== $merge['title']
		|| ( get_option( 'boi_glossary_hashes', array() )[ $old ] ?? '' ) !== boi_glossary_fingerprint( $page ) ) {
		return false;
	}
	$result = boi_update_post( array( 'ID' => $page->ID, 'post_status' => 'draft' ) );
	return $result && ! is_wp_error( $result );
}

/**
 * Entry slugs that have changed, old => current. A slug ending in -2 is the
 * suffix WordPress adds on a collision and never belongs in an address;
 * entries that carried one were merged into the entry they duplicated or
 * given their own name. Verse numbers are kept out of addresses too. The
 * fourteen "X, al-" entries of 1.116.0 were merged into the plain entry
 * for the same term.
 *
 * @return array
 */
function boi_glossary_retired_slugs() {
	return (array) apply_filters(
		'boi_glossary_retired_slugs',
		array(
			'abd-2'                            => 'abd',
			'ahmad-2'                          => 'ahmad',
			'bismi-allah-al-rahman-al-rahim-2' => 'bismi-allah-al-rahman-al-rahim',
			'hafiz-al-2'                       => 'hafeez-al',
			'mubarak-2'                        => 'mabruk',
			'domestic-discipline-quran-4-34'   => 'domestic-discipline',
			'al-uswah-al-hasanah'              => 'uswah-hasanah',
			'din-al'                           => 'din',
			'haqq-al'                          => 'haqq',
			'hudud-al'                         => 'hudud',
			'ijma-al'                          => 'ijma',
			'ijtihad-al'                       => 'ijtihad',
			'kitab-al'                         => 'kitab',
			'qisas-al'                         => 'qisas',
			'qiyas-al'                         => 'qiyas',
			'sahih-al'                         => 'sahih',
			'sunnah-al'                        => 'sunnah',
			'tanzil-al'                        => 'tanzil',
			'usul-al-fiqh'                     => 'usul-fiqh',
			'wahy-al'                          => 'wahy',
		)
	);
}

/**
 * Retires the old slugs for good: a renamed entry's page keeps its identity
 * and takes the new slug and title; a merged duplicate is deleted outright
 * once the entry it duplicated has its own page, whatever its status, along
 * with any copy already in the trash. No page is left under a suffixed
 * address. The old addresses answer with a 301 from Rank Math to the entry that replaced
 * them (inc/renamed-slugs.php).
 *
 * @param array $hashes Fingerprints by slug, updated in place.
 * @return void
 */
function boi_glossary_migrate_slugs( &$hashes ) {
	foreach ( boi_glossary_retired_slugs() as $old => $new ) {
		$page    = get_page_by_path( 'glossary/' . $old, OBJECT, 'page' );
		$current = get_page_by_path( 'glossary/' . $new, OBJECT, 'page' );

		// Trashing a page renames its slug to <slug>__trashed, so a duplicate
		// trashed by an earlier release is found under that name.
		$trashed = get_page_by_path( 'glossary/' . $old . '__trashed', OBJECT, 'page' );

		if ( $trashed ) {
			wp_delete_post( $trashed->ID, true );
		}

		// A page renamed by an earlier release still carries the old-slug note
		// WordPress keeps for its own redirect; inc/renamed-slugs.php redirects.
		if ( $current ) {
			delete_post_meta( $current->ID, '_wp_old_slug', $old );
		}

		if ( ! $page ) {
			continue;
		}

		if ( 'trash' === $page->post_status || ( $current && 'trash' !== $current->post_status ) ) {
			wp_delete_post( $page->ID, true );
			unset( $hashes[ $old ] );
			continue;
		}

		$term = boi_glossary_term_by_slug( $new );

		boi_update_post(
			array(
				'ID'         => $page->ID,
				'post_name'  => $new,
				'post_title' => $term ? $term['title'] : $page->post_title,
			)
		);

		// WordPress notes the old slug on a rename so it can redirect it later;
		// inc/renamed-slugs.php redirects instead, so the note goes.
		delete_post_meta( $page->ID, '_wp_old_slug' );

		if ( isset( $hashes[ $old ] ) ) {
			$hashes[ $new ] = boi_glossary_fingerprint( get_post( $page->ID ) );
			unset( $hashes[ $old ] );
		}
	}
}

/**
 * Creates one entry, or refreshes it while it is exactly as the theme wrote it.
 *
 * @param array   $t      Entry.
 * @param WP_Post $parent Glossary page.
 * @param int     $author Author for new pages.
 * @param array   $hashes Recorded content fingerprints, updated in place.
 * @return bool False when the page could not be created.
 */
function boi_glossary_write_entry( $t, $parent, $author, &$hashes ) {
	$content = boi_glossary_content( $t );
	$page    = get_page_by_path( 'glossary/' . $t['slug'], OBJECT, 'page' );

	if ( $page && 'trash' === $page->post_status ) {
		return true; // The owner removed it; do not bring it back.
	}

	if ( ! $page ) {
		$id = boi_insert_post(
			array(
				'post_title'   => $t['title'],
				'post_name'    => $t['slug'],
				'post_parent'  => $parent->ID,
				'post_content' => $content,
				'post_excerpt' => $t['def'],
				'post_status'  => 'publish',
				'post_author'  => $author,
				'post_type'    => 'page',
			)
		);

		if ( $id && ! is_wp_error( $id ) ) {
			$hashes[ $t['slug'] ] = boi_glossary_fingerprint( get_post( $id ) );
			boi_glossary_meta( $id, $t );
			return true;
		}

		return false;
	}

	// Refresh only an entry still exactly as the theme last wrote it.
	$current = boi_glossary_fingerprint( $page );

	if ( isset( $hashes[ $t['slug'] ] ) && $hashes[ $t['slug'] ] === $current && boi_content_fingerprint( $content . "\n" . $t['def'] ) !== $current ) {
		$updated = boi_update_post(
			array(
				'ID'           => $page->ID,
				'post_content' => $content,
				'post_excerpt' => $t['def'],
			)
		);
		if ( ! $updated || is_wp_error( $updated ) ) {
			return false;
		}
		$hashes[ $t['slug'] ] = boi_glossary_fingerprint( get_post( $page->ID ) );
	}

	boi_glossary_meta( $page->ID, $t );

	return true;
}

/**
 * Keeps the index's data about an entry: its script, kind and other names.
 *
 * @param int   $id Page identifier.
 * @param array $t  Entry.
 * @return void
 */
function boi_glossary_meta( $id, $t ) {
	update_post_meta( $id, '_boi_term_ar', isset( $t['ar'] ) ? $t['ar'] : '' );
	update_post_meta( $id, '_boi_term_type', isset( $t['type'] ) ? $t['type'] : 'term' );
	update_post_meta( $id, '_boi_term_aliases', isset( $t['aliases'] ) ? array_values( (array) $t['aliases'] ) : array() );
}

/**
 * Registers the two dynamic blocks.
 *
 * @return void
 */
function boi_glossary_register_blocks() {
	register_block_type( 'bestofislam/glossary-index', array( 'render_callback' => 'boi_render_glossary_index' ) );
	register_block_type( 'bestofislam/glossary-bar', array( 'render_callback' => 'boi_render_glossary_bar' ) );
	register_block_type( 'bestofislam/term-hero', array( 'render_callback' => 'boi_render_term_hero' ) );
	register_block_type(
		'bestofislam/term-related',
		array(
			'render_callback' => 'boi_render_term_related',
			'attributes'      => array(
				'terms'    => array(
					'type'    => 'array',
					'default' => array(),
				),
				'articles' => array(
					'type'    => 'array',
					'default' => array(),
				),
			),
		)
	);
}
add_action( 'init', 'boi_glossary_register_blocks' );

/**
 * The glossary's entries, in title order.
 *
 * @return WP_Post[]
 */
function boi_glossary_entries() {
	$parent = boi_glossary_parent();

	if ( ! $parent ) {
		return array();
	}

	$exclude = function_exists( 'boi_unlist_enabled' ) && boi_unlist_enabled() ? boi_unlisted_ids() : array();

	$pages = get_pages(
		array(
			'parent'       => $parent->ID,
			'hierarchical' => 0,
			'post_status'  => 'publish',
			'sort_column' => 'post_title',
			'sort_order'  => 'ASC',
			'exclude'     => $exclude,
		)
	);
	return array_values( array_filter( $pages, 'boi_glossary_public_link' ) );
}

/**
 * The index letter for a title.
 *
 * @param string $title Title.
 * @return string A to Z, or #.
 */
function boi_glossary_letter( $title ) {
	$plain = strtoupper( substr( remove_accents( boi_glossary_sort_key( $title ) ), 0, 1 ) );

	return preg_match( '/^[A-Z]$/', $plain ) ? $plain : '#';
}

/**
 * A title with its leading apostrophe, ayn and hamza marks removed, so that
 * 'Abd and Abd are filed and sorted together.
 *
 * @param string $title Title.
 * @return string
 */
function boi_glossary_sort_key( $title ) {
	return preg_replace( '/^[\x{02BF}\x{02BE}\x{2018}\x{2019}\x{0027}`\s]+/u', '', html_entity_decode( wp_strip_all_tags( (string) $title ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * The index rows grouped by letter. An entry known by other names can also be
 * listed under each of them, which the search uses; the index itself shows
 * only the entries, with their other names beneath.
 *
 * @param bool $with_aliases Whether to include a row for each other name.
 * @return array[] Letter => rows; each row has name, entry and alias.
 */
function boi_glossary_groups( $with_aliases = false ) {
	static $cache = array();

	$key = $with_aliases ? 'all' : 'entries';

	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}

	$rows = array();

	foreach ( boi_glossary_entries() as $entry ) {
		$rows[] = array(
			'name'  => get_the_title( $entry ),
			'entry' => $entry,
			'alias' => false,
		);

		if ( ! $with_aliases ) {
			continue;
		}

		foreach ( boi_glossary_aliases( $entry ) as $alias ) {
			$rows[] = array(
				'name'  => $alias,
				'entry' => $entry,
				'alias' => true,
			);
		}
	}

	usort(
		$rows,
		function ( $a, $b ) {
			return strnatcasecmp( remove_accents( boi_glossary_sort_key( $a['name'] ) ), remove_accents( boi_glossary_sort_key( $b['name'] ) ) );
		}
	);

	$groups = array();

	foreach ( $rows as $row ) {
		$groups[ boi_glossary_letter( $row['name'] ) ][] = $row;
	}

	ksort( $groups );
	$cache[ $key ] = $groups;

	return $groups;
}

/**
 * The other names of an entry.
 *
 * @param WP_Post $entry Entry.
 * @return string[]
 */
function boi_glossary_aliases( $entry ) {
	$out = array();

	foreach ( (array) get_post_meta( $entry->ID, '_boi_term_aliases', true ) as $alias ) {
		$alias = trim( (string) $alias );

		if ( '' !== $alias ) {
			$out[] = $alias;
		}
	}

	return $out;
}

/**
 * The photographs used on the Glossary: one for the index and one for each
 * kind of entry. Credits live in inc/glossary-images.json.
 *
 * @return array Key (hero, or a kind from boi_glossary_types()) => image.
 */
function boi_glossary_images() {
	static $data = null;

	if ( null === $data ) {
		$raw  = file_exists( BOI_DIR . '/inc/glossary-images.json' ) ? file_get_contents( BOI_DIR . '/inc/glossary-images.json' ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
		$data = json_decode( (string) $raw, true );
		$data = is_array( $data ) ? $data : array();
	}

	return $data;
}

/**
 * One Glossary photograph with its address.
 *
 * @param string $key `hero`, or a kind of entry (its first photograph).
 * @return array|null
 */
function boi_glossary_image( $key ) {
	$all = boi_glossary_images();

	if ( 'hero' === $key ) {
		$image = isset( $all['hero'] ) ? $all['hero'] : null;
	} else {
		$image = ! empty( $all['kinds'][ $key ][0] ) ? $all['kinds'][ $key ][0] : null;
	}

	return $image ? boi_glossary_image_url( $image ) : null;
}

/**
 * The photograph for an entry: its own portrait when the entry carries one,
 * otherwise one of several stock photos for its kind, chosen from its address
 * so that an entry always shows the same one and neighbours differ.
 *
 * @param string $kind Kind of entry.
 * @param string $slug Entry slug.
 * @return array|null
 */
function boi_glossary_entry_image( $kind, $slug ) {
	$portrait = boi_glossary_entry_portrait( $slug );

	if ( $portrait ) {
		return boi_glossary_image_url( $portrait );
	}

	$all  = boi_glossary_images();
	$term = isset( $all['kinds']['term'] ) ? $all['kinds']['term'] : array();
	$pool = ! empty( $all['kinds'][ $kind ] ) ? $all['kinds'][ $kind ] : $term;

	// The kinds added in 1.90.0 have one photograph each, for their tile; their
	// entries draw on it and on the Term photographs, so neighbours still differ.
	if ( count( $pool ) < 2 && 'term' !== $kind ) {
		$pool = array_merge( $pool, $term );
	}

	if ( empty( $pool ) ) {
		return null;
	}

	return boi_glossary_image_url( $pool[ (int) sprintf( '%u', crc32( $slug ) ) % count( $pool ) ] );
}

/**
 * An entry's own portrait, when its record in inc/glossary-data/ carries a
 * "portrait" field, rather than a photo drawn from the shared stock pool for
 * its kind. Used for a named individual whose own likeness is on file, and
 * for a place, a building, a book or an event with a photograph of its own,
 * each with a verified source and licence.
 *
 * @param string $slug Entry slug.
 * @return array|null Record shaped like a boi_glossary_images() pool entry
 *                     (file, alt, artist, licence, source, width, height), or
 *                     null when the entry has none.
 */
function boi_glossary_entry_portrait( $slug ) {
	$term = boi_glossary_term_by_slug( $slug );

	return ( $term && ! empty( $term['portrait'] ) && ! empty( $term['portrait']['file'] ) ) ? $term['portrait'] : null;
}

/**
 * An entry's raw data record, by slug.
 *
 * @param string $slug Entry slug.
 * @return array|null
 */
function boi_glossary_term_by_slug( $slug ) {
	static $by_slug = null;

	if ( null === $by_slug ) {
		$by_slug = array();
		foreach ( boi_glossary_terms() as $term ) {
			if ( ! empty( $term['slug'] ) ) {
				$by_slug[ $term['slug'] ] = $term;
			}
		}
	}

	return isset( $by_slug[ $slug ] ) ? $by_slug[ $slug ] : null;
}

/**
 * The Arabic epithet that follows a name: the blessing on the Prophet, the
 * peace on the other prophets, the "may God be pleased with" on the
 * Companions. An entry carries it in its "epithet" field; "epithet_rubric"
 * sets it in red ink, after the manuscript convention.
 *
 * @param array|null $t    Entry.
 * @param bool       $lead Whether to lead with a non-breaking space, so the
 *                         epithet stays on the same line as the name.
 * @return string Markup, or '' when the entry has no epithet.
 */
function boi_glossary_epithet_html( $t, $lead = true ) {
	if ( ! is_array( $t ) || empty( $t['epithet'] ) || ! is_string( $t['epithet'] ) ) {
		return '';
	}

	$class = 'boi-epithet' . ( ! empty( $t['epithet_rubric'] ) ? ' boi-epithet--rubric' : '' );

	return ( $lead ? '&nbsp;' : '' ) . '<span class="' . esc_attr( $class ) . '" lang="ar" dir="rtl">' . esc_html( $t['epithet'] ) . '</span>';
}

/**
 * Adds the address to a photograph's record.
 *
 * @param array $image Record from inc/glossary-images.json.
 * @return array|null
 */
function boi_glossary_image_url( $image ) {
	if ( empty( $image['file'] ) ) {
		return null;
	}

	$image['url'] = BOI_URI . '/assets/images/glossary/' . rawurlencode( $image['file'] );

	return $image;
}

/**
 * A photograph's credit line.
 *
 * @param array $image Image from boi_glossary_image().
 * @return string
 */
function boi_glossary_credit( $image ) {
	return sprintf(
		/* translators: 1: photographer, 2: licence name. */
		esc_html__( 'Photo: %1$s, %2$s', 'bestofislam' ),
		'<a href="' . esc_url( $image['source'] ) . '" rel="noopener">' . esc_html( $image['artist'] ) . '</a>',
		esc_html( $image['licence'] )
	);
}

/**
 * The anchor identifier for a letter group.
 *
 * @param string $letter A to Z, or #.
 * @return string
 */
function boi_glossary_letter_id( $letter ) {
	return 'letter-' . ( '#' === $letter ? 'other' : strtolower( $letter ) );
}

/**
 * The letter in a URL: "a" to "z", or "other" for the entries filed under #.
 *
 * @param string $letter A to Z, or #.
 * @return string
 */
function boi_glossary_letter_slug( $letter ) {
	return '#' === $letter ? 'other' : strtolower( $letter );
}

/**
 * The address of the page that lists one letter. A query argument, not a
 * rewrite rule, so the pages work the moment the theme is updated, with no
 * rules to flush.
 *
 * @param string $letter A to Z, or #.
 * @return string
 */
function boi_glossary_letter_url( $letter ) {
	$parent = boi_glossary_parent();
	$base   = $parent ? get_permalink( $parent ) : home_url( '/glossary/' );

	return add_query_arg( 'letter', boi_glossary_letter_slug( $letter ), $base );
}

/**
 * Lets WordPress read the letter argument.
 *
 * @param string[] $vars Public query variables.
 * @return string[]
 */
function boi_glossary_query_vars( $vars ) {
	$vars[] = 'letter';

	return $vars;
}
add_filter( 'query_vars', 'boi_glossary_query_vars' );

/**
 * The letter the Glossary page is showing, or an empty string on the root
 * page, on an entry, or for a letter with no entries.
 *
 * @return string A to Z, #, or ''.
 */
function boi_glossary_current_letter() {
	if ( ! boi_is_glossary_page() ) {
		return '';
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || $post->post_parent ) {
		return '';
	}

	$slug   = strtolower( sanitize_key( (string) get_query_var( 'letter' ) ) );
	$letter = 'other' === $slug ? '#' : strtoupper( $slug );

	if ( ! preg_match( '/^([A-Z]|#)$/', $letter ) ) {
		return '';
	}

	$groups = boi_glossary_groups();

	return isset( $groups[ $letter ] ) ? $letter : '';
}

/**
 * The canonical address of a letter page is the letter page itself, so each
 * one can be indexed; the root page keeps its own.
 *
 * @param string $url Canonical URL.
 * @return string
 */
function boi_glossary_canonical( $url ) {
	$letter = boi_glossary_current_letter();

	return '' !== $letter ? boi_glossary_letter_url( $letter ) : $url;
}
add_filter( 'get_canonical_url', 'boi_glossary_canonical' );
add_filter( 'rank_math/frontend/canonical', 'boi_glossary_canonical', 20 );

/**
 * The name of a letter as shown in titles: "A", or "other characters".
 *
 * @param string $letter A to Z, or #.
 * @return string
 */
function boi_glossary_letter_label( $letter ) {
	return '#' === $letter ? __( 'other characters', 'bestofislam' ) : $letter;
}

/**
 * The title of a letter page, for the title tag and the schema.
 *
 * @param string $letter A to Z, or #.
 * @return string
 */
function boi_glossary_letter_title( $letter ) {
	return '#' === $letter
		? __( 'Islamic glossary: other characters', 'bestofislam' )
		/* translators: %s: a letter. */
		: sprintf( __( 'Islamic terms starting with %s', 'bestofislam' ), $letter );
}

/**
 * The description of a letter page: its count and its first names.
 *
 * @param string $letter A to Z, or #.
 * @return string
 */
function boi_glossary_letter_description( $letter ) {
	$groups = boi_glossary_groups();
	$rows   = $groups[ $letter ];
	$count  = count( $rows );

	// As many of the first names as fit in 155 characters, at most three.
	for ( $take = 3; $take >= 0; $take-- ) {
		$names = array();

		foreach ( array_slice( $rows, 0, $take ) as $row ) {
			$names[] = html_entity_decode( wp_strip_all_tags( $row['name'] ), ENT_QUOTES, 'UTF-8' );
		}

		$text = $names
			? sprintf(
				/* translators: 1: number of entries, 2: a letter, 3: names. */
				__( '%1$s Islamic terms and people under %2$s in the Best of Islam glossary, from %3$s on. Read each meaning now.', 'bestofislam' ),
				number_format_i18n( $count ),
				boi_glossary_letter_label( $letter ),
				implode( '; ', $names )
			)
			: sprintf(
				/* translators: 1: number of entries, 2: a letter. */
				__( '%1$s Islamic terms and people under %2$s in the Best of Islam glossary, each explained from the sources. Read each meaning now.', 'bestofislam' ),
				number_format_i18n( $count ),
				boi_glossary_letter_label( $letter )
			);

		if ( mb_strlen( $text ) <= 155 ) {
			return $text;
		}
	}

	return $text;
}

/**
 * Renders the index: a photograph, tiles for each kind of entry that filter
 * the list, then the entries as cards, a group for each letter. The tiles are
 * enabled by assets/js/glossary.js; without it the page is the plain list and
 * the letter links in the bar are anchors.
 *
 * @return string
 */
function boi_render_glossary_index() {
	$groups = boi_glossary_groups();

	if ( empty( $groups ) ) {
		return '';
	}

	$current = boi_glossary_current_letter();

	if ( '' === $current ) {
		return boi_render_glossary_directory( $groups );
	}

	$groups = array( $current => $groups[ $current ] );
	$types  = boi_glossary_types();
	$counts = array();
	$total  = 0;
	$body   = '';

	// Two parts, each with its own A to Z: terms first, then people.
	$people_types = array( 'person', 'prophet' );
	$parts        = array( 'terms' => array(), 'people' => array() );

	foreach ( $groups as $letter => $items ) {
		foreach ( $items as $row ) {
			$t = (string) get_post_meta( $row['entry']->ID, '_boi_term_type', true );
			$parts[ in_array( $t, $people_types, true ) ? 'people' : 'terms' ][ $letter ][] = $row;
		}
	}

	$part_titles = array(
		'terms'  => __( 'Terms', 'bestofislam' ),
		'people' => __( 'People', 'bestofislam' ),
	);

	foreach ( $parts as $part => $part_groups ) {
		if ( ! $part_groups ) {
			continue;
		}

		$body .= boi_add_heading_icon( sprintf( '<h2 class="boi-glossary__part" id="glossary-%1$s">%2$s</h2>', esc_attr( $part ), esc_html( $part_titles[ $part ] ) ) );

	foreach ( $part_groups as $letter => $items ) {
		$letter_id = boi_glossary_letter_id( $letter );
		$id        = 'terms' === $part ? $letter_id : 'people-' . $letter_id;
		$list      = '';
		$n         = 0;

		foreach ( $items as $row ) {
			$entry = $row['entry'];
			$type  = (string) get_post_meta( $entry->ID, '_boi_term_type', true );
			$type  = isset( $types[ $type ] ) ? $type : 'term';

			++$n;
			++$total;
			$counts[ $type ] = isset( $counts[ $type ] ) ? $counts[ $type ] + 1 : 1;

			$ar      = (string) get_post_meta( $entry->ID, '_boi_term_ar', true );
			$data    = boi_glossary_term_by_slug( $entry->post_name );
			$ar_cls  = ! empty( $data['quran_ref'] ) ? 'boi-glossary__ar boi-glossary__ar--quran' : 'boi-glossary__ar';
			$kind    = 'term' !== $type ? '<span class="boi-glossary__type">' . esc_html( $types[ $type ] ) . '</span>' : '';
			$aliases = array_slice( boi_glossary_aliases( $entry ), 0, 3 );
			$aka     = $aliases ? '<span class="boi-glossary__aka">' . esc_html( sprintf( /* translators: %s: other names. */ __( 'Also: %s', 'bestofislam' ), implode( ', ', $aliases ) ) ) . '</span>' : '';

			$thumb = boi_glossary_entry_image( $type, $entry->post_name );
			$img   = $thumb ? '<img class="boi-glossary__thumb" src="' . esc_url( $thumb['url'] ) . '" alt="" width="' . (int) $thumb['width'] . '" height="' . (int) $thumb['height'] . '" loading="lazy" decoding="async">' : '';

			$long  = mb_strlen( $ar ) > 14 ? ' has-long-ar' : '';
			$list .= sprintf(
				'<li class="boi-glossary__item' . $long . '" data-type="%1$s">' . $img . '%2$s<a class="boi-glossary__term" href="%3$s">%4$s</a>%5$s%6$s<p class="boi-glossary__def">%7$s</p></li>',
				esc_attr( $type ),
				$kind,
				esc_url( get_permalink( $entry ) ),
				esc_html( get_the_title( $entry ) ),
				'' !== $ar ? '<span class="' . $ar_cls . '" lang="ar" dir="rtl">' . esc_html( $ar ) . '</span>' : '',
				$aka,
				wp_kses( $entry->post_excerpt, array( 'em' => array() ) )
			);
		}

		$body .= sprintf(
			'<section class="boi-glossary__group" id="%1$s" data-letter="%6$s" aria-labelledby="%1$s-h"><h3 class="boi-glossary__letter" id="%1$s-h">%2$s<span class="boi-glossary__n">%3$s</span><a class="boi-glossary__top" href="#top">%4$s</a></h3><ul class="boi-glossary__list">%5$s</ul></section>',
			esc_attr( $id ),
			esc_html( $letter ),
			esc_html( number_format_i18n( $n ) ),
			esc_html__( 'Back to top', 'bestofislam' ),
			$list,
			esc_attr( $letter_id )
		);
	}
	}

	$tile = function ( $slug, $label, $count, $image, $active ) {
		return sprintf(
			'<button type="button" class="boi-chip boi-kind%1$s" data-type="%2$s" aria-pressed="%3$s">%4$s<span class="boi-kind__label">%5$s</span><span class="boi-kind__n">%6$s</span></button>',
			$active ? ' is-active' : '',
			esc_attr( $slug ),
			$active ? 'true' : 'false',
			$image ? '<img class="boi-kind__img" src="' . esc_url( $image['url'] ) . '" alt="" width="' . (int) $image['width'] . '" height="' . (int) $image['height'] . '" loading="lazy" decoding="async">' : '',
			esc_html( $label ),
			esc_html( number_format_i18n( $count ) )
		);
	};

	$tiles = $tile( '', __( 'All', 'bestofislam' ), $total, boi_glossary_image( 'hero' ), true );

	foreach ( $types as $slug => $label ) {
		if ( ! empty( $counts[ $slug ] ) ) {
			$tiles .= $tile( $slug, $label, $counts[ $slug ], boi_glossary_image( $slug ), false );
		}
	}

	$letters = array_keys( boi_glossary_groups() );
	$at      = array_search( $current, $letters, true );
	$prev    = $at > 0 ? $letters[ $at - 1 ] : '';
	$next    = $at < count( $letters ) - 1 ? $letters[ $at + 1 ] : '';
	$label   = boi_glossary_letter_label( $current );

	$lead = '<p class="boi-glossary__lead">' . sprintf(
		/* translators: 1: number of entries, 2: a letter, 3: link to every letter. */
		esc_html__( '%1$s under %2$s. %3$s', 'bestofislam' ),
		esc_html( sprintf( /* translators: %s: number of entries. */ _n( '%s entry', '%s entries', $total, 'bestofislam' ), number_format_i18n( $total ) ) ),
		esc_html( $label ),
		'<a href="' . esc_url( get_permalink( boi_glossary_parent() ) ) . '">' . esc_html__( 'See every letter', 'bestofislam' ) . '</a>'
	) . '</p>';

	$pager = '<nav class="boi-gpager" aria-label="' . esc_attr__( 'Other letters', 'bestofislam' ) . '">'
		. ( '' !== $prev ? '<a class="boi-gpager__prev" href="' . esc_url( boi_glossary_letter_url( $prev ) ) . '" rel="prev"><span class="boi-gpager__label">' . esc_html__( 'Previous letter', 'bestofislam' ) . '</span><span class="boi-gpager__letter">' . esc_html( $prev ) . '</span></a>' : '<span></span>' )
		. '<a class="boi-gpager__all" href="' . esc_url( get_permalink( boi_glossary_parent() ) ) . '">' . esc_html__( 'All letters', 'bestofislam' ) . '</a>'
		. ( '' !== $next ? '<a class="boi-gpager__next" href="' . esc_url( boi_glossary_letter_url( $next ) ) . '" rel="next"><span class="boi-gpager__label">' . esc_html__( 'Next letter', 'bestofislam' ) . '</span><span class="boi-gpager__letter">' . esc_html( $next ) . '</span></a>' : '<span></span>' )
		. '</nav>';

	return sprintf(
		'%1$s<div class="boi-glossary" id="boi-glossary-list" data-total="%2$d" data-letter="%8$s"><div class="boi-glossary__tools" hidden><div class="boi-glossary__types" role="group" aria-label="%3$s">%4$s</div><p class="boi-glossary__count" role="status" aria-live="polite"></p></div>%5$s<p class="boi-glossary__empty" hidden>%6$s</p></div>%7$s',
		$lead, // phpcs:ignore WordPress.Security.EscapeOutput
		(int) $total,
		esc_attr__( 'Filter by kind', 'bestofislam' ),
		$tiles, // phpcs:ignore WordPress.Security.EscapeOutput
		$body, // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html__( 'Nothing of this kind under this letter.', 'bestofislam' ),
		$pager, // phpcs:ignore WordPress.Security.EscapeOutput
		esc_attr( boi_glossary_letter_id( $current ) )
	);
}

/**
 * Renders the root of the Glossary: the note on its basis, then a card for
 * each letter with its count and the first few names, each linking to the
 * page for that letter. Listing all the entries on one page made it more
 * than a megabyte.
 *
 * @param array[] $groups Letter => rows, from boi_glossary_groups().
 * @return string
 */
function boi_render_glossary_directory( $groups ) {
	$people_types = array( 'person', 'prophet' );
	$cards        = '';
	$total        = 0;

	foreach ( $groups as $letter => $items ) {
		$terms  = 0;
		$people = 0;
		$names  = array();

		foreach ( $items as $row ) {
			$t = (string) get_post_meta( $row['entry']->ID, '_boi_term_type', true );

			if ( in_array( $t, $people_types, true ) ) {
				++$people;
			} else {
				++$terms;
				if ( count( $names ) < 4 ) {
					$names[] = html_entity_decode( wp_strip_all_tags( $row['name'] ), ENT_QUOTES, 'UTF-8' );
				}
			}
		}

		$total += count( $items );
		$parts  = array();

		if ( $terms ) {
			/* translators: %s: number of terms. */
			$parts[] = sprintf( _n( '%s term', '%s terms', $terms, 'bestofislam' ), number_format_i18n( $terms ) );
		}

		if ( $people ) {
			/* translators: %s: number of people. */
			$parts[] = sprintf( _n( '%s person', '%s people', $people, 'bestofislam' ), number_format_i18n( $people ) );
		}

		$cards .= sprintf(
			'<li class="boi-gdir__item"><a class="boi-gdir__link" href="%1$s" aria-label="%2$s"><span class="boi-gdir__letter" aria-hidden="true">%3$s</span><span class="boi-gdir__n">%4$s</span><span class="boi-gdir__eg">%5$s</span></a></li>',
			esc_url( boi_glossary_letter_url( $letter ) ),
			esc_attr( sprintf( /* translators: 1: a letter, 2: counts. */ __( 'Entries under %1$s: %2$s', 'bestofislam' ), boi_glossary_letter_label( $letter ), implode( ', ', $parts ) ) ),
			esc_html( $letter ),
			esc_html( implode( ', ', $parts ) ),
			esc_html( $names ? implode( ' · ', $names ) . ' …' : '' )
		);
	}

	$intro = '<p class="boi-glossary__basis">' . sprintf(
		/* translators: %s: the scholar's name, linked to his entry. */
		esc_html__( 'The terms and their Arabic forms follow the lists in %s\'s Toward Islamic English. Each definition is restated here, with the source of the term given on its page.', 'bestofislam' ),
		boi_glossary_faruqi_name() // phpcs:ignore WordPress.Security.EscapeOutput
	) . '</p>';

	return sprintf(
		'%1$s<nav class="boi-gdir" aria-labelledby="boi-gdir-h"><h2 class="boi-gdir__title" id="boi-gdir-h">%2$s</h2><p class="boi-gdir__total">%3$s</p><ul class="boi-gdir__list">%4$s</ul></nav>',
		$intro, // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html__( 'Browse by letter', 'bestofislam' ),
		esc_html( sprintf( /* translators: %s: number of entries. */ __( '%s entries, terms and people together. Or find one with the search box above.', 'bestofislam' ), number_format_i18n( $total ) ) ),
		$cards // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/**
 * Renders the Glossary bar shown on the Glossary and every entry: a way back
 * to the index, a search box that finds a term as you type, and the letters.
 * The terms for the search come from a REST route the first time the box is
 * used, so the list of every name is not part of each page.
 *
 * @return string
 */
function boi_render_glossary_bar() {
	$groups = boi_glossary_groups();

	if ( empty( $groups ) ) {
		return '';
	}

	$base = home_url( '/glossary/' );
	$az   = '';

	$current = boi_glossary_current_letter();

	foreach ( $groups as $letter => $items ) {
		$id  = boi_glossary_letter_id( $letter );
		$n   = count( $items );
		$on  = $letter === $current;
		$az .= sprintf( '<li><a href="%1$s" data-letter="%2$s" title="%3$s"%5$s>%4$s</a></li>', esc_url( boi_glossary_letter_url( $letter ) ), esc_attr( $id ), esc_attr( sprintf( /* translators: %d: number of entries. */ _n( '%d entry', '%d entries', $n, 'bestofislam' ), $n ) ), esc_html( $letter ), $on ? ' class="is-active" aria-current="page"' : '' );
	}

	// The box is a combobox over the suggestions list on every page.
	$input_aria = 'role="combobox" aria-autocomplete="list" aria-controls="boi-gresults" aria-expanded="false"';

	return sprintf(
		'<div class="boi-gbar" role="region" aria-label="%8$s" data-index="%1$s" data-terms="%6$s"><div class="boi-gbar__inner"><a class="boi-gbar__brand" href="%1$s">%2$s</a><div class="boi-gbar__search" role="search"><label class="screen-reader-text" for="boi-gq">%3$s</label><input id="boi-gq" type="search" placeholder="%3$s" autocomplete="off" spellcheck="false" %7$s><ul id="boi-gresults" class="boi-gbar__results" role="listbox" hidden></ul></div><nav class="boi-gbar__az" aria-label="%4$s"><ul>%5$s</ul></nav></div></div>',
		esc_url( $base ),
		esc_html__( 'Glossary', 'bestofislam' ),
		esc_attr__( 'Find a term', 'bestofislam' ),
		esc_attr__( 'Jump to a letter', 'bestofislam' ),
		$az,
		esc_url( add_query_arg( 'v', boi_glossary_terms_version(), rest_url( 'bestofislam/v1/glossary-terms' ) ) ),
		$input_aria,
		esc_attr__( 'Glossary tools', 'bestofislam' )
	);
}

/**
 * A short fingerprint of the entries, so a browser fetches the list of names
 * again only after the Glossary changes.
 *
 * @return string
 */
function boi_glossary_terms_version() {
	$latest = '';

	foreach ( boi_glossary_entries() as $entry ) {
		$latest = max( $latest, (string) $entry->post_modified_gmt );
	}

	return substr( md5( count( boi_glossary_entries() ) . '|' . $latest . '|' . wp_get_theme()->get( 'Version' ) ), 0, 10 );
}

/**
 * Every name the search box can find, each entry under its title and under
 * each of its other names.
 *
 * @return array[] Rows of n (name), u (URL), t (kind), s (the title an other
 *                 name points to).
 */
function boi_glossary_terms_data() {
	$key  = 'boi_gterms_' . boi_glossary_terms_version();
	$data = get_transient( $key );

	if ( is_array( $data ) ) {
		return $data;
	}

	$types = boi_glossary_types();
	$data  = array();

	foreach ( boi_glossary_groups( true ) as $items ) {
		foreach ( $items as $row ) {
			$entry  = $row['entry'];
			$type   = (string) get_post_meta( $entry->ID, '_boi_term_type', true );
			$data[] = array(
				'n' => html_entity_decode( wp_strip_all_tags( $row['name'] ), ENT_QUOTES, 'UTF-8' ),
				'u' => get_permalink( $entry ),
				't' => ( isset( $types[ $type ] ) && 'term' !== $type ) ? $types[ $type ] : '',
				's' => $row['alias'] ? html_entity_decode( wp_strip_all_tags( get_the_title( $entry ) ), ENT_QUOTES, 'UTF-8' ) : '',
			);
		}
	}

	set_transient( $key, $data, WEEK_IN_SECONDS );

	return $data;
}

/**
 * Registers the read-only route that serves the names to the search box.
 *
 * @return void
 */
function boi_glossary_register_terms_route() {
	register_rest_route(
		'bestofislam/v1',
		'/glossary-terms',
		array(
			'methods'             => 'GET',
			'callback'            => 'boi_glossary_terms_response',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'boi_glossary_register_terms_route' );

/**
 * The names as JSON, cacheable for a day; the version in the URL changes
 * when the Glossary does.
 *
 * @return WP_REST_Response
 */
function boi_glossary_terms_response() {
	$response = new WP_REST_Response( boi_glossary_terms_data() );
	$response->header( 'Cache-Control', 'public, max-age=86400' );

	return $response;
}

/**
 * Renders the photograph at the head of an entry, chosen by its kind.
 *
 * @return string
 */
function boi_render_term_hero() {
	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || ! $post->post_parent || ! boi_is_glossary_page() ) {
		return '';
	}

	$type  = (string) get_post_meta( $post->ID, '_boi_term_type', true );
	$image = boi_glossary_entry_image( isset( boi_glossary_types()[ $type ] ) ? $type : 'term', $post->post_name );

	if ( ! $image ) {
		return '';
	}

	// A person's own portrait keeps its proportions; the stock photos and an
	// entry's own photograph of a place, a book or a building are cut to a
	// banner, which would crop a face to its chin.
	$class = ( 'person' === $type && boi_glossary_entry_portrait( $post->post_name ) ) ? 'boi-term-hero alignwide boi-term-hero--portrait' : 'boi-term-hero alignwide';

	return '<figure class="' . esc_attr( $class ) . '"><img src="' . esc_url( $image['url'] ) . '" alt="" width="' . (int) $image['width'] . '" height="' . (int) $image['height'] . '" decoding="async"><figcaption>' . boi_glossary_credit( $image ) . '</figcaption></figure>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * The entries either side of this one in the index, for the pager.
 *
 * @param int $id Page identifier.
 * @return string
 */
function boi_glossary_pager( $id ) {
	$entries = boi_glossary_entries();
	$at      = null;

	foreach ( $entries as $i => $entry ) {
		if ( (int) $entry->ID === (int) $id ) {
			$at = $i;
			break;
		}
	}

	if ( null === $at ) {
		return '';
	}

	$link = function ( $entry, $dir, $label ) {
		return sprintf(
			'<a class="boi-term__%1$s" href="%2$s" rel="%1$s"><span>%3$s</span>%4$s</a>',
			esc_attr( $dir ),
			esc_url( get_permalink( $entry ) ),
			esc_html( $label ),
			esc_html( get_the_title( $entry ) )
		);
	};

	$prev = isset( $entries[ $at - 1 ] ) ? $link( $entries[ $at - 1 ], 'prev', __( 'Previous term', 'bestofislam' ) ) : '<span></span>';
	$next = isset( $entries[ $at + 1 ] ) ? $link( $entries[ $at + 1 ], 'next', __( 'Next term', 'bestofislam' ) ) : '<span></span>';

	return '<nav class="boi-term__pager" aria-label="' . esc_attr__( 'Neighbouring terms', 'bestofislam' ) . '">' . $prev . $next . '</nav>';
}

/**
 * Renders the related terms and articles at the foot of an entry.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function boi_render_term_related( $attributes ) {
	$terms = '';

	foreach ( (array) $attributes['terms'] as $slug ) {
		$page = get_page_by_path( 'glossary/' . sanitize_title( $slug ), OBJECT, array( 'page' ) );

		if ( boi_glossary_public_link( $page ) ) {
			$terms .= sprintf( '<li><a href="%1$s">%2$s</a></li>', esc_url( get_permalink( $page ) ), esc_html( get_the_title( $page ) ) );
		}
	}

	$articles = '';
	// The list is a pointer to further reading, not an index: the first few
	// in the entry's own order (most relevant first) are shown.
	$max   = max( 1, (int) apply_filters( 'boi_glossary_read_more_max', 6 ) );
	$shown = 0;

	foreach ( (array) $attributes['articles'] as $slug ) {
		if ( $shown >= $max ) {
			break;
		}
		$post = get_page_by_path( sanitize_title( $slug ), OBJECT, array( 'post' ) );

		if ( boi_glossary_public_link( $post ) ) {
			$articles .= sprintf( '<li><a href="%1$s">%2$s</a></li>', esc_url( get_permalink( $post ) ), esc_html( get_the_title( $post ) ) );
			++$shown;
		}
	}

	$pager = boi_glossary_pager( get_queried_object_id() );

	if ( '' === $terms && '' === $articles ) {
		return $pager;
	}

	$html = '<aside class="boi-term__related">' . boi_add_heading_icon( '<h2 class="boi-term__label">' . esc_html__( 'Related', 'bestofislam' ) . '</h2>' );

	if ( '' !== $terms ) {
		$html .= '<div class="boi-term__group boi-term__group--terms">' . boi_add_heading_icon( '<h3>' . esc_html__( 'Terms', 'bestofislam' ) . '</h3>' ) . '<ul>' . $terms . '</ul></div>';
	}

	if ( '' !== $articles ) {
		$html .= '<div class="boi-term__group boi-term__group--reads">' . boi_add_heading_icon( '<h3>' . esc_html__( 'Read more', 'bestofislam' ) . '</h3>' ) . '<ul>' . $articles . '</ul></div>';
	}

	return $html . '<p class="boi-term__back"><a href="' . esc_url( home_url( '/glossary/' ) ) . '">' . esc_html__( 'All terms', 'bestofislam' ) . '</a><a href="#top">' . esc_html__( 'Back to top', 'bestofislam' ) . '</a></p></aside>' . $pager;
}

/**
 * Structured data for the Glossary. The Glossary is a DefinedTermSet and each
 * entry a DefinedTerm with its other names, its Arabic script, its photograph
 * and the terms and articles it points to. The pages are a CollectionPage (the
 * index) and a WebPage (an entry). These are nodes of the one page graph that
 * inc/schema-graph.php prints, or merges into Rank Math's by @id.
 *
 * @return array Graph nodes, empty off the Glossary.
 */
function boi_glossary_schema_nodes() {
	if ( ! boi_is_glossary_page() ) {
		return array();
	}

	$post   = get_queried_object();
	$parent = boi_glossary_parent();

	if ( ! $parent || ! $post instanceof WP_Post ) {
		return array();
	}

	$set_url = get_permalink( $parent );
	$set_id  = $set_url . '#glossary';
	$set_ref = array(
		'@type' => 'DefinedTermSet',
		'@id'   => $set_id,
		'name'  => wp_strip_all_tags( get_the_title( $parent ) ),
		'url'   => $set_url,
	);
	$page_id = get_permalink( $post ) . '#webpage';
	$graph   = array();

	if ( $post->ID === $parent->ID ) {
		// The root lists no terms (it links to the letters); a letter page
		// lists the entries it shows.
		$terms   = array();
		$letter  = boi_glossary_current_letter();
		$entries = array();
		$page_url = '' !== $letter ? boi_glossary_letter_url( $letter ) : $set_url;
		$page_id  = $page_url . '#webpage';

		if ( '' !== $letter ) {
			foreach ( boi_glossary_groups()[ $letter ] as $row ) {
				$entries[] = $row['entry'];
			}
		}

		foreach ( $entries as $entry ) {
			$node    = array(
				'@type'            => 'DefinedTerm',
				'@id'              => get_permalink( $entry ) . '#term',
				'name'             => wp_strip_all_tags( get_the_title( $entry ) ),
				'description'      => wp_strip_all_tags( $entry->post_excerpt ),
				'url'              => get_permalink( $entry ),
				'termCode'         => $entry->post_name,
				'inDefinedTermSet' => array( '@id' => $set_id ),
			);
			$aliases = boi_glossary_schema_aliases( $entry );

			if ( $aliases ) {
				$node['alternateName'] = $aliases;
			}

			$terms[] = $node;
		}

		$set = $set_ref + array(
			'description' => wp_strip_all_tags( $parent->post_excerpt ),
			'inLanguage'  => get_bloginfo( 'language' ),
		);

		if ( '' === $letter ) {
			$set['mainEntityOfPage'] = array( '@id' => $page_id );
		}

		$graph[] = $set;

		$hero = boi_glossary_image( 'hero' );

		if ( $hero ) {
			$graph[ count( $graph ) - 1 ]['image'] = boi_glossary_image_node( $hero, $set_url . '#hero-image' );
		}

		$collection = array(
			'@type'      => 'CollectionPage',
			'@id'        => $page_id,
			'url'        => $page_url,
			'name'       => '' !== $letter ? boi_glossary_letter_title( $letter ) : wp_strip_all_tags( get_the_title( $parent ) ),
			'isPartOf'   => array( '@id' => boi_entity_id( 'website' ) ),
			'inLanguage' => get_bloginfo( 'language' ),
			'mainEntity' => array( '@id' => $set_id ),
		);

		if ( $terms ) {
			$collection['mainEntity'] = array(
				'@type'           => 'ItemList',
				'numberOfItems'   => count( $terms ),
				'itemListElement' => array_map(
					function ( $node, $i ) {
						return array(
							'@type'    => 'ListItem',
							'position' => $i + 1,
							'item'     => $node,
						);
					},
					$terms,
					array_keys( $terms )
				),
			);
			$collection['about'] = array( '@id' => $set_id );
		}

		$graph[] = $collection;
	} else {
		$url     = get_permalink( $post );
		$aliases = boi_glossary_schema_aliases( $post );

		$related = array();

		if ( preg_match( '/<!-- wp:bestofislam\/term-related (\{.*?\}) \/-->/s', $post->post_content, $m ) ) {
			$attrs = json_decode( $m[1], true );

			foreach ( (array) ( isset( $attrs['terms'] ) ? $attrs['terms'] : array() ) as $slug ) {
				$rel = get_page_by_path( 'glossary/' . sanitize_title( $slug ), OBJECT, array( 'page' ) );

				if ( boi_glossary_public_link( $rel ) ) {
					$related[] = get_permalink( $rel );
				}
			}

			// The same articles the entry shows under Read more, no more.
			$max   = max( 1, (int) apply_filters( 'boi_glossary_read_more_max', 6 ) );
			$shown = 0;
			foreach ( (array) ( isset( $attrs['articles'] ) ? $attrs['articles'] : array() ) as $slug ) {
				if ( $shown >= $max ) {
					break;
				}
				$rel = get_page_by_path( sanitize_title( $slug ), OBJECT, array( 'post' ) );

				if ( boi_glossary_public_link( $rel ) ) {
					$related[] = get_permalink( $rel );
					++$shown;
				}
			}
		}

		$term = array(
			'@type'            => 'DefinedTerm',
			'@id'              => $url . '#term',
			'name'             => wp_strip_all_tags( get_the_title( $post ) ),
			'description'      => wp_strip_all_tags( $post->post_excerpt ),
			'url'              => $url,
			'termCode'         => $post->post_name,
			'inDefinedTermSet' => array( '@id' => $set_id ),
			'mainEntityOfPage' => array( '@id' => $page_id ),
		);

		if ( $aliases ) {
			$term['alternateName'] = $aliases;
		}

		$type  = (string) get_post_meta( $post->ID, '_boi_term_type', true );
		$photo = boi_glossary_entry_image( isset( boi_glossary_types()[ $type ] ) ? $type : 'term', $post->post_name );

		if ( $photo ) {
			$term['image'] = boi_glossary_image_node( $photo, $url . '#term-image' );
		}

		$graph[] = $term;
		$graph[] = $set_ref;

		$page = array(
			'@type'      => 'WebPage',
			'@id'        => $page_id,
			'url'        => $url,
			'name'       => wp_strip_all_tags( get_the_title( $post ) ),
			'isPartOf'   => array( '@id' => $set_id ),
			'inLanguage' => get_bloginfo( 'language' ),
			'mainEntity' => array( '@id' => $url . '#term' ),
		);

		if ( $related ) {
			$page['relatedLink'] = $related;
		}

		if ( $photo ) {
			$page['primaryImageOfPage'] = array( '@id' => $url . '#term-image' );
		}

		$graph[] = $page;

		// An entry's questions, read from the page as shown (an edited
		// entry keeps its own text), in an FAQPage that is part of it; the
		// DefinedTerm stays the page's main entity.
		$qs = array();

		foreach ( boi_glossary_faq_pairs( $post->post_content ) as $i => $qa ) {
			$qs[] = array(
				'@type'          => 'Question',
				'@id'            => $url . '#faq-' . ( $i + 1 ),
				'name'           => $qa[0],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $qa[1],
				),
			);
		}

		if ( $qs ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'isPartOf'   => array( '@id' => $page_id ),
				'mainEntity' => $qs,
			);
		}
	}

	return $graph;
}

/**
 * The questions and answers of the FAQ-style Details blocks in an entry's
 * content, as the reader sees them, so an edited entry's data matches its page.
 *
 * @param string $content Post content.
 * @return array List of array( question, answer ), plain text.
 */
function boi_glossary_faq_pairs( $content ) {
	$text  = static function ( $html ) {
		return trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES, 'UTF-8' ) ) );
	};
	$pairs = array();

	preg_match_all( '#<details\b[^>]*\bclass="[^"]*\bis-style-faq\b[^"]*"[^>]*>\s*<summary[^>]*>(.*?)</summary>(.*?)</details>#is', (string) $content, $m, PREG_SET_ORDER );

	foreach ( $m as $qa ) {
		$q = $text( $qa[1] );
		$a = $text( preg_replace( '#<!--.*?-->#s', '', $qa[2] ) );

		if ( '' !== $q && '' !== $a ) {
			$pairs[] = array( $q, $a );
		}
	}

	return $pairs;
}

/**
 * An entry's other names and its Arabic script, as shown on its page.
 *
 * @param WP_Post $entry Glossary entry.
 * @return string[]
 */
function boi_glossary_schema_aliases( $entry ) {
	$aliases = array_values( array_filter( array_map( 'strval', (array) get_post_meta( $entry->ID, '_boi_term_aliases', true ) ) ) );
	$ar      = (string) get_post_meta( $entry->ID, '_boi_term_ar', true );

	if ( '' !== $ar ) {
		$aliases[] = $ar;
	}

	return $aliases;
}

/**
 * A Glossary photograph as an ImageObject with the credit printed under it.
 *
 * @param array  $image Image from boi_glossary_image() or boi_glossary_entry_image().
 * @param string $id    Its @id.
 * @return array
 */
function boi_glossary_image_node( $image, $id ) {
	$node = array(
		'@type'      => 'ImageObject',
		'@id'        => $id,
		'url'        => $image['url'],
		'contentUrl' => $image['url'],
	);

	if ( ! empty( $image['width'] ) && ! empty( $image['height'] ) ) {
		$node['width']  = (int) $image['width'];
		$node['height'] = (int) $image['height'];
	}

	return array_merge( $node, boi_image_credit_fields( $image, $image['url'] ) );
}

/**
 * Marks the body on the Glossary page (the wide index) and on its entries.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function boi_glossary_body_class( $classes ) {
	if ( boi_is_glossary_page() ) {
		$classes[] = get_queried_object()->post_parent ? 'boi-glossary-entry' : 'boi-glossary-index';
	}

	return $classes;
}
add_filter( 'body_class', 'boi_glossary_body_class' );

/**
 * Entries use the Glossary template, with its bar, like the Glossary itself.
 *
 * @param string[] $templates Template hierarchy.
 * @return string[]
 */
function boi_glossary_template_hierarchy( $templates ) {
	if ( boi_is_glossary_page() ) {
		array_unshift( $templates, 'page-glossary' );
	}

	return $templates;
}
add_filter( 'page_template_hierarchy', 'boi_glossary_template_hierarchy' );

/**
 * The "Add as a preferred source on Google" button belongs to the G Preferred
 * plugin (wp-content/plugins/g-preferred), which puts it before the content
 * of every page in a the_content filter. It has no place on the Glossary or
 * the sitemap, so there the plugin's the_content callbacks are taken off. The plugin's hook has no stable name the theme can rely on, so each
 * callback is recognised by its class or function name (GPR_*, gpr_*).
 * Everywhere else the button stays.
 *
 * @return void
 */
function boi_glossary_drop_preferred_source() {
	global $wp_filter;

	$sitemap = function_exists( 'boi_is_sitemap_page' ) && boi_is_sitemap_page();

	if ( ! ( boi_is_glossary_page() || $sitemap ) || empty( $wp_filter['the_content'] ) || ! is_object( $wp_filter['the_content'] ) ) {
		return;
	}

	foreach ( $wp_filter['the_content']->callbacks as $priority => $callbacks ) {
		foreach ( $callbacks as $cb ) {
			$fn   = $cb['function'];
			$name = '';

			if ( is_string( $fn ) ) {
				$name = $fn;
			} elseif ( is_array( $fn ) && isset( $fn[0] ) ) {
				$name = is_object( $fn[0] ) ? get_class( $fn[0] ) : (string) $fn[0];
			}

			if ( '' !== $name && 0 === stripos( $name, 'gpr' ) ) {
				remove_filter( 'the_content', $fn, $priority );
			}
		}
	}
}
add_action( 'wp', 'boi_glossary_drop_preferred_source', 99 );

/**
 * Second line of defence, should the plugin change how it hooks in: its slot
 * is taken out of the Glossary's content by its class. assets/css/glossary.css
 * hides it as a last resort.
 *
 * @param string $content Content.
 * @return string
 */
function boi_glossary_strip_preferred_source( $content ) {
	if ( false === strpos( $content, 'gpr-slot' ) || ! ( boi_is_glossary_page() || ( function_exists( 'boi_is_sitemap_page' ) && boi_is_sitemap_page() ) ) ) {
		return $content;
	}

	$stripped = preg_replace( '#<div class="gpr-slot(?:\s[^"]*)?">.*?</div>#s', '', $content );

	return null === $stripped ? $content : $stripped;
}
add_filter( 'the_content', 'boi_glossary_strip_preferred_source', PHP_INT_MAX );
