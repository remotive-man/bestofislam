# Changelog

All notable changes to the Best of Islam child theme are recorded here. The
format follows Keep a Changelog, and the project adheres to semantic
versioning.

## [1.226.0] - 2026-12-22

### Changed

- Reworked 265 article openings and 258 excerpts. Added comparisons of population shares and of the examples in Jude and 2 Peter. Corrected six list headlines and two abstracts.
- Checked disputed readings in twelve articles and distinguished reports, dates and grades for specific chains. Added checks for broken figures and nested links.
- Revised the evidence in 56 glossary entries. The glossary still contains 818 terms. Its data version is 39.
- Show the editor’s picks with excerpts and use selected investigations by default. Explain advertising choices in the privacy notice.
- Withhold Site Kit AdSense tags on utility views and honour existing blocks. Leave search directives unchanged.

### Fixed

- Replaced eleven links to scheduled articles. Repaired a quoted WordPress heading and checked every entry ID. A reference to Surah Yunus now identifies the Quran explicitly.
- Keep protected or unlisted destinations out of recommendations. Check the current text before a glossary merge and leave the original published on failed writes or redirect saves.
- Keep everyday uses of custom and customs free of automatic links. Recognise Urf as a legal term.

## [1.225.0] - 2026-12-21

### Fixed

- The footer and article panels link to the published FAQ. Its answers and structured data share the same anchors. The short FAQ address goes to Rank Math when unclaimed.
- Fixed two numbers containing misplaced era labels and cited the sources for both counts. Corrected links from the hadith and Kaaba questions. Everyday uses of “trust” no longer link to a technical definition.

### Changed

- Combined ten glossary pairs, preserving alternate names and protecting local edits. The glossary now ships 818 entries.
- Revised seven listicle openings and added a table comparing the published CSPII total with its component figures.

## [1.224.0] - 2026-12-20

### Added

- Two articles from the SEO audit's content briefs, in Worship & Rituals: `asr-prayer` ("Asr prayer: 5 things to know about the afternoon prayer") and `bismillah` ("Bismillah: 5 things to know about its meaning, Arabic and use"). Each answers its question in the first paragraph, ends its list with "Questions people ask" as FAQ-style Details blocks before "The bottom line", and has a featured image and two inline images, all CC0 from the Cleveland Museum of Art. They sit in the Belief & Practices reading order after `why-five-prayers` and before `funeral-dhikr-dua`.
- A Glossary entry, Mahram (`/glossary/mahram/`), with sections on who is and is not a mahram, travel and Malay usage, and five questions. The Salah, Salah al-Fard, Bismi Allah al-Rahman al-Rahim, al-Rahman and al-Rahim entries list the new articles. `BOI_GLOSSARY_VERSION` is 37.
- The `dhikr` tag has a description.

### Fixed

- A Glossary entry's FAQPage now reads the questions from the entry's own content (`boi_glossary_faq_pairs()`), so an entry the owner has edited advertises the questions its page shows, not the bundled ones.
- The Glossary letter cards and pager use the theme's medium radius token, and the letter cards drop their transition under reduced motion.

## [1.223.0] - 2026-12-20

### Changed

- The Glossary index is split by letter. `/glossary/` shows a card for each letter with its counts and first names (`boi_render_glossary_directory()`); `/glossary/?letter=x` lists that letter's terms and people with the kind tiles and previous and next letter links. Each letter page has its own title, description and canonical address (`boi_glossary_canonical()` on `get_canonical_url` and Rank Math's canonical filter), and its own ItemList of DefinedTerms; the root's DefinedTermSet no longer lists all 827 terms. The bar's letters link to the letter pages, and `assets/js/glossary.js` sends old `#letter-x` links there.
- The Glossary search names moved out of every page into `GET /wp-json/bestofislam/v1/glossary-terms` (`boi_glossary_terms_data()`, a transient keyed by a fingerprint of the entries), fetched on the first use of the box. This took about 250 KB off every Glossary page.
- Glossary title tags read "<name>: meaning in Islam" where they fit (`boi_glossary_title_tag()`), and descriptions lead "<name> in Islam: <definition>". New optional entry fields `title_tag` and `meta_desc`, set on seven entries from the audit's list of retitles; `bin/check-content.py` checks them.
- On the front page, article nodes in Rank Math's graph are removed (`boi_rank_math_drop_articles()`).
- Glossary entries may carry `sections` (each a heading, paragraphs and an optional list) and `faq` (questions shown as FAQ-style Details blocks under "Questions people ask"), rendered by `boi_glossary_content()`; an entry with questions adds an FAQPage node, part of its page, to the Glossary schema. `bin/check-voice.py` reads both fields. `.boi-ar-line` sets a line of Arabic on its own.
- Taqiyya, Dajjal, Mahdi, Jazakum Allah Khayr al-Jaza', Begotten, Fitna and Iman are expanded to 620 to 1,010 words, definition first, with four questions each (sources in `docs/CITATIONS.md`). Quotations in Begotten and Fitna that were not A. Yusuf Ali's wording now are. `BOI_GLOSSARY_VERSION` is 36. The Mahdi and Taqiyya entries state the Sunni position on the Shia doctrines of the hidden imam and of concealment.
- Answer-first openings: "Is Allah the same God as in the Bible?" (`same-god`) and the Paradise article now open with a paragraph that answers the question in its first 100 words. The Paradise article's title tag is "Heaven in Islam and Christianity: 7 facts" and its excerpt leads "Heaven in Islam". The quotation of Quran 29:46 in `same-god` is now A. Yusuf Ali's wording.

### Fixed

- Glossary names that begin with a curled apostrophe (‘Abada, ‘Id Mubarak) were filed under "#" because the sort key did not decode the HTML entity; they now sort under their letter. The search suggestions showed the same entities as text.
- The Arabic on a Glossary card could wrap one letter to a line: its percentage width resolved against its own auto column. The column is now `fit-content(42%)`.

## [1.222.0] - 2026-12-20

### Changed

- The foot of a post (`templates/single.html`). The tags move up to follow the text and are drawn as chips under a "Tagged" label. The previous and next links move from the very end to just after the author card, as a `nav` of two cards (core `post-navigation-link` with `linkLabel`, labelled "Previous article" and "Next article"), side by side and stacked on phones.
- The preferred-source link (`boi_render_share()`, `assets/css/listicle.css`) now closes the share row on a post, at the far end on a wide screen and on its own line on a phone. It is the height of the round share buttons, with a light outline in place of the gold leading rule, and turns navy on hover and focus like them.

## [1.221.1] - 2026-12-19

### Changed

- `isaiah-virgin-birth-double-fulfilment` argues from the texts alone: the quotations from a publisher's article and the names of its authors are gone, the first entry rests on Isaiah 8:3–4, the sixth adds Isaiah 8:8 and 8:10, and the notes are renumbered. New title ("Does Isaiah 7:14 predict the virgin birth? 8 answers"), excerpt and abstract.

## [1.221.0] - 2026-12-19

### Added

- `isaiah-virgin-birth-double-fulfilment`: a listicle answering the double fulfilment reading of Isaiah 7:14 in eight points: the first fulfilment in Isaiah's son, the Hebrew *hāʿalmāh hārāh*, *ʿalmāh* against *bətūlāh* in Genesis 24, the Septuagint's *parthenos* for Dinah (Genesis 34:3), the sign's deadline in 7:16, the name Immanuel, adoption against "from your body" (2 Samuel 7:12) and the Quran on the birth of Jesus. With an abstract, a reading-order place after the Matthew fulfilment article, a public-domain photograph of the Great Isaiah Scroll and three CC0 images from the Cleveland Museum of Art.

### Fixed

- `bill-warner-political-islam-claims`: a stray word ("Bill") at the end of the third entry is removed, and the second entry now notes that CSPII's table fails its own sum: its rows of "Kafir" words add up to 557,190 against the 548,190 it prints, so without the Sira the share is 42 percent by the rows and 41 percent by the printed total.

## [1.220.0] - 2026-12-19

### Added

- `charges-against-muhammad-answered`: a listicle answering the eight charges in one post on X (14 December 2026), with an abstract, a reading-order place after the Kirk listicles and three CC0 images from the Cleveland Museum of Art. Five charges point to the articles that already cover them; three are answered in full here: the "slave girl in his wife's bed" story (al-Bukhari 4912 and al-Nasa'i 3959 on Quran 66:1, and a search of the six books), the sale of a slave (al-Bukhari 6716 and Muslim 997a, the price returned to the owner) and the "60,000 attacks" count (CSPII's own counter and its stated criteria).
- `bill-warner-political-islam-claims`: a listicle checking nine claims from the bookstore page of politicalislam.com against their sources: Warner's doctorate (physics, by his own biography), the 51 percent banner (CSPII's table counts an English translation and reaches 51 percent only with the Sira; without it, 42 percent), "the worst of people" (98:6 with 98:4 and 3:113–114), "ethical dualism" (3:75), Medina's conversion (al-Bukhari 3925), Judgment Day as "a Christian concept" (Daniel 12:2), the claim that the suras are ordered by length, "Muslim wholesalers" of the Atlantic trade (Catholic Kongo and Vodun Dahomey) and the adoption law. With an abstract, a reading-order place and three CC0 images from the Cleveland Museum of Art.

## [1.219.0] - 2026-12-19

### Added

- Four listicles answering the "Charlie Kirk Sent Me" page of the Transformation Michigan ministry, each with an abstract, a reading-order place and three CC0 images from the Cleveland Museum of Art: `jihad-killed-millions-claim` (the 270 million figure, traced to one unsigned page of 2008), `is-islam-political-islam-percentage` (the 84 percent claim, against Bill Warner's own figures and Bukhari's chapters), `sharia-and-the-us-constitution` (the Beth Din of America, *Awad v. Ziriax* and Pew's 2017 survey) and `former-terrorist-testimonies` (Kamal Saleem, Walid Shoebat and Ergun Caner against the record).
- `bin/check-content.py` fails a capitalised tag (D87).

### Changed

- Tag names are lowercase in the tag list and on every article; `inc/setup.php` renames a seeded tag whose name differs only in capitals, and `BOI_TERMS_VERSION` is 4 so the term migration runs once more (D87).
- Glossary: 1,599 Quran references in the entries' text, misreadings and sources now link to the verse on corpus.quran.com, each checked against the verse count of its sura; the definitions, which become the excerpt, stay plain. 14 hadith citations link to sunnah.com, each matched against the text of the report. 716 related-term links now run both ways, filling each entry up to six terms with the entries that already point to it. 44 related-article links added to 30 entries. 24 entries under 60 words are filled out, and 7 people gain dates.
- `BOI_GLOSSARY_VERSION` 35.

## [1.218.0] - 2026-12-19

### Added

- `tests/tbe-verses.json`, the chapters and verses the Bible site has, built from its theme's source (menj/TBE) by the new `bin/tbe-verse-map.py`: the 66 books from its ESV text and the further books (Sirach, 1 Enoch, Jubilees, 4 Ezra and the rest) in its own numbering.
- `tests/bible-links-test.php` now fails a link to a chapter or verse the site does not have (it anchors only the verses in its text, so the ESV's omitted John 5:4 has no anchor), a "Book chapter:verse" reference with no link, and a reference that continues a linked one ("; 6:6") with no link of its own. Four references are left unlinked on purpose and listed in the test with the reason.

### Changed

- 355 Bible references in 86 articles and eight Glossary letters that were plain text now link (VOICE section 7), 178 to the verse and 177 to the chapter page: references that continued a linked one ("Genesis 3:8; 6:6; 18:20 to 21"), chapter references ("Acts 9", "Psalm 82", "Ezekiel 16 and 23"), and single references such as Jude 3, 4 and 14, Jubilees 48:2 and Psalm 151. Titles of books and articles, the name "Acts 17 Apologetics" and the Protevangelium of James are left as they are.
- Three links corrected: 4 Ezra 14:9 pointed to a chapter 14 the site does not have (its 4 Ezra is 2 Esdras 3 to 14, numbered 1 to 12, so the verse is at 12:9); "Ascension of Isaiah 1:8–11" linked to Isaiah 1:8, and now has no link; John 1:19–21 pointed to verse 21. 1 Enoch 1:9 links to 2:1, where the site's translation (Richard Laurence) has the verse Jude quotes.
- `BOI_GLOSSARY_VERSION` 34, so the Glossary pages take the new links.

## [1.217.0] - 2026-12-18

### Added

- `bin/audit-quality.py`, the owner's content quality framework (v2.0) as mechanical checks over every article, with a mechanical score per article and the checks that need a reader marked unverified (D85).

### Changed

- 108 Bible and Quran references that were plain text in 24 articles now link to the verse; every Bible anchor was fetched and confirmed, and every bare "(chapter:verse)" was read in context so that a Bible reference or a volume and page is not taken for the Quran.
- Three paragraphs over 150 words are split at a sentence (`apostasy-in-islam`, `muhammad-false-prophet-claim`, `paradise-in-islam-and-christianity`).
- 46 notes that cited a hadith collection without a number now give the number and link to the report (64 links), each matched against the text of the report; four notes that cite a chapter heading or Muslim's Introduction link to that book.
- 28 notes now link their source: six that pointed to "the site's article" or the Glossary, and web pages whose address was confirmed.
- Claims made for unnamed "historians" and "scholars" now name the source in `crusades-facts` (Konrad Hirschler, with a new note), `library-of-alexandria`, `islamic-art-and-the-one-god` and `who-wrote-the-quran`; "in recent years" is dated in `hajj-rites-explained` and `islamophobia-facts`.
- Contextual links between articles: the first mention of a topic with its own article links to it, outside quotations, headings and notes, at most three per article and never to an article scheduled later; plain-text references to other articles by title now link, and four that gave an old count in the title now give the current one.

## [1.216.0] - 2026-12-18

### Changed

- `adam-and-eve-in-genesis-and-the-quran`: three paragraphs in the entry on repentance set the rabbinic verdict on Adam against the Quran's. Sanhedrin 38b (Adam "was a heretic", "a denier of the fundamental principle") and Genesis Rabbah 21:7 (the view that he was sent out of the Garden of Eden of the World to Come), against Quran 20:122 and 3:33. Notes 10 to 12; sources in `docs/CITATIONS.md`.

## [1.215.0] - 2026-12-13

### Added

- Memes page (`/memes/`), seeded as a standing page and kept up to date by `boi_migrate_pages()` while unedited. Its `bestofislam/memes` block (`inc/memes.php`) lists `inc/data/memes.json`: each meme an 800×800 AVIF on the page and a full-size JPEG behind a download link saved as `best-of-islam-{slug}.jpg`. Five memes on the "yarkabun" slang claim. Each is a card in the front page's style (topic label, Platypi title, caption, azure download pill with a Lucide download icon) on a grid that steps out to the wide size; the page has no contents box and no drop cap. Footer link "Memes to share". `boi_seed_ready()` now also waits for the Memes page in the seed, so an upload that brings the new code before the new `seed.json` does not record the version without making the page; `inc/data/memes.json` is among the files the incomplete-upload guard waits for. `bin/check-content.py` and `bin/check-voice.py` cover the data; `tests/memes-test.php` covers the block (D84).

## [1.214.0] - 2026-12-13

### Added

- Seven listicles on questions the site had not answered: `song-of-solomon-mahamaddim-muhammad`, `cain-and-abel-in-the-quran`, `salvation-in-islam-by-works-claim`, `is-the-mahdi-the-antichrist`, `sects-in-islam-hadith-of-the-sects`, `who-sold-joseph-ishmaelites-or-midianites` and `what-is-chrislam`, with seed entries, abstracts, a featured and two inline images each (CC0, Cleveland Museum of Art), places in `boi_reading_order()` and rebuilt related articles. 262 seeded articles. Sources are in `docs/CITATIONS.md`.

### Changed

- Nine articles carry their target phrase at 1 to 3 per cent of their words, with matching SEO titles and excerpts where they lacked it: `quran-contradictions-claims`, `is-allah-a-deceiver-makr`, `quran-preservation-reddit`, `sharia-and-hudud` (now titled "6 myths", matching its six entries), `taqiyya-myths`, `same-god`, `crucifixion-quran`, `satanic-verses-report` and `fate-and-free-will`. Seven more link to the new articles (D83).
- "Gospel" keeps its capital only for the Injil; the canonical gospels take a small g in 84 files of articles, Glossary entries, seed data, abstracts and image captions. Quotations, the titles of works and the non-canonical gospels keep their spelling (D83). `BOI_GLOSSARY_VERSION` 33, so the Glossary pages take the new text.

## [1.213.0] - 2026-12-13

### Added

- Forty-two Glossary entries (785 to 827), each with its related articles. Terms: Trinity, Tawrat, Zabur, Shiʿa, muhaymin, tawatur, bila kayf, iltifat. Scholars: al-Tabari, Ibn Kathir, Ibn Hajar al-Asqalani, al-Tirmidhi, Ibn Majah, al-Nasaʾi, Malik ibn Anas, al-Shafiʿi, Ahmad ibn Hanbal, Ibn Taymiyya, Ibn Saʿd, Fakhr al-Din al-Razi, Ibn al-Qayyim, al-Qurtubi, al-Suyuti, Ibn Khaldun, Ibn Qudama, al-Hakim al-Naysaburi. Christian record: Talmud, Septuagint, Masoretic Text, Apocrypha, Biblical canon, Council of Nicaea, Irenaeus, Justin Martyr, Origen, Tertullian, Augustine, Athanasius, Marcion, Josephus, Didache, Codex Sinaiticus. `BOI_GLOSSARY_VERSION` 32.

### Changed

- Glossary links match a term in any spelling with accents or the ʿayn and hamza marks (`boi_gl_needle()`, `boi_gl_fold()` in `inc/glossary-links.php`, D82). Across the seeded articles this adds links such as tafsīr, taḥrīf, Injīl, isnād, iʿtikāf, Abū Ḥanīfa and ʿĀʾisha. The rendered-link cache is keyed on the new rule.

### Fixed

- "ʿAbd al-Raḥmān" linked the divine name al-Rahman, "al-Hasan" linked Hasan ibn Ali where it named a later scholar, "al-Hakim" linked the divine name where it named the hadith scholar or the Fatimid caliph, and "Hisham ibn Saʿd" linked the historian Ibn Saʿd. The name guard reads past a hyphenated article and a lowercase nasab, and the two misleading aliases are gone. `tests/glossary-links-test.php` uses `boi_gl_needle()` and gains ten fixed cases.

## [1.212.0] - 2026-12-13

### Fixed

- The Sitemap summary added up the section counts, so an article filed under two top-level sections was counted twice. `boi_render_html_sitemap()` now counts distinct articles; each section still lists and counts every article filed under it.

### Changed

- AVIF is the only format for JPEG pictures in the media library (`inc/avif-only.php`, the owner's rule of 2026-12-13). A JPEG upload or sideload is converted to AVIF on `wp_handle_upload`, before its attachment is made. Each JPEG attachment already in the library is converted in place by WP-Cron (`boi_convert_jpeg`, four a minute, under the image lock): the same attachment points at an AVIF made from the original, its sizes are made again in AVIF, and every JPEG file it had is deleted. One that fails is set aside in `boi_jpeg_failed`. Nothing changes where the server cannot write AVIF. `tests/avif-only-test.php` covers it.
- The hero background takes the largest AVIF rendition up to 1536 pixels on wide screens and 768 on phones (`boi_hero_rendition()`), where it took the original upload; GTmetrix found the originals at 80 KB (AVIF) and 475 KB (JPEG). The featured card and the login screen reuse it. The hero cache is renamed `boi_hero_sets_v2`.
- WordPress's emoji detection script, its styles and the `s.w.org` prefetch are no longer printed on the front end (`boi_remove_emoji_script()`); every supported browser draws emoji itself. PageSpeed Insights listed `wp-emoji-release.min.js` among the first-load requests.
- The Sitemap's section cards take their corner radius from the theme's `--wp--custom--radius--md` token.

## [1.211.0] - 2026-12-13

### Fixed

- The Glossary links linked a term inside a proper name ("Apologetics" in "Acts 17 Apologetics", "Christianity" in "Christianity Today", "Rahman" in "Fazlur Rahman", "Rabbi" in "Rabbi Eleazar"), because the part-of-a-name test (`boi_gl_part_of_name()`) ran only for prophet and person entries. It now runs for every entry and reads through numbers between two capitalised words; a lowercase match of an entry that is not a name is tested only for a hyphenated compound, and a possessive or a word such as "Most" opens no name (D82). The rendered-link cache is keyed on the new rule, so every article is relinked. `tests/glossary-links-test.php` gains ten fixed cases.

### Changed

- `bin/check-voice.py` also reads every gettext string in `inc/`, `patterns/` and `functions.php`, the section descriptions and the listicle `seo_title`, and its stock-phrase and contrastive-negation lists follow the anti-AI writing skill in full.
- Seven articles (`adam-and-eve-in-genesis-and-the-quran`, `authority-of-the-sunnah-quran-alone`, `crucifixion-quran`, `five-pillars-explained`, `is-yahweh-satan`, `qibla-change`, `quran-on-christians`) lose a three-part sentence pattern the skill rules out.

## [1.210.0] - 2026-12-13

### Changed

- The HTML sitemap (`bestofislam/html-sitemap`, `boi_render_html_sitemap()`) is redesigned. An index of section cards with article counts leads; each section follows with its name, count, description and a link to the section, and its articles grouped by subcategory (`boi_sitemap_groups()`), numbered and in reading order, flowing through two balanced columns on a wide screen and one on a phone. The standing pages close it, without the Sitemap page itself.
- The Sitemap page shows no contents box (it carries its own index), no drop cap on its intro, and no preferred-source button (`boi_is_sitemap_page()`).

## [1.209.0] - 2026-12-12

### Added

- `prophet-like-moses-from-israel`: "The prophet must come from Israel", 7 answers on Deuteronomy 18. A reply to the Substack essay of 1 December 2026 that reads three Hebrew words of Deuteronomy 18:15 as confining the promised prophet to Israel: the Septuagint and Acts read the verse without "from your midst"; the Torah calls Edom and Ishmael Israel's brothers, and the law of the king needs a clause of its own to exclude a foreigner; Numbers 12, Deuteronomy 34:10 and Maimonides set Moses apart from every prophet of Israel; the Sifre finds a prophet comparable to Moses among the nations, and Bava Batra 15b lists seven prophets to the nations; the Gospels record the expectation of one prophet distinct from the Messiah; the words put in the prophet's mouth; and the test of fulfilled prophecy, met by Quran 30:2–4. Placed in "The Bible and the Quran" after `deuteronomy-prophecy-and-the-paraclete`.
- `name-on-the-forehead-borrowing-claim`: "Borrowed from the rabbis", 6 facts about the name on the forehead. A reply to a critic on X who said the Prophet took the writing on the Dajjal's forehead from Jewish messianic texts: al-Bukhari 7131 and 3337 on the warning every prophet gave; Pirkei de-Rabbi Eliezer 4 puts the Ineffable Name on the forehead of God enthroned and never mentions the Messiah; the hadith's mark is the reverse of the midrash's; chapter 30 of the midrash names Ishmael's wives 'Ayeshah and Fatimah and Sefaria dates its editing to the eighth or ninth century; the foreheads of Revelation and Ezekiel; and the shared warning. Placed in "The Bible and the Quran" after `talmud-midrash-apocrypha-borrowing`.

### Changed

- The 51 generated star-pattern images in 17 articles are replaced with CC0 pieces from the Cleveland Museum of Art's open-access collection and one Pexels photograph, each with its own alt text and caption (`bin/stock-images.json`).
- With Rank Math active, a description the owner typed in its field for a post, page or term is kept; where the field is empty, the theme's description replaces Rank Math's template output (`boi_rank_math_owner_description()`, D81).
- Every description is cut at a word boundary within 160 characters (`boi_fit_description()`), and a Glossary definition under 70 characters gains a line naming the term (`boi_glossary_description()`).
- A Glossary entry named like a section or a tag reads "<name>: definition" in its title tag (`boi_glossary_title_collides()`).

### Fixed

- With Rank Math active, every page carried two title tags: Rank Math moves `_wp_render_title_tag()` into its own block, but a block theme prints the title through `_block_template_render_title_tag()`. `boi_rank_math_single_title()` drops the second.

## [1.208.0] - 2026-12-12

### Added

- `milwaukee-mosque-shooting`: Milwaukee mosque shooting, 8 facts about the guard at the door. The attack of 11 December 2026 that killed Dawud Alston, 21, guarding the Milwaukee Islamic Dawah Center at Friday prayer; the Christchurch livestream it copied; the killing of the guard Amin Abdullah at the Islamic Center of San Diego on 18 May 2026; CAIR's count of attacks on mosques (33 in 2025, more than 70 in 2026 to 4 December); the polemic that paints mosques as enemy camps, from Peter the Venerable to Laura Loomer's posts after San Diego; the New Testament standard (1 Peter 3:15, Titus 3:2) and the churches' 2011 code that polemic breaks; Quran 22:39 and 40 and the hadith of Sa'id ibn Zayd (al-Tirmidhi 1421); and four things that should follow, with CAIR-Minnesota's call for security. Placed in Part 7 of the reading order after `islamophobia-facts`. Drawn from the owner's op-ed on Bismika Allahuma. The featured image is the owner's photograph, used with permission; the first inline image is an original chart of the CAIR figures, and the second an original star pattern.

### Changed

- The abstract of `islamophobia-facts` now matches the article's Part 7 text.
- The "Terrorism" tag has a description.

## [1.207.0] - 2026-12-12

### Added

- `inc/slugs.php`: every slug WordPress makes or an editor types, for posts, pages, Glossary entries and terms, is held to 60 characters through `wp_unique_post_slug` and `wp_unique_term_slug`. A longer slug loses its small words first (`boi_slug_stop_words`), then its last words, and is cut only at a hyphen, with room for a collision suffix. A stored slug that is not being changed is left alone.
- `inc/rank-math-redirects.php`: the theme's moved addresses go to Rank Math's Redirections module as 301 rules (`boi_theme_redirect_rules`), once and again whenever the list changes. Without the module a dashboard notice says how many addresses are waiting.
- `assets/js/search-permalinks.js`: the search form goes to `/search/term/` itself, filters kept as query arguments.
- `bin/check-content.py` fails any bundled slug over 60 characters or not lowercase words joined by single hyphens (SSOT D80).
- `tests/slugs-test.php` and `tests/reading-story-test.php`.

### Changed

- The reading order is one story from the site's premise back to it: whether belief is reasonable, what Islam teaches, the Prophet and the hard questions, how scripture was transmitted (the Quran first), the Bible and the Quran, history, and the Muslim world today, which ends with the call to worship one God. Each part has a lead sentence that ties it to the part before; the Read next card shows it where a part begins. The Start here steps follow the new opening.
- Sections are listed in the same arc everywhere (`boi_section_order()`): the sections block, the HTML sitemap and the search filters.
- The nine articles of Part 1 (whether belief is reasonable) read as one chain each: every entry opens from the question the last one left, and the bottom line returns to the question in the title and to the one God. Concessions to the critic are gone (VOICE section 1), among them "None of these is a proof" in `universe-demands-creator`, the closing hedges in `why-does-god-allow-suffering`, and the claim in `natural-world-verses` that mountains do not steady the earth; that entry now answers the critic's reading of "lest it shake with you" (16:15) and notes that pearls also form in fresh water. `universe-demands-creator` renames its last entry "The multiverse only moves the question back"; `why-does-god-allow-suffering` renames its last entry "The Creator's wisdom reaches past what a creature sees".
- Part 2 (what Islam teaches): the entries of 12 articles are linked where they jumped, and the closes of `who-is-allah`, `five-pillars-explained`, `before-your-first-friday-prayer`, `quranic-ethics` and `uncreated-quran-and-the-logos` return to the one God. Concessions removed in `who-is-allah` ("A fair critic can still dispute"), `what-the-pagans-of-mecca-said-about-allah` ("a fair reply", "a reader is entitled to ask for more") and `why-five-prayers`. `quranic-ethics` now states Faruqi's societism as the moral consequence of al-tawhid. The other twelve Part 2 articles already ran as connected chains and are unchanged.
- Part 3 (the Prophet and the hard questions): all 35 articles now open each entry from the one before it and close on the premise, the Prophet as messenger of the one God, with the burden of proof on the critic. Concessions removed in `muhammad-false-prophet-claim`, `will-every-non-muslim-go-to-hell`, `three-divorces-and-the-one-night-marriage`, `camel-urine-hadith`, `questions-about-aisha`, `was-muhammad-a-narcissist`, `women-in-the-prophets-life`, `prophets-marriages-zaynab-and-others`, `safiyya-and-the-women-captured-in-war`, `women-in-hell-and-deficient-intelligence-hadith`, `slavery-in-islam`, `magic-jinn-and-satan-hadiths` and `i-read-the-entire-quran-reply`. A garbled sentence in `end-of-the-world-prediction` and a doubled name in `satanic-verses-report` are fixed.
- Part 4 (how scripture was transmitted), all twenty-nine articles, the sixteen on the Quran and the hadith and the thirteen on the Bible: each entry opens from the one before it, and each close returns to the premise, that the message reached us intact. Concessions removed in `muhammad-never-wrote-it-down`, `uthman-copies`, `aisha-sheep-report-stoning-and-suckling-verses`, `quran-preservation-reddit` (the memorisers are now counted by the reciters killed at Bir Ma'una and Yamama), `who-wrote-the-quran`, `quran-grammar-errors-claim`, `quran-pronoun-shifts-iltifat`, `quran-contradictions-claims`, `revisionist-case-weighed`, `sira-ibn-ishaq-hisham-tabari`, `schacht-isnads-dating-hadith`, `preservation-and-truth`, `manuscript-transmission`, `septuagint`, `old-testament-variant-readings`, `kings-and-chronicles-numbers` (no longer says every hand-copied text carries copying errors), `oldest-bible-codices` (the Quran manuscripts are now set beside the codices on the Quran's terms), `comma-johanneum`, `earliest-new-testament-lists`, `disputed-books-of-the-new-testament`, `second-peter` (hadith grading is no longer called a human science to be conceded) and `bible-alteration-claim-before-islam` (no longer says Muslims reason backwards).
- Part 5 (the Bible and the Quran), all ninety-five articles: each entry opens from the one before it, and each close returns to the premise, that the Quran is the last word of the God who spoke to the prophets before. Concessions removed in `deuteronomy-prophecy-and-the-paraclete`, `shared-prophets`, `nabi-and-rasul`, `muhammad-and-the-hebrew-prophets`, `jesus-not-god`, `where-did-jesus-say-he-is-god`, `crucifixion-quran` (no longer says the historians and the Quran disagree), `ransom-bible-quran`, `holy-war-in-the-bible` (the close no longer sets the Quran's law of war beside the commands given in Yahweh's name), `paul-and-the-law`, `pauline-letters-authorship`, `islamic-dilemma`, `christian-twin-of-the-islamic-dilemma` and `nine-questions-from-the-floor-islamic-dilemma-debate` (no longer concedes that a historian cannot call the Quran preserved). Further concessions removed in `seal-of-the-prophets`, `covenant-of-the-prophets`, `quran-passages-in-christian-missions`, `trinity-in-the-hebrew-bible-tested` (no longer calls the Angel of the Lord the Christian case's strongest ground or leaves the question undecided), `matthew-fulfilment-quotations-checked`, `ezra-and-mary`, `quranic-stories-and-history`, `buraq-and-miracle-stories`, `quran-anachronism-claims` and `talmud-midrash-apocrypha-borrowing` (no longer says the data fit both readings). `biblical-anthropomorphism` now names the god of those passages as Yahweh and links to the series on him. Grading remnants removed from `is-the-cross-a-pagan-symbol`, `ransom-bible-quran`, `does-islam-teach-the-bible-was-corrupted`, `christian-twin-of-the-islamic-dilemma`, `revelatory-exegesis`, `quran-verses-on-torah-and-gospel`, `covenant-of-the-prophets`, `ask-those-who-read-the-scripture`, `torah-on-the-cushion-hadith`, `early-christians-charged-others-with-corrupting-scripture` and `quran-word-kitab-meanings`.
- Twelve articles missing from the reading order are placed in it: `is-allah-baal-or-hubal` (Part 2), `aisha-fatima-and-the-moral-model`, `david-wood-islam-beheaded` and `a-god-who-hates` (Part 3), `monogenes-only-begotten` and `what-the-talmud-says-about-jesus` (Part 5), `synagogues-in-the-quran-and-islamic-history` and `did-abraham-build-the-kaaba` (Part 6), and `charlie-kirk-six-charges-against-islam` with the three `sam-shamoun-*` articles (Part 7). `tests/reading-story-test.php` now fails any seeded article left out of the order. Grading remnants removed from `islamic-dilemma`, `preservation-and-truth` and `sadness-and-depression-in-islam`. Six articles that ended without a closing formula now close on their part's premise: `arabic-words-science`, `before-your-first-friday-prayer`, `charlie-kirk-six-charges-against-islam`, `is-allah-baal-or-hubal`, `monogenes-only-begotten` and `synagogues-in-the-quran-and-islamic-history`.
- Part 6 (history and civilisation), all twenty-three articles: each entry opens from the one before it, and each close returns to the premise, that a message is known by what it builds. Concessions removed in `raids-badr-and-the-conquest-of-mecca` (the charge no longer has "a real basis"), `medina-jewish-tribes-and-qurayza` (no longer invites the reader to judge the episodes harshly), `kaab-ibn-al-ashraf-and-the-poets`, `ridda-wars-abu-bakr-fadak`, `kaaba-witnesses` (no longer sets the critic's claim of silence and the Muslim case side by side as equal overstatements), `dome-inscriptions`, `jizya` (no longer says the sources support parts of the critics' account), `instruments-islamic-world`, `arabic-words-science`, `crusades-facts` (no longer calls Saladin "no saint" or says neither side kept clean hands; names Raynald's raids on pilgrim caravans in time of truce), `islamic-art-and-the-one-god` and `maria-hertogh-natrah-case`.
- Part 7 (the Muslim world today), all thirty-four articles: each entry opens from the one before it, each close returns to the premise, the call to worship one God, and `principles-of-dawah-in-the-quran` ends the reading order where it began. Concessions removed in `fastest-growing-religion`, `indonesia` (no longer lists blasphemy prosecutions and the Ahmadi rules as "shadows"), `islamophobia-facts` (no longer calls the word's conclusion "modest" or invites the reader to accept the facts and reject the word), `islamisation-of-the-west`, `muslim-societies-backwardness-claim`, `islam-religion-of-peace`, `jihad-meaning-quran-hadith-jurists` (no longer says the critic "has read the sources correctly"), `war-and-killing-in-islam`, `sharia-and-hudud` (no longer calls the newsroom picture "partly right"), `apostasy-in-islam` (no longer says the critics' claim "cannot be waved away"), `homosexuality-in-islam`, `race-in-quran-and-hadith` and `former-christian-ministers-who-embraced-islam`.
- The six articles newly placed in Parts 2, 3 and 5 have the story pass too: `is-allah-baal-or-hubal`, `aisha-fatima-and-the-moral-model`, `david-wood-islam-beheaded`, `a-god-who-hates`, `monogenes-only-begotten` and `what-the-talmud-says-about-jesus` now open each entry from the one before it and close on their part's premise.

- The Yahweh series now states the owner's thesis throughout: Yahweh is Satan, Yahweh is not Allah, and Elohim, the God of Abraham, is Allah, the One True God. All five articles (`is-yahweh-satan`, `who-was-yahweh-archaeological-origins`, `was-yahweh-one-of-many-gods`, `early-christians-yahweh-evil-gnosticism-marcion`, `is-yahweh-the-same-as-allah`) are rewritten with the evidence and the conclusion kept apart, and their titles, excerpts, abstracts, captions and category follow. `same-god` and `trinity-in-the-hebrew-bible-tested` link to the series accordingly. The rule is `.claude/VOICE.md` section 8.
- The four-source theory (Documentary Hypothesis) is explained in brief in `is-yahweh-the-same-as-allah`, entry 3: Astruc and Wellhausen, the letters J, E, D and P, the Redactor, and the present debate over E (Rendtorff against Friedman and Baden). The entry states the owner's reading that the God of E is distinct from the god of J, and `was-yahweh-one-of-many-gods` and `early-christians-yahweh-evil-gnosticism-marcion` link to it where they name the sources. VOICE section 8 records the rule.
- `who-was-yahweh-archaeological-origins` adds four finds, each cited to its excavator or author: Nissim Amzallag's case for Yahweh as the smiths' god of the Arabah, with the Timna tent shrine, Jethro's sacrifice and the molten calf of Exodus 32; the Pithos A drawing at Kuntillet Ajrud and the Gilula and Beck readings; the sacred precinct at Tel Dan (Biran, Greer) with Jeroboam's calves and the se'irim of 2 Chronicles 11:15; and Yosef Garfinkel's clay head from Khirbet Qeiyafa with the reply of Kisilevitz, Koch, Lipschits and Vanderhooft. The four Haaretz reports the owner supplied (Ariel David, Nir Hasson, Philippe Bohstrom) are cited by author and date with no link.
- The same article's four images now show the finds: the excavation of the Hathor temple at Timna and the Tel Dan sacred precinct from the air (Haaretz photographs the owner holds the rights to, licence "Used with permission", SSOT D30), the Pithos A drawing from Kuntillet Ajrud (Wikimedia Commons, public domain) and the Beth Shemesh figurines beside the Qeiyafa head. The Sinai landscape, the Mesha Stele detail and the Tel Dan Stele leave the text; the Mesha Stele stays the featured image.
- `README.md` names Rank Math as the plugin the theme's moved addresses depend on.
- Card leads in the Read next block are set ragged, like the other short card text.

### Fixed

- A Rank Math save that fails no longer records the rule set, so the next admin request tries again.

### Removed

- The theme's own 301s: renamed and dated addresses (`boi_redirect_renamed_slugs`), `/?s=term` to `/search/term/` (`boi_redirect_search`) and superseded articles (`boi_superseded_redirect`). Redirects are Rank Math's alone, on the owner's rule of 2026-12-09.

## [1.206.4] - 2026-12-09

No feature removed and no public identifier renamed.

### Changed
- `paradise-in-islam-and-christianity` gains three paragraphs. Entry 3 adds what the Gospels report Jesus promising beyond the table: "many rooms", "many mansions" in the King James Version (John 14:2), "treasures in heaven" (Matthew 6:20; 19:21), the "moneybags" and "treasure in the heavens" of Luke 12:33, "twelve thrones" and "a hundredfold" (19:28–29), and turns the critic's measure on that treasure. The point rests on the Gospels alone, without Revelation. Entry 7 answers the claim that the Quran's Paradise gives women nothing (4:124; 33:35) and the claim of an orgy (2:25; 55:56; 52:23). The notes run to 35.
- `bin/voice-allow.json` allows "rich" in that article, for the young man of Matthew 19:21 who had great possessions.

## [1.206.3] - 2026-12-08

No feature removed and no public identifier renamed.

### Fixed
- `seal-of-the-prophets` still graded its own answer ("Firm", "Moderate", "Internal to faith") and promised to say "how strong each entry is", against the owner's ruling of 2026-12-07. The last entry is rewritten without grades as "Inside the question the answer is complete, and the Quran stands open to test", and the sentences "It does not show that the verse is from God" and "A reader who doubts that will not be moved by 33:40 alone" are replaced by the Quran's own challenge (2:23; 4:82), which puts the burden on the critic. "Read together, the three verses are firm" now reads "close the question".
- `islamic-rites-before-islam` no longer says the critic's first two points "have a real basis", that Qusayy's role "cannot be tested", or that the reader "may weigh" the matter "as they see fit"; the burden of proof is placed on the critic, as VOICE.md section 1 requires.
- `who-wrote-the-quran`, which the seal article links, no longer says the evidence "cannot decide between revelation and human composition". Its bottom line now gives Abu Sufyan's testimony to Heraclius (Sahih al-Bukhari 7) and the unmet challenge of 2:23, and puts the burden on the one who calls the Quran a human work.

## [1.206.2] - 2026-12-08

No feature removed and no public identifier renamed.

### Changed
- `black-stone-and-kissing` cites Patricia Crone (*Arabica*, 2010): the Meccan pagans believed in the same God and set lesser beings beside Him, as the Quran's charge of partners says.
- `abrogation-and-the-sword-verse` cites John Burton, *Islamic Theories of Abrogation* (1990), which treats the alleged Quranic basis of the jurists' theory apart from the Quran's own doctrine.
- `houris-and-paradise` cites Andrew Rippin on classical Muslim theories of Syriac in the Quran and Marijn van Putten (*Millennium*, 2023) on the Hijazi scribal tradition behind the Quran's spelling, against Luxenberg's readings.
- The checks, and the works left out, are recorded in `docs/CITATIONS.md`.

## [1.206.1] - 2026-12-08

No feature removed and no public identifier renamed.

### Changed
- "Paradise in Islam and in Christianity: 7 facts" gains five sentences of irony at the owner's request, aimed at the theologians' argument within FARUQI.md: Aquinas's one resurrection meal as a demonstration, Augustine's bodies kept and their doings taken away, his endless round of rest and praise with no table and no family, the cloud-and-conversation heaven the critic defends, and the critic's eternity of song on an empty stomach.

## [1.206.0] - 2026-12-08

No feature removed and no public identifier renamed.

### Added
- "Paradise in Islam and in Christianity: 7 facts" (`paradise-in-islam-and-christianity`), in Comparative religion and the reading list "The Bible and the Quran". It answers the mockery of the Quran's Paradise from the Quran, the hadith, the Gospels, Paul, Aquinas (Summa Theologiae, Supplement, question 81, article 4), Augustine (City of God 22.17 and 22.30) and N. T. Wright's 2008 TIME interview. Featured image: Gustave Doré's Empyrean for the Paradiso (public domain); inline images: the Fin Garden at Kashan (CC BY 2.0) and folios of an early Quran from the Metropolitan Museum of Art (CC0), all from Wikimedia Commons.

### Fixed
- Three inline images were credited but never shown: both images of "Charlie Kirk's six charges against Islam" and the second image of the science article had no figure block. They are now placed.
- `bin/check-content.py` now fails an article whose figure blocks do not place each of its listed inline images exactly once (SSOT D73).

## [1.205.2] - 2026-12-08

No feature removed and no public identifier renamed.

### Fixed
- The introduction of "6 answers to the claim that the Prophet died from poisoning" promised five points, against six in the title and the list. The introduction and the abstract now announce six: five from the early biographies and the hadith collections, and a sixth on where the critic's test of immunity to poison comes from.

## [1.205.1] - 2026-12-08

No feature removed and no public identifier renamed.

### Fixed
- The last of the attributions that 1.204.0 took from the reference literature were checked against the sources. In "Houris and paradise", Walid Saleh's review of Luxenberg could not be found, so the sentence now names Federico Corriente (2003) with Daniel King (2009), and the note cites both. Details are in `docs/CITATIONS.md`, Phase 5.

## [1.205.0] - 2026-12-08

No feature removed and no public identifier renamed.

### Added
- "Can God die?" closes with a four-line poem, set as a verse block with the class `boi-poem`. `assets/css/article.css` styles it with the quotation serif and the gold rule.

### Changed
- The attributions that 1.204.0 took from the reference literature were checked against the sources. Seven sentences in six articles were corrected: the poisoning harmonisation is Ibn Hajar's in *Fath al-Bari*, and Ibn Masʿud's view is given as his oath in the Musnad of Ahmad; the Tafsir al-Manar attribution on 47:4 is removed, since that commentary stops in Surat Yusuf; the farewell sermon's grading is Shuʿayb al-Arnaʾut's; Abu Yusuf's exemptions are the old and the blind, with the poor who cannot work from the Hanafi manuals; the Macoraba identification goes back to Samuel Bochart; al-Tabari's reading of 2:62 as standing is confirmed by his own commentary, vol. 2, p. 155; and the case for Jude using 2 Peter is Charles Bigg's. Details are in `docs/CITATIONS.md`, Phase 5.

## [1.204.0] - 2026-12-08

No feature removed and no public identifier renamed.

### Changed
- Phase 5 of the citation work completed: about 210 sentences in 107 articles that appealed to unnamed authorities ("many scholars", "most commentators", "some early authorities", "scholars differ") now name the person or work, most often the source the article's own note already cites, or state the fact in our own frame. Sentences that already name their source, method lines and critics' claims set out before an answer are left as they are. Details are in `docs/CITATIONS.md`, Phase 5.

## [1.203.0] - 2026-12-07

No feature removed and no public identifier renamed.

### Changed
- Grading removed at the owner's ruling. About 150 "Strength:" labels in 28 articles and 85 "Verdict:" labels in 13 articles are folded into plain sentences; tallies by strength are rewritten; five titles lose ", graded", and excerpts and nine abstracts lose their grading words. Hadith grading is unchanged.
- 125 image alt texts and captions in `inc/images-data.json` are rewritten without stock-photo wording.
- Filler words and phrases from the anti-AI list are replaced in articles, notes, Glossary entries, excerpts and abstracts: "nobody" outside quotations, "marks a" used for "is", puffery senses of "rich" and "practical", and "commendable" for the fiqh category, now "recommended". Literal uses stay.

### Added
- `.claude/skills/anti-ai-writing-style/SKILL.md`, the owner's writing skill, referenced from `.claude/CLAUDE.md` and `.claude/VOICE.md`.
- `bin/voice-allow.json`, the reviewed literal uses, and a CI step that runs `bin/check-voice.py`. Proper names (New Testament, Night Journey) are exempt in the script.

## [1.202.0] - 2026-12-07

No feature removed and no public identifier renamed.

### Added
- `docs/evidence/david-wood-islam-beheaded-evidence.zip`, the evidence file for the David Wood article, at the owner's request.
  - It holds the sources unaltered: the Answering Islam essay, the two Bismika Allahuma captures, and the ChurchLeaders and GoFundMe pages as fetched on 1 December 2026.
  - It holds the exhibits: the original and redacted fundraiser screenshots, the image left out of the article, and the video still.
  - `EVIDENCE.md` records the provenance, the decisions and the owner's rulings; `SHA256SUMS` lists every file's hash.
  - The theme `.htaccess` refuses `docs/` on a live server, so the file is not served from the site.

- LinkedIn and Scribd follow links in Theme Options, Display, Follow links (`follow_linkedin`, `follow_scribd`), with their icons from Font Awesome Free 6.7.2 (CC BY 4.0).
  - `boi_icon_credit()` prints the credit the licence requires beside the icons, in the footer and the front-page Follow section, whenever either icon is shown.
  - Like the other follow links, they also join the site's `sameAs` profiles in the structured data.

### Changed
- `.claude/VOICE.md` records the owner's rulings of 2026-12-01 on the Wood article, for that article alone.

## [1.201.1]
- ezra-and-mary: the 4 Ezra 14:9 sentence and note restored, now linked to the Bible site's new chapter 14; the hedge on its translation removed.

## [1.201.0]
- ezra-and-mary: the sentence citing 4 Ezra 14:9 and its note removed while the linked Bible site lacked chapter 14; notes renumbered.

## [1.200.0]
- D70 completed: about 325 Quran quotations in inc/glossary-data, the seeded pages (inc/data/seed.json) and inc/images-data.json converted from Saheeh International and authors' own wording to A. Yusuf Ali. SSOT D70 text corrected: the Glossary had not been converted in 1.196.0.

## [1.199.0]
- D70: 65 leftover Saheeh International fragments in 37 articles replaced with Yusuf Ali wording (4:164 and 9:43 citations corrected).
- D79: conceding or bare entry titles rewritten (fighting-verses-in-context, adam-and-eve, black-stone, quran-preservation-reddit, no-compulsion-in-religion, seal-of-the-prophets and others); body concessions in no-compulsion and quran-preservation-reddit removed.

## [1.198.0]
- Socratic and no-concession review, final sweep: the remaining 204 articles scanned; concessions removed in 39 of them (among them relationship-with-god, jizya, fate-and-free-will, preservation-and-truth, can-god-die, quran-on-christians, torah-on-the-cushion-hadith); titles rewritten where they conceded.

## [1.197.0]
- New listicle: charlie-kirk-six-charges-against-islam (six chained entries, 13 notes).
- blasphemy-and-insults-to-the-prophet: Quran 33:57 quoted in Yusuf Ali's wording.
- why-five-prayers and relationship-with-god: Sahih Muslim 597a on the tasbih after prayer.

## [1.196.0]
- D70 conversion: every English Quran quotation in the articles now follows A. Yusuf Ali (Quran.com translation 22); citation notes and docs/CITATIONS.md updated.

## [1.195.0]
- Socratic pass batch 13: six articles.

## [1.194.0]
- Socratic pass batch 12: four articles.

## [1.193.0]
- Socratic pass batch 11: five articles.

## [1.192.0]
- Socratic pass batch 10: five articles.

## [1.191.0]
- Socratic pass batch 9: five articles, concessions removed, titles chained; Musnad page reference in al-zutt-allegation repaired.

## [1.190.0]
- Socratic pass batch 8; D79 now also requires entry titles to chain.

## [1.189.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- No-concession review (SSOT D77), batch 7, the last of the site-wide scan: quran-iblis-fallen-angels-borrowing, revisionist-case-weighed, ridda-wars-abu-bakr-fadak, what-the-pagans-of-mecca-said-about-allah, quran-preservation-reddit, raids-badr-and-the-conquest-of-mecca, why-does-god-allow-suffering, women-in-the-prophets-life, talmud-midrash-apocrypha-borrowing, safiyya-and-the-women-captured-in-war, sira-ibn-ishaq-hisham-tabari and prophets-you-may-not-know. Wording such as "Much of this is fair", "That is true", "That is a fair description", "that point is fair", "a critic can fairly call contested", "It is also fair to say what the objection has shown", "That is true as far as it goes", "The critics have a fair starting point", "Both can be argued from the sources" and "a fair position to hold" is rewritten in our frame. All 248 flags of the scan over the 129 unreviewed articles have now been judged: the concessions rewritten, the neutral uses (hadith grades, quotations, Christian or atheist arguments weighed on our terms, a critic's claim cut down) kept.

## [1.188.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- No-concession review (SSOT D77), batch 6: dome-inscriptions, fighting-verses-in-context, i-read-the-entire-quran-reply, morality-without-god, apes-and-pigs-and-the-jews, muhammad-never-wrote-it-down, end-of-time, islamic-rites-before-islam, jews-behind-the-stone-hadith, kaaba-witnesses, ask-those-who-read-the-scripture, hanif-poets-and-musaylima and former-christian-ministers-who-embraced-islam. Wording such as "That is fair", "a critic can fairly cite", "All of that is fair... He is also right", "That is true as a description", "a critic may fairly call these texts severe", "a fair writer does not claim", "Part of that is true" and "an honest account starts by admitting" is rewritten in our frame. apes-and-pigs-and-the-jews also loses "realm" and "marks a", two words on the banned list. Neutral uses (a hadith graded "fair", a Christian or atheist argument weighed on our terms, a critic's claim cut down) are unchanged. This completes the articles the site-wide scan flagged with more than one possible concession, and the single flags that read as concessions.

## [1.187.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- No-concession review (SSOT D77), batch 5: magic-jinn-and-satan-hadiths, nine-questions-from-the-floor-islamic-dilemma-debate, uthman-copies, who-saw-gabriel, ezra-and-mary, muslim-societies-backwardness-claim, three-divorces-and-the-one-night-marriage, islamophobia-facts, universe-demands-creator and what-former-muslims-testimonies-show. Among the changes: ezra-and-mary no longer calls the Ezra verse "a real difficulty" or says a Muslim "hands the critic an easy win"; it rests the verse on the Quran's witness to the Jews of Medina in their own lifetime. uthman-copies drops "That is right"; who-saw-gabriel drops "That is true" and "does not prove the claim"; universe-demands-creator drops "Both points are right"; three-divorces-and-the-one-night-marriage drops "fair complaints... admitting them". Neutral uses of "fair" and "honest" (grades, quotations, a critic's claim cut down) are unchanged.

## [1.186.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- No-concession review (SSOT D77), batch 4: black-stone-and-kissing, covenant-of-the-prophets, crucifixion-quran, end-of-the-world-prediction, fate-and-free-will, haman-anachronism, homosexuality-in-islam, kaab-ibn-al-ashraf-and-the-poets and relationship-with-god. Wording such as "They are right", "and that is fair", "on this point it is right", "a critic can fairly point to", "the difficulty is real, and honest Muslim writers say so", "the question remains open", "a Christian may fairly say" and "it also cannot prove the opposite" is rewritten as an answer in our frame. Quotations, and passages where a critic concedes our point, are unchanged. is-allah-a-deceiver-makr was checked and needed no change: its "fair" turns the critic's own standard back on him.

## [1.185.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- Socratic and no-concession review (SSOT D79 and D77), batch 3:
  - medina-jewish-tribes-and-qurayza: "Many readers will agree" that the sentence was severe, "the honest position is a narrow one", "a Muslim reader gains little" and "something harder to defend" are replaced. The verdict is set out as the law of treason in war pronounced by the tribe's own allies' arbitrator; the figures rest on the single line Arafat argued cannot be sustained; the captives fall under 47:4.
  - muhammad-false-prophet-claim: "the honest difficulty for the believer", "that is a fair judgment" and "none of this proves the Quran is revelation" are gone; the missing astronomical record is answered directly.
  - hijab-and-modesty and houris-and-paradise: two smaller concessions removed.
  - prophet-died-poisoning already argues on its own ground and needed no change.

## [1.184.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- Socratic and no-concession review (SSOT D79 and D77), batch 2:
  - prophets-marriages-zaynab-and-others: "a critic can fairly say", "no honest reply denies it" and "the sources agree that it was" are replaced; the captive's case now states the owner's obligations (the waiting period, the freed mother, the command to marry and free).
  - satanic-verses-report: the sura's own argument now convicts the story outright, and the entry "The scholarly disagreement is real" becomes "Watt and Shahab Ahmed do not rescue the story".
  - abrogation-and-the-sword-verse: "Part of this is real" and "That is true, and Muslims should know it" are rewritten in our frame.
  - islam-religion-of-peace: the concession "They are right about that, philologically" is gone, and a new paragraph answers the conquests: conversion followed slowly, long after them (Richard W. Bulliet, Conversion to Islam in the Medieval Period, Harvard University Press, 1979).
  - islamic-dilemma already argues on its own ground and needed no change.

## [1.183.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- apostasy-in-islam: the case of Abd Allah ibn Abi Sarh is given whole, on the owner's instruction to cite it with care. He had written the revelation and gone over to Quraysh (Sunan Abi Dawud 4358, hasan in its chain per al-Albani), was named for death at the conquest of Mecca, and was pardoned when Uthman brought him; the Prophet's hesitation and his words "It is not proper for a Prophet to have a treacherous eye" are quoted from Sunan Abi Dawud 2683 (sahih per al-Albani). The note now links both reports with their grades.

## [1.182.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- Socratic review (SSOT D79), batch 1 completed:
  - war-and-killing-in-islam: the verse most quoted against it, 9:5, answered by 9:6 (asylum and safe conduct, A. Yusuf Ali), with a link to the article on the fighting verses.
  - questions-about-aisha: the Prophet named Aisha as the most beloved of people to him (Sahih al-Bukhari 3662).
  - who-wrote-the-quran: the standard copies fixed one consonantal text, and the recognised readings recite it, with a link to the article on Hafs and Warsh.
  - jizya and child-marriage-in-islam needed nothing further after 1.180.0: their entries now answer each other in turn.
- Batch 1 (ten articles) is complete; about 240 articles remain, in batches of five.

## [1.181.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- Socratic review (SSOT D79), batch 1 redone entry by entry. For each entry the question its answer leaves open was written down and answered from a checked source:
  - honour-killing-and-islamic-law: the report that a father is not killed for his child spares him the sword and nothing else; Umar fined a father who killed his son a hundred camels, and "the killer does not inherit" (Sunan Ibn Majah 2645 and 2646, sahih per al-Albani).
  - apostasy-in-islam: Abu Bakr's own reason for the wars after the Prophet's death, the withholding of zakat by force (Sahih al-Bukhari 1399 and 1400).
  - slavery-in-islam: the double reward for the owner who educates, frees and marries his slave woman (Sahih al-Bukhari 97).
  - does-the-quran-allow-wife-beating: the permission placed as the last step before the arbitration of 4:35.
  - taqiyya-myths needed no addition: its entries already answer each other in turn.

## [1.180.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- Socratic review pass, batch 1 of about 25 (SSOT D79 and D77): does-the-quran-allow-wife-beating, honour-killing-and-islamic-law, taqiyya-myths, apostasy-in-islam, slavery-in-islam, jizya, war-and-killing-in-islam, child-marriage-in-islam, questions-about-aisha and who-wrote-the-quran. Each conceding line is rewritten as an answer in our frame, and each entry now answers the question it leaves before the reader asks it. Among the changes: the apostasy article states the classical law without "the honest place to begin" or "Muslims should face that plainly"; the slavery article answers the Zanj revolt from the Prophet's own command instead of conceding that slavery "was not mild"; the child-marriage and Aisha articles drop the "society with different norms" defence and link to the new article on the moral model; the authorship article lets the challenge of 2:23 stand; the jizya article retitles two entries that were framed on the critic's side. No new claim was added without a source already cited in the article.

## [1.179.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- aisha-fatima-and-the-moral-model grows from six answers to nine, with 22 notes. It now answers the "presentism" defence, which concedes the critic's premise; separates the marriage contract from its consummation (al-Nawawi on Muslim 1422); explains why Aisha's case fits the Fatima report (Bukhari 5133); gives the ages of Rebekah (Rashi on Genesis 25:20, following Seder Olam) and Mary (the Protevangelium of James) as sources outside the Bible; records child marriage in Christian Europe (856, 1170 and 1396 CE) and the 4,241 married women under 15 in the United States census of 1930 (Time); notes the silence of the Prophet's contemporaries (21:5, 52:29 to 30, 16:103) and Sir William Muir's 19th-century chapter on the marriage; and cites Pew's 2015 projection of near parity in 2050.
- New owner rule (SSOT D79, `.claude/VOICE.md` section 2): every listicle follows an implicit Socratic method, answering the reader's next question before it is asked, without rhetorical questions.

## [1.178.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Added
- aisha-fatima-and-the-moral-model: "Aisha, Fatima and the moral model: 6 answers to the \"norms of his time\" charge", in Women and marriage. It answers the claim that the Prophet only followed the customs of his age, and the claim drawn from his refusal of Fatima to two suitors because "she is young". Twelve notes, each linked: al-Nawawi on Sahih Muslim 1422 (vol. 9, p. 206, the Arabic read in full), Quran 4:6, 4:19, 33:21, 33:28 to 29 and 81:8 to 9 (A. Yusuf Ali), Sunan al-Nasa'i 3221, Sahih al-Bukhari 4785, 5136, 5137 and 6130, and Jami' al-Tirmidhi 3883, each checked against the hadith text. Images: a Quran folio from Commons and two Pixabay photographs.

## [1.177.0] - 2026-12-04

No feature removed and no public identifier renamed.

### Changed
- Years (owner's rule, `.claude/VOICE.md` section 4): about 440 years before 1500 in articles, abstracts, excerpts, seed pages, the Glossary and the questions now carry CE, a range once at the end (1258 to 1260 CE), and BC and AD become BCE and CE. Modern years, from 1500 on, take no marker, since no AH year reaches them; a dual date keeps both (1355 AH/1936 CE). Hijri years carry AH: "the second year of the Hijra" becomes 2 AH, and dual dates read 310 AH/923 CE. Hadith, page, verse and volume numbers, quotations, titles of works and legal citations are unchanged. `BOI_GLOSSARY_VERSION` 31.
- Hadith sweep: all 835 hadith citations in the articles were checked against the text of the six books and the Muwatta in an independent English edition, comparing each hadith with the sentence its note supports. Every number points to the report the article describes. Four (Sahih Muslim 2922 and 2972a) have no English text in that edition and were confirmed earlier one by one.

### Documentation
- `README.md` describes the rotating hero and its background, the facts strip, the rotating questions, the FAQ page, the honorific guard and the D73 image check. `docs/SSOT.md` gains D77 (never concede a point to a critic, hard rule) and D78 (years and their era markers). The roadmap in `docs/UPGRADING.md` is checked against GitHub and gains an answer on Aisha's marriage and the Fatima report.

## [1.175.0] - 2026-12-01

No feature removed and no public identifier renamed.

### Added
- New article: "David Wood's \"Islam Beheaded\": 7 \"facts\" checked against his own sources" (`david-wood-islam-beheaded`), in nine entries with 29 notes.
  - Entries 1 to 7 quote each claim in Wood's essay from its Answering Islam page and check it against the source he cites.
  - Entry 8 answers his 2013 video claim that the Prophet wore women's clothing, from al-Bukhari 2581 and 3775 and Muslim 2442, with Ibn Hajar's reading of the two wordings as one saying and Lane's definitions of *thawb*, *liḥāf* and *mirṭ*.
  - Entry 9 applies his moral test to his record as he made it public, from the *ChurchLeaders* report of 20 November 2025.
  - A closing note on the 2023 memorial fundraiser keeps what is documented apart from what is not known and what is not established.
- Images:
  - a motorway at night (Pixabay);
  - Jabal al-Nur (Commons, CC BY 2.0);
  - a Sahih al-Bukhari manuscript (Commons, CC0);
  - a still from Wood's 2013 video, reproduced to document the claim;
  - the 2024 screenshot of the fundraiser page, with the child and the donors' names blurred and every heading, figure and named party kept.
- `.claude/VOICE.md` section 1 records the owner's decision of 2026-12-01 on material that is public knowledge about a named critic.

### Changed
- Body verse references are now links across 184 articles.
  - Quran references go to the verse on the Quran corpus site.
  - Bible references cited by chapter and verse alone, with the book named earlier in the passage, link to the verse on the site the Bible references use.
  - Each reference in a paragraph that cites both scriptures was assigned by hand.
  - Article titles named in running text in "Was the first revelation demonic?" are now links.
- The Islamic dilemma article links David Wood's name to the new article.
- The Sources and standards page says that a few documentary images are reproduced for criticism and reporting, with their source named.

## [1.174.0] - 2026-12-01

No feature removed and no public identifier renamed.

### Changed
- The owner's rule of 2026-11-29, never to concede a point to a critic of Islam, is applied to thirteen sentences in twelve articles that granted one in the critic's terms ("The school is right that", "The critique is right that", "The second point has some force", "The fair response begins by granting it"). Each fact stays, stated in our own frame.
- Phase 5, first batch: in 41 sentences across the articles, an appeal to unnamed authorities ("many scholars hold", "most commentators read") now names the source the note already cites, or states the fact directly. Among them: al-Suddi and Ibn Zayd, and Mujahid with al-Suddi, from al-Tabari; Abu Muslim al-Isfahani from al-Razi; Ibn Hajar on Buraq; al-Tirmidhi's grading of the Black Stone report; and Ibn Taymiyya's *al-Sarim al-maslul*. Ledger: `docs/CITATIONS.md`, Phase 5.

## [1.173.0] - 2026-12-01

No feature removed and no public identifier renamed.

### Added
- Five more Glossary entries show a photograph of their own (SSOT D74), bringing the total to 79: the Masjid al-Haram from the air for Mecca, the rock of al-Safa for Safa and Marwa, a page of the Codex Sinaiticus (Tischendorf's facsimile) for the Bible, a gold dinar of al-Qahir for the Abbasid caliphate, and a drawing of Abraha's Murayghan inscription for the Year of the Elephant.
- Each is from Wikimedia Commons under a free licence (CC0, CC BY 2.0, CC BY-SA 2.5 or public domain) and is credited under the image and on the Sources page.

## [1.172.0] - 2026-12-01

No feature removed and no public identifier renamed.

### Changed
- The site pages (About, FAQ, Contact, Sources and standards, Sitemap, Privacy) are rewritten to `.claude/VOICE.md`: the editorial *we*, named sources and the owner's rule of 2026-11-29.
  - About no longer says that an article grants a critic's point, and sets out the method from al-Faruqi's *Al Tawhid*.
  - Sources and standards lists the image sources and licences in use (it had said every Commons image was public domain or CC0) and says how each citation is checked.
  - Privacy names the Google tag (through Site Kit) and the Google News script that the pages load; it had said there were no tracking scripts.
  - The FAQ says how the Quran and the hadith are cited, and gains a question on the hadith.
- `boi_migrate_pages()` also brings Contact and Privacy up to date. A page with no record counts as unedited when it holds the theme's current text or an earlier version of it, listed under `previous` in `inc/data/seed.json`.

## [1.171.0] - 2026-12-01

No feature removed and no public identifier renamed.

### Changed
- The glossary's 210 hadith citations that named only the collection now give the number, linked to the report on sunnah.com, as the article notes do (SSOT D75). Each number was chosen by reading the report against the entry's wording. Joint citations give both numbers. Ledger: `docs/CITATIONS.md`, Phase 4c.
- The Qurayza entry gives Saʿd's ruling in the words of Sahih al-Bukhari 3043, in place of "by the law of the Torah". The merchant saying in the trade entry is marked weak (al-Albani).
- `BOI_GLOSSARY_VERSION` is 30.

## [1.170.0] - 2026-12-01

No feature removed and no public identifier renamed.

### Changed
- 78 more glossary entries name their sources in place of "scholars hold", most of them in the "sources" field. New sources read: Fath al-Bari on stoning, al-Tabari on six passages, al-Razi on 22:52, al-Suyuti on the seven ahruf, Rocher on the Bhavishya Purana, Hallaq and Arafat (through Crossref), and nine hadith. Ledger: `docs/CITATIONS.md`, Phase 4b.
- The household entry no longer says that every view counts the Prophet's wives in it; it gives 33:33 and the hadith of the cloak (Muslim 2424).
- `BOI_GLOSSARY_VERSION` is 29.

## [1.169.0] - 2026-12-01

No feature removed and no public identifier renamed.

### Changed
- 113 glossary entries no longer appeal to unnamed authorities ("most scholars hold", "commentators differ"). Each now names the source, checked in the text: al-Nawawi, Ibn Hajar, al-Tabari, al-Razi, al-Suyuti, Arthur Jeffery, the hadith collections and the sources already checked for the articles. Where no authority was needed, the entry states the fact or the verse. The ledger is in `docs/CITATIONS.md`, Phase 4a.
- The chess entry had a hadith about backgammon as one about chess. It now says so, with al-Nawawi's account of the schools.
- `BOI_GLOSSARY_VERSION` is 28, so the Glossary sync carries the changed entries to the site.

## [1.168.0] - 2026-12-01

No feature removed and no public identifier renamed.

### Changed
- The card images in the query grids have a `sizes` hint that follows the grid's columns: `(max-width: 600px) calc(100vw - 4.5rem), (max-width: 900px) calc(50vw - 3rem), (max-width: 1280px) calc(33vw - 2.5rem), 270px`. A desktop card takes the 300 rendition instead of the 768 one.
- `assets/js/deferred-styles.js` puts `boi-styles-loading` on the root while the deferred stylesheets apply, and `listicle.css` holds every transition under it. The footer's colours no longer animate in as the page loads.

## [1.167.0] - 2026-12-01

No feature removed and no public identifier renamed.

### Changed
- 55 more classical citations in the Notes of 35 articles link to the printed page of the Arabic text (SSOT D75), each page checked for the passage cited:
  - Ibn Sa'd, *al-Tabaqat*; Ibn al-Qayyim, *Zad al-Ma'ad*, *Ahkam ahl al-dhimma* and *al-Turuq al-hukmiyya*; Ibn Taymiyya, *Majmu' al-Fatawa*, *al-Jawab al-sahih*, *al-Sarim al-maslul*, *Minhaj al-sunna* and *al-Wasitiyya*;
  - al-Nawawi on Sahih Muslim, *al-Majmu'* and *Riyad al-salihin*; Ibn Hajar, *Fath al-Bari*; al-Suyuti, *al-Itqan* and *al-Hawi*;
  - the commentaries of al-Razi, al-Zamakhshari and al-Baghawi on the verses cited.
- Two page numbers taken from other printings now give the linked edition: Rayhana in Ibn Sa'd (vol. 8, p. 102) and Abu Ubayda's report in *Zad al-Ma'ad* (vol. 1, p. 111).
- Four notes that named the source sites in their visible text ("the OpenITI text of the Shamela edition", "on altafsir.com") now link the page instead.

## [1.166.0] - 2026-12-01

No feature removed and no public identifier renamed.

### Added
- The section "Best of Islam: caching and compression" in the site's `.htaccess`:
  - `mod_deflate` compresses text responses;
  - `mod_expires` and `mod_headers` give images, fonts, CSS and JavaScript a year in the browser cache.
  - `BOI_BROWSER_CACHING` false leaves it out.
  - Test: `tests/htaccess-perf-test.php`.
- `/llms.txt`, built from the database (`inc/llms.php`). It lists the main pages and every published article by category. It is cached for twelve hours and rebuilt when a post is saved.
- `bin/subset-fonts.sh`, which subsets the Latin text fonts.
- Filters `boi_avif_quality`, `boi_card_image_sizes` and `boi_subsizes_batch`.

### Changed
- WordPress makes AVIF renditions at quality 50. The featured images already in the library are rendered again once, four at a time by WP-Cron, which also gives them the `boi-lead` size.
- The front-page hero uses the 768 rendition on narrow screens. Before, it used the 1024 one.
- Card images in the query grids have a `sizes` hint of their real width, and the first card no longer takes `fetchpriority="high"`.
- The Latin text fonts (EB Garamond, Platypi, Vollkorn, Ysabeau Office) drop Cyrillic and other unused scripts: 1.60 MB to 1.19 MB in all.
- The reading progress stylesheet loads after first paint.

## [1.165.0] - 2026-11-30

No feature removed and no public identifier renamed.

### Added
- New article, "Sam Shamoun against himself: 16 contradictions in two interviews" (`sam-shamoun-against-himself`). It sets sixteen pairs of his own statements from the PBD Podcast (episode 684) and the Bryce Crawford Podcast (episode 182) side by side, each linked to its time in the video, and holds him to the test of Quran 4:82 that he sets the Quran. It has a featured image and two inline images (a studio microphone, the Birmingham Quran manuscript and the Leningrad Codex), an abstract and its related articles.

### Changed
- `sam-shamoun-on-two-podcasts` and `sam-shamoun-under-oath` link to the new article; the second also gives the other article its current title and count of claims.

## [1.164.0] - 2026-11-30

No feature removed and no public identifier renamed.

### Changed
- The Notes of the articles link their sources (SSOT D75):
  - 843 hadith citations link to their page on sunnah.com, each number checked first against an independent edition of the six books, and 150 named narrators checked against the text;
  - 2,050 Quran references link to the verse on corpus.quran.com;
  - a Dorar grading and two Arabic roots link to their pages.
- The site names are gone from the visible text: about 274 phrases such as "checked on sunnah.com", "numbering of sunnah.com" and "Verified on sunnah.com" are removed or reworded in 82 articles, and one passage in the body of an article now gives Darussalam's grading directly.
- `.claude/VOICE.md` section 5 sets the rule for these links.

## [1.163.0] - 2026-11-30

No feature removed and no public identifier renamed.

### Added
- Forty-one more Glossary entries show a photograph of their own (SSOT D74), bringing the total to 74:
  - 26 topics: an astrolabe for astronomy, dates, the crescent moon, an eclipse, rain, iron ore, the Qumran caves for the Dead Sea Scrolls, Papyrus 47 for Alpha and Omega, and others;
  - 9 groups: al-Azhar, Hagia Sophia for the Byzantines, the Niujie Mosque for the Hui, a Cham mosque in Cambodia, Saint Catherine's Monastery, the Ben Ezra Synagogue and others;
  - 6 modern figures, each from a genuine photograph: Neil Armstrong, James L. Barton, Leone Caetani, Bart D. Ehrman, Abraham Geiger, and the 1941 meeting of Haj Amin al-Husseini with Hitler.
- The photographs come from Wikimedia Commons and Pixabay under free licences and are credited under each image and on the Sources page. Icons and figural paintings were refused, and no prophet, Companion or early scholar is given a likeness.

### Changed
- `bin/check-content.py` accepts a Creative Commons licence adapted to a country's law (for example CC BY-SA 3.0 de).
- Three large photographs (the Kaaba, the earthquake and the dates) are re-encoded smaller.

## [1.162.0] - 2026-11-30

No feature removed and no public identifier renamed.

### Added
- Glossary entries for places, events and books show a photograph of their own in place of one drawn from the shared pool: the Kaaba, the Sacred Mosque, al-Aqsa, the Dome of the Rock, Badr, Jabal al-Nur, Jerusalem, Cordoba, Babylon, the Quba Mosque, an early Kufic Quran, a manuscript of al-Qamus al-Muhit and others (SSOT D74). Every photograph is from Wikimedia Commons under a free licence, shows a place, a building or a manuscript and never a prophet, and is credited beneath the image and on the Sources page.
- `bin/check-content.py` checks every entry's own photograph: each credit field filled, the AVIF present, a free licence and an https source.

### Changed
- Only a person's portrait keeps the narrow portrait layout; an entry's own photograph of a place, a book or an event is cut to the banner like the pool photographs.
- The Sources page credits each entry's own photograph under the entry's title; the portrait of Isma'il Raji al-Faruqi was missing from it until now.

## [1.161.0] - 2026-11-29

No feature removed and no public identifier renamed.

### Changed
- The owner's hard rule, never to concede a point to an Islamophobe or critic of Islam, is written into `.claude/VOICE.md` section 1 and `.claude/CLAUDE.md`.
- The concession framing is purged site-wide. About 45 passages in 40 articles and 9 abstracts that granted a critic a point ("a fair objection", "that is correct", "he is right", "an honest admission", "the questioner may take this much", soft "moderate", "mixed" or "thin" verdicts on Islam's own case) are rewritten to answer the critic from the sources. Among them: muhammad-never-wrote-it-down, seal-of-the-prophets, torah-on-the-cushion-hadith, muhammad-false-prophet-claim, natural-world-verses, quran-word-kitab-meanings (3:93), satanic-verses-report, haman-anachronism, prophets-marriages-zaynab-and-others, taqiyya-myths, child-marriage-in-islam and race-in-quran-and-hadith. Quotations, and critics conceding our points, are unchanged.
- Wording that granted a critic's frame is rewritten: did-abraham-build-the-kaaba (the closing entry now shows the critic's double standard on archaeology, and its verdict is firm), synagogues-in-the-quran-and-islamic-history (al-Hakim's order is stated as acting against 22:40), a-god-who-hates (Paradise verdict firm), sam-shamoun-on-two-podcasts (the cliff passage verdict firm) and sam-shamoun-under-oath (the income entry verdict firm).

## [1.160.0] - 2026-11-29

No feature removed and no public identifier renamed.

### Fixed
- is-allah-baal-or-hubal: Quran 41:37 and 17:81 now quoted in the A. Yusuf Ali wording as printed on the Quranic Arabic Corpus ("Do not prostrate to the sun and the moon"; "Truth has (now) arrived, and Falsehood perished").
- a-god-who-hates: Ibn Kathir on 33:37 is quoted from his Arabic text: he passes over the reports "because they are not sound" (*li-ʿadam ṣiḥḥatihā*). The Ibn Hajar sentence, not checked against his text, is removed.
- Checked against the primary texts this round: the Yusuf Ali wording of twenty verses in the 1.155.0 and 1.159.0 articles, and Bukhari 2478, 3364, 3365, 4043, 4287, 6944 and 7348, Muslim 2328, Tirmidhi 3895 and Ahmad 12614.

## [1.159.0] - 2026-11-29

No feature removed and no public identifier renamed.

### Added
- a-god-who-hates: "A God who hates": 10 attacks on Islam, checked against the sources, in the Islamophobia section. The attacks are stated in our words, with no author or reviewer named. Answered from Quran 5:32, 35:15 and 9:72 (Yusuf Ali), Sahih Muslim 2328, Musnad Ahmad 12614, al-Mustadrak 2802, Tirmidhi 3895, Ibn Kathir and Ibn Hajar on 33:37, Encyclopaedia Iranica on the Samanid Persian translation of al-Tabari, al-Faruqi's *Al Tawhid*, the 2018 Supreme Court of Pakistan acquittal of Asia Bibi and the Pakistan Penal Code, and John 4:9 (ESV). Images: two Quran folios from Commons and a Pixabay photograph.
- Tag description for Blasphemy.

### Changed
- Notes in 125 articles and glossary files no longer name al-Maktaba al-Shamila. Each page of shamela.ws is linked from its citation with the anchor "Arabic text", and visible addresses and "(Shamela text)" are gone (`.claude/VOICE.md` section 5, owner's rule).

## [1.158.0] - 2026-11-29

No feature removed and no public identifier renamed.

### Changed
- Front-page questions rotate (`assets/js/questions-rotate.js`): each visit shows a random selection from every answered question, and every eight seconds one closed question gives way to another. The band carries the pool in `data-pool`. Nothing changes while a question is open, while the pointer or focus is in the band, or while the tab is hidden; reduced motion keeps the shuffled selection still.

## [1.157.0] - 2026-11-29

No feature removed. The front page is no longer typed FAQPage; the FAQ page is.

### Changed
- Questions answered: every question, grouped by theme and with its anchor, is shown on the FAQ page (`/faq/`) after the page's own text (`boi_questions_page_content()`). The front-page band shows the featured questions and a button, "See all 45 questions answered", to the FAQ page. Article panels, the footer link and the end of the reading order link there. The FAQPage markup and the Question nodes move to the FAQ page. Without a published FAQ page the band falls back to the old disclosure.
- Hero: the three cards cycle through up to eight listicles every seven seconds (`assets/js/hero-stack.js`), and the background and its credit change with them to each article's featured image. The selection is cached for an hour. Pauses on hover and focus; does not run for reduced motion.
- The strip under the hero shows four facts of the faith, each linked: 114 surahs, 6,236 verses in the Kufan count, 25 prophets named in the Quran, 5 pillars. The site statistics, including "0 ads or trackers", are gone.

### Added
- SSOT D73: every article has a featured image and two inline images, enforced by `bin/check-content.py`. The owner's Pixabay and Pexels keys are recorded there on the owner's order.
- Two inline images each for the five articles of 1.155.0.

## [1.156.0] - 2026-11-28

No feature removed and no public identifier renamed.

### Changed
- The Glossary through the voice standard, first part (`.claude/VOICE.md`, phase 4): 327 entries changed.
  - "(peace be upon him)" follows the first mention of the Prophet in every entry that names him. Where that mention was possessive, the phrase was rewritten by hand ("the father of the Prophet (peace be upon him)"). Entries on other men named Muhammad, such as al-Bukhari, are left alone, and so are quotations.
  - 37 contrastive constructions ("X, whereas it is Y", "not only", "rather than") now state what the thing is.
  - British spelling (judgement, centre, favoured, realisation, recognise, memorised), and "serves as", "in order to" and "realm" replaced.
  - "vivid" and "intuitive" removed from the entries for Hell and *al-dhawq al-sharʿī*.
- Two articles drop "worth noting": verses-read-differently and will-every-non-muslim-go-to-hell.
- Every web address in the article notes is now a link: 182 addresses in 74 articles were plain text, the Shamela references among them.
- did-the-quran-say-muhammad-sinned says "we set out each of them" for the verses it lists (it said "in full", which read as a promise to quote them).
- `BOI_GLOSSARY_VERSION` is 27, so the Glossary sync rewrites the changed entries where they are unedited. README now gives the same number as the code.

### Fixed
- A half-finished FTP upload could blank every error page. On 27 November the PHP error log shows the error-page sync running at 06:48, after `functions.php` and `inc/error-pages.php` had arrived and before `assets/error-pages/page.html` and `page.css` had: both templates read as empty, and the three drop-ins and five static pages were written without a page in them, until a later run rewrote them. `boi_error_sync()` now writes nothing and tries again later while either template is missing or incomplete (`boi_error_templates_ready()`), and the upload guard in `functions.php` counts both templates among the files the theme needs, so visitors see the "updating" notice until they arrive. `tests/error-pages-test.php` checks both.

## [1.155.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Added
- Five articles chosen from the competitor keyword exports, each in the Faruqian voice with its notes checked: did-abraham-build-the-kaaba, is-allah-baal-or-hubal, monogenes-only-begotten, synagogues-in-the-quran-and-islamic-history and what-the-talmud-says-about-jesus. Images from Wikimedia Commons: the Bomberg Talmud and Papyrus 66 (public domain), the Ugarit Baal stele (CC BY-SA 2.0 fr), the Kaaba during the Hajj (CC BY-SA 4.0) and the Ben Ezra Synagogue (CC BY-SA 3.0).
- Tag description for Ishmael.

## [1.154.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Changed
- Glossary aliases: `iblis` gains Shaitan and Shaytaan; `bismi-allah-al-rahman-al-rahim` gains Basmala, Bismillah al-Rahman al-Rahim and Bismillahir Rahmanir Rahim. "Bismillah" alone stays with `common-phrases`. `BOI_GLOSSARY_VERSION` 26.

## [1.153.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Changed
- Glossary aliases: `istighfar` gains Astaghfirullah and Astagfirullah; `taqiyya` gains Taqiyah, Taqiya and Taqiyyah. These are the spellings people search for, and they now show on the entry pages and in their schema. `BOI_GLOSSARY_VERSION` 25.

## [1.152.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Added
- Five articles from the owner's drafts 6 to 10 (Batch Two), rewritten to `.claude/VOICE.md` with every note checked (`docs/CITATIONS.md`). They take the last five slots of SSOT D71, so all forty slots are now filled:
  - did-paul-receive-his-gospel-from-jesus (7 October 2027): five questions on Galatians 1:12, with Winger (1994) and Oropeza (2024).
  - paul-and-circumcision (17 October 2027): five passages, from Genesis 17 to 1 Corinthians 7, with Fredriksen (2010) and Smit (2017).
  - pauline-teachings-that-shaped-christian-theology (27 October 2027): six teachings from the seven undisputed letters, each set beside the Quran.
  - jesus-prayed-at-night-and-before-dawn (16 December 2027): four occasions in the Gospels, with Harkins (2018) on Gethsemane.
  - religious-practices-of-jesus-muslims-recognise (26 December 2027): six practices in the Gospels and their Islamic counterparts.
- Each has a featured image and two in the text, CC0 works from the Cleveland Museum of Art. None shows a prophet.
- The articles join the reading order beside the existing articles on Paul and on the prayer and fasting of Jesus, with pinned related links. Two link to apostleofdoom.org, as the owner asked for the articles on Paul.

## [1.151.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Added
- Five articles on Paul from drafts the owner sent on 2026-11-27, rewritten to `.claude/VOICE.md` with every note checked (`docs/CITATIONS.md`). They take five of the ten slots held for further drafts under SSOT D71, ten days apart from 18 August to 27 September 2027, in the order of Paul's life:
  - saul-of-tarsus-before-conversion: six facts, each marked by whether Paul's letters or Acts gives it.
  - paul-damascus-road-contradictions: five differences between Acts 9, 22 and 26, with the New American Bible's notes and Wallace on the Greek.
  - paul-peter-antioch-confrontation: five facts on Galatians 2:11 to 14.
  - paul-james-faith-and-works: six points, from Romans 3:28 and James 2:24 to the Quran on faith, deeds and mercy.
  - epimenides-paradox-in-titus: five questions on Titus 1:12, with Cook (2021) and den Dulk (2026). The draft's slug had digits and is renamed.
- Each has a featured image and two in the text, CC0 works from the Cleveland Museum of Art. None shows a prophet.
- The five articles join the reading order beside the existing articles on Paul, with pinned related links.
- By the owner's request, each links in its text to the matching page on apostleofdoom.org (Saul the persecutor, the three accounts compared, Paul, Barnabas and Peter, justification by faith and James the brother, and the letters to Timothy and Titus). The contextual links of `inc/data/network-links.json` add others where its phrases occur; the shared map itself is unchanged.

## [1.150.0] - 2026-11-27

No feature removed. One article slug renamed, with a 301 redirect.

### Changed
- Honorific guard (`inc/honorific-guard.php`): removes an Arabic honorific a site plugin adds after the surname Gabriel in the case name "In re Marriage of Gabriel".
- sam-shamoun-on-the-pbd-podcast is now sam-shamoun-on-two-podcasts, "Sam Shamoun on two podcasts: 14 claims checked against the sources". Five claims added from the Bryce Crawford Podcast, episode 182, each time linked to the video with `rel="nofollow noopener"`: his rule against bad-faith questions (Titus 3:10) against his own method; Ahaziah's age (2 Kings 8:26, 2 Chronicles 22:2) against the readings (Bukhari 4992); the double witness (Bukhari 4784, 4986, Abu Dawud 3607); the mountain passage (Bukhari 3, 6982); and Abu al-Darda's saying under the chapter on courtesy. 37 notes, with both episode titles and dates. Images renamed with the slug.

## [1.149.0] - 2026-11-27

No feature removed and no public identifier renamed. No article changes its address.

### Changed
- opposition-to-islam-to-conversion, scheduled for 19 July 2027, adds Richard McKinney: the former Marine who went to the Islamic Center of Muncie, Indiana, in 2009 to plant a bomb and converted to Islam eight months later. The owner supplied the lead on 2026-11-27, and the facts are cited from CNN (John Blake, 8 October 2022) and the official site of *Stranger at the Gate*. The article's title, excerpt and abstract now count four stories.

## [1.148.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Added
- Five articles from the owner's drafts 36 to 40, rewritten to `.claude/VOICE.md` and scheduled ten days apart from 29 June to 8 August 2027 (SSOT D71). Every case in them was checked against a source that could be read; cases that could not be confirmed were left out (`docs/CITATIONS.md`):
  - from-atheism-to-islam: five questions (existence, oneness, suffering, morality, revelation), with Pew's 2017 figures and Michael David Shapiro's testimony.
  - indonesian-conversion-stories: Iga Mawarni, Deddy Corbuzier, Felix Siauw and Roger Danuarta. The draft's five became four.
  - opposition-to-islam-to-conversion: Joram van Klaveren, Arnoud van Doorn and the corrected story of Daniel Streich. The draft's five became three.
  - why-people-convert-to-islam: the seven reasons American converts gave Pew in 2017, with Pew's 2025 study of switching.
  - maria-hertogh-natrah-case: seven facts, from her birth in Java in 1937 to Justice Brown's judgment and the riots of December 1950.
- Each has a featured image and two in the text, CC0 works from the Cleveland Museum of Art. None shows a prophet.
- The five articles join the reading order.

## [1.147.0] - 2026-11-27

No feature removed and no public identifier renamed. No article changes its address.

### Changed
- Four articles on questions where Sunni and Shia Muslims differ now state the Sunni position, by the owner's decision (SSOT D72). The Shia position is still stated from its own sources:
  - ridda-wars-abu-bakr-fadak: Abu Bakr applied the Prophet's ruling, "Our property is not to be inherited", which Ali and al-Abbas affirmed under oath before Umar (al-Bukhari), and Ali later gave Abu Bakr his pledge.
  - end-of-time: Sunni scholarship accepts the Mahdi reports taken together (al-Tirmidhi grades Ibn Masʿud's report *ḥasan ṣaḥīḥ*), and the Mahdi of the Sunni reports bears the name of the Prophet's father, which excludes the Twelver hidden imam.
  - taqiyya-myths: taqiyya is held to the Quran's limit, a concession under compulsion (16:106).
  - temporary-marriage-mutah: the article states the Sunni position, permission for a time and then prohibition "until the Day of Resurrection".

## [1.146.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Added
- Five articles from the owner's drafts 31 to 35, rewritten to `.claude/VOICE.md`, with every note checked again (`docs/CITATIONS.md`). They are scheduled under SSOT D71. The four Christmas articles take the season's slots, ten days apart from 6 November to 6 December 2027:
  - was-jesus-born-on-christmas-day: six facts, from Clement of Alexandria and the Chronography of 354 to Nothaft, Bradshaw and Edwards.
  - christmas-quran-jesus-birth: Surah Maryam, Matthew and Luke compared on five points.
  - christmas-traditions-historical-origins: the tree, the crib, the gifts, Santa Claus, a carol and the greenery, each traced to its records.
  - can-muslims-say-merry-christmas: five positions, from Ibn al-Qayyim to Dar al-Ifta and Malaysia's National Fatwa Committee.
  - former-christian-ministers-who-embraced-islam: Keldani, Estes, Dirks, Jenkins and Tawfiq, scheduled for 19 June 2027.
- A new tag, Christmas, for the four Christmas articles.
- Each article has a featured image and two in the text, CC0 works from the Cleveland Museum of Art. None shows a prophet.
- The five articles join the reading order.
- The article counts in the readme, README and SSOT now include the Sam Shamoun article of 1.145.0.

## [1.145.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Added
- sam-shamoun-on-the-pbd-podcast: "Sam Shamoun on the PBD Podcast: 9 claims checked against the sources", in the Islamophobia section. Each claim is quoted from the transcript of PBD Podcast episode 684 with its time, and each time in the notes links to that moment of the video with `rel="nofollow noopener"`. Answered from Bukhari 3244, 2227, Muslim 804 and 2824, Abu Dawud 2135, Quran 3:49, 4:3, 4:128, 33:6, 56:17 and 78:31 to 33, the ESV (Isaiah 64:4, John 5:19, 26, 30, 14:6, 28, 17:3, 1 Corinthians 2:9, Genesis 4:10), Pew Research Center (2018) and the State Department on the 1962 abolition of slavery in Saudi Arabia. Images: a studio microphone, Papyrus 46 and Papyrus 66, all public domain.
- sam-shamoun-under-oath links to it from its bottom line.

## [1.144.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Changed
- sam-shamoun-under-oath: five Wikimedia Commons photographs replace the pattern graphics: the Richard J. Daley Center (featured, Ken Lund, CC BY-SA 2.0), a statue of Justice (James Cridland, CC BY 2.0), scales of justice (North Charleston, CC BY-SA 2.0), the Daley Center (GregMcCollum, CC0) and the Michael A. Bilandic Building, seat of the First District Appellate Court (TonyTheTiger, CC BY-SA 3.0). The notes write paragraph numbers in words in place of the ¶ sign. The line on the child-support recalculation is removed at the owner's request; the bottom line states only what the appellate court upheld. The opening quotes a 2024 God Reports profile of him ("unhinged, fiery Assyrian evangelist", "pugnacious debater").
- `.claude/VOICE.md`: court findings are cited by paragraph in words, and rulings in a critic's favour are not reported, provided nothing left in implies he lost on every point.

## [1.143.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Added
- Five articles from the owner's drafts 26 to 30, rewritten to `.claude/VOICE.md` and scheduled ten days apart from 30 April to 9 June 2027 (SSOT D71). Every note was checked again (`docs/CITATIONS.md`), except three page references to al-Fārūqī's *Cultural Atlas* and *Essential Writings*, which wait on the owner's copies; the article gives those points in paraphrase:
  - camel-method: Kevin Greeson's 2004 method, Quran 3:42–55 read whole, and the Christian critics of the method.
  - quran-passages-in-christian-missions: five passages missionaries quote (3:42–55, 3:45, 4:171, 5:110, 10:94), each read in its context.
  - does-the-virgin-birth-make-jesus-divine: five answers from the Quran and the Gospels, with Luke 3:38.
  - principles-of-dawah-in-the-quran: six principles, from 16:125 to 28:56, with al-Tabari and al-Faruqi.
  - religious-pluralism-and-islam: five distinctions, with 5:48, 60:8, 2:62 and 3:85.
- Each has a featured image and two in the text, CC0 works from the Cleveland Museum of Art. None shows a prophet.
- The five articles join the reading order.

## [1.142.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Added
- Five articles from the owner's drafts 21 to 25, rewritten to `.claude/VOICE.md` with every note checked again (`docs/CITATIONS.md`), and scheduled ten days apart from 11 March to 20 April 2027 (SSOT D71):
  - jesus-sign-of-the-hour: Quran 43:61, its readings and its commentators.
  - sons-of-god-in-the-bible: seven uses of the title, with Luke 3:38 and John 10:34–36.
  - ezekiel-twenty-three-allegory: the chapter's message honoured, its wording cited and left unquoted, and its own scholars' objections.
  - ezekiel-twenty-three-in-malay-and-indonesian-bibles: Ezekiel 23:17 and 23:20 in six editions on the SABDA parallel Bible.
  - biblical-anthropomorphism: six Torah passages, the Bible's own correctives and the Quran's rule in 42:11.
- Each has a featured image and two in the text, CC0 works from the Cleveland Museum of Art. None shows a prophet.
- The five articles join the reading order.

### Fixed
- The content sync (`boi_sync_maybe_run()`) waits until the version migration has finished. Before, an admin request that could not take the migration lock went on to populate under the sync lock while another request was migrating, so both could create the same new article and WordPress would save the second as `slug-2`.

## [1.141.0] - 2026-11-27

No feature removed and no public identifier renamed. No article changes its address.

### Changed
- Sections rebalanced by subject. Comparative Religion held 84 of 210 articles; sixteen move to where their subject lies, leaving Comparative Religion 71, Belief & Practices 48, Faith & Reason 32, History 29 and Islamophobia 11:
  - to The Quran's Text and Revelation: haman-anachronism, quran-anachronism-claims, i-read-the-entire-quran-reply;
  - to Hadith and Sira Under Scrutiny: al-zutt-allegation, apes-and-pigs-and-the-jews, jews-behind-the-stone-hadith, buraq-and-miracle-stories;
  - to The Prophet's Life: prophet-died-poisoning, was-muhammad-a-narcissist, muhammad-false-prophet-claim, did-muhammad-perform-miracles;
  - to Islam and Other Peoples: western-scholars-of-islam, what-the-pagans-of-mecca-said-about-allah;
  - to Islamophobia: sam-shamoun-under-oath, fighting-verses-in-context, jihad-meaning-quran-hadith-jurists.
- The term migration now moves the section (`listicle-topic`) as well as the category, under the same rule: only while the post still holds what the theme gave it (`_boi_seed_topic`, or the seed's `topic_v1`). `BOI_TERMS_VERSION` and the seed's `terms_version` are 3.

## [1.140.0] - 2026-11-27

No feature removed and no public identifier renamed.

### Added
- sam-shamoun-under-oath: "Sam Shamoun under oath: 7 findings from the Illinois courts", a listicle with excerpt, abstract and images. It quotes the two 2020 opinions of the Appellate Court of Illinois in his divorce case on his credibility, his undisclosed income and donations, and his compliance with court orders, each quotation checked against the opinion with its paragraph number, and states where he prevailed. The order of protection is reported as the court recorded it (¶¶ 5, 70), with no description of conduct the opinions do not give. The family matters and the private persons in the case are otherwise left out. It ends with links to five articles on the subjects he writes about.

### Changed
- `.claude/VOICE.md` and SSOT: published court findings on a named critic's own credibility and his handling of money given for his work may be quoted, exactly and fairly; family matters and private persons stay out.

## [1.139.0] - 2026-11-26

No feature removed and no public identifier renamed.

### Changed
- Every Bible reference in the form "Book chapter:verse" in the articles and the Glossary links to that verse in the ESV: 1,340 links in 107 articles and 7 Glossary letters, each checked against the page and its verse anchor. Headings, existing links and quoted wording are left as they were; John 5:4, which the ESV omits, links to its chapter. A Septuagint reference (Jeremiah 38:32) and 4 Ezra 14:9 are left unlinked.
- The one link to another Bible site (2 Kings 3, in who-was-yahweh-archaeological-origins) now points to the same source, and notes give the translation only, with no website named.
- `BOI_GLOSSARY_VERSION` is raised, so the Glossary pages pick up the links once.

### Added
- `tests/bible-links-test.php`: fails if a Bible link has a malformed address, or if the domain of the Bible site appears anywhere in shipped content outside a link destination.

## [1.138.0] - 2026-11-26

No feature removed and no public identifier renamed.

### Added
- Five articles from the owner's drafts 16 to 20, rewritten to `.claude/VOICE.md` with every note checked again (`docs/CITATIONS.md`):
  - does-god-require-blood-to-forgive: five Bible passages on sacrifice and repentance.
  - islamic-repentance-and-christian-atonement: six differences between Islam and Christianity.
  - are-children-born-sinful: five answers from Islam and the churches.
  - adam-and-eve-in-genesis-and-the-quran: five differences on blame and repentance.
  - jesus-the-word-of-god-in-the-quran: six facts about *kalimah* in the Quran.
- Each has a featured image and two in the text: fifteen CC0 works from the Cleveland Museum of Art. They include a Byzantine altar front, a Gothic Bible, a Book of Hours, Quran folios from Egypt, Spain and North Africa, a reliquary cross, Louis Haghe's lithograph of a confessional, a cradle basket, a Japanese baptismal bowl, an Ottoman embroidered tree, a folio of Sa'di's *Gulistan* and a Byzantine Gospel book. None shows a prophet.
- The tags "Atonement" and "Repentance". The five articles join the reading order.

- A publishing schedule (SSOT D71). Seeded articles may carry `publish_on`, a time in UTC; `boi_seed_post_timing()` in the new `inc/schedule.php` creates such an article as Scheduled and WordPress publishes it on the day. The ten articles of 1.137.0 and 1.138.0 are scheduled ten days apart from 1 December 2026 to 1 March 2027, with seasonal articles placed before Christmas, Ramadan and Lent. `bin/check-content.py` checks the dates and that no article links to one scheduled after it; `tests/schedule-test.php` checks the timing.

### Fixed
- Entry titles in four new articles no longer start with their number, which the listicle block already shows, and two articles now have the number of entries their titles name.
- The tag list in `inc/data/seed.json` is in alphabetical order again; "Original sin" had been added at the end in 1.137.0.

## [1.137.0] - 2026-11-26

No feature removed and no public identifier renamed.

### Added
- Five articles from the owner's drafts 11 to 15, rewritten to `.claude/VOICE.md` with every note checked again (`docs/CITATIONS.md`):
  - jesus-prostrated-in-prayer: five passages on prostration in the Bible.
  - did-jesus-fast: five facts from the Gospels, the Torah and the Quran.
  - birth-of-jesus-in-surah-maryam: seven details in Quran 19:16 to 36.
  - jesus-and-the-sabbath: five controversies in the Gospels.
  - original-sin: six questions on Adam, Paul, Augustine and the Quran.
- Each has a featured image and two in the text. All fifteen are CC0 works from the Cleveland Museum of Art: lithographs by David Roberts and Louis Haghe, a drawing of Muslims at prayer by P. Pavesi, an etching by Ruisdael, Quran folios, a Latin Bible leaf, an initial with Saint Augustine and a holy-water font. None shows a prophet.
- The tag "Original sin". The five articles join the reading order beside the articles nearest them.

## [1.136.0] - 2026-11-26

No feature removed and no public identifier renamed.

### Changed
- Eight articles gain the readings of contributors to Mohammed Abu-Nimer and David Augsburger, eds., *Peace-Building by, between, and beyond Muslims and Evangelical Christians* (Lexington Books, 2009), placed inside the existing entries, with their notes renumbered. No title, slug, heading, numbered item, image or SEO field changed.
  - islam-religion-of-peace: S. Ayse Kadayifci-Orellana (ch. 3) on peace as a positive condition.
  - war-and-killing-in-islam: Kadayifci-Orellana on Hudaybiyya and the keeping of covenants, with Quran 9:4.
  - no-compulsion-in-religion: J. Dudley Woodberry (ch. 14) on respectful witness and Abdul Rashied Omar (ch. 15) on conversion.
  - apostasy-in-islam: Omar (ch. 15) and Asma Afsaruddin's response (ch. 16) on *riddah*.
  - quran-on-christians: Osman Bakar (ch. 12) on 49:13, 5:48 and 3:64, and the editors' introduction.
  - can-a-muslim-befriend-a-non-muslim: Riffat Hassan (ch. 7) on 17:70 and human dignity.
  - will-every-non-muslim-go-to-hell: Hassan on 2:62, 5:69 and 2:111–112.
  - islamophobia-facts: Evelyne A. Reisacher (ch. 13) on fear between communities.
- New English Quran quotations are A. Yusuf Ali's translation, and new Bible quotations the World English Bible (SSOT D70).

## [1.135.0] - 2026-11-26

No feature removed and no public identifier renamed.

### Added
- "In the classical dictionaries" notes on 424 more Glossary entries, so 491 of the 785 entries now carry one (544 notes in all). Each note quotes a short passage copied from the entry's page on the Arabic Lexicon (arabiclexicon.hawramani.com), gives the site's own English paraphrase and links to the passage. 407 entries quote al-Rāghib al-Iṣfahānī's *al-Mufradāt fī gharīb al-Qurʾān*; for 17 non-Quranic terms (among them ablutions, dowry, blood money, the funeral, *mandūb*, *mubāḥ*, *ṣaḥīḥ* and *sīra*) the note quotes al-Fayyūmī's *al-Miṣbāḥ al-munīr* or al-Sharīf al-Jurjānī's *Kitāb al-taʿrīfāt*.
- Every excerpt was matched against the cached text of the page it links to, and none runs past the 450-character limit `bin/check-content.py` enforces.
- Persons, prophets, places, books, modern movements, entries with no Arabic headword and the long supplications carry no note, because the word-books treat words. Of the word entries, 24 were left without one, where no word-book on the site said anything useful about the term or the term is not in them (among them chess, earthquakes, gold and silver, philosophy, *istiḥsān* and the five schools).

### Changed
- `BOI_GLOSSARY_VERSION` is 23, so the Glossary sync rewrites unedited entry pages with their new section.
- SSOT D57 names the two further word-books and the entries that carry no note.

## [1.133.0] - 2026-11-24

No feature removed and no public identifier renamed.

### Changed
- The Shamela pass, second part: 54 more citations in 32 articles now give volume and page with a link to the page on shamela.ws. Fourteen notes cite Ibn Hajar's *Fath al-Bari* (Shamela book 1673, al-Matba'a al-Salafiyya), located by the hadith number that opens each commentary; forty cite al-Tabari's tafsir where a note named him beside other sources and the first count had missed it. Each claim was checked on the page (`docs/CITATIONS.md`).
- satanic-verses-report: Ibn Hajar's judgement on the story of the gharaniq is in his commentary on sura 22 (al-Hajj), vol. 8, p. 439, and the note now says so (it said sura 53).

## [1.132.0] - 2026-11-24

No feature removed and no public identifier renamed.

### Changed
- 85 notes in 50 articles that cited al-Ṭabarī, Ibn Kathīr, al-Qurṭubī or Ibn Isḥāq by verse or episode alone now give the volume and page, and for the tafsirs a link to the page on shamela.ws. Each claim was checked on the page (`docs/CITATIONS.md`).
- Corrections found on the way: the hafs-warsh-one-quran note on 5:6 now gives al-Ṭabarī's report numbers as 11447 onward (vol. 10, pp. 52–64); the nabi-and-rasul note on 33:40 says "meaning", which is what Ibn Kathīr discusses; the scrolls-of-abraham note records that al-Ṭabarī's text prints Abū al-Jald as "Abī al-Khuld".
- islam-religion-of-peace: the population of roughly 450 million is the European Union's, and the sentence now says so (it said "a continent").
- nabi-and-rasul: a note's cross-reference pointed to itself; it now points to the note on the chains of the Abu Umama report.
- quran-on-christians: a paragraph missing its closing tag is closed.
- README counts 199 seeded articles throughout.
- `tests/basmala-test.php` checks pages and archives apart, with `is_singular()` honouring the post type it is asked about.

## [1.131.0] - 2026-11-24

### Changed
- The newest article now leads the front page, the Latest grid, the archive and the feed (SSOT D69). The theme used to restagger every unedited article's date by the reading order whenever that order changed, so a new article was dated by its place in the order, months back. The dates are now set once and frozen (`boi_dates_frozen`), and an article added by a later release keeps the date it was created.
- On a site upgraded from an earlier version every date stays, except the five articles added since 1.125.0 (the three answers to the "rules" for converts, scrolls-of-abraham and is-the-cross-a-pagan-symbol), which move to the day of the upgrade in the order they were created. Edited articles keep their dates. The option `boi_dates_signature` is removed.

### Added
- `tests/reading-dates-test.php`: a new site, a later article, an upgraded site, an edited article and a second run.

## [1.130.0] - 2026-11-24

No feature removed and no public identifier renamed.

### Added
- is-the-cross-a-pagan-symbol: six graded facts on the claim that the church took the cross from paganism, adapted from the owner's 2000 essay "The Cross and Ancient Paganism" and corrected against the sources. Clement's seal symbols (Paedagogus 3.11), Tertullian (On Baptism 1, De Corona 3), Minucius Felix (Octavius 29), the staurogram in P66 and P75 (Hurtado), the Santa Sabina doors, Eusebius (Life of Constantine 1.28 to 31), Sozomen 1.8 and Aurelius Victor 41.4, Socrates 5.17 on the Serapeum and the Coptic crux ansata. The 2000 essay's Agni, Horus and Irish Mithras claims are reported as untraceable, and Augustine's Retractations 1.13.3 is read in its own sense. Excerpt, abstract, original graphics, related links and `docs/CITATIONS.md` entry included; the article sits in the reading order after crucifixion-quran.

## [1.129.0] - 2026-11-24

No feature removed and no public identifier renamed.

### Added
- The Basmala at the head of every article (`inc/basmala.php`, `assets/css/basmala.css`): the owner's public-domain calligraphy, redrawn sharp as lossless WebP (`assets/images/basmala.webp`, 809 by 96 pixels, three times its display size of 270 by 32): the black and red ink were separated, enlarged eight times, smoothed and re-cut, then reduced with anti-aliasing, which removes the jagged steps and the white fringe of the original GIF. The tashkeel and the stray specks were taken out at the owner's request, leaving the letters and their dots, centred above the abstract. Its alt text gives the meaning in English. In the dark appearance it is inverted with the hue turned back, so the lettering reads light and the word Allah stays red. Never on pages.
- Theme Options, Display: the Basmala switch (`basmala`, on by default).
- `tests/basmala-test.php`.

### Changed
- `docs/CREDITS.md` records the Basmala as public domain, and no longer calls injil.help a sister theme.

## [1.128.0] - 2026-11-24

### Changed
- The development-file clean-up moves from `inc/housekeeping.php` to `inc/dev-files.php` (SSOT D52). On the first request of any kind after a version change, it deletes every dot file and folder at the top of the theme folder except `.htaccess`, `.user.ini` and `.well-known`, and the `tools`, `tests`, `bin` and `dist` folders. `docs`, the data and the code stay.
- Read-only files, such as git's objects, are made writable before they are deleted. A symlink is removed itself and never followed, so a link out of the theme no longer blocks the clean-up. Each folder is checked to resolve inside the theme before anything in it is deleted, so a folder swapped for a symlink part-way through leads nowhere outside. A theme folder that cannot be read is never taken for a clean one.
- One request runs it, under the lease in `boi_dev_files_lock`: renewed at most once a minute, and taken over after five minutes without renewal. After taking the lease it re-reads the recorded version from the database.
- The version is recorded only when nothing is left. A file PHP cannot remove keeps the lease held, so the retry comes every five minutes, and the PHP error log gets one line a day with the number of files to delete by FTP.
- The `boi_dev_paths` filter now receives the names found at the top of the theme folder.
- The theme `.htaccess` and the synced "Best of Islam: block direct file access" section also refuse `tools/`.

### Added
- An hourly WP-Cron event, `boi_dev_files_hourly`, scheduled on `init` and cleared on `switch_theme`. It does nothing while the folder holds no development entry; when an upload has put one back, it forgets the recorded version and runs the clean-up. It is not scheduled where the files are kept.
- The `boi_dev_files_renew_every` filter (seconds between lease renewals, default 60).
- `tests/dev-files-test.php`, which replaces `tests/housekeeping-test.php`.

### Removed
- `BOI_REMOVE_GIT_DIR` is no longer read. `BOI_KEEP_DEV_FILES`, or a local or development environment, keeps the files.

## [1.127.0] - 2026-11-23

No feature removed and no public identifier renamed.

### Added
- scrolls-of-abraham: seven answers on the Quran's "scriptures of Abraham and Moses" (87:14-19, 53:36-42) and the identifications offered on Wikipedia: what the Quran says they contained (al-Tabari, Ibn Kathir 8:382-383 and 7:465, al-Qurtubi 20:24-25), the report of Abu Dharr and its grading (Ibn Kathir 2:470-472), the "Sabian" book in the Fihrist (Ibn al-Nadim, pp. 37-38), Rodwell's preface, the Sefer Yetzirah (Jewish Encyclopedia; Sefaria), the Testament of Abraham (M. R. James, 1892) against 53:38 (al-Tabari on 53:37), and Bukhari 4485. Images from Pexels; credits in `inc/images-data.json`. Its abstract is in `inc/data/abstracts.json`.

## [1.126.2] - 2026-11-23

No feature removed and no public identifier renamed.

### Changed
- Every excerpt now ends with a mild call to action, as SSOT D67 requires. 90 excerpts that had none gained one ("Read on.", "See the evidence.", "Weigh the answers." or "Read the sources."), and five near the limit were shortened to stay within 150 characters. `inc/data/seed-manifest.json` rebuilt.
- `tests/abstract-test.php` checks that every excerpt ends with a call to action.

## [1.126.1] - 2026-11-23

No feature removed and no public identifier renamed.

### Changed
- The Excerpt and the Abstract are separate texts (SSOT D67, `.claude/VOICE.md` section 6). The Excerpt, the post excerpt, is for a general reader: at most 150 characters with a mild call to action. The Abstract is the academic summary of the whole article.
- Six excerpts over 150 characters shortened: a-father-says-this-is-islam, quran-anachronism-claims, was-muhammad-a-narcissist, what-former-muslims-testimonies-show, when-a-stranger-online-calls-islam-a-cult and nine-questions-from-the-floor-islamic-dilemma-debate. `inc/data/seed-manifest.json` rebuilt.
- `tests/abstract-test.php` checks that every excerpt is within 150 characters, differs from its abstract, and that no abstract carries a call to action.

## [1.126.0] - 2026-11-23

No feature removed and no public identifier renamed.

### Added
- The abstract: a short summary box at the top of every article, folded into the theme from the owner's Abstract Box plugin (`inc/abstract.php`, `assets/css/abstract.css`, `blocks/abstract/`). All 197 seeded articles have an abstract of about 85 words in `inc/data/abstracts.json`, written to `.claude/VOICE.md`: the claim, the points the article walks through and where it comes out.
- The same text is the Article node's `abstract` in the theme's schema graph, in place of the excerpt; no second JSON-LD block is printed.
- An Abstract block (`bestofislam/abstract`) and an `[abstract]` shortcode replace the bundled abstract for one post, in the box and in the schema.
- Theme Options, Abstract tab: on or off (`abstract_enabled`), the label (`abstract_title`), four styles, Ruled, Card, Academic and Minimal (`abstract_style`), and a colour scheme (`abstract_scheme`): the theme azure, six presets, or a custom accent (`abstract_accent`) refused unless its label reaches 4.5:1 in the light and dark appearance.
- `tests/abstract-test.php`: every seeded article has an abstract within 55 to 110 words that keeps the voice rules, every preset passes the contrast test, and the box, the overrides and the switch behave.
- New Glossary entry, Muslim ibn al-Hajjaj (`muslim-ibn-al-hajjaj`), with the aliases "Imam Muslim", "Muslim ibn Hajjaj", "Muslim b. al-Hajjaj", "Muslim al-Naysaburi" and "Muslim al-Qushayri". "Muslim" and "Muslims" are on the stoplist, so "Imam Muslim" links to the scholar, "Sahih Muslim" to Sahih, and a bare "Muslim" (as in "al-Bukhari and Muslim") no longer links to Islam. `BOI_GLOSSARY_VERSION` is 21.

## [1.125.0] - 2026-11-23

No feature removed and no public identifier renamed.

### Added
- before-you-convert-to-islam: seven answers to a viral list of "rules" for converts: entry by the testimony and teaching in stages (Bukhari 1395, 1458, 8; Muslim 121; 8:38), ease and the ban on extremism (Bukhari 39, 69, 5063; 22:78), pork, intoxicants and gambling (2:173, 5:90), fasting and prayer with their exemptions (2:184-185, 4:103), dogs (Bukhari 3225, 2322, 173, 174; Muslim 1574-1575; Ibn Rushd 1:34), tattoos (Bukhari 5940; al-Nawawi on Muslim 2125) and male circumcision (Bukhari 5889; al-Majmu' 1:300-304).
- before-you-convert-women-and-marriage: seven answers on worth (49:13, 4:1, 3:195, 33:35; Tirmidhi 3895; Abu Dawud 236; Bukhari 676), 4:34, female circumcision (Abu Dawud 5271 and its compiler's verdict; al-Majmu' 1:300-301; Ali Jum'a, 2007; Dar al-Ifta), co-wives (4:3, 4:129), modesty (24:30-31, 7:26), seclusion, mosques and marriage (Bukhari 5233, 900, 5066, 5136, 5138) and child marriage (4:6).
- before-you-convert-apostates-and-lgbt-friends: seven answers on apostates (3:86, 4:137, 3:72, 16:106, 2:217, 49:12; Muslim 96 and 1784; Bukhari 6064, 6922, 2620; Ali Jum'a, 2007) and on same-sex desire and friendship (7:81; Bukhari 5269, 6780, 5066, 1356; 49:11, 17:70, 95:4, 39:53, 60:8).
- Images for the three articles from Pexels; credits in `inc/images-data.json`.

### Changed
- Citations, second pass (`docs/CITATIONS.md`): every hadith number (674) and Quran reference (3,549) on the site checked against the standard texts, Quran and Bible quotations compared with the translations named, and the Guillaume, al-Tabari and Church Fathers references read in their texts. Corrected: Quran 35:24 in same-god and 3:52 in will-every-non-muslim-go-to-hell, two Guillaume pages, and the English Standard Version named in six articles that quoted it.

## [1.124.0] - 2026-11-23

No feature removed and no public identifier renamed.

### Fixed
- Glossary auto-links no longer link, or add an honorific to, a word that is only part of someone else's name: Joseph in "Joseph Smith", David in "David Wood", Ibrahim in "Raymond Ibrahim", Ismail in "Edward Ismail", a name after al-, ibn, bin, Abu or Umm, after a title or initial (Mr, Dr., Rev, J.), before ibn / bin / b., or joined by a hyphen (`boi_gl_part_of_name()`). The contextual links pass (`inc/contextual-links.php`) applies the same guard, so neither linker can place an epithet inside another person's name.
- Isma'il the prophet and Isma'il al Faruqi are kept apart: "Isma'il al Faruqi", "Isma'il Faruqi", "Ismail al-Faruqi" and their variants are aliases of the al-Faruqi entry, and "Isma'il" before al / al- / el- / ibn / bin (any case) never takes Ishmael's link or عليه السلام. A phrase no longer matches half of a word joined by an apostrophe ("Isma" in "Isma'il"; `boi_gl_rx()`). The name guard applies only to prophet and person entries (`boi_gl_is_name()`), so "Sahih" and "Imam" titles are unaffected, and an al- before the name itself (al-Bukhari) is read as part of that name.
- New aliases: "al-Bukhari", "Imam al-Bukhari", "Imam Bukhari" (al-Bukhari); "Sahih al-Bukhari" (Sahih); "Musnad Ahmad", "Musnad of Ahmad", "Musnad Ahmad ibn Hanbal" and variants (al-Musnad). `BOI_GLOSSARY_VERSION` is 20, so the Glossary sync picks up the aliases once.
- The guard now passes over a mention that is part of a longer name and links the next one in the same paragraph ("Joseph Smith read of the prophet Joseph"; `boi_gl_first_match()`). The contextual links pass guards every prophet and person name, with or without an epithet (`boi_cl_name_index()`). `tests/glossary-links-test.php` adds ten fixed cases checked against stated expectations.
- "Arab", "Arabs", "anatomy", "history", "Christian" and "Christians" are on the stoplist: they are too common to link.
- "Ahmad" is on the stoplist: in articles it is nearly always Imam Ahmad ibn Hanbal (the Musnad), not the Prophet's name.
- "Holy Spirit", "the Holy Spirit", "Holy Ghost", "Spirit of Truth", "Paraclete" and "Comforter" still link but carry no عليه السلام, since in the articles they usually mean the Christian term (`boi_gl_no_epithet` filter). The link map's cache key is now `boi_gl_map_n2_`, so it rebuilds once.

### Added
- `.claude/VOICE.md` and SSOT D64: the voice standard for articles, glossary and pages, from the owner's voice profile, anti-AI writing style and academic-research method. `.claude/CLAUDE.md` points to it.
- islam-arian-heresy-claim: seven answers to the claim that Islam is a gnostic, Arian heresy refuted by the councils of 325, 431 and "525" and by John of Damascus: the three labels, Arius in Socrates 1.5 against Quran 3:59 and 2:117, the real dates (no council in 525; Constantinople II in 553), Ariminum 359 and Jerome's "the whole world groaned" (Dialogue against the Luciferians 19), John of Damascus's dates, his "it seems... an Arian monk", the Muslims' charge of "Associators" and his account of the Quran (On Heresies 100, Chase translation, FOC 37), and Quran 19:35, 4:171 and 112.
- quran-challenge-met-claim: seven answers to the claim that al-Ma'arri's al-Fusul wa al-Ghayat and The True Furqan met the Quran's challenge (2:23, 10:38, 11:13, 17:88, 52:34; al-Tabari on 2:23): al-Ma'arri's Arab descent, the book's plan and subject from Kanjiyan Khanari, Ghaibi and Farajzadeh (2012) and Jasim and Ali (2024), the biographers' charge, Taha Husayn and Shawqi Dayf, Nicholson's report that the author judged it inferior (1907, p. 318), and The True Furqan (WinePress, 1999).
- hafs-warsh-one-quran: seven answers to a meme setting the twenty transmissions of the ten readings against the Trinity: the readers and transmitters, the three conditions and the Uthmanic rasm, Bukhari 4992, Ibn Mujahid and Ibn al-Jazari, Melchert (2008), the Hafs and Warsh differences in 2:85, 19:19, 42:30 and 43:19, al-Tabari on 1:4 and 5:6, and the Christian canons. The meme itself is shown as the first in-text image.
- Images for the three articles: Commons (CC0), the Walters Art Museum (CC0) and Pexels; credits in `inc/images-data.json`.
- The endmark (SSOT D65): `inc/endmark.php` closes the last paragraph of every article's main text, before the Notes, with the theme's tombstone, a navy square with the gold eight-pointed star (۞), inverted in the dark appearance. It never appears on pages, in FAQs (Details blocks), lists, tables or quotations, or on posts without the listicle block. The placement logic comes from the owner's Endmark plugin (GPL-3.0), folded into the theme. Switch: Theme Options, Display, Endmark (`endmark`, on by default). Styles: `.boi-endmark` in `assets/css/listicle.css`. Test: `tests/endmark-test.php`.

### Changed
- All 191 existing articles: paragraphs split to three sentences at most (1,935 splits), sentence-level clean-up of banned words, phrases and contrastive reframes, and an editorial pass: purpose line, editorial "we" in place of "the site", "the article" and "I", scare-quotes on the opponent's loaded terms, and a closing "God knows best" where the close had no framing. "Jesus ﷺ" corrected to "Jesus (peace be upon him)" in two articles.
- Citations, first pass (`docs/CITATIONS.md`): every note or paragraph in 21 articles that said a claim was "stated from general knowledge" or "not checked" now cites a source that was read, among them Guillaume's Ibn Ishaq, Ibn Sa'd, Fath al-Bari, Ibn Rushd's Bidayat al-mujtahid, al-Kafi, Majmu' al-Fatawa, the Hebrew and Greek texts and Metzger. Claims that the sources did not bear out were corrected or cut, among them the account of Safiyya's choice and two quotations that could not be read in their sources. Sahih Muslim notes use the standard numbering.

## [1.123.0] - 2026-11-23

No feature removed and no public identifier renamed.

### Added
- first-and-the-last: seven answers to the argument that Quran 57:3 confirms Revelation 1:17 and so makes Jesus God: the title in Revelation (1:17, 2:8, 22:13) and Isaiah (41:4, 44:6, 48:12), with Bauckham's reading granted; shared words and shared identity (Quran 9:128, 6:14; Psalm 82:6-7); the Quran's meaning (Muslim 2713; al-Tabari on 57:3; 28:88, 25:58); Revelation's First and Last "died" (1:18, 2:8); "my God" in Revelation (1:1, 1:6, 3:2, 3:12, 3:14, 5:7); the Quran as guardian (5:48, 5:72, 5:75, 5:117) and the reception of Revelation in the East; and al-Rahman, who has no son (19:88-93; al-Baghawi and al-Tabari on 1:1). A featured image and four in-text images: Pexels photographs of Patmos, the Great Isaiah Scroll and Papyrus 47 (Wikimedia Commons, public domain) and a Walters Art Museum Quran frontispiece (CC0). In the reading guide and the related-article links.

### Changed
- The preferred source link (SSOT D63) reads "Add as preferred source" and is led by Google's G on a white disc, in place of the newspaper icon, at the owner's request. `boi_google_g()` in `inc/features.php` draws the G inline as an SVG of four paths, so nothing is fetched from Google. The full wording, with the site's name, is the link's title, and screen readers hear "Add as preferred source on Google". Styles: `.boi-psource__g` in `assets/css/listicle.css`.

## [1.122.1] - 2026-11-23

No feature removed and no public identifier renamed.

### Changed
- iblis-and-the-command-to-prostrate: the four Bible quotations (Hebrews 1:6, Exodus 9:12, 1 Kings 22:23, 2 Thessalonians 2:11) now follow the ESV, and each reference links to its verse. The notes name the ESV in place of the World English Bible.

## [1.122.0] - 2026-11-23

No feature removed and no public identifier renamed.

### Added
- can-god-die: seven answers on the claim that God died on the cross (Wesley; Melito, On Pascha 96; Acts 20:28 and its variant): the everlasting God of the Hebrew Bible (Psalm 90:2, Deuteronomy 32:40, Malachi 3:6, Isaiah 40:28, Psalm 102:26-27; Habakkuk 1:12 and the tiqqune soferim), the immortal God of the New Testament (1 Timothy 1:17, 6:16), heaven cannot contain Him (1 Kings 8:27), Cyril's twelfth anathema, Constantinople II and Tertullian against patripassianism, the innocent for the guilty (Deuteronomy 24:16, Ezekiel 18:20; Quran 6:164), and the Living who does not die (25:58, 2:255, 5:75; Abu Bakr's words, Bukhari 3668).
- paul-and-food-offered-to-idols: six answers on the Jerusalem decree (Acts 15:20, 15:29, 21:25; Leviticus 17-18), the letters to Pergamum and Thyatira (Revelation 2:14, 2:20), Paul's rule in 1 Corinthians 8-10 stated in full, Romans 14 with Mark 7:19 and Matthew 15:20 and Peter's vision (Acts 10:28), Paul's silence on the decree (Galatians 2; Barrett 1965; Didache 6.3, Justin, Origen), and the Quran's food law (5:3, 6:121, 5:5).
- Each has a featured image and four in-text images: Pexels photographs (a Torah scroll, Hagia Irene, Corinth, Pergamon), the Walters Art Museum's CC0 Gospel manuscripts on Flickr and a Matson photograph of the temple area in Jerusalem (Library of Congress, public domain). None shows a prophet. In the reading guide and the related-article links.
- Preferred source on Google (SSOT D63): `boi_preferred_source_url()` and `boi_render_preferred_source()` in `inc/features.php` print a link to Google's preferred-source page for the site's domain under the share links on a post and in the follow band. A deeplink only: no Google script, no Google logo, nothing loaded from Google. Shown only when the site is at the root of a public domain (not a subfolder, a bare host or an IP address). Styled in the theme's colours (`.boi-psource` in `assets/css/listicle.css`), with a dark-band and a dark-mode variant. Switch: Theme Options, Display, Preferred source (`preferred_source`, on by default). Test: `tests/preferred-source-test.php`.

### Changed
- `assets/css/print.css` rewritten with page, type, break and table rules adapted from the Hartija CSS Print Framework (MIT; notice in `docs/CREDITS.md`): 2cm margins, 12pt type, orphans and widows of three, no breaks inside pictures, quotations, table rows or code, repeated table headers, link addresses after outside links in the article text, and the preferred source link, contents, progress bar and other screen-only parts hidden.
- Rebased on 1.121.1. The article counts in readme.txt, README.md and docs/SSOT.md now read 190.

## [1.121.1] - 2026-11-23

No feature removed and no public identifier renamed.

### Changed
- The featured card below the front-page hero lazy-loads its photo (`boi_home_featured_image()` in `inc/features.php`). When it shows the same article as the hero, it requests the rendition the hero already uses at that width, so the browser downloads one image instead of two. `boi_hero_image()` now also returns the hero's post ID.

## [1.121.0] - 2026-11-23

### Added

- Numbered footnote markers link directly to their entries in Notes.
- Five articles gain direct links to catalogue records, manuscript research, legislation and terrorism data.

### Fixed

- Clarified the Haman inscription, the Mesha account in 2 Kings, the dating of the Birmingham parchment and the exceptions in marriage laws.
- Updated the terrorism article with the 2026 Global Terrorism Index and the 2025 Casey audit. The headline now counts all seven entries.
- Revised the homepage answers on Haman and the Birmingham Quran leaves to match their sources.

## [1.120.0] - 2026-11-23

No feature removed and no public identifier renamed.

### Added
- iblis-and-the-command-to-prostrate: eight answers to the charge that God condemned Iblis for an order given only to the angels, that the angels committed shirk by bowing to Adam, and that "because You have put me in error" (7:16) makes God a deceiver. Sources: the Quran (7:12, 38:75, 18:50, 2:34, 12:100, 61:5, 14:22, 15:42, 16:99-100), Sahih Muslim 2996 (graded on dorar.net), Ibn Kathir on 2:34 and 18:50, al-Qurtubi on 2:34 and al-Tabari on 7:16 (Arabic checked against the Shamela texts), the Life of Adam and Eve 13-16, and the Bible (Hebrews 1:6, Exodus 9:12, 1 Kings 22:23, 2 Thessalonians 2:11). Placed in the reading order after quran-iblis-fallen-angels-borrowing.
- Its three images reuse files already bundled from Wikimedia Commons, with captions written for this article.

### Changed
- The article counts in readme.txt, README.md and docs/SSOT.md now read 188, the number check-content.py reports.

## [1.119.0] - 2026-11-21

No feature removed and no public identifier renamed.

### Added
- did-muhammad-perform-miracles: six answers to the claim that the Quran admits Muhammad had no signs (13:7, 29:50, 17:90-93): why signs on demand were refused (17:59, 6:109, 40:78) and the Gospels' parallel (Mark 8:12), the Quran as the sign (29:51, 2:23; Bukhari 4981), the splitting of the moon (54:1-2; Bukhari 3636, 3637) and Badr (8:17), the companions' reports (Bukhari 3576, 3578, 3583, 3584, 4101; Qadi Iyad, al-Bayhaqi), and what a miracle proves (Deuteronomy 13:1-3, Matthew 24:24, John 10:41).
- is-allah-a-deceiver-makr: seven answers on makr (3:54, 8:30, 4:142, 86:15-16, 4:157): the word's meaning (35:43; al-Baghawi quoting al-Zajjaj), every use answering a plot (8:30, 9:40, 27:50), requital named by the deed (42:40, 9:67, 2:15; the Tirmidhi list of names has no "Plotter"), who was deceived in 4:157 (al-Tabari, Ibn Kathir), the Bible's stronger language (Psalm 18:26, 1 Kings 22, Ezekiel 14:9, 2 Thessalonians 2:11), and God as the Truth (4:87, 4:122, 22:6).
- who-is-the-holy-spirit: seven answers: the creed of 381 and the later filioque, Ruh al-Qudus in the Quran (2:87, 2:253, 5:110, 16:102, 26:193, 42:52), the Spirit as Gabriel (2:97; al-Tabari's judgement on 2:87; Ibn Kathir; Bukhari 453, 3212, 3213), the Spirit sent to Mary (19:17-19; Luke 1), the spirit of God in the Hebrew Bible, Gregory of Nazianzus's Oration 31 on the late settling of the doctrine, and "a spirit from Him" (4:171, 15:29, 58:22).
- did-jesus-pray-to-whom: seven answers on the Gospels' praying Jesus (Mark 1:35, Luke 6:12, Matthew 26:39, Hebrews 5:7, John 17:3, 20:17), the prayer he taught (Luke 11:1-2), the two-natures answer of Chalcedon (451) and Constantinople III (681) weighed, and the Quran's Jesus at prayer (19:30-36, 5:117, 4:172).
- Each article has a featured image and four in-text images: the Walters Art Museum's CC0 manuscripts on Flickr, Matson photographs of the Mount of Olives (public domain, from the Library of Congress), Codex Alexandrinus and Papyrus 46 from Wikimedia Commons, and Pexels photographs. None shows a prophet. Credits in `inc/images-data.json`. In the reading guide and the related-article links.

### Changed
- Flickr joins the image sources (SSOT D48, `docs/CREDITS.md`, readme): public domain, "no known copyright restrictions" or CC0 only, after Commons and before Pexels.
- `boi_image_source_name()` (`inc/images.php`) names Flickr and the Library of Congress, so a credit from either is no longer labelled Wikimedia Commons. `docs/CREDITS.md` says an article has up to four in-text images.

## [1.118.0] - 2026-11-20

No feature removed and no public identifier renamed.

### Added
- Nine articles, on questions long argued in online debate: sun-muddy-spring-and-fixed-earth, authority-of-the-sunnah-quran-alone, did-the-quran-say-muhammad-sinned, islam-and-evolution, slander-against-mary, uncreated-quran-and-the-logos, honour-killing-and-islamic-law, women-leading-prayer and oaths-in-the-quran. Each is in the reading guide and the related-article links.
- A featured image and two in-text images for each, drawn by `bin/make-original-graphics.py` (theme graphics, under the theme's licence), since the image sources could not be reached when they were made.

### Added (Content tab)
- A "Replace edited articles" switch (`sync_replace_edited`, off by default; filter `boi_sync_replace_edited`). When it is on, the content sync gives an edited seeded article the new bundled text instead of listing it, after saving the owner's text as a revision, or in the `_boi_sync_previous` meta where revisions are off. If the earlier text cannot be kept, the article is left as it is, and the log says so and where any kept text is. An article the owner chose to keep stays kept, and an edited article the bundle dropped is never trashed. Switching it on starts a sync on the next admin page.
- A body repaired from the old unslashed save is recorded as following the bundle only when its title and excerpt follow it too, so an edited title or excerpt stays listed (or is replaced, with the switch on).

### Changed
- New entries: prophets-marriages-zaynab-and-others (Sawda and 4:128), quran-contradictions-claims (Pharaoh's wife; the first Muslim), fly-hadith-and-adult-suckling (Solomon's wives), who-wrote-the-quran (The True Furqan), buraq-and-miracle-stories (the Night Journey as a dream), who-changed-the-bible (the Diatessaron) and quran-anachronism-claims (al-Samiri). Titles, excerpts and counts follow.
- New paragraphs: prophets-you-may-not-know (Idris and Osiris), first-revelation-demonic-claim (the history of the epilepsy charge; jinn and the diagnosis of delusion), fate-and-free-will (the word makr), women-in-islamic-law-testimony-inheritance (polygamy) and what-former-muslims-testimonies-show (pseudonymous accounts).
- Notes on tafsir and hadith say where the texts can be read, on altafsir.com and searchtruth.com.
- `.claude/FARUQI.md` and SSOT: articles never concede the critic's argument (owner, 2026-11-20).
- The Divine attributes tag has a description, filled in when the new articles are created.
- A newly created article records its content fingerprint, so the date stagger places it in the reading order instead of skipping it.
- fate-and-free-will: the title counts its seven questions.
- The existing articles follow the same rule. About 110 sentences in 65 articles that conceded ground to critics, and the "Strength" grades below firm, are rewritten to answer the critic from the sources. Eleven entry titles that conceded a point are reworded.
- quran-science-claims-graded keeps its address and is now "4 scientific claims about the Quran that hold up on the evidence": the entries on atoms, fingerprints and iron are removed, the 51:47 paragraph moves to the orbits entry, and links to it are retitled.
- The Sources and standards page: "What gets conceded" becomes "How objections are answered".

## [1.117.0] - 2026-11-20

One filter removed: `unlist_posts_enabled`. One function renamed: `boi_pretty_search_enabled()` is now `boi_search_permalinks_enabled()`.

### Changed
- The five features that overlap a plugin (unlisting, readable search addresses, the custom login address, the reading progress bar and the contents list) carry no name, credit, option write or hook of that plugin in their code, styles, settings screen or documentation, outside the detection that names it (owner, 2026-11-20). The GPL and MIT notices the licences require stay in `docs/CREDITS.md`. Release notes before 1.117.0 stay as written.
- Detection stays: each feature still stands aside while its plugin is active, says so on its card, and imports the plugin's saved settings. Unlisting also re-syncs whenever that plugin's list changes.
- Unlisting reads the `unlist_posts` option to import and to re-sync, and no longer writes it. The theme's list lives in the per-post `_boi_unlisted` flags, cached in `boi_unlisted`. The sync is recorded only once every flag is written, so a failed write is retried. `boi_unlist_enabled()` reads only the `boi_unlist_enabled` filter.
- SSOT D40 and D62 restated to match.

### Added
- The `[boi_contents]` shortcode places the contents in the text, with the same attributes as before. `[wp_toc]` and `[auto_toc]` stay registered, so texts written for that plugin render unchanged.

## [1.116.0] - 2026-11-19

No feature removed and no public identifier renamed. Fourteen Glossary addresses retire, with redirects.

### Changed
- Fourteen Glossary terms that had a plain entry and a second "X, al-" entry now have one entry each: uswah-hasanah (from al-uswah-al-hasanah), din (din-al), haqq (haqq-al), hudud (hudud-al), ijma (ijma-al), ijtihad (ijtihad-al), kitab (kitab-al), qisas (qisas-al), qiyas (qiyas-al), sahih (sahih-al), sunnah (sunnah-al), tanzil (tanzil-al), usul-fiqh (usul-al-fiqh) and wahy (wahy-al). The plain entry keeps its slug and wording, and gains the other entry's title and aliases, its page reference to al-Faruqi's list, its "misread" note and its sources where it had none, and its related terms. Related-term links across the Glossary point to the surviving entry. The Glossary has 784 entries.
- The fourteen old slugs are in `boi_glossary_retired_slugs()`: the sync deletes their pages and `inc/renamed-slugs.php` answers their addresses with a 301 (D49). `BOI_GLOSSARY_VERSION` is 19.
- `bin/glossary-name-baseline.json` drops the nine shared names these merges resolved.
- The duplicate pages are deleted automatically on every site, whatever their status or the surviving entry's status (owner's decision, 19 November 2026).
- Five pairs from the same audit stay apart, because the two entries name different things: `alim` (a scholar) and `alim-al` (the divine name), `bayt-al` (the Kaaba) and `al-bayt-al` (the Prophet's household), `salam` (peace) and `salam-al` (the divine name), `rasul` (the word) and `rasul-al` (the Prophet's title), `ashari` (the school) and `ashari-al` (its founder).

## [1.115.2] - 2026-11-19

No feature removed and no public identifier renamed.

### Added
- Pictures for the four articles on the canon of scripture, the only seeded articles without them: jamnia-and-the-hebrew-canon (the Aleppo Codex and the Great Isaiah Scroll), earliest-new-testament-lists (Codex Alexandrinus, Papyrus 46 and the Muratorian fragment), disputed-books-of-the-new-testament (Codex Claromontanus V, Codex Vaticanus at the opening of Hebrews, Codex Sinaiticus) and revelation-warning-and-the-canon (a miniature of the war in heaven from about 1295, Dürer's Four Horsemen and a Greek Gospel book, all three from the Cleveland Museum of Art). The Commons files are public domain and the Cleveland ones CC0. None shows a prophet (D30).

## [1.115.1] - 2026-11-17

No feature removed and no public identifier renamed.

### Changed
- 46 sentences in thirteen articles that denied one claim before stating another now state the claim directly, following the owner's writing rules (3F): jeremiah-new-covenant-hebrews-and-the-quran, what-the-pagans-of-mecca-said-about-allah, will-every-non-muslim-go-to-hell, jews-behind-the-stone-hadith, can-a-muslim-befriend-a-non-muslim, women-in-hell-and-deficient-intelligence-hadith, three-divorces-and-the-one-night-marriage, was-muhammad-a-narcissist, safiyya-and-the-women-captured-in-war, what-former-muslims-testimonies-show, when-a-stranger-online-calls-islam-a-cult, nine-questions-from-the-floor-islamic-dilemma-debate and al-zutt-allegation. No fact, quotation or note changes.

## [1.115.0] - 2026-11-15

No feature removed and no public identifier renamed. The PHP requirement changes.

### Changed
- **Requires PHP 8.4** (was 7.4), in `style.css`, `readme.txt`, `README.md` and `docs/SSOT.md` (D61). The Content checks workflow now lints and runs every `tests/*-test.php` on PHP 8.4.
- **The contents list is adapted from WP TOC** (D62), in `inc/anatomy.php`:
  - level-three headings get ids and are nested under their section in the list;
  - ids are made unique against every id in the text, not only other headings, and an Arabic heading keeps a readable Arabic id instead of a percent-encoded one;
  - headings with the class `no-toc` or a `data-no-toc` attribute, empty headings and headings inside a template element are left out;
  - pages show the contents too (`templates/page.html`), under the same Contents switch, but not the front page;
  - the `[wp_toc]` and `[auto_toc]` shortcodes place the list in the text, with WP TOC's attributes `tags`, `title`, `depth`, `min`, `collapsible` and `collapsed`; a text that places its own list gets no list at its head;
  - the page graph gains a SiteNavigationElement with one WebPageElement per section, and the article gains `accessibilityFeature: tableOfContents`, whether the list is at the head or placed by the shortcode;
  - when the WP TOC plugin is active the theme stands aside.
- `assets/css/anatomy.css`: styles for the nested list and the folded list; the stylesheet also loads on pages.
- The Contents switch's help text in Theme Options names pages, the nesting and the shortcode.

### Added
- `tests/toc-test.php`: 35 checks of the ids (quoted or not), skipped headings, the tree, the shortcode settings, where the shortcode may leave its marker and the list that replaces it.
- `docs/CREDITS.md`: WP TOC and the MIT notice of Ikram Hawramani's original work.
- i-read-the-entire-quran-reply: the images promised in 1.113.0, all from Wikimedia Commons: a fourteenth-century Moroccan Sahih al-Bukhari, the Taroudant Bukhari of 1097 (CC0), Papyrus 46, a fragment of Surat 'Abasa and al-Qundusi's Basmala. None shows a person.

## [1.114.0] - 2026-11-09

Seeded articles follow the bundle, safely. No feature removed, no identifier renamed.

### Changed
- Population updates an article only while a fingerprint recorded when the theme wrote it proves the owner has not edited it. An article with no record counts as edited. The older rule that took a never-modified article for untouched is removed.
- An article the bundle dropped goes to the Trash when it is untouched, and only articles that carry `_boi_sync_key` are candidates.
- A corrected article reaches the site without a version bump: the sync runs when the manifest checksum changes.

### Added
- `inc/content-sync.php`: the review card on Theme Options, Content (dry run, diff, Take the bundled text, Keep mine, Run the review now, a log of the last 100 changes), the supersedes map with a 301 at any address, hiding through the unlist module and the Trash, the guards, and the `BOI_DISABLE_CONTENT_SYNC` switch.
- `inc/data/supersedes.json` (empty), `inc/data/seed-manifest.json` and `bin/seed-manifest.php`. `bin/check-content.py` checks that the manifest is current.
- `tests/content-sync-test.php`.
- The integrity check is never cached, a "Keep mine" on an article to be replaced holds when a guard later clears, the bundled slug is recorded before an article is trashed so its old address still redirects, and the text record moves with a renamed article. The legacy refresh form obeys the kill switch, a replaced article's "Keep mine" holds whether or not its slug stays in the bundle, and the fallback hiding also cuts superseded IDs out of queries that name their posts.

## [1.113.6] - 2026-11-09

Verification pass on `does-islam-teach-the-bible-was-corrupted`. No feature removed, no identifier renamed.

### Changed
- Notes: Ibn Kathir on 12:100 (vol. 4, p. 412) and on 6:115 (vol. 3, p. 322), al-Qurṭubī on 5:13 (vol. 6, p. 115) and on 15:9 (vol. 10, pp. 5 to 6), the page of Ibn al-Qayyim's three views (vol. 2, p. 351), and al-Haythamī's attribution of the Muʿādh report to al-Bazzār in full and to Aḥmad in abridged form (vol. 4, p. 309). All were read in the Shamela text. The claims in the article text match what the pages say.

## [1.113.5] - 2026-11-09

Canon articles and corrections. No feature removed, no identifier renamed.

### Added
- Four articles: `jamnia-and-the-hebrew-canon`, `earliest-new-testament-lists`, `revelation-warning-and-the-canon` and `disputed-books-of-the-new-testament`. They join the reading order after `second-peter`. They ship without photographs; D30 asks for three each, to come from Wikimedia Commons.
- `docs/CREDITS.md`: Davidson's history of the canon, as a public-domain text.

### Changed
- `pauline-letters-authorship`: the Muratorian fragment is called "usually dated to the later second century", the letter to the Alexandrians may mean Hebrews, and the canon is said to have "taken shape" instead of "closed" with 2 Peter 3:16.
- `septuagint`: the lists of the Ethiopian church vary between authorities.
- Page references to Davidson's history added to the notes of `septuagint`, `second-peter`, `who-changed-the-bible`, `oldest-bible-codices`, `early-christians-yahweh-evil-gnosticism-marcion` and `pauline-letters-authorship`.

## [1.113.4] - 2026-11-09

WCAG 2.2 AA pass. No feature removed, no identifier renamed.

### Fixed
- One focus ring for every control, in the accent that swaps with the light and dark switch. The footer uses its own link colour (2.4.7, 1.4.11).
- Contact and search field edges use accent-5 and read at 3:1 or better. Before, the pale accent-6 rule measured 1.3:1 (1.4.11).
- Category links and lead kickers are 24 pixels tall at every width. Before, they were 16 to 18 pixels tall on wide screens (2.5.8).
- The glossary bar is a region named "Glossary tools" (1.3.1).
- Smooth scrolling stops when the visitor asks for reduced motion (2.3.3).

### Added
- `tests/axe-check.js`: axe-core on the main templates at 375 and 1280 pixels.

## [1.113.3] - 2026-11-09

Content attribution. No feature removed, no identifier renamed.

### Changed
- `does-islam-teach-the-bible-was-corrupted`: the Notes and the upgrade record credit the compilation of reports, with no personal name and no article title. Every reference, grading and unchecked item stays.
- `docs/CREDITS.md`: a Sources of material entry credits the compiler there, and only there.
- `docs/SSOT.md`: a contributor rule that compilers are credited in the credits only.

## [1.113.2] - 2026-11-09

Mobile-first audit at 320, 360, 375, 390, 414, 480, 768, 1024 and 1280 pixels on 17 page types. No feature removed, no identifier renamed.

### Fixed
- Wide screens: layout shift on first load fell from 0.75 to under 0.01. The header menu was measured in the fallback font and again in Ysabeau Office, so the header changed height and pushed the page down 52 pixels. `boi_preload_fonts()` now preloads Ysabeau Office, EB Garamond Regular and Platypi.
- Long titles, breadcrumbs, excerpts and links wrap inside their column. Before, an unbroken long title in a list or an article ran 600 to 2,000 pixels past its column and was cut off by the page edge.
- Home page section cards (`.boi-sections`) fit a 320 pixel screen; the grid minimum is now `min(17rem, 100%)`.
- "Full answer" links on the home page are 24 pixels high or more. Links in post lists, post tags and related-article links get a finger-sized target below 782 pixels and on touch screens.
- The menu button reports `aria-expanded` as the menu opens and closes (`assets/js/nav-state.js`).

## [1.113.1] - 2026-11-09

The lead and list reacts to hover, focus and tap, with category tabs. See `readme.txt`.

## [1.113.0] - 2026-11-08

No feature removed and no public identifier renamed.

### Added
- i-read-the-entire-quran-reply: a reply to A. C. Rosenthal, "I read the entire Quran, all the Hadiths, and the Sira. Here is what I found." (May 2026). Seven answers: what he gets right; four factual errors (al-Suyuti shortened the abrogation lists, Ibn Ishaq was no companion, the poets' killings rest on rejected reports, 2:191 is bounded by 2:190); the arrangement of the Quran and of Paul's letters; "the founder is the standard" against 18:110 and the verses that correct the Prophet; sinlessness and purity; God's love (85:14; 7:156; 39:53; Bukhari 7405); and salvation by mercy (Bukhari 6467). Links to the site's articles on each hard text. Its images follow in a later release. In the reading guide under the Prophet and the hard questions, and in the related-article links.

## [1.112.0] - 2026-11-08

No feature removed and no public identifier renamed.

### Added
- quran-iblis-fallen-angels-borrowing: a reply to Leo Jung, *Fallen Angels in Jewish, Christian and Mohammedan Literature* (Philadelphia: Dropsie College, 1926), which argues that the Quran took the angels' question (2:30), Iblis's refusal and Harut and Marut from Jewish and Christian legend. Seven answers from Jung's own pages: his use of later Muslim legend as if it were the Quran; the angels who question and are not punished; Iblis who disobeys and does not rebel; the Augustine passage that says nothing about the jinn; the Venus tale that Muslim scholars rejected; and a witness, Pirke de Rabbi Eliezer, that Jung dates after the Quran. A featured image and four in-text images, all public domain from Wikimedia Commons: two 1930s Matson photographs of Babylon, a page of al-Tabari's History, the Bomberg Talmud and a Syriac manuscript of Ephrem. None shows a prophet. In the reading guide after the article on Talmud, midrash and apocrypha, and in the related-article links.
- The Jinn tag, now on two articles, gains a description.

### Fixed
- quran-pronoun-shifts-iltifat and the new article: a cross-link to another article was left as Markdown text and now prints as a link. Unedited copies refresh on the version change.

## [1.111.1] - 2026-11-08

No feature removed and no public identifier renamed.

### Added
- quran-pronoun-shifts-iltifat: a featured image and four in-text images, all public domain from Wikimedia Commons: an Abbasid Kufic folio; a page of al-Zamakhshari's *al-Kashshaf* (BnF Arabe 6313); a NOAA photograph of rain at sunset; a Kufic folio with 48:27–28 (Freer F1930.62); and the opening chapter in the Quran of Baybars al-Jashnakir (British Library Add MS 22406). None shows a person. Credits in `inc/images-data.json`.

### Changed
- `bin/commons-api.py`: `--dry-run` accepts any inline position, so a set of images can be tried out before the first is installed.

## [1.111.0] - 2026-11-07

No feature removed and no public identifier renamed.

### Added
- quran-pronoun-shifts-iltifat: why the Quran turns between "He", "We" and "I", and between "you" and "they". Six answers from M. A. S. Abdel Haleem (BSOAS, 1992), Neal Robinson (*Discovering the Qur'an*, 1996) and Mustansir Mir (*Islamic Studies*, 1990): Nöldeke's objection stated first, the device and its name in Arabic rhetoric, where the turns fall, the singular and plural of God's speech, how the turns keep the Messenger outside the speech, and Mir's reading of 2:217. A featured image and four in-text images, all public domain from Wikimedia Commons, fetched with `bin/commons-api.py`. It is in the reading guide after the grammar article and in the related-article links.

### Changed
- quran-grammar-errors-claim: a closing paragraph links to the new article.
- `docs/UPGRADING.md`: the 1.100.12 upgrade note moves to its place in version order.

## [1.110.1] - 2026-11-07

### Changed

- The three editorial work lists move into `docs/UPGRADING.md`, under a new Content review section: `docs/CONTENT-REVIEW.md` becomes "Citations to check", `docs/SHAMELA-REVIEW.md` becomes "Shamela and sunnah.com review", and `docs/POLEMICS.md` becomes "Objections catalogue". Their headings are nested two levels down and their text is unchanged, except that the catalogue's three pointers to `docs/CONTENT-REVIEW.md` now point to "Citations to check". The three files are removed, and the README file tree names the docs folder's remaining files.
- `docs/UPGRADING.md` gains three roadmap items under Next: one limit for meta descriptions (130 or 160 characters), a stricter test before `boi_migrate_seed()` refreshes an article, and the theme's PHP checked against the owner's `php-maintainable-code` skill.

### Added

- `bin/commons-api.py`, a command-line tool for Wikimedia Commons. `info` prints a file's licences, author, size and description from Magnus Manske's Commons API, or from the MediaWiki API when that does not answer. `fetch` downloads the original, saves it as AVIF (1,400 pixels wide for a featured image, 960 for an inline one) and records its credit in `inc/images-data.json`. It refuses any licence but public domain or CC0, keeps an image already in place unless `--replace` is given (D48), and with `--dry-run` changes nothing in the theme. The tool is in `bin/`, so it is not in the theme zip.

Nothing on the site changes.

## [1.110.0] - 2026-11-07

No feature removed and no public identifier renamed.

### Added
- jeremiah-new-covenant-hebrews-and-the-quran: Jeremiah 31 read in full, the same law written inside, the renewals of the covenant in Deuteronomy, Joshua and 2 Kings, how Hebrews reads the passage, and the covenants of the Quran. Quotations checked in the World English Bible and on the Quran.com API; the Septuagint wording and the Luke 22 manuscript note are flagged as general knowledge.
- what-the-pagans-of-mecca-said-about-allah: what the Quran and early reports say the Meccans believed about Allah, and why the moon-god thesis is weak at Mecca. It says that no Meccan text survives and that Muslim 1185 was read in a translation whose wording should be rechecked.
- A featured image and four in-text images for each (Pixabay; none shows a prophet). Both are in the reading guide and the related-article links.

## [1.109.1] - 2026-11-07

No feature removed and no public identifier renamed.

### Changed
- "In the classical dictionaries" notes on five more entries: greed-and-avarice, deception, inheritance, corruption and hukm (al-Raghib, Mufradat). 67 entries now carry notes. `BOI_GLOSSARY_VERSION` is 18, so the Glossary rebuilds once.

## [1.109.0] - 2026-11-07

No feature removed and no public identifier renamed.

### Added
- nine-questions-from-the-floor-islamic-dilemma-debate: nine audience questions from the question session at the end of the debate transcript the owner supplied, each answered with what the speaker said, where the site agrees or differs, and a link to the article that holds the evidence. It names no one. A featured image and four in-text images (Pixabay; none shows a prophet).

### Changed
- al-zutt-allegation: the chain of the report (Musnad Ahmad, with the parallel in al-Tirmidhi 2861) and the objections to it (ʿAmr's hearing, Ibn Kathir, the Musnad's editors, Muslim 450), as reported by IslamQA's Arabic answer. The notes say that the primary books and the narrators' gradings were not opened, and no narrator is scored.

## [1.108.1] - 2026-11-07

### Fixed

- can-a-muslim-befriend-a-non-muslim shows its three in-text images again. The edit that softened its reading of "ally" (c573427) rewrote the article without its three figure blocks, so the images recorded for it in `inc/images-data.json` were never placed. The blocks are back where they stood before the edit.
- The documents agree with the code again: `README.md` names `inc/social-meta.php` in the load order and describes link previews; the seeded article count reads 164 (it read 152) in `README.md`, `readme.txt`, `docs/SSOT.md` and `docs/UPGRADING.md`; `README.md` says every article has at least two in-text images (61 have two, the rest three to five) and that only featured images are copied into the media library, the in-text images being served from the theme; and `readme.txt` carries the short entries for 1.101.0 to 1.101.3.
- `docs/SSOT.md` (D46) and `docs/UPGRADING.md` describe the links to other sites as plain cross-links, as the documentation standard requires of shipped documents.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited.

## [1.108.0] - 2026-11-07

A new article. No feature removed and no public identifier renamed.

### Added
- when-a-stranger-online-calls-islam-a-cult: six claims from a hostile online thread answered from the sources, with footnotes that say what was and was not checked. It names no one and quotes no insult. It has a featured image and three in-text images (Pixabay; D48 swaps can follow; none shows a prophet, D30).
- A description for the tag Hijab, which two articles now use.

## [1.107.0] - 2026-11-07

Glossary, fourth batch of excerpts from al-Rāghib's *Mufradāt*. No feature removed and no public identifier renamed.

### Added
- "In the classical dictionaries" notes on twenty-one more entries: anger, adultery, bidah, covenant, death, envy, forgiveness, itikaf, khawf, khayr, naskh, qasas, rizq, ruku, sidq, sujud, tafsir, tanzil, tawaf, yaqin and zinah. 62 entries now carry notes.

### Changed
- `BOI_GLOSSARY_VERSION` 16 to 17, so the Glossary sync rebuilds the changed pages on existing sites.

## [1.106.1] - 2026-11-07

Tooling. No change to the site.

### Added
- `bin/check-content.py` refuses a Glossary entry whose title or alias is already used by another entry, because the link map keeps the first match (a duplicate Sabr entry shipped in review for this reason). The 65 names already shared are listed in `bin/glossary-name-baseline.json` with the entries that share each one; those pairs pass, and any other entry that uses one of those names is refused. Names are compared trimmed and lowercased, as the link map does.

## [1.106.0] - 2026-11-07

Glossary: one new entry and more classical-dictionary excerpts. No feature removed and no public identifier renamed.

### Added
- One entry, Ruh (the spirit), with Quran references and al-Rāghib excerpts. A first Sabr entry was dropped before release: the Glossary already has the patience entry as Adversity (Arabic ṣabr), so the ṣabr excerpts went onto that entry.
- "In the classical dictionaries" notes on seventeen existing entries: ihsan, quran, umrah, qiblah, din, ibadah, shahada, taharah, fitna, batil, ilm (al-ʿIlm), adhan, hypocrites, atonement and repentance, justice, divination and the unseen, and adversity. Forty-two entries now carry notes.

### Changed
- `BOI_GLOSSARY_VERSION` 15 to 16, so the Glossary sync creates the new entries and rebuilds the changed pages.
- The Glossary has 798 entries.

## [1.105.0] - 2026-11-07

Glossary, second batch of excerpts from al-Rāghib's *Mufradāt*. No feature removed and no public identifier renamed.

### Changed
- `BOI_GLOSSARY_VERSION` 14 to 15, so the Glossary sync re-runs on existing sites and the "In the classical dictionaries" notes (1.103.0 onward) reach entry pages already built.

### Added
- "In the classical dictionaries" notes on nine more entries: hikmah, zulm, tawakkul, dhikr, fiqh, riba, rasul, haram (al-Ḥarām) and hijrah. Twenty-four entries now carry notes. Same method as 1.103.0: the Arabic is copied from the Arabic Lexicon page it links to, and the English is the site's own paraphrase.

## [1.104.0] - 2026-11-07

The official Pexels JavaScript client is part of the theme. No feature removed and no public identifier renamed.

### Added
- An Images tab in Theme Options (nine tabs now): a Pexels key field (stored in the `boi_settings` option, or `BOI_PEXELS_KEY` in `wp-config.php`) and a photograph finder. Search, then copy the plan entry for `bin/stock-images.json`.
- `assets/js/vendor/pexels/main.umd.js`, the `pexels` package 1.4.0 (MIT) unchanged, with a README; `assets/js/admin-images.js`; styles in `assets/css/admin-settings.css`. They load on the Theme Options screen for administrators only.

## [1.103.0] - 2026-11-07

Glossary: excerpts from the classical Arabic word-books. No feature removed and no public identifier renamed.

### Added
- An optional `lexicon` record on a Glossary entry (root, and notes of source, Arabic excerpt, English paraphrase and link), shown as "In the classical dictionaries" (`boi_glossary_lexicon_section()` in `inc/glossary.php`, `assets/css/glossary.css`). `bin/check-content.py` checks that each note has all four parts, that its link is on arabiclexicon.hawramani.com and that an excerpt stays within 450 characters.
- Fifteen entries carry notes: islam, iman, tawhid, shirk, kufr, jihad, sawm, wali, kitab, qadar, nabiyy (al-Rāghib al-Iṣfahānī, *al-Mufradāt*) and sunnah, hajj (Ibn al-Athīr, *al-Nihāya*), sharia, hijab (al-Rāghib). Each Arabic excerpt was copied from the Arabic Lexicon page it links to and then trimmed to the passage glossed; the English is the site's own paraphrase.

## [1.102.0] - 2026-11-07

Eight new articles that answer the arguments in a collection of ex-Muslim testimonies. No person and no book is named; the articles answer claims and leave people alone. No feature removed and no public identifier renamed.

### Added
- will-every-non-muslim-go-to-hell, jews-behind-the-stone-hadith, can-a-muslim-befriend-a-non-muslim, women-in-hell-and-deficient-intelligence-hadith, three-divorces-and-the-one-night-marriage, was-muhammad-a-narcissist, safiyya-and-the-women-captured-in-war and what-former-muslims-testimonies-show, each with footnotes that say what was and was not checked on a printed page.
- Reading-order slots, seed entries and related-article links for all eight.
- Each has a featured image and three or four in-text images, all Pixabay photographs (Wikimedia Commons is first under D48 and swaps can follow). None shows a prophet (D30), and captions say where a photograph is only a stock picture.

## [1.101.3] - 2026-11-06

### Changed

- The last seven short articles reach at least 1,600 words of body text, so every one of the 155 seeded articles now carries between 1,600 and 2,500. fighting-verses-in-context (1,528 to 1,606) adds the purpose the fighting verses state (2:193, 8:39, 8:61, 60:7); medina-jewish-tribes-and-qurayza (1,528 to 1,611) the Quran's distinction between those who fought and those who kept faith (3:113, 60:8); talmud-midrash-apocrypha-borrowing (1,529 to 1,613) the Quran's own record of the borrowing charge (16:103, 25:5); six-articles-of-faith (1,530 to 1,612) the verses behind the order of the creed (2:285, 4:136, 54:49); islamic-rites-before-islam (1,557 to 1,647) what the Quran removed from the pagan pilgrimage (7:31, 9:37), and a neutral pronoun for the generic reader; same-god (1,576 to 1,639) Paul at Athens (Acts 17:23); islamic-art-and-the-one-god (1,579 to 1,637) the Mamluk mosque lamps inscribed with the verse of light. Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited.

## [1.101.2] - 2026-11-06

### Changed

- Three more articles reach at least 1,600 words of body text. women-in-the-prophets-life (1,453 to 1,642) adds the hadith ranking Khadija beside Mary (Bukhari 3432) and Umm Salama's question behind Quran 33:35. apostasy-in-islam (1,446 to 1,608) adds the Hudaybiyya term that Muslims who went over to Quraysh would not be returned (Muslim 1784) and the pardon of Abd Allah ibn Sa'd, with how each side of the debate reads them. quran-anachronism-claims (1,458 to 1,639) answers the charge that Talut's river test belongs to Gideon. Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited.

## [1.101.1] - 2026-11-06

### Changed

- Six articles brought within the 1,600 to 2,500 word range for body text. kaab-ibn-al-ashraf-and-the-poets (917 to 1,604) gains the Bukhari chapter on deception in war, the agreement the Jews of Medina wrote with the Prophet after Ka'b's death (Abu Dawud 3000), the Muwatta's report that the party sent to Abu Rafi' was forbidden to kill women and children, the answering of hostile verse with verse through Hassan ibn Thabit, the pardons of Ka'b ibn Zuhayr and Ibn al-Ziba'ra, Watt's acceptance of the poet stories and why the article does not, and the rule that penalties belong to the courts, with al-Azhar's condemnation of the 2015 Charlie Hebdo attack. hijab-and-modesty, who-changed-the-bible, homosexuality-in-islam and verses-read-differently, each a word or two short, gain a sentence. islamic-dilemma (2,509) drops a sentence that repeated its neighbours and now reads 2,489. Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited.

## [1.101.0] - 2026-11-06

### Added

- Link previews. Every indexable view carries Open Graph and Twitter Card tags (`inc/social-meta.php`), so an article shared on WhatsApp, Facebook, X, LinkedIn or Telegram shows its title, description and picture instead of a bare address. The tags reuse the title, description and canonical address the theme gives search engines. Link previews do not show AVIF, so the picture is a JPEG copy of the featured image, no wider than 1,200 pixels, made once in `uploads/boi-share/` and made again only when the image changes. With an SEO plugin active the theme prints none, as the plugin prints its own.

### Changed

- The Keep reading list at the end of each article shows six related articles in two rows of three. It showed four in a grid that fitted three to a row, which left the fourth card alone on a second row. `bin/build-related.py` keeps the six best matches and `inc/related-articles.json` is rebuilt. The renderer cuts the list to a multiple of three, so an unlisted article never leaves a gap, and the fallback by section asks for six. On phones each card sets a small picture beside its title.

### Fixed

- Opening a question in the front-page questions band no longer leaves an empty space beside it. The featured questions sat in a grid of rows, so an opened answer made its whole row taller and left a gap under its closed neighbour. They now sit in two columns that each stack on their own, alternating so they still read across; on phones the columns merge back into one list in the original order.
- The author archive's title tag read "Best of Islam | Best of Islam", because the author account carries the site's name. It now reads "Who writes Best of Islam | Best of Islam", or "Articles by <name>" for any other author, and its description no longer reads "Articles by Best of Islam on Best of Islam".

## [1.100.21] - 2026-11-06

Images, batch 9: the last thirteen articles below the image rule (about one in-text image per two entries) gain images. No feature removed and no public identifier renamed.

### Changed
- comma-johanneum, old-testament-variant-readings, kings-and-chronicles-numbers, genealogies-of-jesus, bible-alteration-claim-before-islam, covenant-of-the-prophets, torah-on-the-cushion-hadith, who-changed-the-bible, muhammad-never-wrote-it-down and ransom-bible-quran gain two images each; revelatory-exegesis, seal-of-the-prophets and ask-those-who-read-the-scripture gain one each. Every in-text image in these articles, old and new, now has a caption, and each figure sits beside the entry it illustrates. The original star patterns are captioned as original artwork.
- All new pictures are Pexels photographs (Wikimedia Commons is first under D48, and swaps can follow); none shows a prophet (D30). Captions say where a photograph is only a still life or a stock picture.

## [1.100.20] - 2026-11-06

Three new articles that answer the arguments in an ex-Muslim memoir, without naming the author or the book, and without any comment on her inner life. No feature removed and no public identifier renamed.

### Added
- `a-father-says-this-is-islam` ("When a father says \"this is Islam\": 7 rules checked against the sources"): striking a wife, forcing a marriage, a father's say over a daughter's career, mockery, public shaming and "family honour", women in the house and the mosque, and hatred and conspiracy talk presented as faith, each tested against the Quran and the Prophet's sayings with a verdict.
- `sadness-and-depression-in-islam` ("Is it un-Islamic to feel empty or depressed?"): the Quran on Jacob, Mary, Job and Jonah, the Prophet's tears and his prayer for refuge from worry and grief, the command to seek treatment, and al-Balkhi, with a note on what to do in a crisis.
- `why-does-god-allow-suffering` ("Why does God allow suffering?"): six answers from the sources and where they stop.
- Each has a featured image and three or four captioned in-text images from Pexels; none shows a prophet (D30). Quotations of the sources were read on the Quran.com API and in the English text of the hadith-api edition; the notes say what was not checked on a printed page.

## [1.100.19] - 2026-11-06

Images, batch 8: ten articles below the image rule (about one in-text image per two entries) gain thirteen images. No feature removed and no public identifier renamed.

### Changed
- islam-religion-of-peace, first-revelation-demonic-claim, nabi-and-rasul, messenger-to-every-nation, muhammad-and-the-hebrew-prophets, ishmael-in-the-quran-and-genesis and no-compulsion-in-religion gain one image each; holy-war-in-the-bible, septuagint and oldest-bible-codices gain two each. Every in-text image in these articles, old and new, now has a caption, and each figure sits beside the entry it illustrates (the Hira cave photograph is at the first-revelation accounts).
- The new pictures come from Wikimedia Commons (Papyrus Rylands 458, public domain) and from Pexels (the rest, because the Commons API was refusing requests when the Codex Alexandrinus pages were fetched); none shows a prophet (D30). The star patterns already in some articles are captioned as original artwork.

## [1.100.18] - 2026-11-06

Images, batch 7: eleven articles that were one image short of the rule (about one in-text image per two entries) gain one. No feature removed and no public identifier renamed.

### Changed
- early-christians-charged-others-with-corrupting-scripture, quran-word-kitab-meanings, trinity-in-the-hebrew-bible-tested, matthew-fulfilment-quotations-checked, gods-attributes-and-anthropomorphism, temporary-marriage-mutah, muslims-by-the-numbers, kharijites-and-takfir, funeral-dhikr-dua, magic-jinn-and-satan-hadiths and prophets-marriages-zaynab-and-others each gain an in-text image. Every in-text image in these articles, old and new, now has a caption, and each figure sits beside the entry it illustrates.
- The new pictures come from Wikimedia Commons (Papyrus 52 and Rublev's Trinity icon) and from Pexels (the rest, because the Commons search was too slow); none shows a prophet (D30). Captions say where a photograph is of somewhere else.
- temporary-marriage-mutah says "seven points" and its title and excerpt now say 7, matching its seven entries. quran-word-kitab-meanings counts its moderate points correctly. The Muslims-by-the-numbers caption dates the 369 million to 2020. The funeral-dhikr-dua picture is described as prayer beads on an open book, not on a Quran. The notes in `bin/fetch-stock-images.py` and `inc/inline-images.php` say up to six in-text images, as the rule allows.

## [1.100.17] - 2026-11-05

The theme now speaks of "the other sites" in its settings and notes, and the docs name the subfolder favicon step. No feature removed and no public identifier renamed.

### Changed
- The Contextual Links admin page, its help text and the code comments in `inc/contextual-links.php` and `inc/security.php` say "the other sites". The `sister` option keys and the `boi-ctx-link--sister` class keep their names.
- `readme.txt` and `README.md` say that a site in a subfolder needs a copy of `favicon.ico` at the domain root, because browsers ask for it there and WordPress never sees the request.

## [1.100.16] - 2026-11-05

Reflections, the sections and the archives open with a lead and list. No feature removed and the front page is unchanged.

### Added
- A lead and list on the first page of Reflections (`templates/home.html`), of each section (`templates/taxonomy-listicle-topic.html`) and of each archive (`templates/archive.html`). The newest piece leads, large, with its title on a dark band at the foot of the image and a short gold rule above it. Its credit sits below the image. The next five stand in a list on the right, each a 16:9 thumbnail with the title beside it. On a phone the lead comes first.
- The pieces it shows leave the grid below, so each page still holds 10 pieces and page 2 starts where it did.
- With fewer than five pieces, or a lead with neither a featured image nor a bundled one, nothing changes. Unlisted posts never appear in it.
- `inc/lead-list.php` (`boi_lead_list()`, the `bestofislam/lead-list` block), `assets/css/lead-list.css`, loaded on the first page of Reflections, the sections and the archives, and `tests/lead-list-test.php`.

### Changed
- The image code of the front page's featured lead and of "Keep reading" moves into `boi_lead_image()` and `boi_list_thumbnail()` in `inc/features.php`, and the image-credit block's line into `boi_image_credit_markup()` in `inc/images.php`, so the lead and list shares them. Their output is unchanged: the front page's HTML is byte for byte the same.

## [1.100.15] - 2026-11-05

The browser icon set is complete. No feature removed.

### Added
- `assets/images/favicon.ico` (16, 32 and 48px), `icon-192.png`, `icon-512.png`, `icon-maskable-512.png` and `site.webmanifest`, rendered from `favicon.svg`. The existing `favicon.svg`, `favicon-32.png` and `apple-touch-icon.png` are kept.
- `boi_fallback_favicon()` adds the manifest link and `theme-color` (#0D2B4F) to the site, the login screen and the admin, still only while no Site Icon is set.
- `boi_serve_favicon()` answers `/favicon.ico` with the icon: a day's cache and an ETag, with a 304 while it is unchanged, and HEAD requests get the same headers. With a Site Icon, WordPress redirects to it, as before.
- The drop-ins, the static pages and the per-site copies carry the 32px icon as a data address (`{{ICON}}` in `assets/error-pages/page.html`, filled by `boi_error_page_icon()`), so the tab shows it on any path and in a subfolder install.

## [1.100.14] - 2026-11-05

Documentation only.

### Changed
- The FTP update steps in `readme.txt` and `docs/UPGRADING.md` send the theme's `.htaccess` files first (the theme folder's, then `docs/`, and `bin/` and `tests/` when the copy has them), so its private files stay closed to visitors while the rest uploads.
- `.claude/skills/theme-docs/SKILL.md` takes the refreshed standard.

## [1.100.13] - 2026-11-05

The article anatomy: the pieces a single article was missing. No band, setting or address removed, and no public identifier renamed.

### Added
- `bestofislam/answer-box`: "In short" at the head of an article. It lists the key points typed in the new Key points and review box (`_boi_takeaways`, one a line), or the block's own `summary` and `points` attributes, and holds the "Questions this piece answers" panel beneath them. Without key points it prints the panel alone, as before. The page's `speakable` names `.boi-answer` when the box shows. `bestofislam/article-questions` stays registered.
- `bestofislam/article-dates` in the meta row: "Updated" when the article changed a day or more after it was published, and "Reviewed" with the date set in the Key points and review box (`_boi_reviewed`).
- `bestofislam/contents`: the article's sections, from three level-two headings up, built on the server. A list with its own jump list keeps that instead. Headings without an id get one from their text, and the Notes heading gets `id="notes"`.
- A next step before the third section, or between the second and third entries of a list: the notes, the next piece in the reading order (`boi_next_in_order()`) and the Contact page. Nothing else, and no sales wording.
- The FAQ style for the Details block (`is-style-faq`) and the `bestofislam/faq` pattern. An article with FAQ-style Details blocks gains an `FAQPage` node (`#faq`, part of the page), with one Question for each question it shows (through `boi_schema_nodes`). The page keeps the Article as its main entity.
- The table style: ruled rows, a gold header line, styled captions, and each table a focusable region named by its caption.
- Two switches on the Display tab, both on: `article_contents` and `article_mid_next`.
- `inc/anatomy.php`, `assets/css/anatomy.css`, `patterns/faq.php` and `tests/anatomy-test.php`.

### Changed
- The theme is licensed GNU GPL version 3 or later (`style.css`, `readme.txt`), and the full text ships in a new `LICENSE` file. Bundled fonts, icons and photographs keep their own licences. The four plugins the theme adapts are GPLv2 or later; `docs/CREDITS.md` and `inc/reading-progress.php` now say so for Reading Progress Bar, whose readme says GPLv2 while its main file declares `GPL-2.0+`.

### Already in place
- The breadcrumbs, the excerpt, the published date, reading time, the jump list on lists, "Read next", share links, the author card and related pieces.
- The Article's `citation` from the Notes (`boi_schema_note_citations()`).
- The author card keeps the WordPress display name, as before.

## [1.100.12] - 2026-11-05

Documentation release. No band, setting or address changed.

### Changed
- `readme.txt` explains updating from the dashboard and by FTP: show hidden files, upload to a temporary folder and rename it into place, and never upload WordPress without `wp-config.php`. It describes the Contextual Links screen and answers three more questions, on the error pages, the development files and the security headers.
- `README.md` gains the boot sequence, a complete file map, every hook, filter and `wp-config.php` constant, the `.htaccess` rules with their Nginx equivalents, the error pages, the build, test and release commands, and multisite behaviour.
- `docs/SSOT.md` gains a section of fixed facts: identity, versions, option names, data files, markers, constants and the contributor rules.
- `docs/UPGRADING.md` gains general update steps by FTP and a roadmap in three groups, each item tied to the evidence for it.
- The changelog gains the 1.74.0 entry, whose text had drifted under 1.75.0, and short entries for 1.79.1, 1.79.2, 1.86.2 and 1.89.1, which were tagged on branches and reached sites in 1.84.0, 1.87.2 and 1.90.0. It no longer describes the site's links to other sites as a network.

### Fixed
- The Content tab said population builds 151 seeded articles. Since 1.100.3 there are 152, and the tab, `readme.txt` and `README.md` now say so.

## [1.100.11] - 2026-11-05

No band or feature removed and no public identifier renamed.

### Security
- The theme folder's `.htaccess` refuses Markdown files by name with a `FilesMatch` (`(?i)^(?!changelog\.md$).*\.md$`), which needs no module beyond the core. A live Apache 2.4 check (mod_php, the site at the domain root and in `/blog/`, with and without mod_alias) found `README.md` and `assets/fonts/scripts/README.md` answering 200. `CHANGELOG.md` stays open, since the Theme Options footer links to it. The same check found every other rule in the theme folder's `.htaccess`, the deny files and the two synced `.htaccess` sections doing what they say: 80 request paths per setup, all as expected. `tests/htaccess-files-test.php` checks the new pattern.

## [1.100.10] - 2026-11-05

No band or feature removed and no public identifier renamed.

### Fixed
- The lock in `inc/lock.php` could be taken over from a holder that was still working: its time was never renewed, so a cleanup that ran past ten minutes (a large `.git` tree on a slow disk) looked dead. The holder now renews it (`boi_lock_renew()`), and the dev-file cleanup does so every 200 entries it deletes and at least every 30 seconds. A holder that finds its lock gone stops at once, leaves every folder above the one it was in, and records nothing; `tests/housekeeping-test.php` makes a renewal fail part-way through 451 files. The callers leave the lock alone until `inc/lock.php` has arrived whole (its last line defines `BOI_LOCK_READY`). The theme folder's `.htaccess` also refuses theme PHP by file name, where neither mod_alias nor mod_rewrite is loaded. Only a lock nobody renewed is taken over. The row holds `<time>|<holder>`, and a release or renewal touches only the holder's own row. `tests/lock-test.php` covers renewal, and a holder that lost the lock cannot renew it.

## [1.100.9] - 2026-11-05

No band or feature removed and no public identifier renamed. They carry over the hardening that a review of the same code found after 1.100.8.

### Security
- Visitors who are not logged in get no `/wp/v2/users` routes (404), and `?author=N` gives them a 404 where WordPress redirected to `/author/<username>/` and so named the account (`boi_sec_hide_user_routes()`, `boi_sec_block_author_query()`). Logged-in editors keep both. XML-RPC was already off.
- The update guard also catches a file that is there but half written, for every file `functions.php` loads (`functions.php` itself is parsed before it runs and cannot guard itself). The theme loads inside a `try`, so a `ParseError` mid-upload gives visitors, and the admin, the same 503 page as a missing file. The error log gets one line per problem every ten minutes, and the login screen, AJAX, cron and WP-CLI go on. That includes `inc/maintenance.php` itself. The login screen is known by its path, not by a query that holds the word. Checked on the scratch site with a truncated `inc/sections.php` and a truncated `inc/maintenance.php`: 503 for the front page and for `/?x=wp-login`, 200 for `wp-login.php`.
- The dev-file cleanup and the front-end `.htaccess` sync take a real lock (`inc/lock.php`). `add_option()` was no lock, since it reads first and then inserts with `ON DUPLICATE KEY UPDATE`. `boi_lock_take()` wins with one `INSERT IGNORE` and writes a token per holder. A stale lock is taken over with an `UPDATE` that succeeds only while the old token is still there, and `boi_lock_release()` deletes the row only while it holds the releaser's token. `tests/lock-test.php` checks this against a real SQL table, from two connections. On a multisite network the lock lives in the main site's options table, so every site running the theme shares it, as they share the files it guards.
- The theme folder's `.htaccess` refuses every dot entry (`.well-known` excepted), with a `FilesMatch` for dot files, a rewrite rule and an Apache 2.4 `<If>` for dot folders such as `.git/` where mod_alias is missing. It refuses `tests`, `bin`, `docs` and `dist` by the path below the theme folder too (mod_rewrite, `RewriteOptions Inherit`), whatever that folder's address. `tests/`, `bin/` and `docs/` carry an `.htaccess` of their own that refuses everything in them.

## [1.100.8] - 2026-11-05

No band or feature removed and no public identifier renamed.

### Security
- Development files are removed from a production server again (D52). Since 1.100.6 `boi_remove_dev_files()` skipped any theme folder that held `.git`, and the owner uploads `.git` over FTP, so the live site kept its 3,922 repository files and nothing else was cleaned either. The cleanup now stays its hand only in a development environment: `wp_get_environment_type()` is `local` or `development`, or `BOI_KEEP_DEV_FILES` is true. `boi_dev_paths()` now lists `.git`, `tests`, `bin` and `docs` beside `.claude` and the editor files, so `.git` goes by default on production; the repository is the theme's whole source and must not be public. `BOI_REMOVE_GIT_DIR` true still forces the cleanup, even in a development environment, and false now keeps `.git` while the rest goes. The record of a finished cleanup carries that choice, so changing the constant runs the cleanup again without a new version. An FTP update fires no switch hook and may see no admin visit for days, so the cleanup also runs on the first front-end request of a new version, behind a one-minute lock. One cleanup runs at a time, behind an atomic lock (`add_option()`) that every entry point respects. The version is recorded only once every path is gone; a path PHP cannot delete is tried again an hour later from the front end, and on every admin page load. `tests/housekeeping-test.php` covers each case in its own process.
- A second `.htaccess` section, "Best of Islam: block direct file access", is kept beside "Block xmlrpc.php" by `boi_sec_sync_htaccess()` and removed on a theme switch. Under `<IfModule mod_rewrite.c>` it answers 403 for PHP files in `wp-includes` (except `js/tinymce/wp-tinymce.php` and `ms-files.php`), `wp-admin/includes` and the themes folder, for `wp-config.php` (in the core folder and in the folder above it, where WordPress also looks), `wp-settings.php`, `wp-config-sample.php`, `wp-admin/install.php`, `readme.html` and `license.txt`, for any path segment that starts with `.git` or `.claude`, and for the theme's `tests`, `bin`, `docs` and `dist` folders and the editor files (`.vscode`, `.idea`, `.editorconfig`, `.DS_Store`). The server log for 2 and 3 November showed PHP fatals from direct requests to `wp-settings.php`, `wp-includes/blocks/*.php` and `twentytwentyfive/functions.php`; another site's logs showed `wp-admin/includes/admin.php` too. The rules carry the site's own folder prefixes, so a site in a subfolder or with WordPress in its own folder is covered. `BOI_BLOCK_DIRECT_FILES` false leaves the section out. The section is written on the first request of a new version too (`boi_sec_sync_htaccess_once()`), not only on an admin visit, and again on the next request after `BOI_BLOCK_DIRECT_FILES` changes; a failed write is retried a minute later. Folder names in the prefixes are quoted for the pattern, so `wp.6/` matches only itself. `tests/htaccess-files-test.php` checks the lines' shape and runs them over 42 request paths at the root and in a subfolder.
- The theme folder carries its own `.htaccess`, which Apache reads before WordPress starts, so a direct request that arrives before any page has run is refused too. With `mod_alias` it answers 403 for `.git*`, `.claude` and the editor files anywhere in the theme, for the `tests`, `bin`, `docs` and `dist` folders, and for any PHP file in the theme. Styles, scripts, fonts and images are untouched.
- Every PHP file in `tests/` and `bin/` exits unless it runs from the command line.

### Fixed
- The dated addresses of the old permalinks, `/YYYY/MM/DD/<slug>/`, answered 404; Googlebot requested 89 of them. When the slug (or the slug it was renamed to) is a published post, they now get a 301 to that post (`boi_dated_slug_for()` in `inc/renamed-slugs.php`). Others stay 404.
- The glossary and contextual links returned the page through `implode()` on the result of `preg_split()`. If PCRE stopped on a long page, that result is false and the page died with a TypeError. Both now return the text unchanged instead. The single 500 on `/qibla-change/` (2 November, 02:46 UTC) was not this: it fell three minutes into an FTP upload of a version before 1.90.0, whose `functions.php` required files that had not arrived yet, which the update guard in 1.90.0 now answers with a 503. The page's glossary pass, run with all 2,067 terms, with the JIT off and with a backtrack limit of 1,000, gives its 12 links and no error.
- A post with no featured image left an empty link in any block set to link its image, such as the latest articles on the front page and the archive cards (axe `link-name`, serious). The theme's placeholder was hidden from screen readers, and the link held nothing else. When the block passes the post title as alt text, as a linked featured image block does, the placeholder now takes it as its accessible name (`role="img"`). Unlinked placeholders stay hidden, as before.
- The "All reflections" link in the Reflections band was 21px tall on a phone, under the 24px target size of WCAG 2.5.8 (axe `target-size`, serious). It is now at least 24px tall.

### Tested
- axe (WCAG 2.0 to 2.2 A and AA, and best practices) on the front page, an archive and the 404 page at 1280 and 375 pixels: no violations. Before the change the front page reported both items at 375 pixels.

## [1.100.7] - 2026-11-05

No band or feature removed and no public identifier renamed.

### Changed
- The front page tells one story, at the site owner's request (D51). The bands now run: hero; live counts; Step 1, the questions; Step 2, the editor's picks; Step 3, the newest argument; Step 4, recently published; Step 5, the three-step first visit; Step 6, the sections; the Reflections and mission band. Before, the newest argument, the first visit and the sections came ahead of the questions, and the picks came last but one.
- Each band label carries its step number. The labels were Featured, Start here, Sections, Questions answered, Latest and Editor's picks.
- The editor's picks band, now right after the questions, is headed "Three pieces that carry the most weight", and its subtitle links it to the band above: "Each short answer above leads to a full argument. If you read only three, read these." Its old heading, "Where to begin if you read only three", would have clashed with the first-visit band further down.
- Backgrounds follow the new order, alternating tint and white with the counts and picks dark: the latest articles and the sections bands are tinted, and the first-visit and mission bands are white.
- `docs/SSOT.md` records the arc as D51, and the README's front page entry follows it.

### Tested
- Front page rendered before and after at 1280 and 375 pixels: bands in the new order, backgrounds alternate, no horizontal overflow, no script errors. axe reports the same two items before and after, the links around the latest articles' featured images on the test site, whose two newest posts have no image.

## [1.100.6] - 2026-11-05

### Changed
- The agent notes moved from the theme root into `.claude/`: `CLAUDE.md` is now `.claude/CLAUDE.md` and `FARUQI.md` is now `.claude/FARUQI.md`. `.gitattributes` export-ignores `/.claude` in place of the two root entries, and the Package theme workflow leaves `.claude`, `.gitattributes`, `.gitignore` and `.editorconfig` out of the zip.
- The static 403, 500, 502, 503 and 504 pages now work when WordPress is installed in a subfolder. The theme writes a copy of each into `wp-content/bestofislam-errors/` with the site's name, language and home address (`boi_error_static_source()`), keeps it current with the drop-ins, lists it on the Errors tab and removes it when another theme is activated. The `.htaccess` lines on the Errors tab point at that folder. `errors/` stays as the copy for a site at the domain root. The page text and the builder now live in `inc/error-page-static.php`, shared by the theme and `bin/build-error-pages.php`, and the update guard in `functions.php` waits for it like every other file it loads.

### Fixed
- `boi_error_maybe_sync()` counts only the files the settings call for. With the error pages off and alerts on, the absent `maintenance.php` had made it rewrite the drop-ins on every admin page load.
- `boi_remove_dev_files()` no longer deletes anything in a theme folder that holds `.git` (a folder, or the file a worktree uses). It had removed `.claude` and `.gitattributes` from a working copy during testing. A git-deployed server can still be cleaned by defining `BOI_REMOVE_GIT_DIR` true. `tests/housekeeping-test.php` checks both cases.

## [1.100.5] - 2026-11-05

### Fixed
- `boi_error_maybe_sync()` also rewrites a drop-in that carries the theme's marker but differs from what the theme would write now (state `outdated`), so an edited or half-restored copy is repaired on the next admin page load even when the fingerprint is current. On a network only the main site does this, so subsites do not overwrite each other's copies of the shared files. `tests/error-pages-test.php` checks it.

## [1.100.4] - 2026-11-05

### Changed
- The error drop-ins in `wp-content` are removed when another theme is activated (`boi_error_remove()` on `switch_theme`). Only files carrying the `Best of Islam error drop-in` marker are deleted.
- A drop-in another theme left behind, marked "Written by the ... theme; safe to delete", is now replaced when the theme writes its own (`boi_error_is_other_theme()`). The Errors tab shows it as "Left behind by another theme; replaced on the next install", and the next admin page load writes over it. A file with no such mark is still never touched.

### Added
- `errors/504.html` (gateway timeout), built by `bin/build-error-pages.php` in the same design as the 502 page, and an `ErrorDocument 504` line in the Errors tab and the README.
- `tests/error-pages-test.php` checks the replacement, the removal and the 504 page.

## [1.100.3] - 2026-11-04

### Added
- New article, "Did the Prophet have his critics killed? 4 answers" (`kaab-ibn-al-ashraf-and-the-poets`, History, Islam and other peoples). Ka'b ibn al-Ashraf (Bukhari 4037, Muslim 1801) and Abu Rafi' ibn Abi al-Huqayq (Bukhari 4039) are conceded and read in the war with Quraysh and the confederates, with Ibn Taymiyya's use of the Ka'b case in *al-Sarim al-maslul* stated plainly. The story of Asma bint Marwan is shown to have no sound chain: Muhammad ibn al-Hajjaj, named by Ibn Adi as its forger (Ibn al-Jawzi, *al-Mawdu'at* 3/18; *Mizan* 3/509), and al-Waqidi; al-Albani graded it fabricated (*al-Silsila al-da'ifa* 6013). The story of Abu Afak is given as not established: Ibn Ishaq tells it with no chain, and every other chain runs through al-Waqidi. Every note names a source checked for this article (the hadith collections, Ibn Hisham, Ibn Sa'd, Ibn Taymiyya and the works of hadith criticism); any citation that could not be checked, the Lecker article among them, is left out. The article sits in the reading order after the Medina article, under History and civilisation. Its images are bundled files already credited to other articles, copied under the new slug, because the Commons API refused requests while the article was written; their credits are unchanged.
- *Was the first revelation demonic?* now gives 7 answers. The new entry, "The angel gave no name and no 'fear not'", sets the claim against Judges 13:17-18, Genesis 32:29 and Numbers 22:31-35; the fear of the prophets in Daniel 8:17-18 and 10:8-11, Isaiah 6:5 and Luke 1:12-13, 1:29-30 and 2:9-10; the naming of the angel in Bukhari 4, Muslim 161, Bukhari 3 and Quran 2:97, 26:192-195 and 81:19-25; and the test of a spirit by its message, Deuteronomy 18:20-22 beside Quran 96:1-5, with 1 John 4:1-3 named as a test about Jesus.
- *6 reasons why Islam is the religion of peace* (was 5). The new entry, "Peaceful Muslims are reading the whole text", reads 9:5 with 9:4, 9:6 and 9:13; gives the rule on non-combatants from Bukhari 3015 and Muslim 1744; cites the 2014 open letter to al-Baghdadi and the Amman Message; and sets the argument beside 1 Samuel 15:3.
- `inc/related-articles.json` is rebuilt by `bin/build-related.py`. Unedited articles take the new text on the next update (D45).

## [1.100.2] - 2026-11-04

### Changed
- *The Islamic dilemma* (`content/islamic-dilemma.json`): the box at the
  end is headed "Further reading on the Islamic dilemma", in place of the
  old heading. The box and its five links stay.
  An unedited article takes the new text on the next update; an edited one
  is left alone and listed on the Content tab (D45).
- The `assets/css/article.css` comment above `.boi-network` is reworded.
- The structured data names one author: a Person, `#author` at the site
  root, named "Mohd Elfie Nieshaem Juferi", with `url` `https://menj.bio`
  and the owner's addresses from `boi_author_same_as()`, then
  `https://menj.bio`, in `sameAs` (`boi_schema_author_node()` in
  `inc/structured-data.php`). Every Article and page node points to it by
  `@id`; the owner's author archive is a ProfilePage about it.
  `boi_schema_one_author()` runs on the theme's graph and, through
  `rank_math/json_ld`, on Rank Math's: it repoints every `author`, drops
  the Person Rank Math made for the WordPress user (keeping its `sameAs`),
  and adds the author Person where it is missing. The publisher stays the
  site. Nothing visible names the author.
- The Organization's `sameAs`, where it has one, ends with
  `https://menj.bio`. Existing entries keep their order; stored values are
  untouched.
- `tests/schema-graph-test.php` checks every page, with and without Rank
  Math: one author Person with that name, url and sameAs, every `author`
  pointing to it, and an author on every article and page node.

## [1.100.1] - 2026-11-04

### Fixed
- **Install error pages** showed the success notice even when nothing was
  written. `boi_error_write()` and `boi_error_sync()` now return whether
  the write worked, and a sync counts a file it could not write because
  wp-content was not writable as a failure. The handler adds
  `boi_errors_installed=1` only when every file was written; otherwise it
  adds `boi_errors_failed` and the tab shows an error notice that names
  the files. `boi_error_sync_failures()` holds the names.

## [1.100.0] - 2026-11-04

Error pages, checked against the brief for all eight themes. The three
drop-ins, each built from its own copy, the alerts and maintenance mode
were already here. No option key, function or handle was renamed or
removed.

### Added
- **Install error pages** on the Errors tab, a nonce link to
  `admin_post_boi_install_error_pages` (`manage_options`), since the tab
  sits inside the settings form. It runs `boi_error_sync()` at once.
- `boi_error_state()` reads `outdated` for one of the theme's own files
  that differs from what it would write now, and the tab shows it.
- `errors/403.html`, `500.html`, `502.html` and `503.html` for the web
  server's `ErrorDocument` lines, built from `assets/error-pages/` by
  `bin/build-error-pages.php`. The Errors tab prints the `.htaccess` lines
  (`boi_error_htaccess_snippet()`).
- `tests/error-pages-test.php`.

### Changed
- `db-error.php` is titled "We cannot reach our database", like its heading (it read "Temporarily unavailable"). The status lines carry their reason phrase.
- The drop-ins send `X-Robots-Tag: noindex`. `Retry-After` goes with the
  503 pages only; `php-error.php` answers 500 without it.
- The 404 page is `noindex, follow`, with and without Rank Math.
- In dark mode the error pages' button text is the night blue on the azure (`--on-azure`), 7.2:1; white on it was 2.6:1.
- The three block patterns open with an `ABSPATH` check, like every other
  PHP file of the theme.

## [1.99.0] - 2026-11-04

The owner asked for the features of 4 plugins to be built into the theme. Three of them were already here: unlisting (from Unlist Posts & Pages), readable search addresses (from Pretty Search Permalinks) and the social icons (from the Minimalist Social & Platform Icons Pack). I kept those versions and filled the gaps against each plugin. The reading progress bar is new. No option key, function name, block or handle was renamed or removed.

### Added

- A reading progress bar on single posts and pages (`inc/reading-progress.php`, `assets/css/reading-progress.css`, `assets/js/reading-progress.js`). A card on the Display tab sets it on or off, the top or bottom edge, a height of 2 to 12 pixels, a palette colour or a custom one, and the post types. The default is on, at the top, 4 pixels, in gold, for posts and pages. The files load only on the views that show the bar.
- The bar updates once per animation frame from a passive scroll listener and measures the page again on resize. Under `prefers-reduced-motion` it moves without a transition. From 601px it starts below the admin bar; on a phone, where the admin bar scrolls away, it sits under it. It is `aria-hidden`: it repeats what the scrollbar shows, it cannot be operated, and a `progressbar` role would have a screen reader announce every scroll. It stands aside while the Reading Progress Bar plugin is active.
- Unlisting from Quick Edit and Bulk Edit, an Unlisted column and an Unlisted view on every public post type's list (`inc/unlist.php`, `assets/js/unlist-admin.js`, loaded on post lists only). The plugin had all of these.
- Settings, Permalinks has a Search base field, as the plugin did. It saves to the same setting as the Search engines tab (`boi_search_base_permalink_screen()`).
- The `[boi_social_icons]` shortcode and a Follow icons pattern (`patterns/social-icons.php`) place the footer's follow icons anywhere. In content they take the text colour.
- `tests/unlist-test.php` and `tests/search-permalinks-test.php`.

### Changed

- The Visibility in listings box appears on every public post type, as the plugin's did. It used to appear on posts and pages only.
- An unlisted item empties Yoast SEO's robots array, as the plugin did, so the page carries one robots tag.
- The plugin's `unlist_posts_enabled` filter is honoured, under `boi_unlist_enabled`.
- The follow icons take their colours from CSS variables (`--boi-social-*`) and show a gold focus ring. The footer looks as before.
- Rewrite rules are rebuilt once after each theme update, through the existing `boi_flush_rewrites` flag, and never on an ordinary load.

### Fixed in review

- Unlisting stored the whole list in one option, read and rewritten on every save, so two saves on different posts could erase each other. Each item now carries its own flag in post meta (`_boi_unlisted`). The `boi_unlisted` option is rebuilt from the flags after every change, under the lock, and the plugin's `unlist_posts` is kept equal to it.
- The plugin's list is imported on the first read of any request, front end included, and again whenever it has changed since the last sync (`boi_unlisted_synced`). Items unlisted before this release get their flags on that first read.
- Rank Math's sitemap and the image sitemap read the plugin's list while the plugin is active (`boi_is_unlisted_anywhere()`). The plugin does not filter either.
- The rewrite flag is cleared only after the flush, and only once the stored rules hold the search rule for the current base (`boi_search_rules_ready()`).
- The search redirect keeps array arguments such as `post_type[]` intact.
- The search base is cleaned with `sanitize_key`, and a base the site already routes (topic, glossary, a post type or taxonomy base, and WordPress's own) is refused with a notice. The help text says so.
- The progress bar measures again when the page height changes, through a ResizeObserver on the body.
- The progress bar's post types accept only strings.
- The bar takes the Reading Progress Bar plugin's saved height, colour, edge, post types and single-entry switch (`rp_settings`) until it is saved on the Display tab (`boi_progress_from_plugin()`).
- A static front page is a page, and gets the bar when pages do.
- `tests/reading-progress-test.php` covers the import, the string-only types, the front page and the ResizeObserver. `tests/unlist-test.php` and `tests/search-permalinks-test.php` cover the review fixes above.

## [1.98.1] - 2026-11-04

The Schema Markup Validator run of 4 November rejected two `hasPart` links. schema.org gives `hasPart` a CreativeWork, and an `ItemList` is not one. Both lists stay in the graph with their @ids. No option key, function name or handle changed.

### Fixed

- A listicle Article named its `#itemlist` lists under `hasPart` (`boi_schema_article_details()`, `inc/schema-graph.php`). It names them as `mainEntity` now: one list as a single reference, more as a list of references. The page keeps the Article as its own `mainEntity`.
- The front page put the Reflections strip (`#reflections`) under its `hasPart`. It is under `mentions` now. The page's `mainEntity` stays the question list.

### Tests

- `tests/schema-graph-test.php` fails any node whose `hasPart` holds an `ItemList`, fails a `#itemlist` or `#reflections` list that no other node refers to, and checks that the listicle Article names its list as `mainEntity`. Both checks fail on 1.98.0.

## [1.98.0] - 2026-11-04

This release applies the owner's upgrade rules of 2026-11-04. I audited the theme against each rule, in the brief's order: security first, then stability, compatibility, performance, accessibility and maintainability. With WP_DEBUG on, a local WordPress 7.1 install logged no notice on the front end or on any Theme Options tab, before or after the changes. No option key, shortcode, block, taxonomy or handle changed, and the glossary seeding and the 151 articles are untouched.

### Changed

- Theme Options is rebuilt to the brief's design system (`inc/settings.php`, `assets/css/admin-settings.css`, `assets/js/admin-settings.js`). A header with the theme version sits over a tab list with icons. The tabs switch without a reload, except Content and Security, which load their page so their queries run only when opened. They follow the WAI-ARIA tabs pattern: arrow keys, Home and End move between them, and the open tab is kept in the address. Settings sit in cards, label on the left and control on the right. Every boolean is a switch, the entry image size and the default schema are picked from cards, and the voting rate limit and the alert interval are sliders that print their value as they move. Below 782px the rows stack, the controls go full width and the tab list scrolls sideways. Without JavaScript the tabs are links, as before.
- Each tab opens with a note on how to use it.
- Each panel has its own form and saves only its own fields, through the same `_tab` switch in `boi_sanitize_options()`. The Errors and Security fields moved to the same cards (`inc/error-pages.php`, `inc/security.php`).
- The Content and Security panels run their queries (151 article fingerprints, the security reports) only when they are the open tab. From another tab, their tab loads the page with `?tab=`; the lighter tabs switch in place. The Security tab's script and styles load on that tab only, as before.
- The admin-post buttons on the Content and Security tabs print their nonce without an ID, so 8 panels in one page no longer repeat `id="_wpnonce"` and `id="submit"`.
- The Security notice about guessed passwords can be dismissed.

### Fixed

- "Settings saved" never appeared after a save, and neither did the error for a login address that cannot work, because the screen sits under Appearance and WordPress prints those notices only under Settings. The screen now prints them.
- The front page follows Settings, Reading. Population runs again on every update, and it set a static front page whenever the site was on "Your latest posts", so that choice could not survive an update. Now only the first run sets the front page; later runs repair a static front page whose page is gone and leave "Your latest posts" alone. While a site is on "Your latest posts", `templates/front-page.html` gives way to the posts index (`inc/setup.php`).
- Links in comment text are underlined, as links in article text are (`assets/css/article.css`).

### Added

- The theme declares `title-tag` and `automatic-feed-links` and loads the `bestofislam` text domain from its `languages` folder (`functions.php`).
- Licence files for the 3 bundled fonts that had none: Platypi, Ysabeau Office and Vollkorn, all SIL Open Font Licence 1.1 (`assets/fonts/*/OFL.txt`).
- `docs/CREDITS.md` is the one resources file: the theme's copyright and licence, the 3 fonts above and the theme's own graphics.
- `readme.txt`, with the description, features, usage, installation, FAQ, privacy, copyright, changelog and upgrade notice.

## [1.97.0] - 2026-11-04

This release answers 2 of the owner's briefs from today: the mobile-first audit and the WCAG 2.2 AA policy. I loaded 8 page types on a local WordPress and measured them at 9 widths, 320px to 1280px, with Playwright and axe-core. No page scrolled sideways at any width. The fixes below are small, and the layout at 1024px and 1280px is the same as before, checked element by element.

### Fixed

- The Glossary search box (`#boi-gq`) set `aria-expanded` without a role that allows it, so axe failed it on every Glossary page. On an entry it is now a combobox with `aria-autocomplete="list"`, over the list of matches it opens. On the index it opens no list (it filters the entries in place), so there it is a plain search box with `aria-controls` on the entry list, `#boi-glossary-list`, and the count line already announces the result (`inc/glossary.php`).
- `aria-activedescendant` could point at an option that no longer existed. It is now cleared each time the list of matches is rebuilt or closed (`assets/js/glossary.js`).
- On a phone, the Glossary bar put the brand and the search box on 1 row in the fallback font and 2 rows in the web font. When the font loaded, the page jumped. Below 380px the box now takes its own row from the start. An entry at 375px went from a layout shift of 0.104 to 0.001 (`assets/css/glossary.css`).
- The Glossary search box was 15.2px, so iOS zoomed the page when you tapped it. It is 16px below 1024px.
- The Glossary bar is sticky, and a link reached with Tab could sit under it (WCAG 2.4.11). The page now keeps 9.5rem clear at the top on a phone, 7rem from 380px and 8rem from 1024px. The jump to a letter lands where it did before on desktop.
- The "Questions this piece answers" box was a second unnamed `aside` on a listicle. It now carries its heading as its name (`inc/questions.php`).

### Changed

- Tap targets. The footer column links and the bottom bar links are 44px tall below 1024px (they were 36px and 21px). The "Back to top" links in the Glossary index were 13px tall and are 27px, and "See every question answered" grew from 18px to 31px. Those last 2 use padding with no change to the line box, so nothing around them moves (`assets/css/footer.css`, `assets/css/glossary.css`, `assets/css/listicle.css`).

## [1.96.1] - 2026-11-04

### Fixed

- With Rank Math on, a page could carry 2 WebSite nodes. Rank Math's own WebSite kept its `@id`, and the theme added a second one at `boi_entity_id( 'website' )`. Every reference still resolved, but the graph described the site twice. The theme's WebSite now folds into Rank Math's, as the page, article and breadcrumb already did, and the theme's `isPartOf` references follow it (`inc/schema-graph.php`).

### Tests

- `tests/schema-graph-test.php` checks that each page holds exactly 1 WebSite node, at `boi_entity_id( 'website' )` without Rank Math and at Rank Math's `@id` with it. Every page is now merged into 3 stand-in Rank Math graphs: one that spells the WebSite `#website`, one that spells it `#rm-website`, and one with no WebSite at all. A reference to a node outside the graph fails the run in each.

## [1.96.0] - 2026-11-03

### Changed

- The Read next card at the foot of each article ends in the owner's pixel arrow (`assets/images/arrow-next.webp`) in place of the text arrow (`assets/css/listicle.css`). Each is animated WebP drawn at its own pixel size, for decoration only; the link text is unchanged. Readers who ask for reduced motion see a still first frame.

## [1.95.0] - 2026-11-03

### Changed

Each page now has one JSON-LD graph. Before, five places printed their own block: `inc/structured-data.php`, `inc/schema.php`, `inc/questions.php`, `inc/glossary.php` and the breadcrumb block in `inc/seo.php`. A listicle could carry three blocks, a Glossary entry two.

- `inc/schema-graph.php` collects the nodes from each module, merges any two that share an `@id` and prints the graph once, in the head. The modules return nodes now and print nothing.
- With Rank Math's schema on, the theme prints no JSON-LD. `boi_rank_math_json_ld()` merges the theme's nodes into Rank Math's graph by `@id`. A node Rank Math already has gains only the properties and types it lacks, and the theme's page, article and breadcrumb fold into Rank Math's own.
- Every type marked before stays, FAQPage and the DefinedTermSet included.

### Added

- The header and the footer as WPHeader and WPFooter, with a SiteNavigationElement for each of the 4 menus in them.
- A SearchAction on the WebSite, for the search in the header.
- A page type for each template: AboutPage, ContactPage, CollectionPage for sections, the Glossary and archives (with an ItemList of the posts listed), SearchResultsPage, ItemPage for a Glossary entry, and FAQPage beside WebPage on the front page. The page node has `speakable`, `breadcrumb` and `primaryImageOfPage`.
- Qur'an quotations as Quotation nodes, each part of its surah, a Chapter of the Qur'an. A quotation counts only in the form the articles use: a quoted text followed at once by "(Quran 2:256)". A bare "(2:256)" counts only in a paragraph that names the Qur'an and no book of the Bible, since Bible verses are cited the same way.
- The notes under each "Notes" heading as citations. A hadith whose note gives its grading is a Quotation of its collection, with the hadith number and the grading as PropertyValues under `identifier`. schema.org allows `additionalProperty` only on products, places and offers, so `identifier` carries it. A note with no grading gets none.
- `inc/data/schema-entities.json` lists the people, books and hadith collections an article can name, with a Wikidata `sameAs` only where the identity is certain, and the 114 surah names. An article is `about` Islam (and Christianity too in Comparative Religion), and `mentions` each entity it names and each Glossary entry it links.
- Article details: `wordCount`, `timeRequired` (the reading time shown under the title), `keywords` from the tags, `abstract` on a Reflection, `isAccessibleForFree`, `copyrightHolder`, the access modes and accessibility features, and `hasPart` for its lists. A Reflection is a BlogPosting as well as an Article.
- Each listicle entry is a CreativeWork at its anchor, with its opening paragraph as the description and the objection it answers as a Claim.
- Image credits gain `encodingFormat`, and `copyrightHolder` with `copyrightNotice` under CC BY and CC BY-SA. The hero image is `representativeOfPage`. Glossary photographs carry their credits as ImageObjects.
- `tests/schema-graph-test.php` renders 12 sample pages with and without a stand-in Rank Math graph. It checks for one graph per page, JSON that decodes, every `@id` defined once, every reference resolved and the required properties of each node.

### Fixed

- Page 2 and later of a category, tag or taxonomy archive now give the graph the address of that page. Before, every page claimed the first page's URL.
- An article's glossary mentions use the saved `_boi_gl_cache` only when its map, budget and source text match the post as it stands, the same test `boi_gl_filter()` applies. A stale cache could name terms the page no longer links. The filter now saves those three values with the HTML.
- ItemList positions step by the query's `posts_per_page`. A short last page used its own post count, so its positions started too low.
- A lede over 300 characters with no space in it is cut at 300. Before, it came out as a bare "…".

## [1.94.0] - 2026-11-03

- A renamed address that arrives percent-encoded or in capitals still gets its 301.
- A featured image attached before its article was renamed is found under the old slug in `boi_image_attachments`, moved to the new slug and reused. Before, the importer missed it and sideloaded a second copy.
- SSOT D49 now says what the code does: an old address redirects only when the request would end in a 404.

### Changed

Six article addresses lose their verse numbers, counts and years. The number stays in each title, heading and description.

- `/deuteronomy-18-and-the-paraclete/` is now `/deuteronomy-prophecy-and-the-paraclete/`.
- `/crusades-5-facts/` is now `/crusades-facts/`.
- `/muslims-by-the-numbers-2020/` is now `/muslims-by-the-numbers/`.
- `/taqiyya-5-myths/` is now `/taqiyya-myths/`.
- `/islamophobia-5-facts/` is now `/islamophobia-facts/`.
- `/end-of-the-world-1110-claim/` is now `/end-of-the-world-prediction/`.

On the update, `boi_seed_renames()` renames each post in place, so it keeps its ID, comments, featured image and edits. The seed list, the content files, the related lists, the reading order, the Glossary links, the practice questions and the in-text links all use the new slugs. The image files keep their names.

`inc/data/network-links.json` takes the current addresses on every linked site: `/journal/prophet-like-moses/` on Abrahamic Religions, `/articles/sword-verse-jizya/` on Compelling Evidence, `/rebuttals/quran-wife-beating-verse-in-context/` on murtadd.org, the injil.help paths renamed in its 3.11.0, and the six above.

### Added

- Old addresses redirect again, with a 301. `inc/renamed-slugs.php` holds the map: the six articles above, `/quran-4-34/` (renamed in an earlier release, and a 404 since 1.75.0) and the Glossary entries that `boi_glossary_retired_slugs()` renamed or merged. The rename routines still remove WordPress's old-slug note; the map does not depend on it, so the redirects hold through later updates. It answers only a 404, so a page that later takes an old address keeps it. SSOT D49 records the rule.
- `bin/check-content.py` refuses a seeded article or Glossary slug with a digit in it, a rename whose target is not seeded and an old slug that is seeded again.
- `tests/renamed-slugs-test.php` checks that every old path resolves to its new one.

## [1.93.0] - 2026-11-03

### Changed

An SEO pass against Google's SEO Starter Guide. All structured data stays, including the types Google does not list, since AI answer engines read them.

- With Rank Math active, every title tag still reads `<page> | Best of Islam` and stays under 60 characters. A new `rank_math/frontend/title` filter runs the theme's title builder, and a title the owner sets in Rank Math for one post keeps its wording as the page part.
- An entry image given by URL now carries its width and height when the file is in the media library or the theme, so the page does not jump as it loads. A resized copy of a library image is measured at its own size.
- With Rank Math active, date archives get a page part of their own (the year, month or day), so the site name no longer appears twice in their titles.
- A custom Rank Math title on a seeded article now wins over the theme's short seed title.
- The image sitemap now lists every article, read 200 at a time with their meta and featured images loaded in bulk. It stopped at the newest 1,000 before.

### Added

- An image sitemap at `/sitemap-images.xml`, named in robots.txt. It lists each published article with its featured image and the images in its text, and leaves out unlisted articles. With Rank Math active the theme serves none, since Rank Math's sitemap carries the images.

No seeded content changed in this release.

## [1.92.0] - 2026-11-02

### Changed

A style pass over the article prose in `content/*.json`, to the writing rules the site uses. It makes 33 edits in 28 articles and leaves the meaning of each sentence as it was.

- "In order to" becomes "to" in 10 places, and "in other words" gives way to "so" or "then" in 3.
- Four words from the banned list go: "enduring", "robust", "empowers" and "emphasise". "Serves as" and "stands as" become plain verbs.
- Ten sentences that denied one framing and then asserted another now state the claim directly. Three "not only" phrases are reworded.

Quotations, scripture, hadith text, the paraphrased instructions of Abu Bakr and the titles of cited works keep their wording. Literal uses stay too: the Night Journey, the "foster" kinship terms of fiqh, a ruler's "realm", the "divine realm" of the Gnostic texts, the testament genre in the notes on 2 Peter and the UNDP report on women's empowerment.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited.

## [1.91.0] - 2026-11-02

### Added

Eight new articles, written from the claims made in a public debate on the Islamic Dilemma. Each answers them from the Quran, the hadith, the classical commentators and the biblical scholarship, and grades its own entries. The site names neither speaker. Every article has its featured image and every image in the text, credited in `inc/images-data.json`; none is used on any of the linked sites. Ten come from Wikimedia Commons. Commons then refused this server, so the other sixteen come from the Internet Archive (public domain facsimiles of Codex Vaticanus, Codex Bezae, Codex Washingtonianus and the Aleppo Codex), the Wellcome Collection (public domain and CC BY 4.0) and the Cleveland Museum of Art (CC0).

- **How does scripture reread scripture? 8 points, from Daniel to the Quran** (revelatory-exegesis), Comparative Religion, The Islamic Dilemma and Tahrif.
- **Can a later prophet reinterpret the Quran? 8 answers** (seal-of-the-prophets), Comparative Religion, The Islamic Dilemma and Tahrif.
- **The covenant of the prophets: what Quran 3:81 says** (covenant-of-the-prophets), Comparative Religion, The Islamic Dilemma and Tahrif.
- **Ask those who read the scripture: 6 points on Quran 10:94** (ask-those-who-read-the-scripture), Comparative Religion, The Islamic Dilemma and Tahrif.
- **The Torah on the cushion: 7 points on Abu Dawud 4449, graded** (torah-on-the-cushion-hadith), Comparative Religion, The Islamic Dilemma and Tahrif.
- **Who changed the Bible, when and how? 8 answers to the "every copy" objection** (who-changed-the-bible), Comparative Religion, The Bible and Its Text.
- **Muhammad never wrote it down: 7 answers on the Quran and hadith** (muhammad-never-wrote-it-down), Faith & Reason, The Quran's Text and Revelation.
- **Ransom in the Bible and the Quran: 8 points, graded** (ransom-bible-quran), Comparative Religion, Jesus and the Trinity.

All eight are in the seed list, `inc/data/seed.json`, with a `seo_title` inside the 43-character budget, and in the reading order (`inc/reading.php`): the revelatory exegesis and seal articles after christian-twin-of-the-islamic-dilemma, the 3:81, 10:94 and Abu Dawud 4449 articles after quran-verses-on-torah-and-gospel, ransom after crucifixion-quran, who-changed-the-bible after bible-alteration-claim-before-islam, and muhammad-never-wrote-it-down after uthman-copies. `bin/build-related.py` pins the eight to each other where they answer the same argument, so the revelatory exegesis article leads to the seal article and back. `inc/related-articles.json` is rebuilt. The credits for the twenty-six new images are in `inc/images-data.json`, with their source ids in `bin/stock-images.json`.

### Changed

- **bin/fetch-stock-images.py** takes `archive`, `wellcome` and `cleveland` as sources, and the credit line names those three sites.

- **who-is-allah**: the entry "That Allah is a moon god" gains four paragraphs. It names where the modern claim comes from (Robert Morey's *The Islamic Invasion*, 1992, and his 1994 booklet), the Hazor shrine he relied on and why a Canaanite find of the Late Bronze Age says nothing about Mecca, the moon gods South Arabia did have (Almaqah of Saba, Wadd of Maʿin, ʿAmm of Qataban, Sayin of Hadramawt) and Wadd in Quran 71:23, and Hubal at the Kaaba as Ibn al-Kalbi describes him in *Kitab al-Asnam*, checked against the Shamela text of the Zaki edition (book 6513). The notes after the seventh are renumbered, 7 to 23 in order.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; the new articles are created by the same seeding run. `inc/data/network-links.json` is unchanged.

## [1.90.0] - 2026-11-02

### Fixed

- The category and tag migration waits until `inc/data/seed.json` carries the term map it migrates to (`terms_version`, matching `BOI_TERMS_VERSION`). During a file-by-file upload an older seed could otherwise be read, the migration marked done, and the new map never applied. `bin/check-content.py` fails when the two numbers differ.

### Added

- The Glossary has 5 new kinds: Worship (87 entries), Belief (125), Law (84), Scripture (64) and Ethics & Society (72). I read the 603 entries filed as Term or Topic and moved 432 of them by meaning; each record now names its kind, and nothing is guessed at runtime. Term keeps 111 and Topic 60, the general ones. All still reads 797.
- Each new tile has its own photograph from Wikimedia Commons, credited in `inc/glossary-images.json`: Muslims praying at Fatih Mosque (Mors et Vita, CC BY 4.0), a Tahdhib al-Ahkam manuscript (Library, Museum and Document Center of the Iranian Parliament, public domain), the Sheikh Lotfollah dome (Phillip Maiwald, CC BY-SA 3.0), an early Kufic Quran folio (Morgan Library MS M.712, public domain) and the Grand Bazaar of Istanbul (Mickey Mystique, CC BY-SA 4.0). None is used on any of the linked sites.
- 15 subcategories. Comparative Religion: The Bible and Its Text, The Islamic Dilemma and Tahrif, Jesus and the Trinity, Yahweh and the Same God, Prophets in Both Scriptures, Answering Polemics. Belief & Practices: Creed and Theology, Worship and Rituals, Law and Ethics, Women and Marriage. History: The Prophet's Life, Companions and Early Muslims, Islam and Other Peoples. Faith & Reason: The Quran's Text and Revelation, Hadith and Sira Under Scrutiny. Every article sits in a leaf, except 2 in Faith & Reason (the existence of God) and 3 in History (the Quran's stories), which fit none.
- `bin/check-content.py` checks that every Glossary entry has a valid kind (`--kinds` prints the counts), that articles sit in a leaf, that an article's category sits under its own section, and that every leaf holds 5 articles.

### Changed

- The 14 kind tiles fill 7 columns on a desktop and 2 on a phone. On a tablet they run 4 to a row and the short last row is centred.
- The Glossary index no longer opens with the photograph of the Prophet's Mosque and its caption. The photograph stays on the All tile.
- The G Preferred plugin's "Add as a preferred source on Google" button is gone from the Glossary index and its entries. The theme takes the plugin's `the_content` callbacks off on those pages, strips the slot if it still turns up, and hides it in `glossary.css` as a last resort. Every other page keeps it.
- The four hadith-criticism articles (the fly and adult suckling, camel urine, magic and jinn, and the 1110 prediction) move from Belief & Practices to Faith & Reason, section and category both.
- Subcategory archives are indexed, are their own canonical page and appear in both sitemaps; the breadcrumb runs Home, section, subcategory. A top-level seeded category still points to its section and stays out.
- `BOI_GLOSSARY_VERSION` is 14, so existing sites pick up the new kinds; `BOI_TERMS_VERSION` is 2, so they get the subcategories.

### Fixed

- The Library of Alexandria article is back in History, its section, so its canonical archive holds it again. Arts & Culture holds 4 articles, a documented exception to the 5-article rule.
- `boi_migrate_seed_terms()` marked itself done even when a term could not be created or a post could not be filed. It now records `boi_terms_version` only when every term exists and every assignment worked, so a failure is retried on the next admin page.
- The migration moves a post only while its categories are still exactly what the theme gave it, now recorded in `_boi_seed_categories` (for 1.89.0 sites, the flat category of that release). A post the owner refiled stays where it is.
- The core sitemap dropped every category. It now leaves out only the seeded categories that mirror a section.

- A half-uploaded theme no longer takes the site down. An FTP upload sends the files one at a time, and on 1 November it took more than 20 minutes; until now every request in that window died with "Failed opening required inc/util.php" (27 and 29 October, 1 and 2 November). `functions.php` now lists every file it loads and hands the list to `inc/maintenance.php` first. If one is missing, nothing else loads. Visitors get a short 503 page ("Updating, back in a minute") with `Retry-After: 120` and noindex, and the admin screens stay up with a notice naming the missing files. The guard needs no other theme file.
- Asset versions come from `boi_asset_version()`, which falls back to `BOI_VERSION` when a file is missing. That ends the `filemtime(): stat failed` warnings for front.css, header-search, back-to-top, scripts.css, article.css and the glossary files.
- Glossary auto-linking was timing out: 30-second fatals in `inc/glossary-links.php` on 1 November, and 230 504s during a Facebook crawler burst on 27 October. The filter built and ran a regex for each of the 2,067 glossary phrases on every paragraph. Each phrase is now compiled once per request, and a paragraph is only tested against the phrases whose plain letters it contains. On the 143 seeded articles that cuts the work from 78 ms to 5 ms an article, with the same links in the same places (`tests/glossary-links-test.php` checks every article, as written and texturized, at 3 link budgets).
- The linked output is kept on the post (`_boi_gl_cache`), keyed by the content, the glossary map and the link budget, so a repeat view or a crawler does no linking at all. Embeds, feeds and REST requests now skip the filter outright.

## [1.89.1] - 2026-11-02

Tagged on its own branch. Its fixes, the upload guard, the asset version fallback and the faster glossary links, reached sites in 1.90.0 and are listed there.

## [1.89.0] - 2026-11-02

### Added

Every seeded article now has a real WordPress category and its own tags. Until now all 143 sat in Uncategorized with no tags, and only the sections (`listicle-topic`) carried any structure.

- 8 categories, one for each section: Belief & Practices, Faith & Reason, Comparative Religion, Science, History, Arts & Culture, The Muslim World and Islamophobia. Each has a short description. The Library of Alexandria article is filed under Arts & Culture, beside the other article on libraries, so every category holds at least 5 articles.
- 160 tags, 3 to 6 per article, chosen by reading each article: its people, places, scriptures and concepts. Scripture is named in words, so no tag slug carries a verse number. 133 tags are shared by 2 or more articles, and each of those has a description.
- The lists live in `inc/data/seed.json` (`categories`, `tags`, and `category` and `tags` on each article).

### Changed

- Seeding gives a new article its category and tags beside its section. Existing sites get them once, from `boi_migrate_seed_terms()` (flag `boi_terms_version`). An article the owner has filed elsewhere keeps its category, and an article that already has tags keeps them. Missing terms are created with their descriptions; no term is deleted, Uncategorized included.
- The section archive stays the canonical one. A category archive that mirrors a section is noindexed, points its canonical link and its breadcrumb at the section, and is left out of both sitemaps (core and Rank Math). Tag archives join the sitemap, less any tag with only 1 article, which is noindexed.
- The seeded categories are protected from the spam category clean-up (`boi_sec_seeded_terms()`), and term writes run under the seeding flag.
- `bin/check-content.py` fails when a seeded article has no category or fewer than 3 tags, when a tag slug holds digits, when two tags differ only by case or a plural, or when a shared tag has no description. `--summary` prints the counts.

## [1.88.0] - 2026-11-01

### Added

Thirteen new articles, written from the claims made in three recorded missionary lectures on prophethood, holy war and the integrity of the Bible (catalogued in `docs/POLEMICS.md`, Source 5). Each answers the claims from the Quran, the hadith, the classical commentators and the biblical and text-critical scholarship, and runs to more than 2,000 words of body text. Each has original artwork from `bin/make-original-graphics.py` (one featured image and two in the text).

- **Nabi or rasul? 6 answers on the Quran's two words for prophet** (nabi-and-rasul), Belief & Practices.
- **A messenger to every nation? 6 answers on the Quran's claim** (messenger-to-every-nation), Comparative Religion.
- **Did Muhammad know the Hebrew prophets? 6 answers from the Quran** (muhammad-and-the-hebrew-prophets), Comparative Religion.
- **Ishmael in the Quran and Genesis: 6 facts** (ishmael-in-the-quran-and-genesis), Comparative Religion.
- **No compulsion in religion: 6 facts about Quran 2:256** (no-compulsion-in-religion), Belief & Practices.
- **Holy war in the Bible: 7 facts critics of jihad pass over** (holy-war-in-the-bible), Comparative Religion.
- **The Septuagint: 7 facts about the Greek Old Testament** (septuagint), Comparative Religion.
- **Sinaiticus, Vaticanus, Alexandrinus: 8 facts about the oldest Bibles** (oldest-bible-codices), Comparative Religion.
- **1 John 5:7: 8 facts about the verse that left the Bible** (comma-johanneum), Comparative Religion.
- **Does the Old Testament have variant readings? 8 examples** (old-testament-variant-readings), Comparative Religion.
- **Kings and Chronicles: 8 points on the numbers that disagree** (kings-and-chronicles-numbers), Comparative Religion.
- **The two genealogies of Jesus: 8 points from the sources** (genealogies-of-jesus), Comparative Religion.
- **Is Islam the only religion that says the Bible was altered? 8 answers** (bible-alteration-claim-before-islam), Comparative Religion.

All thirteen are placed in the reading order (`inc/reading.php`): the four on prophethood after shared-prophets, the genealogies and holy war after verses-read-differently, the six on the biblical text after manuscript-transmission, and 2:256 after fighting-verses-in-context. They are registered in the seed list, `inc/data/seed.json`, each with a short `seo_title` where its title would push the title tag past 59 characters. `inc/related-articles.json` is rebuilt. The credits for the twenty-six new images are in `inc/images-data.json`, with their source ids in `bin/stock-images.json`.

### Changed

- **muhammad-false-prophet-claim** gains two paragraphs on the other forward-looking verses: 48:27 and the Umra of fulfilment (Bukhari 4252), 24:55, and the "prevail over all religion" verses (9:33, 48:28, 61:9) with Ibn Kathir's two readings.
- **jihad-meaning-quran-hadith-jurists** gains two paragraphs conceding the word *qital*, the Hanafi definition of jihad in Ibn Abidin, and his summary of the stages of the command to fight, with the limits the same manuals set and Abu Zahra's modern reading.
- **jesus-not-god** gains a paragraph on *monogenes* in John 3:16, Hebrews 11:17 and Quran 112:3.
- **ezra-and-mary** gains a paragraph on "sister of Aaron" (19:28), answered from Sahih Muslim 2135 (checked on sunnah.com) and Luke 1:5.
- **manuscript-transmission** and **where-is-the-injil** gain a paragraph each pointing to the new articles on the codices, 1 John 5:7, Old Testament variants and the alteration claim before Islam.
- Notes in those six articles are renumbered to take the new references. The additions were merged into the versions of the six articles on main, so their images, captions and earlier expansions stay as they were.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited. `inc/data/network-links.json` is unchanged, since it changes only in a coordinated release; phrases for the new articles can be added there later. `BOI_GLOSSARY_VERSION` stays at 12.

## [1.87.2] - 2026-11-01

### Changed

- **Images, batch 6.** Ten articles gain a third in-text image: prophet-died-poisoning, instruments-islamic-world, moon-craters, indonesia, dome-inscriptions, hajj-rites-explained, raids-badr-and-the-conquest-of-mecca, paul-and-the-law, quranic-stories-and-history and fastest-growing-religion. Every in-text image of these articles, old and new, now has a caption, and each figure sits beside the entry it illustrates. All new pictures are Pexels photographs, because Wikimedia Commons was refusing requests; the captions name a place only where the source does, and say so where the photograph is of somewhere else (Nizwa Fort in Oman for the Khaybar article, the drum tiles of the Dome of the Rock, a Genesis page for the Paul article). No picture shows a prophet.

## [1.87.1] - 2026-11-01

### Fixed

- Security tab review fixes. The trash button stays off while a scan runs. The gambling patterns carry the i flag, so upper-case Cyrillic matches without mbstring. Past-day tallies are folded by subtracting the value read, so a late increment survives, and the report holds 30 days with today. Failed logins older than 24 hours drop out of the notice and the report, and a count restarts after a day. The .htaccess state reads "written" only when the write succeeded. The spam gate exempts only posts with the theme's `_boi_seeded` marker (written by `boi_insert_post()` and `boi_update_post()`, backfilled once for clean posts on seeded slugs) or the seeding run itself; a matching slug no longer counts. Private posts are flagged and left private. Posts published through WP-CLI are held like XML-RPC ones, the theme's own seeding excepted. Trashed spam reached as `/?p=ID` answers 410. The detector self-test fails on a missing or invalid seed or content file.

## [1.87.0] - 2026-11-01

### Added

- On Apache the "Turn off XML-RPC" switch also denies xmlrpc.php in the site's .htaccess, in a "Block xmlrpc.php" marker section (Apache 2.4 and 2.2 rules) shared with other themes that write the same block, so the requests never reach PHP. The section is checked at most hourly in the admin and repaired if missing, rewritten when the options are saved or the theme is activated, and removed when the switch is off or the theme is switched away. The Security tab says when .htaccess cannot be written. There is no separate switch.
- A Security tab under Appearance, Theme Options (`inc/security.php`, `inc/security-detector.php`, `assets/js/security.js`, `assets/css/security.css`), built from the access logs of an October 2026 attack on a WordPress site: XML-RPC password guessing from 701 rotating addresses under forged "Jetpack by WordPress.com" user agents, a correct password found, then a casino spam post every 18 to 20 minutes through wp.newPost under the owner's own account. All switches are on by default.
  - XML-RPC off: xmlrpc.php answers 403, and requests are counted per day (and those posing as Jetpack), never logged one by one.
  - Application passwords off.
  - REST writes made while logged in must come from a browser session with a valid `wp_rest` nonce. Anonymous requests are unchanged, so the contact form (admin-post.php), voting (`bestofislam/v1/vote`, sent with its nonce), the block editor and Rank Math work as before.
  - A correct password sent through XML-RPC is refused even when XML-RPC is switched back on, with an admin notice telling the owner to change it.
  - Failed logins counted by account name over a rolling day, with an admin notice for a real account guessed ten times or more.
  - The spam gate: a post or page that reads as gambling spam, or anything published from outside the editor, is saved as Pending and logged.
  - A batch scan of posts and pages with a move to the trash, never a permanent delete; 410 Gone on the addresses of spam trashed there; deletion of empty spam categories on request only.
  - Buttons to revoke every application password and to log out every session, a table of administrator accounts, daily attack counts, accounts being guessed, posts per day, burst publishing, seeded content carrying gambling links, and the security log.
  - `define( 'BOI_SECURITY_LOCK', false );` in wp-config.php lifts the XML-RPC, application password and REST locks without touching the options.
- Seeded content is exempt from the gate and the scan: the 117 articles of `content/` by slug (and their earlier slugs), the seeded pages, the Glossary page and every Glossary entry (by slug and by its `_boi_term_type` meta). The theme registers no post types of its own, so only posts and pages are examined.
- `tests/security-detector-test.php`: scores every seeded article, excerpt, page, section and all 797 Glossary entries and expects zero on each, and expects all 51 attack titles and slugs and a gambling link to be flagged. Weak words (odds, wager, slots, bet) count only in a title or slug, since the articles use "odds", "Pascal's wager" and "slots" in their text. Run `php tests/security-detector-test.php`.

### Changed

- The unconditional XML-RPC block in `inc/login.php` now follows the Security tab's XML-RPC switch, which is on by default, so nothing changes unless the owner switches it off. Pingback methods and the discovery links stay removed either way.
- Four articles now name their own subject in the introduction, where a term-coverage check (TF*IDF over all 117 articles) found the title's subject missing from the text: Fate and free will in Islam (fate-and-free-will), the end of time (end-of-time), the natural world verses (natural-world-verses) and why the first Muslims kept the faith (first-muslims-kept-the-faith). One clause each; no fact, figure or source changed.

### Fixed

- Security counters now add one small tally row per event and day with a single query, folded daily, instead of rewriting the whole counts option on every blocked XML-RPC request.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 13.

## [1.86.2] - 2026-11-01

Tagged on its own branch. Its images, batch 6, reached sites in 1.87.2 and are listed there.

## [1.86.1] - 2026-11-01

### Removed

- Leftover files that the theme does not use and that had gone stale: `docs/LISTICLE-GAPS.md` (it described 31 articles and 466 Glossary entries; the theme now has 130 and 797) and the five Markdown drafts in `docs/yahweh-series/`, whose articles now live in `content/`. They remain in the git history. A check of every bundled file found no other unused ones: each image, icon, font, stylesheet, script, template, pattern and style variation is referenced by the theme or by WordPress itself, and the image data, related-article list and image plan hold no entries for missing articles.

## [1.86.0] - 2026-11-01

### Changed

- **Images, batch 5.** Ten articles gain the in-text images the rule asks for (about one per two entries): the five Yahweh articles (each from two to four), women-in-islamic-law-testimony-inheritance, where-did-jesus-say-he-is-god, slavery-in-islam, shared-prophets and revisionist-case-weighed (each from two to three). Every in-text image of these articles, old and new, now has a caption, and each figure sits beside the entry it illustrates (the Sinai lithograph moves to the Moses entry in shared-prophets, and the coins to the coins entry in revisionist-case-weighed). No picture shows a prophet.
- `bin/fetch-stock-images.py` accepts an optional `top` value in an image spec to set the vertical crop of a tall picture.

## [1.85.0] - 2026-11-01

### Added

- **Six new articles, graded point by point in the style of the taḥrīf article**, all derived from two spoken transcripts (a debate and a short video reply) and none naming anyone. `christian-twin-of-the-islamic-dilemma` ("A Christian twin of the Islamic dilemma?") holds the same two-horned test up to the New Testament and says where the parallel stops. `quran-verses-on-torah-and-gospel` goes through the verses and stories most used in the argument (5:43 to 5:47, 7:157, 9:111, Moses' hand, Abraham's visitors, the absence of a pre-Islamic Arabic Bible). `early-christians-charged-others-with-corrupting-scripture` sets out who charged whom in the first centuries (Justin on the Jews, Celsus on the Christians, the charges against Marcion, the Pseudo-Clementines, the Ebionites). `quran-word-kitab-meanings` sorts the Quran's uses of kitāb (decree, heavenly Book, revelation, written page) and what each decides. `trinity-in-the-hebrew-bible-tested` tests the usual Christian readings (Genesis 1:26, Isaiah 9:6, the Angel of the Lord, the Spirit, Zechariah 12:10) and the rabbinic "second power" tradition. `matthew-fulfilment-quotations-checked` sets eight of Matthew's citations beside the passages they quote. All six are in the reading order after the taḥrīf article.
- Each article has a featured photograph and two to four in-text images with captions, all from Wikimedia Commons (public domain or CC licences); none shows a prophet.

## [1.84.0] - 2026-11-01

### Added

- New article, "Where did Jesus say he is God? 6 answers to the turnaround" (`where-did-jesus-say-he-is-god`, 2,004 words of body text), answering a widely shared Christian reply that turns the "I am God, worship me" question back on Muslims. It sets out Jesus's first-person statements in the Quran (19:30, 5:116 to 117 and others), Muhammad's own words on following him and on the seal of prophethood, which Muslim practices come from the Quran and which from the Sunnah, and the five gospel passages the reply cites, read in context. Seeded under Comparative Religion after jesus-not-god in the reading order, with a captioned featured image and two captioned inline images from Pexels (Wikimedia Commons was refusing requests). Title tag: "Where did Jesus say he is God? 6 answers | Best of Islam".
- SSOT D48: new images come from Wikimedia Commons first, Pexels only when Commons has nothing suitable, and images already bundled are not swapped.

### Fixed

- deuteronomy-18-and-the-paraclete, aisha-sheep-report-stoning-and-suckling-verses and seven-ahruf-cairo-edition-stoning-verse had featured image files on disk that no manifest listed, so no featured image showed. The files are copies of the Commons images credited for same-god (the Walters Arabic Gospel illumination, 1684), manuscript-transmission (the Birmingham Quran manuscript) and uthman-copies (the Codex Parisino-petropolitanus); they are now listed in `inc/images-data.json` with those credits.
- Four articles were missing from the reading order (SSOT D33): where-did-jesus-say-he-is-god and muhammad-false-prophet-claim, and islamisation-of-the-west and muslim-societies-backwardness-claim in "The Muslim world today".
- Three excerpts were over the 160-character meta description limit in `docs/SEO.md` (167, 178 and 190 characters); they are rewritten to 124 to 129.

Existing sites receive the new article, the images and the excerpts through `boi_migrate_seed()` and the image attachment pass on this version change.

## [1.83.0] - 2026-11-01

### Changed

- **Merged `claude/modest-ride-rgvjvk`**, a branch worked in parallel with this one (released there as 1.77.x to 1.78.21). It brings: about ninety-five articles expanded to at least 1,600 words of body text; five new articles, the Yahweh series (is-yahweh-satan, who-was-yahweh-archaeological-origins, was-yahweh-one-of-many-gods, early-christians-yahweh-evil-gnosticism-marcion and is-yahweh-the-same-as-allah) with their images, glossary terms and reading-order slots; and a shorter `seo_title` for each article (`inc/seo.php`). The branch kept the seed list in `inc/setup.php`, which had since moved to `inc/data/seed.json`; its titles and new articles are carried into the JSON file, with a `seo_title` field. The image captions and figure positions from the image batches are kept where the two branches edited the same article.
- The full release notes of that branch follow at the end of this file, under "Carried over from claude/modest-ride-rgvjvk".

## [1.82.0] - 2026-11-01

### Changed

- **Images, batch 4: four more articles gain a photograph and captions.** six-articles-of-faith, sharia-and-hudud, terrorism-and-muslims-the-data and talmud-midrash-apocrypha-borrowing (+1 each). These are the articles still below the image rule that the long `claude/modest-ride-rgvjvk` branch does not edit; the other 21 wait until that branch is merged or retired. Existing images in these articles gain captions, and every figure sits beside the entry it illustrates.

## [1.81.0] - 2026-10-31

### Changed

- **Images, batch 3 of 6: ten more articles gain a photograph and captions.** does-islam-teach-the-bible-was-corrupted, fighting-verses-in-context, first-revelation-demonic-claim, islamic-rites-before-islam, islamisation-of-the-west, medina-jewish-tribes-and-qurayza, paul-claim-to-apostleship, pauline-letters-authorship, quran-anachronism-claims and relationship-with-god (+1 each; +2 in islamisation-of-the-west). Existing images in these articles gain captions, and every figure sits beside the entry it illustrates. The Codex Sinaiticus photograph is CC0 and the Marid Castle photograph (Richard Mortel, CC BY 2.0) are from Wikimedia Commons.
- **relationship-with-god:** a close-up photograph of a man's face in prayer is replaced with a landscape, so that no photograph added in these batches shows a prophet or a close-up of a worshipper's face.
- **islamisation-of-the-west** showed the same photograph twice, as its featured image and as its first in-text image; the in-text copy is replaced with the Manhattan skyline.

## [1.80.0] - 2026-10-31

### Changed

- **Images, batch 2 of 6: ten more articles gain photographs and captions.** seven-libraries, verses-read-differently and women-in-the-prophets-life (+2 each); apes-and-pigs-and-the-jews, apostasy-in-islam, arabic-words-science, companions-who-started-with-nothing, crucifixion-quran, crusades-5-facts and do-muslims-worship-muhammad (+1 each). Every in-text image has a caption and descriptive alt text, and each figure sits beside the entry it illustrates. Review fixes: figures moved beside the entries they illustrate (the city gate in apes-and-pigs-and-the-jews, the Persian ruins in companions-who-started-with-nothing), the crusades article no longer shows the same castle twice, and `bin/fetch-stock-images.py` no longer prints a Commons artist name twice (fixed in five existing entries). One image in seven-libraries is a page of the Timbuktu manuscripts from the Library of Congress (public domain, via Wikimedia Commons).

## [1.79.2] - 2026-11-01

Tagged on its own branch. The featured images it restored reached sites in 1.84.0 and are listed there.

## [1.79.1] - 2026-11-01

Tagged on its own branch. Its fixes to featured images, the reading order and three long excerpts reached sites in 1.84.0 and are listed there.

## [1.79.0] - 2026-10-31

### Changed

- **Images, batch 1 of 6: ten articles gain photographs and captions.** seven-ahruf-cairo-edition-stoning-verse (+3), before-your-first-friday-prayer, fate-and-free-will, jizya, quran-on-christians, quran-science-claims-graded, quranic-ethics, same-god, schacht-isnads-dating-hadith and scholars-who-shaped-islamic-study (+2 each). The number of in-text images follows the length of the article, about one for every two entries, with a minimum of two. Every in-text image, old and new, now has a caption and descriptive alt text, and the figures are spaced evenly through the entries. Sources: Pexels and Pixabay.
- **bin/fetch-stock-images.py** accepts `{"keep": true, "caption": "..."}` to caption an image already on record.

## [1.78.0] - 2026-10-31

### Added

- **New article: Did Islam teach that the Bible was corrupted? 7 points, graded.** The Quranic charge (2:79, 3:78, 4:46, 5:13), the Muʿādh report and its two versions, Ibn ʿAbbās in al-Bukhārī 7363, the reports that the Torah held what the Bible lacks, Ibn Ḥazm, Ibn Taymiyya and Ibn al-Qayyim's three views, and the strongest objections (6:115 and the stoning report). Each entry carries a strength label; the thin points are conceded. The article is linked from islamic-dilemma.

### Changed

- **Photographs replace the generated graphics in seven articles:** does-islam-teach-the-bible-was-corrupted, gods-attributes-and-anthropomorphism, temporary-marriage-mutah, do-muslims-worship-muhammad, muslims-by-the-numbers-2020, muhammad-false-prophet-claim and muslim-societies-backwardness-claim (the last two had no images). Each now has one featured image and three in-text images, spaced through the entries, from Pexels, Pixabay and Wikimedia Commons, all as 3:2 AVIF.
- **Image captions.** Each credit entry in `inc/images-data.json` may carry a `caption`, printed above the credit line under the featured image and under each figure, with descriptive alt text. The figure block takes up to three images.
- **bin/fetch-stock-images.py** downloads the photographs named in `bin/stock-images.json` (keys for Pexels and Pixabay come from the environment) and rewrites a credit whenever the source changes.

### Fixed

- **bin/build-related.py** reads each article's topic from `inc/data/seed.json` (it read `inc/setup.php`, so every topic lookup came back empty and the same-section bonus was lost).
- **bin/check-content.py** also fails on any article image that is not AVIF or WebP, and on any credited file that does not exist.
- **bin/check-content.py** reads the seed list from `inc/data/seed.json` (it read `inc/setup.php`, so every glossary link was reported as unknown). It now reports no problems.

## [1.77.2] - 2026-10-29

### Changed

- Seed data is JSON throughout. The topics, the article list and the standing pages move out of `boi_seed_topics()`, `boi_seed_listicles()` and `boi_seed_pages()` into `inc/data/seed.json`. The questions list moves out of `boi_questions()` into `inc/data/questions.json`, and the hand-listed image credits move out of `boi_image_manifest_base()` into `inc/data/image-credits.json`. Each is read with `json_decode()` by `boi_read_data()`, never executed; a missing or malformed file reads as empty, so the seeder creates nothing instead of failing.
- A standing page is a list of blocks: `["p", text]` and `["h", text]` are escaped into a paragraph or a heading as before, and `["html", markup]` is block markup used as it stands. The pages render byte for byte as they did, so no fingerprint changes and nothing on a live site is rewritten.
- While the seed list cannot be read (an update still unpacking, a damaged file), population does nothing and `boi_maybe_install()` does not record the new version, so the migrations run on a later request instead of being skipped for good (`boi_seed_ready()`).
- `boi_questions()` leaves out a group without a label and a list of items, and an item without a question, answer and slug, so a damaged entry never reaches the front page.

## [1.77.1] - 2026-10-29

### Changed

- The Islamic dilemma article (islamic-dilemma) calls the two parts of the argument its two claims: "each claim is meant to be fatal on its own", "Two claims, no exit" and "no first claim".
- The fate and free will article (fate-and-free-will) puts the Euthyphro question as a choice between two answers: the Muʿtazila took the second answer, al-Ashʿarī the first, and al-Māturīdī picked neither.
- The glossary entry on the adhān gives the Jewish proposal in al-Bukhārī's report as a trumpet.

### Added

- `FARUQI.md`: the Faruqian core, al-tawḥīd as al-Fārūqī set it out in *Al Tawhid: Its Implications for Thought and Life*, which the site rests on. `CLAUDE.md` points contributors to it first. Both stay out of the release archive.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` rises to 13 for the adhān entry.

## [1.77.0] - 2026-10-26

### Added

- laʿnat Allāh now follows the name of Paul of Tarsus. لعنة الله, "the curse of God", is set after Paul's name as a calligraphic mark, the shortcode `[boi_lanah]` (`inc/util.php`). The span `.boi-lanah` (`assets/css/scripts.css`) draws `assets/images/lanat-allah.svg` (copied from injil.help) as a mask in `--boi-rubric`, the red ink of the rubric epithets, so it follows the appearance toggle; in forced-colours mode it is drawn in `CanvasText`. The words "laʿnat Allāh, the curse of God" stay inside, visually hidden, for screen readers, search and a copy and paste, and show as written where the browser cannot draw a mask. The contextual-link engine skips `.boi-lanah`, and the glossary linker skips its text.
- It is placed by hand and kept rare, three times in two articles, at the sentences that give the article's verdict:
  - Twice in Was Paul an apostle? (paul-claim-to-apostleship), at "That is a test of companionship. Paul met no part of it", and the summing up, "Strip the question to what the sources support. Paul never met Jesus."
  - Once in Paul and the Law (paul-and-the-law), at "Paul did. That is the tension Muslims point to".
- It never appears in titles, headings, excerpts, descriptions, menus, alt text, structured data or quotations; excerpts and descriptions strip shortcodes. The Pauline letters and Second Peter articles, which weigh authorship, carry none.
- The calligraphy is drawn from the outlines of Dubidam Arabic (NamelaType), whose metadata names a free personal-use licence. A web licence is the site owner's to hold.

### Changed

- Prose revised to the house style.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.76.2] - 2026-10-26

### Changed

- The Islamic dilemma article (islamic-dilemma) is expanded for the owner's brief, keeping the same slug and URL. It now has a fair statement of the argument (5:47, 5:68, 10:94, 3:3, 5:48), and the five entries draw on Shamela-checked sources: Ibn Kathir on 3:3, 5:47, 5:48, 5:68 and 10:94; al-Tabari on 4:46; Ibn Taymiyya, al-Jawab al-Sahih 2/407 and 3/425; and Ibn Hazm, al-Fisal 2/2. Note 5 is corrected. The "no one can remove a word" gloss sits in a chapter heading of Kitab al-Tawhid, and Ibn Hajar (Fath 13/523) found no sound chain for it to Ibn Abbas. Bukhari 7363, where Ibn Abbas says the People of the Book altered the book, is now cited for what it says. A rounded box (`.boi-network`, in article.css) links six related pieces on other sites. The excerpt and the first image's alt text now name the focus keyword. Existing sites receive the new body through `boi_migrate_seed` on the 1.76.2 update, but only where the article is still as the theme wrote it.

### Fixed

- The Zenith article (arabic-words-science) loses the sentence claiming the m/ni slip came from the Arabic script. The misreading happened in Latin letters, and the sentence had no source.
- The ninety-nine names article (relationship-with-god) had placed Sahih al-Bukhari 2736 in the Book of Tawhid. Body and note 8 now give the Book of Conditions (Kitab al-Shurut) (Fath al-Bari vol. 5, p. 354, checked on Shamela).
- The closing of the Pauline letters article (pauline-letters-authorship) states the majority critical view, notes the dissent and attributes the lying verdict to Ehrman (note 17). It had claimed scholarly agreement on the seven letters, and that forgers knew "because their own church told them so".

Article content reaches existing sites through `boi_migrate_seed()` on this version change; no glossary data changed, so `BOI_GLOSSARY_VERSION` stays at 12.

## [1.76.1] - 2026-10-26

### Removed

- **Every redirect, merged from `main`** (released there as 1.75.0): `inc/legacy-permalinks.php` (the date-based permalink and retired-slug redirects) and the /?s= to /search/ redirect are gone; renaming a seeded post or Glossary page also removes WordPress's old-slug note, so a retired address returns 404. This branch's own 1.75.0 entry below (contextual links) and `main`'s 1.75.0 were numbered independently; this release supersedes both.

### Changed

- **The settings screen is called Theme Options** (Appearance, Theme Options); its address (`themes.php?page=boi-settings`) and its tabs are unchanged. Contextual Links keeps its own screen.
- **The Quranic face is served as a woff2** (`assets/fonts/scripts/kfgqpc-hafs-uthmanic-script.woff2`, 107 KB) in place of the original TTF (298 KB, removed). The owner chose on 2026-10-26 to serve a WOFF2 conversion of the KFGQPC HAFS Uthmanic Script (107 KB, from 298 KB), accepting that the KFGQPC licence forbids modifying the font. The conversion is lossless for glyphs, cmap and OpenType layout; the digital signature (DSIG) is dropped. Recorded in SSOT D11.
- **A Glossary entry's Read more list shows at most six articles** (filter `boi_glossary_read_more_max`), in the entry's own order, and its structured data lists the same six. Al Faruqi's entry listed all thirty articles that cite him; its list now runs from the articles that cite him most (Islamic art, jizya, the five pillars, Hajj, Schacht on isnads, war) to the fewest. Glossary data version 12, so unedited entry pages are rewritten on the next sync; an entry an editor changed keeps its content and still shows at most six.

### Fixed

- **The theme's own artwork is no longer credited to Wikimedia Commons, nor linked to a script.** Its 24 images record the script that drew them (`bin/make-original-graphics.py`) as their source; the credit under each, the Sources and standards list and the image structured data turned that into a link to `http://bin/make-original-graphics.py` and the words "via Wikimedia Commons". A credit now links its source only when the source is a web address (`boi_image_source_url()`, `boi_credit_html()`); the artwork reads "Image: Best of Islam. Original artwork.", and its structured data drops `acquireLicensePage` and the "via" in `creditText`.
- **A person's own portrait on a Glossary entry is no longer cut to a banner.** Al Faruqi's portrait (800 by 995) was shown in the 3:1 frame of the stock photos, which showed his chin and lost his eyes. A portrait now keeps its proportions, centred, at most 20rem wide (`.boi-term-hero--portrait`); stock photos keep the banner.
- **The web fonts show at once in a fallback face** (`fontDisplay: swap` on all eleven faces in `theme.json`); WordPress printed `font-display: fallback`, which hid text for up to 100 ms and kept the fallback if a face took longer than three seconds. The Quranic face is unchanged.
- **Kickers, band labels and objection labels reach 4.5:1.** The accent blue on the pale band measured 4.42:1 and the gold objection label on white 3.39:1. The accent is now #1D6AC3 (4.76:1 on the band) and the objection label #8F6A24 (4.94:1), with the gold accent in dark mode (8.57:1).
- **The front page lead image is fetched at its shown size and never lazily.** It asked for the 1024-pixel file on every screen; it now carries a `sizes` attribute for its column, a new 640-pixel size (`boi-lead`) and `fetchpriority="high"`, and the fallback image loses `loading="lazy"`. Images uploaded before this release gain the 640-pixel size once thumbnails are regenerated.
- **The front page hero image is preloaded.** It is a CSS background, so the browser found it only after the stylesheets: under mobile throttling it started at 2.7 s and finished at 9.6 s, and was the page's largest paint. A `<link rel="preload" fetchpriority="high">` for each of its two sizes, split by the same media query, now starts it with the document (`boi_preload_hero_background()`).
- **Fewer stylesheets block the first paint.** The footer and back-to-top styles load after it (`boi_deferred_style_handles()`, `assets/js/deferred-styles.js`, with a `<noscript>` copy); the theme toggle, navigation, header search and typography styles, all small, are written into the page; and `article.css`, none of whose 47 rules applies to the front page, loads only on single entries. Blocking stylesheets on the front page: 10 before, 4 after.
- **Security headers** (Theme Options, Access): `X-Frame-Options: SAMEORIGIN`, `Content-Security-Policy: frame-ancestors 'self'`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin` and `Cross-Origin-Opener-Policy: same-origin-allow-popups`, on by default (`inc/security-headers.php`, filter `boi_security_headers`). HSTS is a separate option, off by default, with a warning that it binds browsers to HTTPS for a year.
- **The author's `sameAs` links to the site use HTTPS.** A profile address stored as `http://bestofislam.org` was published as such in the structured data; a link to the site's own host now takes the scheme of the home address.
- **A post's embed view can still be shown on other sites.** The new framing headers also went out on `/embed/`, the view WordPress offers other sites through oEmbed, so an embedded post showed as a refused frame; that view now goes without `X-Frame-Options` and `frame-ancestors` (the other headers stay).
- **A credit with no source link no longer cuts the last letter of a non-Latin licence.** The trailing comma was trimmed with `rtrim()`, which strips single bytes, so a licence ending in a letter that shares a byte with the Arabic comma lost half of it; the comma is now trimmed as a character (`boi_credit_html()`).
- **A match passed over no longer hides a phrase that overlaps it.** The text was scanned for every match at once, so when one was passed over (a guard, a page already linked, a full limit) a phrase running past its end was never tried: "Peter and Paul of Tarsus" after "Peter and Paul" had been linked never linked "Paul of Tarsus". The scan now moves forward one match at a time and resumes one character after a match it passes over; a phrase wholly inside it ("Barnabas" in "Gospel of Barnabas") still stays unlinked. Output on the 117 seeded articles is unchanged.
- **A phrase written with a curly apostrophe now matches every apostrophe form.** "Mark’s gospel" (the map's first entry for injil.help's Mark page) matched only a curly apostrophe, so neither "Mark's gospel" nor the texturized "Mark&#8217;s gospel" that WordPress renders was linked. The phrase's apostrophes are made straight before the pattern expands them to every form.
- **Contextual links work without mbstring for non-ASCII phrases.** Without mbstring only ASCII is lowered, so lower-case "ṣābiʾūn" never matched the phrase "Ṣābiʾūn" in the pre-filter or in the lookup of the matched text. Both now compare a non-ASCII key case-insensitively (`boi_cl_contains()`, `boi_cl_lookup()`); with mbstring nothing changes.
- **A name's epithet stays at its first mention.** The Glossary adds an epithet (رضي الله عنها, عليه السلام) only with its own link, at a name's first mention; the contextual pass now takes that mention, so the epithet moved to the second mention or vanished. A contextual link on such a name now carries the epithet itself (`boi_cl_epithet_index()`), and the Glossary link to the same entry further on is unwrapped together with its epithet (`boi_cl_epithet_urls()`, `boi_cl_unwrap_glossary()`). Ten names were affected, among them Aisha, Khadija, Gabriel/Jibril, Abraham and Ishmael.
- **No contextual links inside the Glossary index.** The index renders in the page content, so its alias lines and definitions took up to seven links; `boi-glossary__list` is now a region where no link is made.
- **Every apostrophe form matches,** including `&#8216;`, `&#39;`, `&rsquo;`, `&lsquo;`, `&apos;` and the modifier letter ʼ, as well as the forms matched before.
- **A phrase pattern too large for PCRE leaves the text as it is.** Enough site-wide phrases could push the combined pattern past PCRE's size limit; the pattern is now checked once, and the content is returned unlinked rather than warned on paragraph after paragraph. The Glossary unwrap also returns the content unchanged if its pattern fails.
- **A ">" inside an attribute value no longer exposes the attribute as text.** The contextual pass split the content at the first ">", so an inline image with `alt="a > the Dome of the Rock"` had the rest of its alt text read as running text and a link written into the attribute, breaking the markup. A tag now ends at the first ">" outside a quoted value.
- **The Glossary links had the same fault**, from before this release: `boi_gl_filter()` split the content at the first ">", so a Glossary link could be written into an alt text holding ">". It uses the same quote-aware split now.
- **A phrase written with a non-breaking space links.** The editor writes `&nbsp;` for a doubled space; "Dome&nbsp;of the Rock" matched neither the pre-filter nor the pattern. A space in a phrase now matches any run of spaces, `&nbsp;`, `&#160;` or U+00A0, and the lookup reads them as one space.

## [1.76.0] - 2026-10-26

### Changed

- **Quranic verses set in KFGQPC HAFS Uthmanic Script, shipped as the original TTF** (`assets/fonts/scripts/kfgqpc-hafs-uthmanic-script.ttf`, version 2.2), with its licence in `kfgqpc-hafs-uthmanic-script-LICENSE.txt`. The face is applied through a new `--boi-font-quran` token to `.boi-script-quran` and to Glossary entries with a `quran_ref`, and to nothing else: hadith, epithets, names and other Arabic keep Noto Naskh Arabic.
- **The Glossary index sets a Quranic entry's Arabic in the Uthmanic face** (`.boi-glossary__ar--quran`), as its own page already did. The index reads `quran_ref` from the entry's data, so no stored page needs updating.
- **A Quranic Glossary entry's script line is taller** (line height 2) and drops the faux medium weight, so the small high marks and the end-of-verse sign have room.

### Removed

- **`uthmanic-hafs.woff2`**, a woff2 conversion of the same font. The KFGQPC licence forbids modifying the font, and a conversion is a modification. `KFGQPC-LICENSE.txt` gives way to `kfgqpc-hafs-uthmanic-script-LICENSE.txt`.
- **The Uthmanic face from the `body` font stack.** It sat after Noto Naskh Arabic as a fallback, so it could still set an unmarked Arabic glyph that the Naskh file lacked. It now applies only where text is marked as a verse.

## [1.75.0] - 2026-10-26

### Added

- Contextual links to articles here and to inner pages on other sites. In the running text of an article or page, the first mention of a known phrase links to the article on this site, or the inner page on abrahamic-religions.com, injil.help, apostleofdoom.org, compelling-evidence.com, murtadd.org or lailatulqadar.guide, that treats it. The phrases come from `inc/data/network-links.json`, a shared phrase map (90 entries for this site, 314 for the other sites). At most four links to this site and three to the other sites on a page, one a paragraph, never in a heading, quotation, caption, note, footnote mark or existing link, and never to the page itself. The Notes list under an article is left alone.
- Contextual Links settings: the Rules tab gains separate switches and caps for links to this site and to the other sites, and a list of pages that never receive links; the Phrases tab now accepts `phrase | /path/` for this site; the six linked sites are always approved on the Domains tab. Settings saved by an earlier version carry over: the old switch and cap apply to the other sites.
- **Protected names:** a phrase that is part of a longer name meaning something else is not linked; "Ismail al Faruqi" no longer links "Ismail" to the page on the prophet. Filter `boi_cl_guards`.

### Changed

- **Contextual links run before the Glossary links** (22, Glossary at 24), so an article link takes the words first. A later Glossary link on the same words is taken back to plain text, so one phrase never leads to two places in one article. Pages now receive contextual links as well as articles (filter `boi_cl_post_types`).

## [1.74.0] - 2026-10-23

### Changed
- Ten articles cite al Faruqi's *Essential Writings* (2021) directly: jizya, jesus-not-god, where-is-the-injil, quran-on-christians, islamic-art-and-the-one-god, shared-prophets, same-god, islam-religion-of-peace, war-and-killing-in-islam and medina-jewish-tribes-and-qurayza. Each quotation is checked against the book's printed page, and each addition says where the view is his own or differs from the sources. Four further articles cite his *Christian Ethics* (1967), checked against the page images because the PDF's text layer is poor OCR: morality-without-god (pp. 22 to 23), quranic-ethics (pp. 252 to 253), shared-prophets (pp. 193 to 194) and paul-and-the-law (p. 81, given as a dissenting reading). In jizya: Four additions: the charter of Aelia quoted from pp. 47 to 48, including its clause on Jews; the refund of the jizya to a non-Muslim who serves, p. 133; his comparison with zakah, p. 61; and his account of falling jizya revenue after conversions, p. 166. Notes 16 to 19.

The citations reach existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited.

## [1.73.0] - 2026-10-23

### Added

- **New article: God's hand, face and throne in the Quran: 7 points.** Quran 42:11 as the rule, the verses of hand, face and rising, Malik's reply, the six positions in Ibn Hajar's survey, and the hadith of Adam's image and the nightly descent.
- **New article: Mutah, temporary marriage: 6 points from the sources.** Quran 4:24, the short permission on campaign, the prohibition and its final wording, Umar's announcement, and the dissent of Ibn Abbas and the Shia.
- **New article: Do Muslims worship Muhammad? 7 points from the sources.** The Quran on his servanthood, his refusal of exaggerated praise, the eclipse of Ibrahim's death, the warning about graves, and Abu Bakr's speech.
- **New article: Muslims by the numbers: 7 facts from the 2020 count.** Figures from Pew Research Center's June 2025 report on the decade 2010 to 2020.
- **crusades-5-facts** gains a sixth point on the terms of Aelia, and **kharijites-and-takfir** gains a point on Ibn Abbas's debate with the Haruriyya. Their titles now say 6.
- **bin/make-original-graphics.py** draws the featured and in-text images for articles with no suitable public-domain photograph, in the site palette.

### Changed

- **bin/fetch-commons-images.py** can replace either in-text image and can search Commons by name. A search that finds no public-domain file leaves the existing image in place instead of failing the run.
- **western-scholars-of-islam:** the Geiger and Caetani entries carry portrait slots, filled from Commons when a public-domain portrait exists.
- **Second-tier review:** classical-source notes in a further 30 articles now give book, volume and page. See docs/SHAMELA-REVIEW.md and docs/CONTENT-REVIEW.md.

## [1.72.0] - 2026-10-23

### Added

- **New article: Blasphemy and insults to the Prophet: 4 facts.** The Quranic response to mockery, the Hanafi position in Ibn Abidin's *Tanbih al-Wulat*, and the colonial origin of Pakistan's statute.
- **New article: Deuteronomy 18 and the Paraclete: 4 points on Muhammad in the Bible.** Deuteronomy 18:18, John's Comforter, Ibn Ishaq on the Munahhemana, and the Christian objections.
- **New article: Contradictions in the Quran? 4 points on the cases critics cite.** The days of creation (41:9 to 12), the fifty-thousand-year day, and who takes the soul at death.
- **New article: The seven ahruf, the 1924 Cairo edition and the stoning verse: 10 points.** The ahruf, the ten readings by tawatur, and printed recitations, drawing on al-Imam, al-Qurtubi, Ibn al-Jazari and three IslamWeb fatwas.
- **New article: The sheep that ate the verse: 5 points on A'isha's report.** The chain, the gradings, and the replies of Ibn Hazm and al-Baqillani.
- **docs/SHAMELA-REVIEW.md** tracks which articles have been checked against Shamela and sunnah.com, and what remains.

### Changed

- **Classical-source notes in more than 70 articles were checked against Shamela and sunnah.com.** Notes now give the book, volume and page of the Shamela text (Fath al-Bari, al-Nawawi on Muslim, al-Tabari, Ibn Kathir, al-Muhalla, Tahdhib al-Tahdhib and others), and mark hadith verified on sunnah.com.
- **Corrections found in the review:** the grading of Abu Dawud 4462, 4104 and Tirmidhi 1663; the source for the Hudaybiyya "did not write well" report; Aisha's praise of the Muhajirat (Bukhari 4758); the Fadak and Banu al-Nadir sentence; the al-Tabari report number for 5:33 (11842).
- **Footer: the brandmark sits beside the wordmark.** It matches the header mark, reverses on the navy band and scales with the wordmark. The favicon (SVG, 32 px PNG and Apple touch icon) was already in place and loads whenever no Site Icon is set.
- **who-is-allah and relationship-with-god:** quote Bukhari 7554, "My mercy has preceded My wrath".
- **Schacht and the Sira articles:** new answers from Azami's *On Schacht's Origins of Muhammadan Jurisprudence*, including the argument from silence, the common-link example and omitted chains.
- **Ahruf and qiraat articles:** new points from al-Imam's *Variant Readings of the Qur'an*.

## [1.71.0] - 2026-10-23

### Added

- **New article: 6 facts about women, testimony, inheritance and marriage in Islamic law.** Quran 2:282 and al-Alwani (AJIS 13:2, 1996), 4:11 with 4:4 and 4:34, 4:3 and 4:129, Sahih Muslim 1498a on honour killing, Abu Dawud 5271 with al-Azhar and Ali Gomaa on FGM, and Bukhari 3237 on consent within marriage.
- **New article: 4 facts about the claim of grammatical errors in the Quran.** The challenge (2:23, 17:88), 4:162 and the A'isha report with al-Tabari's rebuttal, 20:63 in the Hafs reading and the Balharith dialect.
- **New article: The fly hadith and the adult suckling report: 4 points.** Muslim 2363, Bukhari 3320, Muslim 1453a–c and 1454, Bukhari 5102, Quran 2:233 and 33:4–5.

### Changed

- **first-revelation-demonic-claim:** new point on the epilepsy claim (Bukhari 2; Watt, Muhammad at Mecca, p. 57).
- **quran-4-34:** answers the Muslim 974b report.
- **quran-on-christians:** new point on the "ransom" hadith (Muslim 2767) with al-Nawawi and al-Bayhaqi.
- **fate-and-free-will:** new point on "best of plotters" (3:54, 8:30, al-Tabari).
- **same-god:** new point on the claim that Allah is Satan (16:98, 35:6, 7:11–13).

## [1.70.0] - 2026-10-15

### Changed

- **Glossary entries: the Related panel is redesigned.** It sits in a tinted panel with a gold top edge; related terms are chips; related articles are numbered cards with an arrow; "All terms" and "Back to top" are buttons. It works in light and dark styles and stacks on phones.
- **Interface text uses the sans (Ysabeau Office):** the main navigation, the Glossary bar (search and letters) and the footer's links, notice and reading order. Headings and article text keep their serif faces.
- **Footer:** the standing-page links are a quiet uppercase row with a gold underline on hover; the separator dots are gone; the notice and "Back to top" share one line on wide screens and stack on phones; the four columns start on the same line.

- **Heading icons.** Standing headings and labels carry a line icon from Lucide (ISC licence, bundled in assets/icons/ui with its licence): The bottom line, Notes, the front page's section headings, the footer's column labels, the Glossary's Terms and People parts and its Related panel. Icons take the text colour, gold on labels and in a soft tile on larger headings. New helper boi_ui_icon() and a heading-text map in inc/icons.php.
- **Footer columns refined:** the reading order is the widest column with its numbers in gold badges; section and start links sit in ruled rows with an arrow on hover.

### Fixed

- **No underline on navigation hover.** Navigation links show the hover with their pill or underline bar only.
- **"Sources and standards" appeared twice in the footer.** It is removed from the link row and stays in the notice.

### Fact-checking (Tier 2, in progress)

- fighting-verses-in-context and first-muslims-kept-the-faith checked against live sources; corrections are listed in docs/CONTENT-REVIEW.md.

## [1.69.0] - 2026-10-15

### Fixed

- **The fifteen Tier 1 articles from the Winn workbooks, first written from memory, are checked against live sources.** Hadith citations now carry their numbers and, where given, their gradings; every correction is listed per article in docs/CONTENT-REVIEW.md. The substantive corrections: the 500-year figure in the "half a day" report is the narrator Sa'd's, not the Prophet's; al-Tabari judges none of the three occasions of 5:51 established; Aisha's "he would have concealed this verse" is in Bukhari 7420 (the Tirmidhi version is weak); Bukhari 30 does not name Bilal; Qaynuqa's exile "with their families" and the claim that Qurayza "never launched an assault" were removed as unsupported; Zaynab's age at marriage follows al-Tabari; Amr ibn Luhayy is credited only with what Bukhari says; Ibn Ishaq's counts of 27 expeditions and 38 missions replace estimates; the terrorism figures now come from GAO-17-300, TE-SAT 2018 and the Global Terrorism Index 2025; a misattributed reservation about the Birmingham dating was removed.
- **No Wikipedia entry is cited as a reference.** Sixteen such citations in ten articles now name the works those entries cite.
- **The banned word "honestly" is gone**, including from one article title ("7 scientific claims about the Quran, graded on the evidence") and one Glossary entry (Glossary version 6).

## [1.68.0] - 2026-10-15

### Added

- **Material from al Faruqi's essay on Islam in the *Historical Atlas of the Religions of the World*** (ed. Isma'il Ragi al Faruqi and David E. Sopher, Macmillan, 1974), attributed and cited to the printed page in four articles: the rites before Islam (the Quraysh offices of sidana, siqaya and rifada; what Islam kept and what it removed; the absence of an afterlife in Meccan religion, pp. 240, 245), the Kharijites (the majority answer that a grave sinner remains a Muslim, p. 265), the raids and the conquest of Mecca (Hudaybiyah and the growth of the community in the two years of peace, p. 244, with al-Zuhri's remark in Ibn Ishaq), and the hanifs (Islam's claim to the hanifiyya, p. 237).
- **Material from *The Cultural Atlas of Islam*** by Isma'il R. al Faruqi and Lois Lamya al Faruqi (Macmillan, 1986) in five articles: Islamic art (the six characteristics and their model in the structure of the Quran, pp. 164–171), Islam as a religion of peace (the conditions of the call to Islam, p. 188), jizya (the ruling on the Hindus and Buddhists of Sind, p. 199, with the early accounts in al-Baladhuri and the Chachnama), the mosques that adapt to place (Cordoba as an endless pattern, pp. 416–436), and Schacht and the isnads (al-Bukhari's selection figures, p. 261).

### Fixed

- **A doubled year in the citation of al Faruqi's *Islam: Religion, Practice, Culture and World Order*** ("2012), 2012)") in fifteen articles, introduced in 1.66.0. The fix was made on that release's branch and carried forward.

## [1.67.0] - 2026-10-15

### Added

- **A Glossary entry for Isma'il Raji al Faruqi**, the scholar whose *Toward Islamic English* the Glossary follows, at `/glossary/ismail-raji-al-faruqi/`. His biography is cited to the front matter of his *Islam: Religion, Practice, Culture and World Order* (IIIT, 2012), and the entry links back to the 30 articles that cite him.
- **His name links to the entry wherever it appears:** at its first mention in each of the 30 articles, on the Glossary index, and in the source line of all 387 entries that carry one. A new rule, `boi_gl_always()`, links his entry even when an article has used its budget of twelve Glossary links; on the test site, all 30 articles had done so.

### Changed

- **The Glossary index is in two parts, Terms and People**, each with its own A to Z. People holds persons and prophets; Terms holds terms, topics, groups, places, events and books. The kind filters, the letter bar and the search work across both, and a part heading hides when a filter leaves nothing under it.
- **The Sitemap page no longer lists Glossary entries**, which buried the standing pages; the Glossary index itself is still listed, and the entries stay in the XML sitemap.

### Checked

- On a WordPress install built from this branch: the index splits into Terms (683) and People (116), with al Faruqi under People; letter and kind filters work in a browser with no script errors; the Sitemap page lists no Glossary entry; all 387 source lines and all 30 articles link to his entry.


## [1.66.0] - 2026-10-15

### Added

- **Material from Ismail Raji al Faruqi's *Islam: Religion, Practice, Culture and World Order*** (IIIT, 2012) in fifteen articles, each passage attributed to him and cited to the printed page: the pillars (shahadah, the difference between salah and du'a, zakat as "the sweetening"), why five prayers (the Sunnah as the "how" of revelation), the hajj (ihram and equality; Arafat as the rite that cannot be missed), interest (risk and the lender; zakat on idle wealth; cooperative credit), jizya (voluntary service and exemption), the Quran on Christians (the Christian delegation in the Prophet's mosque), Medina's Jewish tribes (the covenant as charter), war and killing (coercion and sedition as crimes; the three legitimate uses of force), apostasy (freedom of religion within the state), child marriage (the right to reject a marriage on reaching adulthood), Quran 4:34 (maintenance and the half share), the Prophet's marriages, Uthman's copies (correcting the recitation in prayer), Schacht and the isnads (Muslim awareness of forged reports), and race (the hajj and Malcolm X). Every passage was checked against the book; where he states as fact what is his own reading, the text attributes it to him.
- **Material from Ahmad Shafaat's *The Gospel According to Islam*** (Vantage Press, 1979) in two articles, attributed and cited to the page: in the crucifixion article, his reading of 4:157 that a namesake of Jesus was crucified by mistake, with the "Jesus Barabbas" manuscripts verified independently against Tyndale House, Cambridge (p. 88); and in the Paul article, Peter's reluctance in Acts to enter a Gentile's house, read with Quran 3:50 as evidence that Jesus kept the law while relaxing some details (p. 71). Left out: his placing of the Gospel of Barnabas among early teachings (p. 90), since it is late medieval, and his identification of the Paraclete with the Qumran figure Geber (pp. 85–86), as too speculative for the site.

### Changed

- **Notes in reading order.** In the seventeen articles the notes are renumbered so they run in the order the reader meets them.
- **"al Faruqi" without a hyphen** throughout, by the owner's rule: in the articles, the glossary data, the glossary code and the documentation.

### Fixed

- **The version records agree again.** The theme header in `style.css` had stayed at 1.58.0 while `functions.php` moved on to 1.65.0, so Appearance, Themes understated the installed version; it now reads 1.65.0. The changelog entries collected under Unreleased are filed under the releases that shipped them, 1.59.0 to 1.65.0, as traced from each pull request's version change. The README names the 1.65.0 package.

## [1.65.0] - 2026-10-14

### Added

- **Nine more articles from the second tier of the critique** (`docs/POLEMICS.md`, Source 3): the fighting verses in context, why the first Muslims kept the faith, claims that the Quran gets its history wrong, the meaning of jihad, Jewish and Christian borrowing claims, the Hanif poets and Musaylima, Schacht and the dating of hadith, whether Muhammad was illiterate, and the Ridda wars and Fadak. Each has a featured image and two in the text, a place in the reading order and a review list in `docs/CONTENT-REVIEW.md`. The site now has 100 articles.

## [1.64.0] - 2026-10-14

### Added

- **Fifteen new articles** answering the first tier of claims in a published critique of Islam (`docs/POLEMICS.md`, Source 3): Medina's Jewish tribes and Banu Qurayza, the raids and Badr and the conquest of Mecca, the Satanic Verses report, the claim that the first revelation was demonic, magic and jinn hadiths, the reliability of the Sira, the revisionist case, abrogation and the Sword Verse, the Prophet's marriages, rites before Islam, apes and pigs, terrorism and the data, the 1110 end-of-the-world claim, race, and what the Quran says about Christians. Each has a featured image and two in the text (Pixabay licence) and a place in the reading order. The site now has 91 articles. The citations were written from memory, and `docs/CONTENT-REVIEW.md` lists every one to check before the articles are treated as final.

## [1.63.0] - 2026-10-14

### Fixed

- **The page and its menu label are spelt "Sitemap", not "Site map".** The seed renames a Site map page already at `/sitemap/`, and the footer link reads Sitemap. This release raises the theme version to 1.63.0 so the update migration runs.

## [1.62.0] - 2026-10-13

### Fixed

- **`/sitemap/` returned 404 after the Site map page was given its new address.** The seed now deletes the old page at `/site-map/` outright, with no redirect, and creates the page again at `/sitemap/`. This runs in the update migration, which runs when the theme version changes; this release raises it to 1.62.0.

## [1.61.0] - 2026-10-13

### Added

- **The Glossary is now based on Ismail al Faruqi's *Toward Islamic English*.** All 391 terms in the book's lists (Islamic words and concepts, terms of the Islamic sciences, and devotional and social expressions) are in the Glossary, 332 as new entries and the rest added to entries that already existed. The glossary grows from 466 to 798 entries. Each entry gives the term and Arabic as the book lists them, with the definition restated in our own words and a note of the book page. Every card and entry also carries a photograph, chosen from a set of six for its kind (48 Pixabay photographs, credited on the Sources and standards page). `docs/CONTENT-REVIEW.md` lists what to check.
- **Photographs in the Glossary.** The index opens with a photograph and filters by kind through nine photograph tiles (All, Term, Person, Prophet, Place, Event, Group, Book, Topic), and each entry opens with a photograph chosen by its kind. Credits are in `inc/glossary-images.json` and on the Sources and standards page.
- **Six new articles** answering objections that had no answer on the site (`docs/POLEMICS.md` catalogues them and the articles that cover each): the Black Stone, the camel urine hadith, who wrote the Quran, whether a preserved text proves it true, whether Muslims have a relationship with God, and the miracle stories (the Buraq, the donkey Yafur and the Bible's own miracles) that critics call a fairy tale. Each has a featured image and two in the text (Pixabay licence), a place in the reading order and links from the glossary. The site now has 76 articles.

### Fixed

- **The Site map page is at `/sitemap/`, not `/site-map/`.** The seed gives the page its own slug, deletes a page already at the old address without a redirect, and the front page and footer link to the new one.

### Changed

- **The Glossary index no longer lists other names as empty cards.** An entry's other names now appear beneath its name ("Also: ...") and in the search, and each card sets the kind, the name and the Arabic on a clean header with no overlap. Entry names are no longer justified, which had stretched two-word names across the card. The intro has no drop cap, and a letter's count is of its entries.

## [1.60.0] - 2026-10-13

### Added

- **Fuller listicles.** All 70 articles are expanded, from about 39,000 words to about 90,000. Each entry now runs to two or three paragraphs with the primary text, the context, how scholars read it and the strongest objection. Every article ends with a filled-in bottom line (34 had the heading with no text under it, and 20 had no such section), and citations were added throughout. Titles, entry order and images are unchanged. `docs/CONTENT-REVIEW.md` lists the details that need checking against the sources. Two articles also draw on Cornelia B. Horn's study of the Quran and the Protoevangelium of James (*Apocrypha* 17, 2006): `where-is-the-injil` on the absence of direct Gospel quotations in the Quran, and `shared-prophets` on the infancy-gospel parallels in Quran 3 and 19.

### Changed

- **Running text is set in EB Garamond** (Regular, Medium, Bold, Italic and Bold Italic, bundled as WOFF2), at 1.1875rem to suit its small x-height. Platypi still sets headings; Ysabeau Office remains for labels and interface text.
- Errors in the old text were corrected during the expansion, among them that everyone wears two white cloths for hajj (men only), that Hudaybiyyah followed Khaybar, and that two Greek verbs in Paul's letters were the same.

## [1.59.0] - 2026-10-13

### Added

- **A Glossary that is easier to move around in.** Every Glossary page, the index and each entry, now has a Glossary bar under the header (`templates/page-glossary.html`): a link back to the index, a search box that finds a term as you type (aliases too), and the letters A to Z. The index is a grid of cards instead of one long list, with filters by kind (Person, Prophet, Place and so on), a live count, and a letter view that shows only one letter at a time. Each letter has its own Back to top link. Entries get a tinted head panel and Previous term and Next term links (`assets/js/glossary.js`, `assets/css/glossary.css`). Without JavaScript the index is still the full list and the letters are plain links.
- **A Back to top button on every page** (`assets/js/back-to-top.js`, `assets/css/back-to-top.css`). It appears after the reader has scrolled down a long page, and respects reduced motion.
- **Fuller Glossary structured data.** The index is a DefinedTermSet that lists every DefinedTerm; each entry is a DefinedTerm with its `termCode`, other names and Arabic script (`alternateName`), and its set, inside a CollectionPage or WebPage that links to the related terms and articles. With Rank Math's schema active, the page node is Rank Math's and these nodes refer to it by id.
- **Internal linking for every article.** The 34 articles added with this release join the reading order, so all 70 have a "Read next" card, and the Keep reading list at the foot of an article now offers the four most closely related articles (shared glossary terms first, then section and reading part) instead of the newest three in its section (`inc/related-articles.json`, built by `bin/build-related.py`). Four articles that no glossary entry pointed to now have entries that do. Part 5 of the reading order is renamed "The Prophet and the hard questions".
- **Rank Math compatibility** (`inc/rank-math.php`). With Rank Math active the theme no longer prints its own robots directives, structured-data graph or breadcrumb markup, and adds its image licence data and in-text images to Rank Math's graph, a description where Rank Math has none, noindex for search results and paged archives, and the exclusion of unlisted articles from its sitemap, through the plugin's hooks.
- **Image metadata on the images in the text** of an article, not only the featured image, as ImageObjects with licence, creator and credit.
- **ProfilePage markup** on author archives.
- **Webmaster tools fields** for the Google Search Console and Bing verification codes (Search engines tab); an SEO plugin's own fields take over when one is active.
- `docs/SEO.md`: the Search Engine Optimization Starter Guide and Google's supported structured data, practice by practice, and how each behaves beside Rank Math.

### Fixed

- **"Recently published" on the front page showed six articles, not eight.** The query now returns eight, filling two rows of four to match the eight standing sections (`templates/front-page.html`).
- The jump list at the head of a listicle, and the other lists of links the site builds (glossary index and related terms, site map, reading lists), were underlined by the rule meant for links in running text. That rule now leaves them out.

### Changed

- The front page title carries the site's focus as well as its name, as the guide suggests; the lead card's button carries the article title in its link text.
- **Header search is an icon.** The search field in the header is now a search icon; selecting it (or pressing `/`) opens a full-screen overlay with the search box. Esc, the close button or a click outside closes it, focus moves into the box and back, and without JavaScript the icon still opens the overlay through a `#boi-search` link. New `assets/css/header-search.css` and `assets/js/header-search.js`; the old inline-field rules are removed from `listicle.css`.

## [1.58.0] - 2026-10-12

### Added

- **Three images in every article**: one featured image and two in the text, from Pexels and Pixabay (and Wikimedia Commons for the original featured images). The credits are in `inc/images-data.json`; `inc/inline-images.php` adds the `bestofislam/figure` block that places an inline image and its credit, and the credit line and licence markup now name the right source site. 174 photographs were added to `assets/images/`. Every article image, old and new, is stored as AVIF (`bin/convert-images.py` converts new ones, deletes the originals and checks that no other format remains), which brings the theme's images from 9 MB to 17 MB for three times as many pictures.
- **Three articles**: the ideas behind Islamic art, five mosques that adapt to place, and five facts about Islamophobia.
- **Eight sections on the front page**: Arts & Culture and Islamophobia are now sections in their own right, each with articles, and appear in the header and footer menus. Existing sites promote them on update.
- **Fourteen questions on the front page**, from 45 in all; twelve new questions are answered by the new articles.

### Changed

- The image scripts run automatically: an Images workflow runs the Commons swap and the AVIF conversion on every pull request and commits the result, a Package theme workflow builds the release zip after checking the images, and an optional pre-commit hook does the same check locally.
- Dome of the Rock and Seven Libraries move to Arts & Culture; taqiyya and war and killing move to Islamophobia.
- The Sources page and footer no longer say every image is public domain.

## [1.57.0] - 2026-10-12

### Added

- **Glossary** (`inc/glossary.php`, `inc/glossary-data.php`, `inc/glossary-data/*.json`, `inc/glossary-links.php`, `assets/css/glossary.css`): a Glossary page at `/glossary/` with a generated A to Z index and 466 entries as child pages, covering the terms, people, places, events, groups and topics of the A to K sections of the Comparative Index to Islam (the only part of that index supplied), each written in our own words with checked Quran and hadith references. Each entry gives the Arabic and transliteration, a one-line definition, what the term means, the common misunderstanding where there is one, what the sources say, and links to related terms and articles; other names an entry is known by appear as "see" lines in the index. Entries are ordinary pages, seeded in batches of 30 with a cron continuation, so they can be edited or added to like any page; the theme refreshes an entry only while it is exactly as the theme wrote it, and never brings back one that was trashed. Articles link to the Glossary: the first mention of a defined term in a paragraph of a single article becomes an ordinary link (common English words are never linked), and each entry's Read more list names the articles that discuss it. The index and related-links blocks, and DefinedTerm / DefinedTermSet structured data, are generated. A footer link is added.
- **31 new listicles** in `content/`, registered in `inc/setup.php`, covering the Glossary terms that no article discussed: the six articles of faith, fate and free will, the end of time, sharia and the hudud, Quranic ethics, why interest is forbidden, women in the Prophet's life, Companions who started with nothing, Aisha, the Quran's science claims graded, nature verses, Quranic stories and history, lesser-known prophets, puzzles in the stories, the Crusades, Islam in China, the Kharijites, taqiyya, the Friday prayer, the Hajj rites, the last ten nights of Ramadan, funerals and dhikr, scholars of Islam and Western scholars of Islam. The seed list accepts an optional `status` (a listicle without one is published). The articles follow Islamic English conventions (see SSOT D20) and draw on Faruqi's *Toward Islamic English* and *Divine Transcendence and Its Expression*. Each Glossary entry's Read more list now names the articles that mention it (275 of 466 entries).

### Fixed

Findings from a full-codebase review by CodeAnt.

- The Glossary index keeps the italic markup in definitions, where it printed the tags.
- The version is raised so existing sites run the content population and receive the new listicles.

- **Security:** JSON-LD is escaped so a post title containing a closing script tag can no longer end the block (all four emitters share `boi_json_ld()`). The error-page drop-ins refuse direct requests and the alert settings now live in a PHP file that exits when requested, instead of a readable JSON file. Votes are accepted only for published posts and for entries that exist on them, and a database failure is reported as an error rather than as "already voted".
- **Races:** the contact form's hourly limit, the unlisted list and the image-sideload lock no longer let concurrent requests slip past.
- **Settings:** saving with voting off, or with the Pretty Search Permalinks plugin active, no longer resets saved values; the plugin's search base is now imported.
- **Re-seeding:** updates no longer reset a front page or posts page the owner chose, edited titles and excerpts, or pages with no record of what the theme wrote; the retired Questions page is trashed only when the record proves it unedited.
- **Search and listings:** Reflections filter returns posts only; multi-word search ranking; entry matching ignores template labels; unlisted items no longer supply the hero image, appear in the HTML sitemap or inflate section counts; the automatic picks look at more than the newest 30; section totals refresh when terms change; reading parts are cached.
- **SEO and schema:** archive canonicals no longer depend on the meta-description switch; a seeded image credit is not applied to an image the owner chose.
- **Blocks and scripts:** nested listicles restore the outer list's rank state; a duplicated entry gets its own vote identifier; the "already voted" record is per account and a 409 shows the current tally; the appearance toggle keeps following the system setting; entries lay out correctly with rank badges off and image entries alternate sides.
- **Second review pass:** a draft or trashed page no longer counts as a chosen front page; title and excerpt have their own record, so editing one is never overwritten while the body is untouched; blank pages with no record are left alone; the unlisted list clears the combined options cache; the backfill runs in batches; votes follow synced patterns; the contact limit is taken after validation and fails closed if its lock cannot be taken; automatic picks use a stored entry count across every listicle; section totals count distinct visible posts; the image lock is shared with population; a standalone `0` is kept in search ranking; `&` matches in contextual links; a manual appearance choice that cannot be saved still holds for the page view.
- **Smaller:** temp file removed when an image copy fails; usernames no longer double-encoded in login links; search redirects no longer double-encode arguments; contextual links match phrases containing & and apostrophes.

### Changed

- Links are no longer underlined by default (`theme.json` and the Bestofislam style variation); they gain an underline on hover. Links inside running text in articles and pages stay underlined, with a fine rule that thickens on hover, so a link is never marked by colour alone. This removes the underline from the "Questions this piece answers" panel and similar blocks.
- Articles and pages have a new stylesheet, `assets/css/article.css`: a larger article head (section, title, standfirst, and a meta line with gold diamond separators), a rounded featured image, an initial letter on the first paragraph, gold-ruled italic quotations, a diamond separator, two-column notes, a bordered author card and a centred "Related reading" heading. Questions panel type is reduced so it points rather than competes with the title.

### Added

- Branded error pages (`inc/error-pages.php`, `assets/error-pages/`): `maintenance.php`, `db-error.php` and `php-error.php` are generated into wp-content, self-contained, in light and dark. Files not written by the theme are never replaced or removed. They are restored on the next admin load if a folder upload removes them.
- Failure alerts by email, rate limited per kind of failure: database connection lost, PHP fatal, a missing core table and a page answering HTTP 500, the conditions seen in the September 2026 server logs. Configured in the new Errors tab under Appearance, Listicles.
- Fallback favicon (`inc/favicon.php`): the bundled mark is printed as the site, login and admin icon, with an Apple touch icon, whenever no Site Icon is set. A Site Icon chosen in the Customizer takes precedence.

### Fixed

- Front page: removed the white strip between the header and the hero, which was the block gap WordPress places above `main`. The selector now also covers the header's own bottom margin, and the front stylesheet's cache-busting query now includes the file's modified time. The first fix kept the same version string, so a cached `front.css` could keep showing the strip. The theme version is not bumped, because a version change re-runs content population.

## [1.56.0] - 2026-10-04

Following the mapping of a critic's claims in Part C of the SEO workbook: claim C18, the largest tier-1 gap.

### Added

- Comparative Religion: **The crucifixion and the Quran: 6 facts about Quran 4:157.** As the mapping requires, it keeps three questions apart. On the history, it concedes that historians treat the crucifixion as well attested, citing Tacitus, and states that Muslims hold to the Quran on the authority of revelation. On the meaning of 4:157, it sets out the verse as a reply to a boast and concedes the critic's strongest point, that the classical commentaries disagree over who was made to resemble Jesus, showing from Todd Lawson's study and al-Rāzī's commentary that those stories are the commentators' and the Quran names no one. On atonement, it answers the appeal to blood from the Hebrew Bible itself: the flour sin offering of the poor in Leviticus 5, the principles of Ezekiel 18 and Deuteronomy 24, and the Day of Atonement, whose two goats are both described, the sin-bearing scapegoat being the one sent away alive. Every Quranic and biblical text was checked against its translation. Illustrated with Félix Bonfils's 1870 photograph of the Church of the Holy Sepulchre, cropped from its mount.
- One question: "Does the Quran deny the crucifixion?" The theme ships 36 articles and 33 questions.

### Checked

- The checks removed four statements that went beyond the sources, and added the Day of Atonement's second goat, which an account of the scapegoat alone would have left out.
- Built from the 1.55.0 package after the working environment was reset. Every article's markup was validated with WordPress's own block parser; the full test-site run of earlier releases was not repeated for this release.

## [1.55.0] - 2026-09-25

From twelve transcripts of videos and debates critical of Islam, supplied by the owner: PragerU, Apostate Prophet interviews, a GotQuestions explainer and four debates. They were used as a survey of the objections being made to large audiences. The most frequent objection with no article on the site was apostasy, raised in 8 of the 12. The transcripts are not quoted, and no speaker is named, in keeping with the site's rule of answering arguments on their merits.

### Added

- Belief & Practices: **Apostasy in Islam: 6 facts about the death penalty debate.** It states first that mainstream Islamic law prescribes death for apostasy, and cites the two hadith it rests on, Sahih al-Bukhari 6922 and Sahih Muslim 1676, verified on sunnah.com. It then shows that the Quran condemns apostasy in five passages while naming no worldly penalty; sets out the dispute over the hadith's phrase on abandoning the community, where a modern minority reads a crime closer to treason; records Ali Gomaa's 2007 ruling as Grand Mufti of Egypt that a change of belief alone carries no worldly punishment, together with the criticism it drew; and corrects the common misuse of Pew's 2013 survey, whose apostasy figures describe only Muslims who favour sharia as official law, ranging from 86 percent in Egypt to 18 percent in Indonesia, while acknowledging the substantial support they show. Illustrated with the illuminated opening pages of a Quran by Khayr al-Din al-Marashi (CC0).
- One question: "Does Islam punish leaving it with death?" The theme ships 35 articles and 32 questions.

### Checked

- Every claim against its source. The checks removed three statements that went beyond the evidence: a characterisation of the historical schools, a generalisation about legal systems, and a plural where only one senior scholar was verified.

## [1.54.0] - 2026-09-25

One page using the technique from the owner's transcript of David Quaid's interview: a resource page with "Reddit" in its address and title, for searches that add Reddit to a query, built from a real Reddit discussion. Applied once, as asked.

### Added

- History: **Quran preservation on Reddit: 5 points from the scholars' debate**, at `/quran-preservation-reddit/`. It summarises and answers a long review of the scholarship posted on r/AcademicQuran in December 2025 and revised after feedback from Marijn van Putten, among others. Its five points are ʿUthmān's standard text within two decades, followed by every manuscript but the Sanaa palimpsest; the correction that the Birmingham leaves do not date from the Prophet's lifetime; the features the Prophet did not fix, such as surah order and verse divisions, which the page shows the Islamic tradition itself recorded; the overstated reports of mass memorisation; and the review's conclusion that the variation is not considerable. Where the evidence tells against popular Muslim claims, the page concedes the point. It links the thread and a related one on Ibn Masʿūd's codex, and quotes no usernames. Illustrated with a leaf of the Sanaa palimpsest.
- One question: "Was the Quran perfectly preserved?" The theme ships 34 articles and 31 questions.

### Method

- The thread was read in full through a public Redlib mirror, since Reddit itself blocks this environment; its text, not a guess at it, is the basis of every summary. The subreddit's existence and description were checked separately.

## [1.53.0] - 2026-09-25

Two articles chosen from the owner's Semrush exports for bismikaallahuma.org and islamicdilemma.com. Of 258 keywords, 62 brand or navigational searches were set aside; the two largest topics with no article on the site were jizya, at about 15,000 United States searches a month across its variants, and who burned the Library of Alexandria, at about 12,000. Both titles match the leading search phrase.

### Added

- History: **Who burned the Library of Alexandria? 5 facts behind the story.** The story of ʿUmar's order appears nearly six centuries after the conquest, first in ʿAbd al-Laṭīf al-Baghdādī (1203) and Ibn al-Qifṭī (about 1227); no earlier source mentions it; the library had declined through the fire of 48 BC, the wars of 270 to 275, Diocletian's siege of 298 and the demolition of the Serapeum in 391; and its sources are Muslim, which is why Bernard Lewis rejected the claim that it was anti-Muslim propaganda, while Shibli Nomani refuted it in 1892. Illustrated with O. Von Corven's 19th-century engraving.
- History: **What was the jizya? 6 facts about the tax.** Abū Yūsuf's graduated rates of 48, 24 and 12 dirhams; the single Quranic verse and the dispute over its final word; the exemptions, and the critics' correct point that poverty alone did not exempt a man able to work; the return of the tax when protection failed; the link to military service and the Ottoman replacement of 1856, with the critics' objection; and the tax as a mark of religious status. The critics' strongest points are stated plainly. Illustrated with a manuscript of Abū Yūsuf's treatise copied in 961 AH.
- Two questions, one for each article. The theme ships 33 articles and 30 questions.

### Checked

- Every claim against its source; the checks corrected one misquotation of the Jewish Encyclopedia and removed four details that could not be verified.
- On the working install as an update: both articles seed with every entry title intact, belong to the administrator, carry Article markup with image licence metadata, and appear in the reading order and the questions.

## [1.52.0] - 2026-09-25

Material from the three Project files, used as maps to their sources: every claim is verified against the source it rests on, and claims that could not be verified are left out.

### Added

- History: **The Dome of the Rock: 6 things its inscriptions tell us about the Quran.** The foundation date of 72 AH that survived al-Maʾmun's substitution of his own name; the Quranic passages the mosaic bands quote, matching the standard text with minor variations; their address to Christians; the copper plaques, whose original lines survive beneath al-Maʾmun's replacement of 216 AH; Crone and Cook's objection and Estelle Whelan's answer; and al-Walid's inscription of surahs 91 to 114 at Madinah by 710. Chiefly from Whelan's study in the Journal of the American Oriental Society (1998), with the verses checked against the Quran. Illustrated with a 19th-century photograph of the interior, cropped to remove the source book's printed caption.
- History: **The Kaaba before Islam: 5 ancient witnesses, weighed.** Diodorus's temple revered by all Arabians, checked against the Loeb text, with Gibbon's own doubt from his note; Ptolemy's Macoraba, with Bowersock for the identification and Crone and Morris against; a Qatabanic inscription published in 2025 bearing on the name; Psalm 84, shown on the evidence of two reference works not to describe Mecca; and the Quran's own claim. Illustrated with the 1482 Ulm printing of Ptolemy's map of Arabia.
- Two questions, one for each article. The theme ships 31 articles and 28 questions.

### Changed

- Comparative Religion: the "Known additions versus a closed text" entry in the manuscript-transmission article gains the manuscripts themselves: Codex Vaticanus and Codex Sinaiticus ending Mark at the women's fear, the blank column in Vaticanus that suggests its scribe knew of more, and the saying Codex Bezae alone adds after the Sabbath grain-field passage in Luke. The article gains a notes section; the change reaches existing sites on update where the article has not been edited.

### Fixed

- **Entry titles lost on saving.** The theme passed content to WordPress unslashed, and WordPress removes one level of backslashes from what it saves. Entry titles containing quotation marks are stored with escaped quotes, so their settings became unreadable and the entries lost their titles. Three articles were affected: Verses read differently, the Indonesia piece and Why five prayers. Every save now goes through `boi_insert_post()` or `boi_update_post()`, which slash the data first. On update, articles damaged this way and otherwise untouched are repaired automatically; the damage is exactly identifiable, so no edit of the owner's can be mistaken for it.
- **Seeded articles never refreshing on update.** The theme fingerprinted its own file, while WordPress rewrites the formatting of block settings on saving, so the fingerprint never matched the saved copy and every article looked edited. Fingerprints now use `boi_content_fingerprint()`, which passes content through WordPress's own block parser and serialiser, and are taken from what WordPress actually saved. The reading-date staggering and the standing-page refresh use the same function.
- **Existing sites.** The old fingerprints cannot show whether the owner edited an article. On update, articles that already match this release's text are recorded as current, and damaged articles are repaired. Any other article that differs is left alone and listed on the Content tab, unticked, with a button that updates only the articles the owner ticks.

### Checked

- On a copy of a site seeded by the old code: the three damaged articles were repaired, with all 7, 6 and 5 entry titles restored; 30 of 31 fingerprints then matched; the one differing article was listed, and updating it from the Content tab in a browser brought in its new text and notes.
- After a later change to the theme's text: an article the owner had edited kept the edit and was listed for a decision, while an unedited article refreshed automatically.
- On a fresh install seeded by a logged-out request: all 168 entry titles intact, and all 31 fingerprints matching.

### Not used

- A quotation attributed to G. E. von Grunebaum on Mecca's name, found only in copies of one another; it could not be checked against the book, and is omitted.

## [1.51.2] - 2026-09-25

Documentation brought up to date with the theme. The changelog and the decision log had kept pace; the rest had not.

### Changed

- `README.md` rewritten. It now describes every feature, including those added since 1.40: the hero image, the icons, the footer, structured data and canonical links, unlisting, readable search addresses, the custom login address and the login page. It gains a section on each settings tab and one on moving from the plugins the theme replaces. Its file tree is corrected: 29 images (it said 23), and the `parts/`, `content/` and `assets/icons/` folders and `docs/CREDITS.md`, which it omitted.
- `docs/UPGRADING.md` rewritten. It now describes an update as it runs, on the first page load in the admin or on the front end. It covers resetting a customised header or footer, moving from the three plugins, the emergency switch for the login address, and the `boi_unlisted` option. It states plainly that an update does not rebuild the rewrite rules.
- `docs/SSOT.md`: D20 describes the header's current breakpoints. New decisions: D42, the hero image and its exception to D9; D43, the icon pack; D44, seeded images that never depend on the media library. The asset conventions now list every stylesheet and script and when each loads, checked against the loading code.
- The Search engines tab's summary of what the theme handles now includes canonical links and the structured data added in 1.48.

### Checked

- Every module, template, template part, stylesheet and script on disk appears in the README, every stylesheet and script appears in the asset conventions, every count in the README matches the code, and no document contains a contraction.

## [1.51.1] - 2026-09-25

### Changed

- The login page's design is permanent. The override that let a `login-logo.png` in wp-content replace the bars and wordmark is removed, along with the Login Logo credit, since nothing from that plugin remains.

## [1.51.0] - 2026-09-25

### Changed

- The login page is designed as a whole page. The two-panel layout kept the identity in one half and left the form on a plain white page. Now the navy background with the Birmingham manuscript under the hero's overlay covers the entire screen at every size, and one centred column carries the three bars and the wordmark, the line "Editorial access only.", the form in a navy card with a gold top edge, pale fields and the blue button (gold on hover), the links, and the image credit at the foot. The page is navy in light and dark mode alike. A `login-logo.png` in wp-content takes the place of the bars and wordmark.
- The "Log in" heading inside the form gives way to the line above it.

### Checked

- In a browser at 1833 by 902 (the owner's sample size), tablet, phone, dark mode, a wrong password and the lost-password screen: the background covers the page, the form is centred, nothing scrolls sideways, and logging in through the page works. Every text pairing measures at least 5.0:1 contrast.

## [1.50.0] - 2026-09-25

### Added

- The login page takes the theme's identity, in `inc/login-screen.php` and `assets/css/login.css`. On wide screens it divides in two: a navy brand panel with the Birmingham manuscript under the hero's overlay, the mark's three bars, the wordmark and the site's promise, with the image credited; and the form, headed "Log in", in the theme's fonts, fields, pill button, links and messages. Below 900px the panel becomes a band above the form. It follows the device's light or dark setting, and the pop-up login inside the dashboard keeps a single column. Every login screen takes the design, including lost password, reset and the custom login address.
- The logo follows the Login Logo plugin's convention: a `login-logo.png` file in wp-content replaces the theme's mark, sized from the file. The logo links to the site and carries its name.

### Checked

- In a browser on a working install: desktop, tablet, phone, dark mode, a wrong password and the lost-password screen. No sideways scrolling, all three fonts load, and after a wrong password the form still posts to the custom login address. Every text and background pairing measures at least 5.0:1 contrast; the dark-mode button's text was changed to navy after white measured 2.6:1.

## [1.49.0] - 2026-09-25

Three plugins rebuilt as part of the theme, each tested on a working WordPress install. All 26 checks pass.

### Added

- **Unlisted posts and pages**, from Unlist Posts & Pages. A "Visibility in listings" box in the editor sidebar unlists an item: it opens from its own address, marked noindex, but appears on no theme module, archive, search, feed, sitemap, page list or previous and next link, and no question links to it. Editors still see it throughout the admin. The plugin's filter is skipped by get_posts(), which builds most of the theme's modules, so the theme filters at pre_get_posts and its direct lookups check boi_is_unlisted(). Unlisted items are marked "Unlisted" in the admin lists and listed on the new Access tab.
- **Readable search addresses**, from Pretty Search Permalinks. /?s=Paul moves to /search/Paul/ with a permanent redirect. Unlike the plugin, the redirect keeps every other query argument, so the search page's section filters survive, and it keeps the page number. The base word can be changed on the Search engines tab, and robots.txt keeps a changed base out of search engines. On by default.
- **Custom login address**, from WPS Hide Login, on the new Access tab. The login page is served from an address of the owner's choosing; wp-login.php, wp-register.php and wp-admin answer with the site's 404 page for anyone not logged in; and every generated login link, including those in password-reset and privacy emails, uses the new address. Password-protected posts, admin-post.php (which the contact form uses) and admin-ajax.php keep working. Off by default. An address is refused, and the feature stays off, if it is under six characters, belongs to WordPress or the theme, or is already used by a page, post or section. `define( 'BOI_HIDE_LOGIN', false );` in wp-config.php switches it off at once.
- Each feature stands aside while its original plugin is active, and imports that plugin's saved settings when it is deactivated.
- `docs/CREDITS.md`, crediting the three plugins' authors, the icon pack and the images.

### Changed

- The rule against contractions now covers all English in the theme, including interface text, comments and documentation. A full scan found none.

## [1.48.0] - 2026-09-25

Checked against Google's SEO Starter Guide and Google's list of supported structured data (updated June 2026), on a working WordPress install: 14 page types for the guide's recommendations, and every article for structured data.

### Added

- Structured data for the features on Google's list that apply to this site, in `inc/structured-data.php`, one linked graph per page:
  - Organization and WebSite on the front page: name, address, description, a 512px logo (`assets/images/logo-512.png`, or the site icon when one is set) and the follow links as sameAs.
  - Article on every article: headline, description, publication and modification dates, author, publisher with logo, section, language and image.
  - Image metadata on each article's image: licence (Public Domain Mark or CC0), the Commons page where the licence can be checked, a credit line and the creator, all from the credits the theme records.
- A canonical link on section archives, the Reflections index and author archives, including their paginated pages. WordPress core adds one only to single posts and pages. It yields to SEO plugins, as the descriptions do.

### Fixed

- Seeded articles and pages had no author. Content is seeded on the first page load after an update, where nobody is logged in, and WordPress assigns new posts to the current user; the 29 articles belonged to user 0, so they showed no author card and had an empty author archive. Seeding now names the site's first administrator, and existing unowned seeded content is repaired on update. Tested both ways, on a fresh install and on an existing one, with a logged-out request.
- The front page had no meta description. It is a static page with no content of its own; it now carries the site's promise within 130 characters, with a call to action.
- The author archive had no description; it now uses the author's biography, or a line naming the author.
- The Reflections index had no h1; the archive-title block prints nothing on the posts page.
- The XML sitemap listed WordPress's default category archive, which the site does not use. Category and tag archives are now left out.
- Names in all structured data are plain text. WordPress renders titles with typographic entities such as `&#8217;`, and stores `&` in section names as `&amp;`, which JSON carried literally into the ItemList, breadcrumbs and Article markup.

### Not added, and why

- An image sitemap. The starter guide suggests one, but WordPress core's sitemaps reject image entries, and Google finds images in the page's HTML without one.
- The FAQ and list markup stay as they are. FAQ markup no longer appears on Google's list of supported features, and Google shows list carousels only for recipes, courses, restaurants and movies. Both remain valid descriptions of their pages and cost nothing.

## [1.47.0] - 2026-09-25

A responsive pass, tested on a working WordPress install (WordPress 7.1.1 on SQLite, Twenty Twenty-Five 1.5 as parent, all 29 articles seeded) in a real browser: 9 page types (front, article, section, search, About, Contact, Site map, Reflections, 404) at 12 widths from 320 to 1920px, 108 combinations in all. After the fixes below: no page scrolls sideways, nothing runs past the screen edge, no text is smaller than 12px, and every phone tap target is at least 24px.

### Fixed

- Every full-width band on the front page overshot the screen by 30px on each side, at every width. The front page removes the root padding from its main element, but WordPress still pulls full-width blocks outward by that padding. The overflow clipping hid the scrollbar but cut off the hero's image credit on phones and pushed the hero cards past the edge on tablets. The bands now sit exactly at the screen edges.
- The hero's stepped cards overshot the screen on tablets; the stack now reserves room for their offset.
- Text smaller than 12px: 19 font sizes below 0.75rem, in the stylesheets and templates, raised to the floor. They covered section tags, band labels, Read next, Share, Matching entries and the hero credit.
- Touch targets on phones: breadcrumbs, section tags, footer links and the footer's page bar, Back to top, Read next, previous and next article links, the featured card's section tag and answer links all gain padding to at least 24px. Page numbers on archives become 40px squares, where "2" was 8px wide. The comment consent checkbox is 24px and no longer squeezed by its row.
- The Indonesia photograph is cropped to remove the museum mount showing at both sides.

### Changed

- Card blurbs are left-aligned: post excerpts in grids, section descriptions, Start here steps, the featured card and the answers under each question. Justified across a narrow column they opened wide gaps between words. Articles and pages stay justified.

## [1.46.4] - 2026-09-25

### Fixed

- Between 600 and 781px wide, the header's section links ran off the right edge and pushed the search field and toggle off screen. A rule from 1.38.2 stopped the link bar shrinking on the assumption that the links collapse into the menu button below 781px, but WordPress collapses them only below 600px. In two-row mode the tools row now wraps. Between 600 and 781px the links keep one row that scrolls sideways, with a fade at the right edge, and the search and toggle share the row beneath. Below 600px the menu button, search and toggle share one row. Checked in a browser at 13 widths from 360 to 1920px in light and dark appearance: nothing overlaps, nothing leaves the screen, the page never scrolls sideways, and the search field and toggle always share a height.

## [1.46.3] - 2026-09-25

### Fixed

- Opening a question in the front-page accordion no longer stretches the closed question beside it. Grid rows stretch their items to the tallest by default; each question now keeps its own height. Checked in a browser: an opened question grows from 81 to 181px while its neighbour stays at 81px.

## [1.46.2] - 2026-09-25

### Fixed

- The header search field and the appearance toggle are restyled as one set. WordPress core's search styles showed through as a solid white button inside the field, and the field and toggle had different heights, borders and fills; the toggle marked the current mode with a solid white half. Both are now 36px tall with the same thin border and faint fill, the current mode is marked by the outlined fill the navigation uses, the search button is a light icon, and the field lights with a blue focus ring while typing. Checked in a real browser in light and dark appearance, at 1440, 1366, 1301 and 1280px, and on a phone: the header keeps one row above 1300px and two below.

## [1.46.1] - 2026-09-25

### Fixed

- The questions in the front-page accordion are no longer italic. The italics dated from when each item was a critic's objection and marked it as quoted speech; since 1.34.0 the items are questions, and the styling had outlived its reason.

## [1.46.0] - 2026-09-25

### Changed

- The footer is redesigned around the site's identity. The three descending bars of the mark run full width across its top. The wordmark is set large opposite the site's promise, "Every objection stated in its own terms, then answered from the sources." Four columns span the full width: the reading order, its seven parts numbered in the countdown style and each linking to its first article; the sections; a Start column; and Follow, with the icon row. The standing pages and the notice close it. Styles live in `assets/css/footer.css`.
- On the front page the last band runs straight into the footer. The white strip between them is gone.
- The front page's Follow band is removed. It held only an RSS link when no channels were set, and the footer now carries the follow icons.
- Short text is never justified. The footer, which runs to a line or two per item, is excluded from justification, which had opened wide gaps in its tagline.
- The header takes two rows up to 1300px, up from 1024px. Six section links, the search and the toggle need about 1,200px beside the wordmark, so on common laptop widths the single row wrapped by accident.
- A new theme screenshot shows the front page as it stands: the manuscript hero, the stats strip and the featured band, with live counts.

### Added

- `bestofislam/reading-parts`, the numbered reading-order list used in the footer.

## [1.45.1] - 2026-09-25

### Fixed

- Cards in the Latest grid, archives and search showed a placeholder box over their section label and title. The placeholder was a link, and the image block, set to link its image, wrapped it in a second link. A link inside a link is invalid HTML, and browsers repaired it by moving the inner link out of its frame, over the card's text. The placeholder is now a plain element.
- Seeded articles showed placeholders wherever their featured image had not yet been copied into the media library, which on some hosts never happens. Every image slot now falls back to the copy bundled with the theme: cards, the lead, related pieces, the article page with its credit line, and the hero background. The media library copy is still made in the background and takes over once it exists.

### Added

- The Content tab reports how many featured images have been copied into the media library, with a note on what to check if the count does not rise.

## [1.45.0] - 2026-09-23

### Added

- The Muslim World: How an ex-Muslim blog persuades: 5 findings from a Malaysian study. Drawn from Ab Rashid and Mohamad's 2019 Springer study of a Malaysian ex-Muslim's blog: the identities she built, her storytelling, her rhetoric, and a count of her readers' comments (40 percent supportive, 25 percent hostile, 8 percent advising). The piece closes on the study's finding for Muslim readers: insults added to her appeal, and reasoned, respectful replies were the ones the researchers judged could reach her. The blogger is not named; the study, which names her with her consent, is cited in full. Every claim was checked against the book, with page references where the book gives them.
- Public-domain image: a mosque at Kuala Lumpur around 1900, by G. R. Lambert and Co.
- Placed at the end of the reading order, after Indonesia. A question: "Why do ex-Muslim stories persuade so many readers online?" The theme ships 29 articles and 26 questions.

## [1.44.0] - 2026-09-23

### Added

- Science: 6 Muslim astronomers whose names are on the Moon. Albategnius, Azophi, Arzachel, Alhazen, Al-Biruni and Almanon, each with the work that earned the name. Crater names and their 1935 adoption by the International Astronomical Union checked against the crater records; the astronomers' achievements checked against the scholarly literature. Illustrated with NASA's Lunar Reconnaissance Orbiter mosaic of the near side.
- The Muslim World: 6 facts about Indonesia, the country with the most Muslims. Population from Pew and the 2025 civil registry, the constitution's recognition of six religions, provincial variation from Aceh to Bali, Istiqlal Mosque facing Jakarta Cathedral, and the two great Muslim organisations. Illustrated with a 19th-century photograph of a mosque in the Minangkabau highlands of Sumatra (Rijksmuseum, CC0).
- Both are placed in the reading order: the Moon piece closes Part 6, and Indonesia closes Part 7 and so the whole order.
- A question: "Is Islam a Middle Eastern religion?" The theme ships 28 articles and 25 questions.

## [1.43.0] - 2026-09-23

### Changed

- Running text is justified throughout: article paragraphs and lists, excerpts, section descriptions, answers, the mission statement, page content and the footer notice. Hyphenation accompanies it, so narrow columns do not open wide gaps between words. Justification is left off headings, navigation, buttons, one-line labels and anything deliberately centred or right-aligned, where it would have no effect or would undo the alignment. Right-to-left scripts are never hyphenated.
- Line spacing is 1.5 for all reading text, set in theme.json and the default style variation (previously 1.65), with the hero lead, the claim quotations and the mission statement brought down to match. Headings keep 1.15. Quranic Arabic keeps its taller spacing for its vowel marks.
- The rules sit in `assets/css/typography.css`, loaded after every other stylesheet so they hold everywhere, with a matching editor stylesheet so text appears justified while writing.

## [1.42.0] - 2026-09-23

### Added

- A secondary navigation bar along the bottom of the footer: About, FAQ, Contact, Sources and standards, Privacy and Site map in one horizontal row, separated by thin dots, above the copyright notice. It wraps on narrow screens and is labelled "Site" for screen readers.

### Changed

- The footer's third column is renamed "Read" and keeps the reading links: Questions answered, Start here, and Reflections, which stays hidden until a reflection exists. The standing pages moved to the new bar, so no footer link appears twice.

## [1.41.1] - 2026-09-23

### Fixed

- The footer icon row is protected against general list and layout rules. Its selector now carries the element, it resets its own list items, and it keeps its row layout even when another stylesheet lays out footer lists as columns.

## [1.41.0] - 2026-09-23

### Added

- The Minimalist Social & Platform Icons Pack (GPL), bundled in `assets/icons/`: 43 single-colour 24x24 SVGs. LinkedIn and Scribd are left out, since their Font Awesome origin under CC BY 4.0 would require a visible credit. RSS and email icons were drawn to the pack's grid, since it has neither. `assets/icons/LICENSE.txt` records all of this.
- `boi_icon()` inlines any icon filled with currentColor, so icons take the colour of the text around them in either appearance, at no cost in requests.
- A row of icons in the footer, beneath the tagline: RSS, then every network with a link set.

### Changed

- Share links on articles are round icon buttons, each named for screen readers ("Share on X"), and invert on hover.
- Follow links on the front page carry their network's icon beside the name.
- The Follow settings on the Display tab cover ten networks, up from four: YouTube, X, Facebook, Instagram, TikTok, Threads, Bluesky, Mastodon, Telegram and WhatsApp. Mastodon links carry rel="me", so a Mastodon profile can verify the site.

## [1.40.0] - 2026-09-23

### Added

- A background image in the front-page hero. By default it is the Birmingham Quran leaves from "Manuscript transmission": tested against five other images under the overlay, the script sits quietly and the headline stays legible. A navy overlay runs darkest behind the headline and lifts towards the card stack; over the image the hero text switches to light, and the cards stay white. Narrow screens get a smaller file and an even overlay, and the dark appearance deepens it.
- A Hero background setting on the Display tab: the default, the newest article's image, any particular article's image, or none. With none, the hero returns to its light tint.
- A small credit for the background in the hero's lower corner, drawn from the same record as the credit beneath the image on its article.

## [1.39.0] - 2026-09-23

### Removed

- The newsletter. Its front-page band, its block, its two settings on the Display tab (form endpoint and field name) and its styles are gone. Any values saved for those settings are ignored.

### Changed

- The Follow links, which sat inside the newsletter band, now close the band above it, beneath the mission statement. The front page ends on that tint band, directly above the navy footer.

## [1.38.2] - 2026-09-23

### Fixed

- The header search was hidden entirely at 781px and below, leaving tablets and phones with no way to search. It now stays, filling the space between the menu button and the appearance toggle, with a 16px input so iOS does not zoom on focus.
- Search results no longer offer an "Everything / Lists / Reflections" row while the site has no reflections. The row repeated one result set twice and led to an empty page on the third chip. It returns by itself with the first published reflection, as the Reflections navigation link does. The section chips are unchanged.

## [1.38.1] - 2026-09-23

### Changed

- The footer notice is now a dynamic block. It shows the current year and site name, states that articles may be quoted with attribution and a link (matching the FAQ, where the old line said content was "licensed"), notes that images are public domain and links to their credits, and ends with a Back to top link. Smooth scrolling honours the reader's reduced-motion setting.

## [1.38.0] - 2026-09-23

### Added

- Comparative Religion: Written in Peter's name: 5 things a Catholic Bible says about 2 Peter. Drawn from the introduction to 2 Peter in the Bible the United States Conference of Catholic Bishops publishes online: wide scholarly agreement that the letter is pseudonymous, a probable date in the second century, dependence on Jude, and centuries of hesitation over its place in the canon. Every verse the introduction relies on was checked against the text. The piece answers the charge that Muslims hold hadith and gospels to different standards.
- Public-domain image: Papyrus 72, the leaf where 1 Peter ends and 2 Peter begins.
- Placed in the reading order in Part 4, between the manuscript comparison and Uthman's copies.
- A featured question: "Why trust hadith written down after the Prophet, when Muslims question the gospels?" The theme ships 26 articles and 24 questions.

## [1.37.0] - 2026-09-23

### Changed

- The house rule of no contractions in published prose now holds across the site. Every contraction in all 24 articles, the question list and the seeded pages is expanded, 250 in all, with each ambiguous case resolved by hand ("she had done", "she would be"). The articles had varied from 2 contractions to 28, so the voice is now even from the first piece to the last.
- Ten contrastive constructions ("It is not a list of rules. It is a curriculum.") rewritten so that the positive claim stands alone. Most sat in the earliest articles, written before the check existed.

### Verified

- Every scripture reference on the site, 69 in all, checked against the text: 47 Quran references against Sahih International, 22 Bible references against the World English Bible. Every one matches the claim it supports.
- The qibla change at sixteen or seventeen months: Sahih al-Bukhari 4486, now footnoted.
- The al-Zutt narration: Musnad Ahmad 3788, narrated from Ibn Masud. The article now adds that Ibn Masud himself, in Sahih Muslim 450, says no companion was with the Prophet that night, and that the Musnad's editors grade related narrations as weak.
- The Ezra verse: the tradition naming Sallam ibn Mishkam of Medina, and 4 Ezra 14:9, both now footnoted. One unverifiable claim, that no early source records the Jews of Medina objecting, was replaced with a verified one: F. E. Peters's observation that the Quran is very nearly the only source for what Arabian Jews believed. The Ezra answer in the question list was aligned to match.

### Added

- Science: 6 words science still uses that came from Arabic. Algebra, algorithm, zenith, azimuth, nadir and alcohol, with etymologies checked against the Online Etymology Dictionary. Illustrated with a page from the oldest surviving copy of al-Khwarizmi's algebra, Bodleian MS. Huntington 214. Placed in the reading order after the instruments piece. The theme ships 25 articles.

## [1.36.1] - 2026-09-23

### Fixed

- Featured images are attached three at a time, one batch per page load, until all are done. Loading all 24 in a single request, with WordPress generating resized copies of each, could exceed a shared host's time limit and show the first visitor after an update an error page. Progress is saved after every image, and a short lock keeps two simultaneous visitors from loading the same image twice.

## [1.36.0] - 2026-09-23

A pass over the site as a reader meets it.

### Added

- A reading order: all 24 articles as one path in seven parts, from what Islam teaches, through reason, the Bible and the Quran, transmission, the Prophet and history, to the Muslim world today. It lives in `inc/reading.php`.
- A Read next card at the foot of every article, naming the next piece and its part. The last article points to the questions answered on the front page.

### Changed

- Seeded articles no longer share one install timestamp, which had left the featured lead, the Latest grid and the archive in an arbitrary order. Their dates now follow the reading order, one day apart. Articles the owner has edited keep their dates, and the dates are set once per revision of the order.
- The hero shows the opening entries of the first article in the reading order.
- Start here links each step to the first article of its part and names it, where it previously sent readers to section archives.
- Start here moves up to sit directly beneath the featured piece. Band backgrounds are rebalanced so that tint and white alternate down the page.
- The Reflections link is hidden while there are no reflections to show, so the first item in the navigation no longer leads to an empty page. It returns with the first published reflection.
- The Latest band's button now reads "Browse every piece" and leads to the site map, where it previously led to the empty Reflections index.
- One spelling of Uthman throughout. Titles of reference works in the Haman and al-Zutt articles moved from the body into the notes.

## [1.35.1] - 2026-09-23

### Changed

- The Questions answered page is removed. It repeated what the front page and the article panels already did. The front-page band now carries every question: the featured set first, then the rest grouped by theme behind a single "Show more questions" disclosure.
- Every question on the front page carries its own anchor. The panel at the head of each article links each question straight to its answer, and a small deferred script opens the answer, and the disclosure around it when needed, on arrival.
- FAQPage structured data now describes the front page, where the answers are.
- The footer link "Questions answered" points to the front-page band.

### Removed

- The Questions answered page seeded in 1.34.0 is moved to the bin on update, while it still holds the content the theme wrote. A page the owner has edited is left alone, and a binned page can be restored.

## [1.35.0] - 2026-09-23

### Added

- The Muslim World: Islam is the world's fastest-growing religion: 6 figures from the latest data. Headline figures come from Pew's 2025 measurement of 2010 to 2020, since the 2015 and 2017 projections supplied carry Pew's own notice that their baselines have been superseded. The projections are used for the demographic mechanism and for the forecast to 2060, labelled as a forecast. Retention figures come from Pew's 2025 switching study: 99 percent of those raised Muslim remain Muslim. The piece closes by stating that growth proves nothing about truth.
- Public-domain image: Eid al-Fitr prayer at the South Plaza of the National Parliament, Dhaka, 2016.
- A Questions answered entry, featured on the front page: "Is Islam really the fastest-growing religion?"
- The theme ships 24 articles and 23 questions.

## [1.34.0] - 2026-09-23

### Added

- Questions answered: a single list of 22 questions put to Muslims, grouped under six themes, each with a short answer and the article that argues it in full. Questions are phrased the way they are asked and attributed to no one. The list lives in `inc/questions.php` and feeds three places, so an answer edited once changes everywhere:
  - a Questions answered page, seeded on update, with a jump list of themes, an anchor on every question, and FAQPage structured data;
  - the front-page accordion, which now shows the featured questions and links to the full page;
  - a panel at the head of each article naming the questions it answers.
- Questions answered is linked from the footer and from the front-page band. The FAQ page, which concerns the site itself, now points readers with questions about Islam to it.

### Changed

- The front-page band reads "The questions most often put to Muslims".
- The objection list formerly in `inc/front.php` is replaced by the shared question list. An item whose answering article is unpublished is still never shown.

### Removed

- The replies addressed to an individual commenter. Their substance now lives in the shared question list, and a Markdown export of that list serves for replies off the site.

## [1.33.0] - 2026-09-23

### Changed

- "Uthman's copies" rewritten to lead with the manuscript evidence. It now opens with the Birmingham leaves, radiocarbon dated to 568 to 645, followed by the Samarkand codex, presented as the copy tradition has attributed to Uthman for centuries, with its contested dating stated as it stands. The Codex Parisino-Petropolitanus, the oral chain and the account in Bukhari 4987 follow.
- The article's excerpt, its front-page objection, and the two YouTube replies that discussed Uthman's copies updated to match.

### Added

- Seeded article bodies now refresh on theme updates while the owner has not edited them. Each body the theme writes is recorded as a hash; an article whose content no longer matches is treated as edited and left alone. Articles seeded before this release count as unedited only if never modified after publication.

## [1.32.1] - 2026-09-23

### Fixed

- The footer showed the wordmark without the mark. The mark now sits beside it, sized to the smaller footer title and fixed to white on the navy band.

## [1.32.0] - 2026-09-23

### Added

- Seven articles drawn from objections raised in YouTube comments, each checked against the writing rules:
  - Comparative Religion: Where is the Injil? 5 answers to the question critics ask most; Paul and the Law: 6 verses that sit badly with Matthew 5:17; Ezra and Mary in the Quran: 5 points on two contested verses.
  - History: Uthman's copies: 5 facts about the Quran's earliest manuscripts; Jerusalem, then Mecca: 5 facts about the change of qibla.
  - Belief & Practices: Why five prayers? 5 answers on what the Quran says and what it leaves to the Prophet.
  - Faith & Reason: Who saw Gabriel? 5 answers on witnesses to revelation.
- Seven public-domain images from Wikimedia Commons, licence confirmed from each file's metadata, none depicting a prophet.
- Four further objections in the front-page accordion, each linking to its answering piece. The accordion now holds twelve.
- The theme ships 23 articles.

## [1.31.1] - 2026-09-23

### Changed

- The site no longer describes itself as apologetics. The front-page label reads "One argument at a time", and the About page describes the editor as having written on Islam and Christianity, without the label.
- The About page's closing paragraph is rewritten without a contrastive construction, and its heading reads "What it is for".
- The About page now refreshes on theme updates while unedited, alongside the Sources and Site map pages.

## [1.31.0] - 2026-09-20

### Added

- Featured images for all 16 seeded articles, drawn from Wikimedia Commons. Each file was checked against its own Commons licence metadata before selection: 11 public domain, 5 CC0. None depicts a prophet; the pieces on Jesus, Abraham, Moses and Muhammad are illustrated with manuscripts, places and objects instead. Files are bundled in `assets/images/featured/` at a longest side of 1,400 pixels.
- On update, each image is sideloaded into the media library, given descriptive alt text as the Search Engine Optimization Starter Guide asks, and set as its article's featured image. An article that already has a featured image, the owner's or ours, is never touched.
- A credit line beneath every featured image, naming the author and licence and linking to the Commons file page.
- An Images section on the Sources and standards page listing every credit in full.
- Standing pages the theme seeds are now updated on theme updates while the owner has not edited them. A page the owner has changed is left alone.
- The theme screenshot now shows the real images.

## [1.30.0] - 2026-09-20

### Changed

- Front page rebuilt as a sequence of full-bleed bands in the manner of the Abrahamic theme: each band spans the viewport, alternates white, tint and dark, and opens with a centred label, title and subtitle. Content sits in the wide column inside each band. This rhythm replaces the single white ground that made the page read as sparse.

### Added

- Hero: headline, lead and two calls to action beside a stack of the newest listicle's first three entries, rendered as numbered cards that link straight to each entry.
- Stats strip: pieces published, objections answered, sections, and no ads or trackers. Counts are live, cached for twelve hours and cleared on save.
- Objections band: the eight objections most often put to Muslims as an accordion, each with a one-line answer and a link to the piece that argues it. An objection whose answering piece is unpublished is not shown, so no link can be dead.
- Editor's picks, after Kolofon: three slugs set on the Display tab, or the three longest lists when none are set.
- Start here: a three-step reading path from Belief & Practices through Faith & Reason to Comparative Religion.
- Newsletter band, after Abrahamic: posts to the mailing-list endpoint set on the Display tab, or offers the RSS feed when none is set.
- HTML site map page, as the Search Engine Optimization Starter Guide recommends, listing every section with its pieces and every standing page. Linked from the footer.
- Entries with an image alternate image and text sides on wide screens, after the Wuffes reference.
- Print stylesheet, after Kolofon: articles print without chrome, black on white, with link targets shown.

## [1.29.1] - 2026-09-20

### Added

- Comparative Religion: 5 answers to the claim that Haman is a Quranic mistake, answering the standard orientalist objection that Haman was borrowed anachronistically from the Book of Esther. Draws on the Egyptian *ḥmn-ḥ* title (overseer of the stone-quarry workers), attested in a 19th Dynasty inscription, as the strongest point of contact with the Quran's account. The theme now ships 16 articles.

## [1.29.0] - 2026-09-18

### Fixed

- Every module added since the first responsive pass now has tablet and phone rules: the featured lead, mission band, Reflections strip, section cards, related pieces, share links, author card, contact form, breadcrumbs and the footer grid. A new step at 1024px moves the header tools cluster onto its own row so the navigation, search and toggle never crowd the wordmark on a landscape tablet.
- The overlay menu WordPress opens on phones now renders as a plain stacked list with full-width tap targets instead of a column of pills.
- Contact form inputs are 16px on phones, which stops iOS zooming the page on focus.
- The breadcrumb's current-page label truncates on phones instead of wrapping to three lines.
- A global guard keeps images, SVG and video within their container, and the document clips horizontal overflow, so nothing can push the page sideways.

## [1.28.0] - 2026-09-18

### Added

- `screenshot.png` at 1200 by 900, rendered from the theme's own palette and bundled fonts, so the theme has a tile in Appearance, Themes.

## [1.27.0] - 2026-09-18

### Fixed

- The logo mark rendered at zero size. Its sizing rule was cut from the stylesheet when the section-card styles were rewritten in 1.21. Restored.

### Added

- Secondary pages, seeded with real content and linked from the footer: About, Frequently asked questions, Contact, Sources and standards, Privacy.
- A contact form with no plugin: nonce, honeypot, three messages an hour per address, delivered through `wp_mail()` to the address on the Display tab or the site administrator. Nothing is stored on the site.
- Comparative Religion brought to 8 articles with five new pieces: why Allah of the Quran is the God of the Bible; why Muslims believe Jesus is not God; manuscript transmission compared; six shared prophets and where the accounts diverge; seven verses read differently. The theme now ships 15 articles.
- The About, FAQ and Contact pages are added to the Site Editor navigation post on migration.

## [1.26.0] - 2026-09-18

### Added

- Six further articles, seeded and published on update, so every top-level section holds at least one piece:
  - Belief & Practices: The 5 pillars, explained without the jargon; Who is Allah? 5 misunderstandings about the name itself.
  - Faith & Reason: 5 reasons why the universe demands a creator; Why morality is impossible without God: 4 fatal flaws in secular humanism.
  - Science: 6 instruments invented in the Islamic world that science still uses.
  - History: 7 libraries of the Islamic world, and what happened to each.
- The theme now ships 10 articles, 52 entries, across 5 of the 6 sections.

## [1.25.0] - 2026-09-18

### Fixed

- The image placeholder never rendered on the front page, and the featured lead had no media, because the fallback skipped every singular view and a static front page is singular. It now skips only the post being read, in its own hero slot.
- The update routine ran only on `admin_init`, so an owner who loaded the front end after updating saw the old seed until they opened the dashboard. It now runs on `init` as well.

### Added

- Section cards on the front page carry the section description, the piece count, and the latest title in that section, so a section with no pieces yet still explains itself.
- Mission band beneath the lead: what the site is for, in a navy panel with a link to the About page.
- Reflections strip: the three most recent essays, rendered only when there are any.
- Follow module: RSS by default, plus YouTube, X, Facebook and Telegram when a link is set on the Display tab.

## [1.24.0] - 2026-09-18

### Fixed

- The page was 645px wide. The child inherited the parent's reading column for everything, header and footer included, which stacked the navigation under the wordmark and confined every grid to a narrow strip. The child now sets a 46rem reading column and a 76rem wide band, and the header, footer, front page, grids and archives all use the wide band.
- Seed fixes never reached an existing install, because population ran only on first activation. Every theme update now re-runs population, which is idempotent, and then migrates earlier records: terms move to the parent the current seed declares, seeded posts take the current title and excerpt, and their section assignment is corrected. Hello world and Sample Page are trashed on the same pass.

### Added

- Featured lead on the front page: the most recent piece as a wide two-column card, with the grid below it starting from the second post.
- Reading time in the byline of every post.
- Share links beneath every post: X, Facebook, WhatsApp, Telegram, email. Plain links, no scripts, no tracking.
- Author card beneath every post, with avatar, name and biography.
- More in this section: up to three related pieces from the same section beneath every post.
- Search field in the header, hidden on tablets and phones where the search page serves instead.
- A three-column footer: site and tagline, sections, site links, with a rule and a notice beneath.

## [1.23.0] - 2026-09-18

### Fixed

- Appearance toggle. The current-state glyph was drawn in the page base colour, which on the navy header band is white, and the block covering it is also white, so the current state vanished and only the inactive icon showed. That made the control read as a target rather than a state. The toggle now carries its own foreground and background pair, set to white and navy inside the header and footer bands, and the filled cell's glyph is drawn in the opposite colour so it is always visible.
- Inactive cells are dimmed rather than full strength, so the filled cell is unambiguously the current one.
- Control grew slightly, to 4.5rem by 2.125rem, for balance against the pill navigation beside it.

## [1.22.0] - 2026-09-18

### Changed

- Every title is sentence case. Seeded post titles, entry titles, the 404 heading and the pattern titles now capitalise only the first word and proper nouns.
- Entry titles are H2 rather than H3, so a listicle's outline is the article H1 followed by one H2 per entry, as the guide's heading advice describes.
- The entry link's default label is "Read the full treatment" rather than "Read more", since anchor text should describe the destination.

### Added, following the Search Engine Optimization Starter Guide

- Unique page titles: the front page carries the site name alone, section archives carry the section name, and a spaced pipe separates title parts.
- A description meta tag on every page, drawn from the excerpt on posts and the term description on archives, capped at 160 characters. The theme steps back automatically when Yoast, Rank Math, AIOSEO or SEOPress is active, so no page carries two.
- Breadcrumbs on every view except the front page, with BreadcrumbList structured data. The trail runs Home, parent section, section, title.
- A custom 404 template that returns the 404 status, offers search, lists every section, and shows recent pieces, so a broken link lands on something useful.
- Search results and paginated archives are marked noindex, and the search endpoint is disallowed in robots.txt, since the guide is explicit that result pages should not be crawled.
- The section taxonomy is included in the core XML sitemap, and the users provider is removed from it.
- A Search engines tab in settings with the description toggle and a summary of what the theme handles.

## [1.21.0] - 2026-09-18

### Fixed

- Navigation. Block themes read menus from the `wp_navigation` post type, and the seed was creating a classic menu the navigation block never reads, so an install showed the WordPress default links. The header and footer parts now carry their links directly, present on activation, and the seed creates a `wp_navigation` post named Primary for the Site Editor.
- Front page rendered its hero twice: once from the template and once from the Home page content, which also carried a second grid. The template no longer renders page content, and the Home page is seeded empty.
- Three seeded articles were filed under `comparative-religion`, a term the seed never created, so they rendered without a section. Comparative Religion is now a top-level section.
- The Sections row used the core categories block, which hides empty terms and prints the count outside the link. A `bestofislam/sections` block shows every top-level section from day one, with counts that include child terms.
- Hello world and Sample Page are trashed on population.

### Added

- Card fill and border on every query-grid item, so grids read as a structure rather than a column of text.
- A branded placeholder in the featured-image slot for posts without one, so a grid never has holes.

### Changed

- Arts & Culture is nested under History, keeping seven sections of content within six navigation items, as the content plan recommended.

## [1.20.0] - 2026-09-18

### Fixed

- The palette lived only in the Best of Islam style variation, so a default install inherited the parent's yellow, purple and near-white scheme. `accent-5` resolved to `#FBFAF3`, which is why standfirsts and section labels rendered white on white. The palette, the base styles and the type assignments are now declared in the child's own `theme.json` and apply without selecting anything.
- The theme shipped no header or footer, so the navy band, the wordmark and the appearance toggle existed only in the previews and never in an install. `parts/header.html` and `parts/footer.html` now ship with the brand lockup, the navigation, the toggle, and the band colours.
- Query grids had no styling at all, so the front page, archives and index rendered as unstyled lists. Cards, terms, titles, excerpts and featured images are now styled, with images cropped to a consistent 16:10 so a post without one keeps its place in the grid.

### Changed

- The layout stylesheet loads on every view, since the header and footer parts depend on it.

## [1.19.0] - 2026-09-18

### Added

- Navigation items render as rounded pill buttons, with a tinted fill and a hairline border appearing on hover and on keyboard focus.
- The item for the section the reader is in stays filled, so the navigation shows position rather than only offering links.
- Submenu panels take the card radius, and the items inside them take the small radius.
- `assets/css/navigation.css`, loaded on every view and in the editor.

### Changed

- Hover and border colours are derived from the surrounding text with `color-mix` rather than named, so one rule set covers the navy band, a white ground, and the dark appearance.

## [1.18.0] - 2026-09-18

### Changed

- Wordmark set lowercase in Vollkorn at weight 800 with -0.035em tracking, replacing the Platypi setting. The lowercase heavy serif reads as a mark rather than as another heading in the header band.
- The wordmark scales with the viewport between 1.4rem and 1.8rem, dropping to 1.25rem on phones.

### Added

- Vollkorn bundled as a variable woff2, declared in `theme.json` and in the primary style variation, so the wordmark holds whichever variation is active.

## [1.17.0] - 2026-09-18

### Added

- `front-page.html`: hero, a six-post latest grid, and a section list, with the front page's own content rendered beneath so the page stays editable.
- `single.html`: section term, title, standfirst, byline and date, featured image, content, tags, previous and next links, and comments.
- `page.html`: title, featured image, content, with no query furniture.
- `archive.html`: title, term description, and a reflowing card grid with pagination. Covers date, author and category archives.
- `tag.html`: a Tag eyebrow above the term name, then results as stacked cards rather than a grid, since tag archives are usually short.
- Styles for the front-page section list and the previous and next links.

### Changed

- The layout stylesheet now loads on the front page, archives, tag archives and singular views, since those templates use its classes.

## [1.16.0] - 2026-09-18

### Fixed

- Entries had a single breakpoint at 600px, so between 601px and roughly 820px the rank column held its full width while the text column was squeezed. A tablet step narrows the numeral column first, then the phone step drops it.
- On phones the numeral now sits above the title at label size, so it stays visible while the reader is inside a long entry.
- Card grids on the Reflections index and the section archives used a fixed three-column count, which held three columns on a tablet. They now take a minimum column width and reflow.
- Wide content inside an entry, tables and preformatted blocks, scrolls inside its own box, so the page body never scrolls sideways.
- Long unbroken words in entry and jump-list titles now break instead of overflowing.

### Changed

- The vote control takes a 2.75rem minimum height on phones, meeting the touch target minimum.
- The appearance toggle grows slightly and drops its text label on phones.
- Search chips and result cards tighten their padding at each step.

## [1.15.0] - 2026-09-18

### Added

- Search template, replacing the parent default. Results render as cards carrying the section term, title and excerpt.
- Entry-level matching. When a listicle contains entries matching the query, up to three are listed beneath the result and link straight to that entry's anchor, so the reader lands on the answer instead of the top of the article.
- Relevance ordering. An exact title match outranks a partial title match, which outranks an excerpt match, which outranks a body match, with date breaking ties. WordPress orders search results by date alone.
- Filters for kind (everything, lists, reflections) and for section, rendered as chips that preserve the current query. Both are read from the URL, so a filtered search is linkable and bookmarkable.
- `assets/css/search.css`, loaded only on the search results page.

### Changed

- Search is restricted to posts and pages, so attachments no longer surface.

## [1.14.0] - 2026-09-18

### Fixed

- Platypi and Ysabeau Office were declared only inside the Best of Islam style variation, so on any other variation the fonts never loaded and every `--wp--preset--font-family--*` reference fell back to the parent stack. Both families are now declared in the child `theme.json` and are available whichever variation is active.
- The child re-declared `templateParts` with only header and footer, which replaced the parent's list and dropped its other five parts from the registry. The key is removed, so the parent's declarations stand.

### Verified against Twenty Twenty-Five 1.5

- Every template part slug referenced by the child exists in the parent.
- Every colour and spacing preset referenced resolves against the parent palette and spacing scale.
- Every bundled font file named in `theme.json` is present.
- `templates/home.html` overrides the parent template of the same name; `single-listicle.html` and `taxonomy-listicle-topic.html` are additions.

## [1.13.0] - 2026-09-18

### Added

- Reflections and listicles are now separate streams. A post carrying the listicle block is flagged as a listicle in post meta on save, and the Reflections index excludes them, leaving essays and shorter pieces.
- `boi_backfill_listicle_flags()` classifies posts that predate the flag, and runs at the end of population.

### Changed

- The Reflections standfirst names what the index holds and points readers to the section archives for the lists.
- Section archives are untouched by the filter, so a reader browsing a section still sees everything filed there.

## [1.12.0] - 2026-09-18

### Changed

- The posts index is called Reflections, in the page title and in the primary menu.

## [1.11.0] - 2026-09-18

### Added

- Posts index. An Articles page is created on activation and assigned as the WordPress posts page, giving the site a single URL listing every listicle with pagination.
- `templates/home.html`, the block template for that index: a three-column grid carrying the featured image, section term, title and excerpt.
- Articles sits in the primary menu between Home and the sections.

### Fixed

- The page seeder now casts page content to a string, so a page defined with empty content is still created. The Articles page needs none of its own, since the template supplies the query.

## [1.10.0] - 2026-09-18

### Added

- Logo mark: three rounded strokes of descending length inside a rounded frame, drawn rather than typeset. The form is the countdown the site publishes, and it holds at 18px.
- Brand lockup pattern, pairing the mark with the site title, for insertion into the header template part.
- Two SVG files in `assets/images/`: `mark.svg`, which inherits its colour from the surrounding text so it reverses on the navy band, and `mark-solid.svg` for the site icon and share cards.
- `.boi-brand` styles.

### Changed

- Site identity is no longer the site title set in Platypi with tight letter-spacing, which was a placeholder.

## [1.9.0] - 2026-09-18

### Changed

- Palette rebuilt on navy, azure and gold over white, carrying the colour identity of the Bismika Allahuma property. Replaces the paper and terracotta scheme, which was too close to the other sites in the group.
- Corners rounded throughout. A `radius` token scale (6px, 10px, 16px, pill) is declared in `theme.json` and consumed by cards, media, quotes, the jump list, buttons and the appearance toggle.
- Entries sit in filled cards on a pale blue ground, replacing the rule-separated rows.
- The objection block takes gold as its accent and sits on a white fill inside the card.
- The Night variation and the toggle's dark token set both moved to the deep navy values, so the reader-facing switch and the editor-facing variation still agree.

## [1.8.0] - 2026-09-18

### Added

- Four finished articles ship with the theme and publish on activation: the religion of peace piece for The Muslim World, and the poisoning, al-Zutt, and Islamic Dilemma pieces for Comparative Religion.
- `content/` directory holding each article as block markup, loaded by `boi_load_article()`. Prose lives in files an editor can revise, and out of PHP.

### Changed

- Seed listicles publish rather than draft, since they carry finished content.
- Each seed declares its own slug, so the published URL is fixed by the theme instead of derived from the title.
- Skeleton seed definitions and the inline block builder removed, replaced by the file loader.

## [1.7.0] - 2026-09-18

### Added

- Faith & Reason section, holding argument and rebuttal content. Separating it from Belief & Practices keeps explanatory material for readers inside the faith apart from argumentative material addressed to readers outside it, since the two serve different search intents.
- Term descriptions on every seed section, rendered in the archive header by the taxonomy template.

### Changed

- Section scheme settled at six top-level terms: Belief & Practices, Faith & Reason, Science, History, Arts & Culture, The Muslim World, with Islamophobia beneath the last.
- The three argumentative seed listicles reassigned from Belief & Practices to Faith & Reason.

## [1.6.0] - 2026-09-18

### Changed

- Seed topic terms now follow the established Best of Islam section scheme: Belief & Practices, Arts & Culture, History, Science, and The Muslim World, with Islamophobia nested beneath the last.
- Seed listicles reassigned to the new sections.
- The primary menu carries top-level sections only. Child terms are reachable from their parent archive rather than crowding the navigation.

### Added

- Parent and child support in the seed routine. Topic definitions now declare an optional parent slug, and parents are created before their children.

## [1.5.0] - 2026-09-18

### Changed

- Seed topic terms broadened from article-level subjects to publication sections: Theology, Scripture, Science, History, Ethics, Comparative Religion. Narrow terms produced single-post archives too thin to rank and unusable as navigation. The taxonomy remains hierarchical, so narrower terms may be nested beneath these where a section grows large enough to warrant it.
- Seed listicles reassigned accordingly, and the primary menu now carries the six sections.

## [1.4.0] - 2026-09-18

### Added

- Appearance toggle block. A two-cell hairline frame with a solid block that moves between the cells, matching the square-cornered identity rather than the conventional sliding pill.
- Dark token set applied through `data-theme` on the document element, mirroring the Best of Islam Night variation. Overrides sit on the preset tokens, so every block follows, not only the listicle.
- Pre-paint script in the document head that applies the stored preference before the body renders, so the page never flashes light on its way to dark.
- System preference is followed until the reader states a choice, after which the stored choice wins. Transitions respect `prefers-reduced-motion`.

## [1.3.0] - 2026-09-18

### Added

- Content auto-population on first activation: four topic terms, a front page set as the static home, an about page, the primary navigation menu built from the topics, and four draft listicles constructed from the block set with entry titles and objections in place.
- Content tab under Appearance, Listicles, with a manual re-run. Population is idempotent, so a second run adds only what is missing.

## [1.2.0] - 2026-09-18

### Added

- Objection field on the entry block, rendered as a set-off blockquote above the response, with optional attribution. The format states the argument being answered before answering it.
- Automatic jump list at the head of any listicle of three or more entries, built from the entry titles, with a fragment identifier on each entry. Anchored outlines compete for the list-format result.
- Multiscript typography layer covering Quranic Arabic, general Arabic, Hebrew, Greek, Syriac, and Akkadian, each face scoped by `unicode-range` so nothing downloads on a page without those glyphs. Helper classes govern direction and scale.
- Jump list toggle on the container block.

### Changed

- Voting now defaults to off. Argumentative content attracts coordinated voting, and a public tally reads as a verdict on the argument rather than a measure of interest. The machinery remains available under Appearance, Listicles.

### Removed

- Star rating on entries, and the `ItemListReview` schema option with it. Review and Rating markup attached to a theological proposition invites a structured-data penalty, since a proposition is not a reviewable entity. Schema output is now `ItemList` or none.

## [1.1.0] - 2026-09-18

### Added

- Distinct visual identity for bestofislam.org, deliberately independent of the bestofislam.com property.
- Two bundled style variations: Best of Islam (paper) and Best of Islam Night.
- Platypi and Ysabeau Office bundled as woff2 variable fonts, declared in the primary variation.
- `card.rule` design token for the hairline separator between entries.

### Changed

- Listicle layout reworked from enclosed cards to rule-separated editorial rows.
- Rank numeral rendered as a display figure in the accent colour, replacing the filled circular badge.
- Rating indicator reduced to a hairline bar.
- Editor styles aligned with the front-end layout.

## [1.0.0] - 2026-09-18

### Added

- Initial release as a child theme of Twenty Twenty-Five 1.5.
- `bestofislam/listicle` container block with countdown or ascending numbering and per-list schema selection.
- `bestofislam/entry` block with title, image, rating, outbound link, and free block content.
- Server-side rendering for both blocks, so rank and tally reflect current state.
- `ItemList` JSON-LD derived from the parsed block tree, with optional per-entry `Review` and `Rating`.
- Hierarchical `listicle-topic` taxonomy served at `/topic/<term>/`.
- Block templates for the topic archive and for single listicles.
- Visitor voting: REST endpoint, dedicated votes table, per-visitor hash, ten-minute rate limiting, transient-cached tallies.
- Tabbed settings screen under Appearance, Listicles, covering Display, Schema, and Voting, with a recent-vote moderation log.
- Listicle design tokens in `theme.json` under `settings.custom.listicle`, plus a bundled style variation.
- Listicle starter block pattern.

## Carried over from claude/modest-ride-rgvjvk

These entries were written on that branch under its own version numbers (1.77.1 to 1.78.21), which are lower than the releases above.

## [1.78.21] - 2026-10-31

### Changed

- Two more articles reach at least 1,600 words of body text: raids-badr-and-the-conquest-of-mecca (1,443 to 1,694) and prophets-marriages-zaynab-and-others (1,445 to 1,621). Details still to check are listed in `docs/CONTENT-REVIEW.md`.
- The 1.78.20 entry now gives the correct count for islam-religion-of-peace (1,600).

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.20] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: shared-prophets (1,416 to 1,637), black-stone-and-kissing (1,433 to 1,631), five-pillars-explained (1,437 to 1,653) and islam-religion-of-peace (1,439 to 1,600). Details still to check are listed in `docs/CONTENT-REVIEW.md`.
- The 1.78.19 entry now gives the correct count for paul-and-the-law (1,607).

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.19] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: jesus-not-god (1,378 to 1,605), slavery-in-islam (1,390 to 1,609), paul-and-the-law (1,401 to 1,607) and crucifixion-quran (1,410 to 1,628). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.18] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: manuscript-transmission (1,346 to 1,652), kharijites-and-takfir (1,350 to 1,605), hajj-rites-explained (1,367 to 1,610) and quranic-stories-and-history (1,374 to 1,612). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.17] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: quran-science-claims-graded (1,306 to 1,612), revisionist-case-weighed (1,308 to 1,607), war-and-killing-in-islam (1,317 to 1606) and where-is-the-injil (1,340 to 1,619). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.16] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: scholars-who-shaped-islamic-study (1,287 to 1,692), uthman-copies (1,290 to 1,614), does-the-quran-allow-wife-beating (1,299 to 1,647) and companions-who-started-with-nothing (1,303 to 1,665). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.15] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: apes-and-pigs-and-the-jews (1,248 to 1,647), before-your-first-friday-prayer (1,262 to 1,649), prophet-died-poisoning (1,271 to 1,666) and magic-jinn-and-satan-hadiths (1,281 to 1,613). before-your-first-friday-prayer also uses a neutral pronoun for the generic visitor. Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.14] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: sira-ibn-ishaq-hisham-tabari (1,239 to 1,630), indonesia (1,241 to 1,601), natural-world-verses (1,245 to 1,761) and quran-mysteries-in-the-stories (1,247 to 1,692). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.13] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: buraq-and-miracle-stories (1,210 to 1,766), quran-preservation-reddit (1,214 to 1,641), first-muslims-kept-the-faith (1,216 to 1,607) and universe-demands-creator (1,234 to 1,693). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.12] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: hijab-and-modesty (1,179 to 1,600), dome-inscriptions (1,180 to 1,600), hanif-poets-and-musaylima (1,195 to 1,652) and why-no-interest (1,196 to 1,616). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.11] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: preservation-and-truth (1,162 to 1,606), ridda-wars-abu-bakr-fadak (1,162 to 1,637), crusades-5-facts (1,163 to 1,643) and instruments-islamic-world (1,171 to 1,606). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.10] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: race-in-quran-and-hadith (1,153 to 1,613), camel-urine-hadith (1,158 to 1,612), funeral-dhikr-dua (1,159 to 1,613) and al-zutt-allegation (1,162 to 1,610). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.9] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: islamophobia-5-facts (1,151 to 1,604), seven-libraries (1,151 to 1,646), was-muhammad-illiterate-ummi (1,152 to 1,601) and who-wrote-the-quran (1,152 to 1,602). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.8] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: abrogation-and-the-sword-verse (1,134 to 1,601), islam-in-china (1,138 to 1,608), haman-anachronism (1,142 to 1,617) and gods-attributes-and-anthropomorphism (1,144 to 1,619). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.7] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: homosexuality-in-islam (1,102 to 1,601), who-is-allah (1,120 to 1,602), western-scholars-of-islam (1,121 to 1,632) and moon-craters (1,126 to 1,602). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.6] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: satanic-verses-report (1,073 to 1,611), mosques-adapt-to-place (1,077 to 1,606), end-of-time (1,087 to 1,623) and end-of-the-world-1110-claim (1,101 to 1,608). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.5] - 2026-10-31

### Changed

- Two more articles reach at least 1,600 words of body text: morality-without-god (1,057 to 1,613) and taqiyya-5-myths (1,067 to 1,617).
- The Mesha Stele comes from Wikimedia Commons (public domain, photographs by Tangopaso). It is now the featured image of who-was-yahweh-archaeological-origins in place of the Pexels photograph, and its detail naming YHWH replaces the second in-text image, which moves from the Arad entry to the Mesha Stele entry.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.4] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text: ex-muslim-blog-study (1,020 to 1,611), who-saw-gabriel (1,030 to 1,609), jihad-meaning-quran-hadith-jurists (1,051 to 1,616) and qibla-change (1,052 to 1,626). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.3] - 2026-10-31

### Changed

- Four more articles reach at least 1,600 words of body text, completing the third batch: library-of-alexandria (1,001 to 1,619), kaaba-witnesses (1,007 to 1,644), prophets-you-may-not-know (1,013 to 1,629) and child-marriage-in-islam (1,014 to 1,633). Details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.2] - 2026-10-31

### Changed

- **Every title tag reads "<page> | Best of Islam" and stays under 60 characters** (SSOT D47). `boi_title_parts()` in `inc/seo.php` builds the two parts:
  - The front page now leads with its focus: "Objections to Islam, answered | Best of Islam". It used to put the site name first.
  - 106 of the 122 seeded articles have headlines too long for the 43 characters left, so their seed entries carry a short `seo_title`, written keyword first. For example, "Is Allah the same God as in the Bible? | Best of Islam" (54 characters) replaces the 88-character title of the same-God article. The short title is used while the article keeps its seeded headline; an article the owner renames gets a title fitted from the new headline.
  - Eight Glossary entries with long transliterated names carry a `seo_title` in their data.
  - A paged view folds its page number into the first part.
  - Anything still too long, such as a long search, is cut at a word boundary with Unicode-safe trimming.
  - The headline shown on the page is unchanged.
- `bin/check-content.py` now refuses a seeded article or Glossary entry whose title tag would pass 59 characters.
- Four more articles reach at least 1,600 words of body text: ramadan-last-ten-nights (994 to 1,683), arabic-words-science (996 to 1,627), women-in-islamic-law-testimony-inheritance (1,000 to 1,939) and houris-and-paradise (1,001 to 1,603).
- The featured image of is-yahweh-satan is now a public-domain Wikimedia Commons file, a page of the Aleppo Codex, in place of the Pexels photograph.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12, since the new `seo_title` field changes no entry page.

## [1.78.1] - 2026-10-30

### Changed

- Six more articles are expanded to at least 1,600 words of body text, the second batch of the pass begun in 1.77.2: aisha-sheep-report-stoning-and-suckling-verses (844 to 1,893), ezra-and-mary (927 to 1,623), fastest-growing-religion (939 to 1,617), second-peter (957 to 1,614), why-five-prayers (975 to 1,697) and temporary-marriage-mutah (992 to 1,713). Entries and titles are unchanged; new notes are numbered in order, and details still to check are listed in `docs/CONTENT-REVIEW.md`.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.78.0] - 2026-10-30

### Added

- **The Yahweh Question**, a five-part series in Comparative Religion, seeded from the Markdown drafts in `docs/yahweh-series/`:
  - Is Yahweh Satan? 7 troubling biblical parallels that raise serious questions (`is-yahweh-satan`), the hub.
  - Who was Yahweh? 7 archaeological discoveries that challenge traditional beliefs (`who-was-yahweh-archaeological-origins`).
  - Was Yahweh originally one of many gods? 7 clues from ancient Israelite religion (`was-yahweh-one-of-many-gods`).
  - Did early Christians believe Yahweh was evil? 7 revelations from Gnosticism and Marcion (`early-christians-yahweh-evil-gnosticism-marcion`).
  - Is Yahweh the same as Allah? 7 questions from the Quran, the Bible and history (`is-yahweh-the-same-as-allah`).
- Titles follow the site's sentence case; the excerpts, which double as meta descriptions, stay within 130 characters. The five join "The Bible and the Quran" in the reading order after the Talmud and midrash article, and `inc/related-articles.json` is rebuilt (122 articles).
- Each article has a featured image and two in the text from Pexels, used under the Pexels licence and credited in `inc/images-data.json` with the photographer and photo page; none depicts a person or a prophet. Wikimedia Commons was the first choice, but its API and image server returned HTTP 429 to the build environment throughout, so a later release may swap in Commons files (the Mesha Stele and the Aleppo Codex, both public domain, were identified).
- The fact-check list for the series is section 7 of `docs/yahweh-series/editorial-and-seo-report.md`.

New articles are created on existing sites by the population pass that runs on this version change; `BOI_GLOSSARY_VERSION` stays at 12.

- Seven articles are expanded to at least 1,600 words of body text (Notes and the related-links box are not counted), the first batch of a pass that brings every article into the range of 1,600 to 2,500 words: quran-grammar-errors-claim (536 to 1,665), quran-contradictions-claims (547 to 1,844), deuteronomy-18-and-the-paraclete (601 to 1,905), blasphemy-and-insults-to-the-prophet (614 to 1,663), muslims-by-the-numbers-2020 (688 to 1,809), fly-hadith-and-adult-suckling (740 to 1,712) and do-muslims-worship-muhammad (753 to 1,896). Each keeps its entries and title; the new text adds the strongest form of the objection to each entry, the classical answers, and a closing "bottom line" where the article had none. New notes are numbered in order, and the details that still need a check against the sources are listed in `docs/CONTENT-REVIEW.md`.
- The fly hadith article now says that most of the Prophet's household, rather than all of it, rejected the general application of the Sahla ruling, since A'isha applied it (Malik, al-Muwatta).

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.

## [1.77.1] - 2026-10-28

### Changed

- The Islamic dilemma article (islamic-dilemma) answers three arguments from islamicdilemma.com (POLEMICS.md, Source 4), and stays within 2,500 words of body text:
  - **18:27, "none can change His words".** A new passage in the third entry shows that the phrase covers God's promise (6:34, 10:64) and the Quran itself (6:115, 18:27), with Ibn Kathir on 18:27 (vol. 5, p. 151) and al-Tabari on 6:115 (Shakir ed., vol. 12, pp. 62–63), both checked on Shamela, and the Quran's own use of *baddala* for people changing words (2:59, 48:15). Notes 13 and 14 are new; former notes 13 to 16 are now 15 to 18.
  - **7:157 and 9:111.** The first entry notes that the Quran says what its Injil contains, in its own terms, and that saying it was wrong about the Gospels assumes the point at issue.
  - **5:14.** The second entry adds that some of those who call themselves Christians forgot a portion of what they were reminded of.
- To make room, five sentences of repetition are cut, including Ibn Kathir's remark that 5:47 concerns the Christians.

Article content reaches existing sites through `boi_migrate_seed()` on this version change, for articles the owner has not edited; `BOI_GLOSSARY_VERSION` stays at 12.
