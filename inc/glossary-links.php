<?php
/**
 * Glossary links — articles link to the Glossary.
 *
 * Inside the paragraphs of a single article, the first mention of a term the
 * Glossary defines becomes an ordinary link to its page. Terms are the titles
 * and other names of published Glossary entries; common English words are
 * never linked. The reverse direction (term to articles) is each entry's
 * "Read more" list.
 *
 * @package bestofislam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Most links added to one article (filterable). */
function boi_gl_max() {
	return (int) apply_filters( 'boi_gl_max', 12 );
}

/**
 * Entries linked at their first mention in every article, even when the
 * article has used up its budget of links: the scholars the site relies on.
 *
 * @return string[] Entry slugs.
 */
function boi_gl_always() {
	return (array) apply_filters( 'boi_gl_always', array( 'ismail-raji-al-faruqi' ) );
}

/**
 * Words too common to link, whatever entry they belong to.
 *
 * @return string[] Lowercase.
 */
function boi_gl_stoplist() {
	$words = array(
		'abu', 'the prophet', 'prophet', 'animals', 'belief', 'believers', 'blind', 'book', 'burial', 'children', 'concealment', 'crystal', 'daughters',
		'devil', 'devils', 'disability', 'disbelief', 'divorce', 'drugs', 'eden', 'education', 'equality', 'faith', 'family',
		'fear', 'finance', 'friday', 'gold', 'greetings', 'heaven', 'hell', 'heir', 'ill', 'images', 'inheritance', 'innovation',
		'inspiration', 'intellect', 'iron', 'judgement', 'judging', 'justice', 'killing', 'kindness', 'kinship', 'knowledge',
		'learning', 'literacy', 'mercy', 'messiah', 'murder', 'myths', 'pictures', 'rain', 'reason', 'revelation', 'ruling',
		'satan', 'study', 'submission', 'surrender', 'water', 'wills', 'wine', 'worship', 'fasting', 'ramadan', 'christ', 'jesus',
		'gospel', 'gospels', 'fables', 'cartoons', 'handicapped', 'fairness', 'compassion', 'bequests', 'id', 'eid',
		// These English words also occur as ordinary verbs and nouns.
		// Keep the Arabic names and deliberate links available to the editor.
		'trust', 'trusts', 'custom', 'customs', 'government', 'religion', 'heart', 'death', 'migration', 'emigration', 'ignorance',
		// Most often Imam Ahmad ibn Hanbal (Musnad Ahmad), not the Prophet's name.
		'ahmad', 'aḥmad', 'ahmed',
		// Everyday words the owner does not want linked (2026-11-23).
		'arab', 'arabs', 'anatomy', 'history', 'christian', 'christians',
		// Most often Imam Muslim (Sahih Muslim, "Bukhari and Muslim"), and too common otherwise.
		'muslim', 'muslims',
	);

	return array_map( 'strtolower', (array) apply_filters( 'boi_gl_stoplist', $words ) );
}

/**
 * Letters a transliteration may mark (1.213.0): the plain letter in a
 * Glossary phrase also matches these in the text, so "tafsir" links
 * "tafsīr", "Aisha" links "ʿĀʾisha" and "Salah" links "ṣalāh".
 *
 * @return array Plain lowercase letter => marked forms, lower and upper.
 */
function boi_gl_marked_letters() {
	return array(
		'a' => 'āáàâäĀÁÀÂÄ',
		'i' => 'īíìîïĪÍÌÎÏ',
		'u' => 'ūúùûüŪÚÙÛÜ',
		'e' => 'ēéèêëĒÉÈÊË',
		'o' => 'ōóòôöŌÓÒÔÖ',
		'h' => 'ḥḫẖḤḪ',
		's' => 'ṣšśṢŠŚ',
		't' => 'ṭṬ',
		'd' => 'ḍḏḌḎ',
		'z' => 'ẓžẒŽ',
		'g' => 'ġĠ',
		'k' => 'ḳḲ',
	);
}

/**
 * Text folded for the quick key test: marked letters read as plain ones and
 * the ʿayn and hamza marks (ʿ ʾ) dropped, in lowercase. Only the key test
 * uses it; the match itself runs on the text as written.
 *
 * @param string $text Text token.
 * @return string
 */
function boi_gl_fold( $text ) {
	static $map = null;
	if ( null === $map ) {
		$map = array( "\u{02BF}" => '', "\u{02BE}" => '' );
		foreach ( boi_gl_marked_letters() as $plain => $marked ) {
			foreach ( preg_split( '//u', $marked, -1, PREG_SPLIT_NO_EMPTY ) as $c ) {
				$map[ $c ] = $plain;
			}
		}
	}
	return strtolower( strtr( $text, $map ) );
}

/**
 * The escaped, quoted pattern for a phrase: & as &amp;, an apostrophe in any
 * form (or as ʿayn or hamza), and since 1.213.0 each letter in its marked
 * forms too, with an ʿayn or hamza allowed after any letter and before the
 * first (Qurʾān, Shīʿa, ʿUmar).
 *
 * @param string $phrase Phrase as the Glossary writes it.
 * @return string
 */
function boi_gl_needle( $phrase ) {
	$needle = preg_quote( htmlspecialchars( $phrase, ENT_NOQUOTES, 'UTF-8' ), '/' );
	$needle = str_replace( '&amp;', '(?:&amp;|&)', $needle );
	$needle = str_replace( "'", "(?:'|&#8217;|&#039;|\xE2\x80\x99|\x{02BF}|\x{02BE})", $needle );

	if ( ! preg_match( '/[a-z]/i', $phrase ) ) {
		return $needle;
	}

	$marked = boi_gl_marked_letters();
	$mark   = '[\x{02BF}\x{02BE}]?';
	// Rebuild letter by letter outside escapes and groups already written.
	$out = '';
	$len = strlen( $needle );
	for ( $i = 0; $i < $len; $i++ ) {
		$c = $needle[ $i ];
		if ( '\\' === $c && $i + 1 < $len ) {
			$out .= $c . $needle[ ++$i ];
			continue;
		}
		if ( '(' === $c ) {
			$close = strpos( $needle, ')', $i );
			$out  .= substr( $needle, $i, $close - $i + 1 );
			$i     = $close;
			continue;
		}
		if ( '&' === $c && preg_match( '/^&[a-z#0-9]+;/i', substr( $needle, $i ), $ent ) ) {
			$out .= $ent[0];
			$i   += strlen( $ent[0] ) - 1;
			continue;
		}
		$low = strtolower( $c );
		if ( ctype_alpha( $c ) ) {
			$out .= ( isset( $marked[ $low ] ) ? '[' . $c . $marked[ $low ] . ']' : $c ) . $mark;
			continue;
		}
		$out .= $c;
	}

	return $mark . $out;
}

/**
 * The pattern for an escaped phrase: whole words only, and not one half of a
 * word joined by an apostrophe ("Isma" in "Isma'il").
 *
 * @param string $needle Quoted phrase.
 * @return string
 */
function boi_gl_rx( $needle ) {
	$apos = "(?:'|&#8217;|&#039;|\xE2\x80\x99)";
	return '/(?<![\p{L}\p{N}])(?<!\p{L}\')(?<!\p{L}&#8217;)(?<!\p{L}&#039;)(?<!\p{L}\x{2019})(' . $needle . ')(?![\p{L}\p{N}])(?!' . $apos . '\p{L})/iu';
}

/**
 * The first match of a pattern in a token that is not part of a longer
 * name, so "Joseph Smith ... the prophet Joseph" still links the second.
 *
 * @param string $rx    Pattern from boi_gl_rx().
 * @param string $tok   Text token.
 * @param bool   $guard The entry is a prophet or a person. Since 1.211.0
 *                      boi_gl_part_of_name() tests every entry, so a term
 *                      inside a proper name (Acts 17 Apologetics, Christianity
 *                      Today) is never linked on its own; this only widens
 *                      the test for a lowercase match.
 * @return int[]|null array( start, end ) in bytes, or null.
 */
function boi_gl_first_match( $rx, $tok, $guard ) {
	if ( ! preg_match_all( $rx, $tok, $mm, PREG_OFFSET_CAPTURE ) ) {
		return null;
	}
	foreach ( $mm[1] as $hit ) {
		$start = $hit[1];
		$end   = $start + strlen( $hit[0] );
		if ( ! boi_gl_part_of_name( $tok, $start, $end, $guard ) ) {
			return array( $start, $end );
		}
	}
	return null;
}

/**
 * Whether an entry is a person's name (a prophet or a person), the only kind
 * the part-of-a-name guard applies to.
 *
 * @param string $slug Entry slug.
 * @return bool
 */
function boi_gl_is_name( $slug ) {
	$t = function_exists( 'boi_glossary_term_by_slug' ) ? boi_glossary_term_by_slug( $slug ) : null;
	return is_array( $t ) && isset( $t['type'] ) && in_array( $t['type'], array( 'prophet', 'person' ), true );
}

/**
 * Names that link but never carry the epithet: in an article they are
 * usually the Christian term (the Holy Spirit of the Trinity), not Jibril.
 *
 * @return string[] Lowercase.
 */
function boi_gl_no_epithet() {
	return array_map( 'strtolower', (array) apply_filters( 'boi_gl_no_epithet', array( 'holy spirit', 'the holy spirit', 'holy ghost', 'spirit of truth', 'paraclete', 'comforter' ) ) );
}

/**
 * Whether a one-word match is only part of a longer personal name, such as
 * Joseph in "Joseph Smith", Ibrahim in "Raymond Ibrahim" or Ahmad in
 * "Ahmad ibn Hanbal". Such a match takes no link and no epithet.
 *
 * @param string $tok   Text token.
 * @param int    $start Byte offset of the match.
 * @param int    $end   Byte offset after the match.
 * @param bool   $name  The entry is a prophet or a person. For any other
 *                      entry a lowercase match is only tested for a hyphen,
 *                      so "the caliph al-Ma'mun" still links caliph.
 * @return bool
 */
function boi_gl_part_of_name( $tok, $start, $end, $name = true ) {
	$word = substr( $tok, $start, $end - $start );

	// A nasab or kunya written in lower case (ibn Sa'd, bin Baz) after a
	// capitalised name belongs to that name: "Hisham ibn Sa'd" is another man.
	if ( preg_match( '/^(?:ibn|bin|bint|abu|abū)[\s\x{00A0}]/u', $word ) && preg_match( '/\p{Lu}[\p{L}\'\x{2019}]*(?:[\s\x{00A0}]|&nbsp;)+$/u', substr( $tok, 0, $start ) ) ) {
		return true;
	}
	if ( preg_match( '/[\s\x{00A0}]|&nbsp;/u', $word ) ) {
		return false;
	}

	// The text is texturized: read &#8217; and &nbsp; as the characters.
	$before = html_entity_decode( substr( $tok, 0, $start ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$after  = html_entity_decode( substr( $tok, $end ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$sp     = '[\s\x{00A0}]+';
	// A leading ʿayn or hamza (ʿUmar, ʾIbrāhīm) and the article (al-Raḥmān)
	// are read past for case, so "ʿAbd al-Raḥmān" is seen as a name.
	$upper  = (bool) preg_match( '/^(?:al-)?[\x{02BF}\x{02BE}]?\p{Lu}/u', $word );

	// A compound joined by a hyphen (mid-afternoon, father-in-law,
	// Joseph-Marie, al-Ismail) is never linked by one of its parts.
	if ( preg_match( '/^-\p{L}/u', $after ) || ( preg_match( '/\p{L}-$/u', $before ) && ! preg_match( '/(?<![\p{L}])(?:al|el|ad|ar|as|at|az|an|ash|ath|adh)-$/iu', $before ) ) ) {
		return true;
	}
	if ( ! $name && ! $upper ) {
		return false;
	}

	// A name in any case, and any other capitalised word, is part of a
	// longer name when it comes before an Arabic article or a nasab
	// (Isma'il al Faruqi, Ismail ibn Kathir, Ismail b. Ali, Kitab al-Hayawan)
	// or follows a kunya or a courtesy title or an initial (Abu Ismail,
	// Mr Ismail, Dr. Ibrahim, J. Joseph, Shaykh al-Azhar).
	if ( preg_match( '/^(?:' . $sp . '(?:(?:al|el|ad|ar|as|at|az|an|ash|ath|adh|al)(?:' . $sp . '|-)\p{L}|(?:ibn|bin|bint|bt\.?|b\.)(?!\p{L}))|-\p{L})/iu', $after ) ) {
		return true;
	}
	// An article joined by a hyphen (al-Raḥmān, as-Salam) is read past, so
	// the word before it still counts: "ʿAbd al-Raḥmān" is a name.
	$before = preg_replace( '/(?<![\p{L}])(?:al|el|ad|ar|as|at|az|an|ash|ath|adh)-$/iu', '', $before );
	if ( preg_match( '/(?:\p{L}-|(?<!\p{L})(?:ibn|bin|bint|abu|abū|umm|mr|mrs|ms|miss|dr|prof|rev|fr|sr|st|sir|dame|lord|lady|pastor|father|bishop|brother|sister|sheikh|shaykh)\.?' . $sp . '|(?<!\p{L})\p{Lu}\.' . $sp . ')$/iu', $before ) ) {
		return true;
	}

	if ( ! $upper ) {
		return false;
	}

	// A capitalised word beside another capitalised name (Joseph Smith,
	// Edward Ismail), unless that word is a title or one that may open a
	// sentence.
	if ( preg_match( '/^' . $sp . '[\x{02BF}\x{02BE}]?\p{Lu}/u', $after ) ) {
		return true;
	}
	// Numbers between the two do not break the name (Acts 17 Apologetics,
	// Surah 2 Commentary).
	if ( preg_match( '/(?<![\p{L}\'\x{2019}])[\x{02BF}\x{02BE}]?(\p{Lu}[\p{L}\'\x{2019}]*)(?:' . $sp . '\p{N}+[\p{N}:.,\-]*)*' . $sp . '$/u', $before, $m ) ) {
		$ok = array(
			'most', 'many', 'some', 'all', 'every', 'each', 'no', 'few', 'several', 'other', 'such', 'any', 'more', 'its', 'my', 'your', 'which', 'whose',
			'him', 'surah', 'sura', 'surat', 'prophet', 'imam', 'sayyidina', 'sayyiduna', 'god', 'allah', 'the', 'a', 'an', 'in', 'of', 'and', 'but', 'for', 'when', 'as', 'to', 'by', 'from',
			'like', 'with', 'that', 'so', 'if', 'after', 'before', 'while', 'then', 'later', 'here', 'there', 'yet', 'only', 'even', 'both',
			'once', 'since', 'because', 'although', 'though', 'where', 'why', 'how', 'what', 'who', 'this', 'these', 'those', 'it', 'he', 'she',
			'they', 'we', 'his', 'her', 'their', 'our', 'not', 'or', 'nor', 'also', 'thus', 'hence', 'indeed', 'was', 'is', 'were', 'did', 'does',
			'at', 'on', 'until', 'unlike', 'about', 'did', 'see', 'said', 'says', 'tells', 'told', 'asked', 'ask',
		);
		// A possessive (God's Messenger, the Quran's Iblis) opens no name.
		if ( ! preg_match( '/[\'\x{2019}]s$/u', $m[1] ) && ! in_array( boi_gl_fold( $m[1] ), $ok, true ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Phrase to link, longest first: array of array( phrase, url, slug ).
 * Built from published Glossary pages and kept for a while.
 *
 * @return array
 */
function boi_gl_map() {
	$key = 'boi_gl_map_n3_' . BOI_GLOSSARY_VERSION;
	$map = get_transient( $key );

	if ( is_array( $map ) ) {
		return $map;
	}

	$map    = array();
	$parent = function_exists( 'boi_glossary_parent' ) ? boi_glossary_parent() : null;

	if ( $parent ) {
		$stop  = boi_gl_stoplist();
		$seen  = array();
		$pages = get_pages( array( 'child_of' => $parent->ID, 'post_status' => 'publish' ) );

		foreach ( $pages as $page ) {
			if ( ! boi_glossary_public_link( $page ) ) {
				continue;
			}
			$names = array_merge( array( $page->post_title ), (array) get_post_meta( $page->ID, '_boi_term_aliases', true ) );

			foreach ( $names as $name ) {
				$name = trim( (string) $name );
				$low  = function_exists( 'mb_strtolower' ) ? mb_strtolower( $name ) : strtolower( $name );

				// Urf is the short alias for ʿUrf. The pattern accepts an initial ʿayn.
				if ( ( strlen( $name ) < 4 && 'urf' !== $low ) || in_array( $low, $stop, true ) || isset( $seen[ $low ] ) ) {
					continue;
				}

				$seen[ $low ] = true;
				$map[]        = array(
					'phrase'  => $name,
					'url'     => get_permalink( $page ),
					'id'      => $page->ID,
					'always'  => in_array( $page->post_name, boi_gl_always(), true ),
					'name'    => boi_gl_is_name( $page->post_name ),
					'epithet' => function_exists( 'boi_glossary_epithet_html' ) && ! in_array( $low, boi_gl_no_epithet(), true ) ? boi_glossary_epithet_html( boi_glossary_term_by_slug( $page->post_name ) ) : '',
				);
			}
		}

		usort( $map, function ( $a, $b ) {
			return strlen( $b['phrase'] ) - strlen( $a['phrase'] );
		} );
	}

	set_transient( $key, $map, 6 * HOUR_IN_SECONDS );

	return $map;
}

/** Forget the map when a Glossary page changes. */
function boi_gl_flush( $post_id = 0 ) {
	delete_transient( 'boi_gl_map_n3_' . BOI_GLOSSARY_VERSION );
}
add_action( 'save_post_page', 'boi_gl_flush' );
add_action( 'trashed_post', 'boi_gl_flush' );
add_action( 'boi_glossary_continue', 'boi_gl_flush' );

/**
 * The map with each phrase's pattern compiled once, and a plain-text key for
 * a cheap first test. Held for the request, keyed by the map's own hash.
 *
 * The key is the longest run of the phrase that the pattern matches only
 * literally (ASCII, with no &, apostrophe or angle bracket). Under the /iu
 * flags an ASCII letter matches only its two ASCII cases, except k and s,
 * which also match the Kelvin sign and the long s; boi_gl_apply() tests every
 * phrase on text that holds either of those. A token without the key cannot
 * hold the phrase, so the full pattern is skipped. The items are also indexed
 * by the first three letters of their key, so a token is only walked against
 * the items whose three letters it contains, in the map's own order.
 *
 * @param array $items Map from boi_gl_map().
 * @return array Items with 'rx' and 'key' added.
 */
function boi_gl_compiled( $items ) {
	static $cache = array();

	// The version is in the hash so rendered links cached under an older
	// rule (the _boi_gl_cache meta keys on it) are rebuilt.
	$hash = md5( 'gl-1.213.0|' . serialize( $items ) );

	if ( isset( $cache[ $hash ] ) ) {
		return $cache[ $hash ];
	}

	foreach ( $items as $n => $item ) {
		// The text is already escaped and texturized (boi_gl_needle()).
		$needle = boi_gl_needle( (string) $item['phrase'] );

		$key = '';
		if ( preg_match_all( '/[\x20-\x25\x28-\x3B\x3D\x3F-\x7E]+/', (string) $item['phrase'], $runs ) ) {
			foreach ( $runs[0] as $run ) {
				if ( strlen( $run ) > strlen( $key ) ) {
					$key = $run;
				}
			}
		}

		$items[ $n ]['rx']  = boi_gl_rx( $needle );
		$items[ $n ]['key'] = strtolower( $key );
	}

	$grams = array();
	$open  = array();
	foreach ( $items as $n => $item ) {
		if ( strlen( $item['key'] ) < 3 ) {
			$open[] = $n;
		} else {
			$grams[ substr( $item['key'], 0, 3 ) ][] = $n;
		}
	}

	$cache[ $hash ] = array( 'hash' => $hash, 'items' => $items, 'grams' => $grams, 'open' => $open );

	return $cache[ $hash ];
}

/**
 * Link first mentions inside paragraphs of single articles.
 *
 * @param string $content Post content.
 * @return string
 */
function boi_gl_filter( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! function_exists( 'boi_glossary_parent' ) ) {
		return $content;
	}

	// Embeds, feeds and REST requests never take the links.
	if ( is_embed() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $content;
	}

	$items = boi_gl_map();

	if ( ! $items ) {
		return $content;
	}

	$compiled = boi_gl_compiled( $items );
	$budget   = boi_gl_max();
	$post_id  = (int) get_the_ID();
	// The same input, map and budget always give the same output, so the
	// result is kept on the post and repeat views do no work.
	$key    = md5( $compiled['hash'] . '|' . $budget . '|' . $content );
	$cached = $post_id ? get_post_meta( $post_id, '_boi_gl_cache', true ) : '';

	if ( is_array( $cached ) && isset( $cached['key'], $cached['html'] ) && $cached['key'] === $key ) {
		return $cached['html'];
	}

	$html = boi_gl_apply( $content, $compiled, $budget );

	if ( $post_id ) {
		$source = get_post( $post_id );

		update_post_meta(
			$post_id,
			'_boi_gl_cache',
			array(
				'key'    => $key,
				'html'   => $html,
				'map'    => $compiled['hash'],
				'budget' => $budget,
				'src'    => md5( $source ? (string) $source->post_content : '' ),
			)
		);
	}

	return $html;
}
add_filter( 'the_content', 'boi_gl_filter', 24 );

/**
 * Adds the links to one body of content.
 *
 * @param string $content Post content.
 * @param array  $compiled From boi_gl_compiled().
 * @param int    $budget  Most links, less the always-linked entries.
 * @return string
 */
function boi_gl_apply( $content, $compiled, $budget ) {
	$all    = $compiled['items'];
	$skip   = array( 'a', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'code', 'pre', 'script', 'style', 'button', 'figcaption', 'blockquote', 'cite' );
	$depth  = array_fill_keys( $skip, 0 );
	$used   = array();
	$in_p   = false;
	$lanah  = 0; // Open spans inside the laʿnat Allāh mark, which takes no link.
	// A tag ends at the first ">" outside a quoted attribute value, so an alt
	// text such as "a > b" never reads as running text.
	$tokens = preg_split( '/(<(?:[^>"\']|"[^"]*"|\'[^\']*\')*>)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE );

	// preg_split() gives false when PCRE stops (backtrack or JIT stack limit
	// on a long page). implode() below would then be a fatal TypeError, so
	// the page keeps its text without the links.
	if ( ! is_array( $tokens ) ) {
		return $content;
	}

	foreach ( $tokens as $i => $tok ) {
		if ( '' !== $tok && '<' === $tok[0] ) {
			if ( preg_match( '#^<(/?)([a-z0-9]+)#i', $tok, $m ) ) {
				$tag = strtolower( $m[2] );
				$end = '/' === $m[1];

				if ( 'span' === $tag && ( $lanah || ( ! $end && preg_match( '/\\bclass="[^"]*\\bboi-lanah\\b/', $tok ) ) ) ) {
					$lanah = max( 0, $lanah + ( $end ? -1 : 1 ) );
				}

				if ( 'p' === $tag || 'li' === $tag ) {
					$in_p = ! $end;
				} elseif ( isset( $depth[ $tag ] ) ) {
					$depth[ $tag ] = max( 0, $depth[ $tag ] + ( $end ? -1 : 1 ) );
				}
			}
			continue;
		}

		if ( ! $in_p || $lanah || array_sum( $depth ) || '' === trim( $tok ) ) {
			continue;
		}

		$found     = array();
		$found_ids = array();
		// The Kelvin sign and the long s fold to k and s, so the plain-text key
		// cannot be trusted on text that holds them.
		$prefilter = false === strpos( $tok, "\xE2\x84\xAA" ) && false === strpos( $tok, "\xC5\xBF" );
		// Marked letters fold to plain ones, so "tafsīr" passes the "tafsir" key.
		$lower     = preg_match( '/[\x80-\xFF]/', $tok ) ? boi_gl_fold( $tok ) : strtolower( $tok );
		$items     = $all;

		if ( $prefilter ) {
			$pick = $compiled['open'];
			$seen = array();
			$len  = strlen( $lower ) - 2;
			for ( $j = 0; $j < $len; $j++ ) {
				$gram = substr( $lower, $j, 3 );
				if ( ! isset( $seen[ $gram ] ) ) {
					$seen[ $gram ] = true;
					if ( isset( $compiled['grams'][ $gram ] ) ) {
						array_push( $pick, ...$compiled['grams'][ $gram ] );
					}
				}
			}
			sort( $pick );
			$items = array();
			foreach ( $pick as $n ) {
				$items[] = $all[ $n ];
			}
		}

		foreach ( $items as $item ) {
			// One link per page per paragraph: a title and an alias of the same
			// entry must not both be linked (and carry the epithet) at once.
			if ( isset( $used[ $item['id'] ] ) || isset( $found_ids[ $item['id'] ] ) || ( $budget < 1 && empty( $item['always'] ) ) ) {
				continue;
			}

			if ( $prefilter && '' !== $item['key'] && false === strpos( $lower, $item['key'] ) ) {
				continue;
			}

			$mm = boi_gl_first_match( $item['rx'], $tok, ! empty( $item['name'] ) );
			if ( $mm ) {
				list( $start, $end ) = $mm;

				foreach ( $found as $f ) {
					if ( $start < $f['end'] && $end > $f['start'] ) {
						continue 2;
					}
				}

				$found[]                  = array( 'start' => $start, 'end' => $end, 'item' => $item );
				$found_ids[ $item['id'] ] = true;

				if ( count( $found ) >= 3 || ( empty( $item['always'] ) && count( $found ) >= $budget ) ) {
					break;
				}
			}
		}

		if ( ! $found ) {
			continue;
		}

		usort( $found, function ( $x, $y ) {
			return $y['start'] - $x['start'];
		} );

		foreach ( $found as $f ) {
			// The epithet rides on the first mention only, with the link.
			$link = '<a href="' . esc_url( $f['item']['url'] ) . '" class="boi-gl-link">' . substr( $tok, $f['start'], $f['end'] - $f['start'] ) . '</a>' . ( isset( $f['item']['epithet'] ) ? $f['item']['epithet'] : '' );
			$tok  = substr_replace( $tok, $link, $f['start'], $f['end'] - $f['start'] );
			$used[ $f['item']['id'] ] = true;

			if ( empty( $f['item']['always'] ) ) {
				--$budget;
			}
		}

		$tokens[ $i ] = $tok;
	}

	return implode( '', $tokens );
}
