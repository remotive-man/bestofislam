# Best of Islam

A child theme of Twenty Twenty-Five (1.5) for bestofislam.org, a publication of
numbered arguments: each article states the objections to Islam in their own
terms and answers them from the Quran, the hadith and the historical record.

Version 1.226.0. Licensed GNU GPL v3 or later; the full text is in `LICENSE`. Every feature lives in the theme. Rank Math Redirections manages the 301 rules for old addresses. An optional Site Kit filter keeps its AdSense tag off utility screens. See `docs/SSOT.md`
for the decisions behind the design, `CHANGELOG.md` for the history,
`docs/UPGRADING.md` for updates and `docs/CREDITS.md` for credits.

The full [content review prompt](.github/ADSENSE-REMEDIATION.md) lives in the repository. The release archive omits it.

Glossary version 39 revises the evidence in 56 entries and retains the ten spelling pairs combined in version 38. `inc/data/glossary-merges.json` records the old names and destinations. After the sync finishes, `boi_glossary_merge_rules()` checks the published destinations and saved fingerprints. Rank Math handles each eligible 301 before `boi_glossary_archive_merge()` moves the older copy to draft. Check the upgrade notes for exceptions. The footer links straight to the questions section. The `render_block_data` filter updates saved copies of that link.

The [review record](.github/review/CONTENT-QUALITY-AUDIT.md) documents the article and glossary checks, source readings and outstanding work. The release archive omits these records. The front page uses the editor’s chosen articles first. If none are available, it starts with three investigations that readers can check against the original evidence.

## What it provides

### Content

- **Listicle blocks.** A `Listicle` container and a `Listicle Entry` child block, both rendered on the server, so rank numbers and tallies always reflect the current state. Numbering counts down or up, and renumbers itself when entries are added, removed or reordered.
- **Memes.** The Memes page (`/memes/`, seeded with the other standing pages) holds the `bestofislam/memes` block from `inc/memes.php`, which lists every meme in `inc/data/memes.json` (slug, topic, title, alt, caption; the caption may carry links). Each meme is a card in the style of the front page's lists: the picture, the topic as a small capital label, the title in Platypi, the caption, and an azure pill (the `download` icon from `assets/icons/ui/`) that downloads the JPEG. The grid steps out of the reading column to the wide size, three cards across on a desktop and one on a phone, and the page carries no article contents box and no drop cap: its intro reads as a lead, as on the Sitemap. Each meme is two files in `assets/images/memes/`: `{slug}.avif` at 800×800 for the page, and `{slug}.jpg` at full size for the download link, which saves it as `best-of-islam-{slug}.jpg` and names its size. A meme with either file missing is left out. Styles are in `assets/css/front.css` (`.boi-memes`). `bin/check-content.py` fails on a meme without its files or text, and on a file without an entry; `bin/check-voice.py` reads the titles, captions and alt text; `tests/memes-test.php` checks the block (SSOT D84).
- **Seeded content.** 271 seeded articles across eight sections, published on activation or, for those with a `publish_on` date, scheduled for that day (SSOT D71), each with one featured image and at least two in the text, from Wikimedia Commons, Pexels, Pixabay and the Cleveland Museum of Art or drawn by the theme, and the About, FAQ, Contact, Sources and standards, Privacy, Sitemap and Memes pages. Seeded content belongs to the site's first administrator.
- **Sections.** A hierarchical `listicle-topic` taxonomy at `/topic/<section>/`, with its own template.
- **Categories and tags.** Each seeded article also carries one WordPress category and 3 to 6 tags, listed in `inc/data/seed.json` (`categories`, `tags`, and `category` and `tags` on each article). Every category mirrors a section; the section archive is canonical, so category archives are noindexed, point their canonical link at the section and stay out of the sitemap. A tag archive with fewer than 2 articles is noindexed too. `bin/check-content.py --summary` prints the counts.
- **Reading order.** Seven parts told as one story, from whether there is a God to the call to worship one God, with a "Read next" card at the foot of every article (showing the next part's lead sentence where a part begins), a numbered list of the parts in the footer, and the sections sorted into the same arc (`boi_section_order`).
- **Questions answered.** 45 questions with short answers, each linked to its article: all of them on the FAQ page (`/frequently-asked-questions/#objections`) with FAQ markup, 14 of them as a teaser on the front page, and a panel on every article. The front-page band shows a fresh selection on every visit and swaps one closed question every eight seconds (`assets/js/questions-rotate.js`, pool in `data-pool`). The FAQ page lists every question after the page's own text (`boi_questions_page_content()`), and carries the FAQPage markup (`boi_is_questions_page()`).
- **Voting.** Optional, rate-limited visitor voting stored in a dedicated table, with a moderation log. Off by default.
- **Contact form.** A native form with a nonce, a honeypot and a rate limit, sent through `wp_mail`.

### Reading

- **Honorific guard.** `inc/honorific-guard.php` runs last on `the_content` and `the_excerpt` and removes an Arabic honorific that a plugin adds after a surname in a case name, such as "In re Marriage of Gabriel".
- **Front page.** Nine full-width bands that tell one story (`docs/SSOT.md`, D51): the hero, whose numbered cards and background cycle every seven seconds through up to eight articles, each with its own featured image and credit (`boi_hero_stack_sets()` in `inc/front.php`, cached an hour as `boi_hero_sets_v2`; `assets/js/hero-stack.js`, paused on hover and focus, still under reduced motion); a strip of four facts of the faith, each linked to the page that explains it (`boi_render_stats()`); then six numbered steps, the questions, the editor's picks, the newest article, the latest articles, a three-step start and the sections; and the mission. The hero background is preloaded, at the largest rendition up to 1536 pixels on wide screens and up to 768 on phones, AVIF wherever one exists (`boi_hero_rendition()`). The featured card farther down lazy-loads its photo and uses the hero rendition when both show the same article.
- **Articles.** Reading time, the updated and reviewed dates, an "In short" box of key points with the questions the piece answers, a contents list for articles and pages of three or more sections, with the subsections nested and a `[boi_contents]` shortcode to place it in the text (a jump list on lists), a next step before the third section, a FAQ style for Details blocks, ruled tables, tags as chips, share buttons with the preferred-source link at the end of the row, an author card, previous and next articles as two cards, related pieces, and "Read next".
- **Footnotes.** The main article renderer links numbered superscripts to the corresponding items in Notes. It uses HTML fragments, typically with the `#note-N` ids in the citation data.
- **Glossary.** The root page, `/glossary/`, is a card for each letter with its counts and first names; each letter lists its entries at `/glossary/?letter=a` ("other" for names outside A to Z), with the kind tiles to filter them and links to the letters either side (`boi_render_glossary_directory()`, `boi_glossary_current_letter()`). A query argument keeps the pages working with no rewrite rules to flush. Each letter page has its own title, description and canonical address. The search box fetches its names from `GET /wp-json/bestofislam/v1/glossary-terms` the first time it is used, cached for a day and versioned by the entries, so no page prints the full list. An entry's title tag reads "<name>: meaning in Islam" where it fits, and its description leads "<name> in Islam: <definition>"; an entry may set `title_tag` and `meta_desc` in its JSON to override both. A longer entry may add `sections` (heading, paragraphs, optional list) and `faq` (questions shown as FAQ-style Details blocks, with FAQPage markup).
- **Search.** Relevance-ordered results with links straight to matching entries, filters for kind and section, and readable addresses such as `/search/Paul/`. The base word is set on the Search engines tab or in Settings, Permalinks.
- **Reading progress.** A bar on single posts and pages fills as you scroll. It is drawn in the palette, updates once per animation frame from a passive listener, drops its animation under `prefers-reduced-motion` and sits below the admin bar. It is `aria-hidden`: it repeats what the scrollbar shows, and a live progressbar would be read out on every scroll.
- **Lead and list.** Rows and the lead react to hover, focus and a tap (one `--boi-ll-on` variable drives every state), each piece has a category tab and a date and reading-time line, and the block fades up on scroll with `assets/js/lead-list.js`. The Display tab sets category tabs, arrows and motion and an accent colour (`ll_tabs`, `ll_motion`, `ll_accent`; filters `boi_lead_list_show_tabs`, `boi_lead_list_motion`, `boi_lead_list_accent`). Underneath that: The first page of Reflections, of each section and of each archive opens with the newest piece large, its title on a dark band at the foot of the image under a gold rule, and its credit below. The next five stand in a list beside it, each a 16:9 thumbnail and a title clamped at three lines; the grid below leaves those six out, so pagination does not move. `inc/lead-list.php` draws it as the `bestofislam/lead-list` block from the main query (`boi_lead_list( $posts, $args )`, with `heading`, `heading_id`, `lead_id` and `max`; the block takes `heading` and `leadId`). It uses the front page's image helpers (`boi_lead_image()`, `boi_list_thumbnail()` in `inc/features.php`) and the image-credit block's line (`boi_image_credit_markup()` in `inc/images.php`). Below five pieces, or when the lead has neither a featured image nor a bundled one, it draws nothing and the grid shows alone. Unlisted posts never appear. `assets/css/lead-list.css` loads on the first page of those views (`boi_lead_list_assets()` on `wp_enqueue_scripts`, never from the block, since an enqueue made during rendering would print the theme styles above the core block styles); columns are `minmax(0,3fr) minmax(0,2fr)`, stacked under 782px, and the title sits on `rgb(0 0 0 / .85)` so white type stays above 4.5:1. The front page is unchanged.
- **Images.** Every image is credited beneath it and on the Sources and standards page. Where the media library copy of a seeded image is missing, the copy bundled with the theme is shown.

### Search engines

- **Following Google's SEO Starter Guide.** Unique titles; meta descriptions within 160 characters, cut at a word boundary, including the front and author pages; canonical links on every indexable view; breadcrumbs; a clean heading outline; search results kept out of the index; and an XML sitemap limited to useful pages.
- **Structured data for search and AI answers.** Article on every article, with its image's licence metadata drawn from the Commons credits; Organization and WebSite on the front page, with a 512px logo; BreadcrumbList throughout; ProfilePage on author archives; ItemList on every list; FAQ markup for the questions; a DefinedTermSet for the Glossary, with each letter page listing its own DefinedTerms. Markup off Google's list stays, because AI answer engines read it. All names are plain text. An image sitemap at `/sitemap-images.xml` lists every article's images.
- **Link previews.** Open Graph and Twitter Card tags on every indexable view (`inc/social-meta.php`), from the same title, description and canonical address the search tags use. The preview picture is a JPEG copy of the featured image, at most 1,200 pixels wide, made once in `uploads/boi-share/` and made again when the image changes, since link previews do not show AVIF. With an SEO plugin active the theme prints none.
- **Steps aside for SEO plugins.** Descriptions and canonical links yield to Yoast SEO, Rank Math, All in One SEO and SEOPress. With Rank Math, a description the owner typed in its field wins, and where the field is empty the theme's description replaces Rank Math's template output. With Rank Math the theme also yields robots, sitemap and structured data, holds Rank Math's titles to the site's title rule, and adds its image credits and the rest of its page graph to Rank Math's graph through the plugin's own hooks, so a page never has two. See `docs/SEO.md`.

### Access

- **Unlisted posts and pages.** A box in the editor sidebar, a Quick Edit box and a Bulk Edit choice hide an item of any public post type from every listing, search, feed and sitemap while it stays reachable by its own link, marked noindex. Post lists have an Unlisted column and an Unlisted view.
- **Custom login address.** Serves the login page from a private address and answers `wp-login.php` and `wp-admin` with the 404 page for anyone not logged in. Off by default. Add `define( 'BOI_HIDE_LOGIN', false );` to `wp-config.php` to switch it off in an emergency.
- **Login page.** A permanent design: the manuscript background across the whole screen, the bars and wordmark, the line "Editorial access only.", and the form in a navy card with a gold top edge.

### Design

- **Identity.** The mark is three descending bars, gold, azure and white, describing the countdown format. The wordmark is set lowercase in Vollkorn. The palette is navy, azure and gold over white.
- **Typography.** Platypi for headings and numerals, EB Garamond for running text, Ysabeau Office for labels and interface text, Vollkorn for the wordmark, all bundled (Platypi, Ysabeau Office and Vollkorn as variable fonts, EB Garamond as five static WOFF2 files). Running text is justified with hyphenation at 1.5 line spacing; short text is left-aligned. Arabic, Hebrew, Greek, Syriac and Akkadian faces are scoped by `unicode-range`; Quranic verses alone set in KFGQPC HAFS Uthmanic Script, served as a woff2 conversion by the owner's decision (SSOT D11). See `assets/fonts/scripts/README.md`.
- **Light and dark.** A toggle in the header switches the whole site; colour tokens live in `theme.json`.
- **Header.** One row above 1300px; two rows below, with the section links scrolling sideways between 600 and 781px; a menu button below 600px. The search field and toggle share one height and style.
- **Footer.** The mark's bars run full width, then the wordmark and the site's promise, then four columns (the reading order, sections, a start column and follow links), then a bar of standing pages.
- **Browser icons.** Until a Site Icon is set, `inc/favicon.php` prints `favicon.svg`, `favicon-32.png`, `apple-touch-icon.png`, `site.webmanifest` and `theme-color` #0D2B4F on `wp_head`, `login_head` and `admin_head`, and answers `/favicon.ico` with `assets/images/favicon.ico` (`Cache-Control: public, max-age=86400`, an ETag and 304; `template_redirect` at priority 0 covers HEAD). The manifest is static, with relative icon paths, so it works in a subfolder. The theme `.htaccess` refuses only dot files, PHP, Markdown and the development folders, so every icon file is served. On a site in a subfolder, such as `example.com/blog/`, browsers still ask for `example.com/favicon.ico`, which WordPress never sees: put a copy of `assets/images/favicon.ico` at the domain root there. The head tags cover the pages either way. If a Site Icon is set, put that icon there as favicon.ico instead.
- **Icons.** 45 single-colour icons from the Minimalist Social & Platform Icons Pack, inlined in the text colour, for share buttons and follow links. The follow row sits in the footer and goes anywhere else through the `[boi_social_icons]` shortcode or the Follow icons pattern; its colours are CSS variables.
- **Responsive.** Tested on a working install at twelve widths from 320 to 1920px: nothing scrolls sideways or overshoots the screen, no text is under 12px, and every tap target on a phone is at least 24px.

## Settings

Under Appearance, Theme Options, in ten tabs. The screen is a set of cards under a tab list: the tabs switch without a reload (Content and Security load their own page, so their queries run only there) and answer the arrow keys, Home and End; booleans are switches, the image size and the default schema are picked from cards, and the voting rate limit and the alert interval are sliders that print their value. Each tab saves only its own fields, and each opens with a short note on how to use it. Below 782px the rows stack and the tab list scrolls sideways. The styles and script (`assets/css/admin-settings.css`, `assets/js/admin-settings.js`) load on that screen only. The Images tab holds a Pexels key (or `BOI_PEXELS_KEY` in `wp-config.php`) and a photograph finder built on the official Pexels JavaScript client (`assets/js/vendor/pexels/`, `assets/js/admin-images.js`); it copies a plan entry for `bin/stock-images.json`. Without JavaScript the tabs are links and still work.

- **Display:** rank badges, the entry image size, the article contents, the mid-article next step, the preferred-source invitation, the endmark and the Basmala (`article_contents`, `article_mid_next`, `preferred_source`, `endmark`, `basmala`; the Basmala is `inc/basmala.php` and `assets/css/basmala.css`, prepended at `the_content` priority 31 so it sits above the abstract), the lead and list (`ll_tabs`, `ll_motion`, `ll_accent`), the hero background, editor's picks, follow channels, the reading progress bar and the contact form recipient.
- **Abstract:** the summary box at the top of each article (`inc/abstract.php`): `abstract_enabled`, `abstract_title`, `abstract_style` (`ruled`, `card`, `academic`, `minimal`), `abstract_scheme` (`theme` or a preset from `boi_abstract_schemes()`, or `custom`) and `abstract_accent`, checked with `boi_lead_list_accent_ok()`. The text comes from `inc/data/abstracts.json` (slug => plain text), or from an Abstract block (`blocks/abstract/`) or `[abstract]` shortcode in the post, which replaces it. The box is prepended at `the_content` priority 30, after the link passes, so it carries no links; `assets/css/abstract.css` loads on single posts. `boi_abstract_text()` feeds the Article node's `abstract` in `inc/schema-graph.php`.
- **Schema:** the default list markup.
- **Voting:** voting, whether it is limited to logged-in users, the rate limit, and the 20 latest votes.
- **Content:** re-running population, how many images have reached the media library, and any seeded articles that differ from this version, with a choice to update them. The **Replace edited articles** switch (`sync_replace_edited`, off by default) makes updates give edited articles the new text too, after saving the owner's text as a revision or, where revisions are off, in `_boi_sync_previous`; an article the owner chose to keep stays kept.
- **Search engines:** meta descriptions, verification codes, and readable search addresses with their base word.
- **Access:** the custom login address, the security headers, and the list of unlisted items.
- **Security:** XML-RPC, application passwords and REST writes from outside the browser switched off, the gambling spam gate, 410 Gone for removed spam, the spam scan and clean-up tools, buttons that revoke every application password and end every session, and the attack reports and security log. Add `define( 'BOI_SECURITY_LOCK', false );` to `wp-config.php` to lift the three locks in an emergency.
- **Errors:** the branded maintenance, database and PHP error pages, email alerts and the minutes between them. The tab shows each file in `wp-content` as installed, outdated, absent, left behind by another theme or another file left alone, and **Install error pages** writes them at once. A copy another theme left behind, marked "safe to delete", is replaced; on a single site the theme's own files are removed when another theme is activated. `maintenance.php` and `db-error.php` answer 503 with `Retry-After`; `php-error.php` answers 500. A file without the marker `Best of Islam error drop-in` is never touched.
- **Server errors:** static 403, 500, 502, 503 and 504 pages for the errors the web server answers before WordPress starts. The theme writes a copy of each into `wp-content/bestofislam-errors/` with the site's own name, language and home address, so the pages work when WordPress sits in a subfolder, and, on a single site, removes them when another theme is activated (on a network they stay; see Multisite). `errors/` holds the copies for a site at the domain root, built by `php bin/build-error-pages.php` from the drop-in template. The Errors tab gives the `.htaccess` lines for the site; at the domain root they read:

  ```
  ErrorDocument 403 /wp-content/bestofislam-errors/403.html
  ErrorDocument 500 /wp-content/bestofislam-errors/500.html
  ErrorDocument 502 /wp-content/bestofislam-errors/502.html
  ErrorDocument 503 /wp-content/bestofislam-errors/503.html
  ErrorDocument 504 /wp-content/bestofislam-errors/504.html
  ```


Under Appearance, Contextual Links, in three tabs:

- **Domains:** the linked sites (always approved) and any other domain links may lead to.
- **Phrases:** site-wide `phrase | /path/` or `phrase | https://…` lines, which win over the shared map in `inc/data/network-links.json`. Each article also has its own list in the Contextual links box.
- **Rules:** switches and caps for links to this site (four a page) and to the other sites (three a page), a new-tab choice for links to other sites, and the pages that never receive links.

## Requirements

- WordPress 6.7 or later (tested on 7.1.1)
- PHP 8.4 or later
- Twenty Twenty-Five 1.5 installed as the parent theme

## Installation

1. Install Twenty Twenty-Five and keep it in the themes directory.
2. Upload `bestofislam-<version>.zip` under Appearance, Themes, Add New, and activate it.
   The zip is built by the Package theme workflow (`.github/workflows/package.yml`), after the image scripts have run. The Images workflow (`.github/workflows/images.yml`) runs `bin/fetch-commons-images.py` and `bin/convert-images.py` on every pull request and commits any change, so images are always AVIF and the Commons swaps are made without anyone running them. To run them before each local commit, run `sh bin/install-hooks.sh` once. The Content checks workflow (`.github/workflows/checks.yml`) runs `bin/check-content.py` on every pull request: it refuses a Glossary slug with a collision suffix (`-2`), a dangling link between entries or to an article, an article whose footnotes do not match its Notes list, and JSON that does not parse.
   The working notes for coding agents, `.claude/CLAUDE.md` and `.claude/FARUQI.md`, stay out of the zip and out of `git archive`. On a production server the theme deletes `.claude` and `.git` with the other development files (see Security); a local or development environment, or `BOI_KEEP_DEV_FILES`, keeps them.
3. On activation, or on the first page load after an update, the theme creates its votes table and populates the site: the sections, the front page, the Reflections index, the standing pages, the menus and the 262 articles. Featured images are copied into the media library three at a time as pages load; until then the bundled copies are shown. In-text images are always served from the theme's `assets/images/inline/`.
4. Configure under Appearance, Theme Options.

### Sites with an overlapping plugin

The theme detects Unlist Posts & Pages, Pretty Search Permalinks, WPS Hide Login, Reading Progress Bar and WP TOC. While one of them is active, the theme's own feature that does the same work stands aside. Deactivate the plugin, and the theme takes over, importing the plugin's saved settings. The custom login address still needs switching on in the Access tab.

## Performance and mobile

`boi_preload_fonts()` (`inc/front.php`, `wp_head` priority 1) preloads Ysabeau Office, EB Garamond Regular and Platypi, the three files every page paints first, so the header menu does not change height when its font arrives. The paths mirror `theme.json`. `assets/js/nav-state.js` (footer, deferred) mirrors the core menu overlay state into `aria-expanded` on the menu button. The mobile-first audit of 1.114.0, with its findings and open items, is in `docs/UPGRADING.md`.

From a PageSpeed report on the front page (mobile, 2026-12-01, performance 62), 1.166.0 changed these:

- **Caching and compression.** A third `.htaccess` section (below) compresses text responses and gives images, fonts and the versioned CSS and JavaScript a year in the browser cache. The report found neither.
- **Images.** WordPress makes AVIF renditions at quality 50 (`boi_avif_quality()`, filter `boi_avif_quality`). A 768-wide card had weighed about 210 KB. The featured images already in the library are rendered again once, four at a time by WP-Cron (`boi_regenerate_subsizes()`), which also adds the `boi-lead` size to them. The mobile hero uses the 768 rendition. The card grids give their images a `sizes` hint of their real width (`boi_card_image_sizes()`), and the first card no longer takes `fetchpriority="high"` from the hero.
- **Fonts.** The Latin text fonts are subset to Latin with its extensions, Greek and punctuation (`bin/subset-fonts.sh`), 1.60 MB to 1.19 MB in all. The Arabic fonts are unchanged.
- **Reading progress bar.** Its stylesheet loads after first paint.
- **`/llms.txt`.** It is served from the database (`inc/llms.php`), where it had timed out on a full 404 page.

The desktop report of the same day (performance 83) still showed 1.161.0 on the live site, so most of its items are the ones above. Two were new, and 1.168.0 changed them:

- **Card images on desktop.** The `sizes` hint now follows the grid's columns (`boi_card_image_sizes()`). A desktop card image is about 250 pixels wide, and the old hint of 600 pixels had it fetch the 768 rendition; it now takes the 300 one.
- **Transitions at load.** When `assets/js/deferred-styles.js` switches on the footer and the other held-back stylesheets, the root carries `boi-styles-loading` until they have applied, and `listicle.css` holds every transition while it does. The colours those sheets set had animated in on 32 elements.

`listicle.css` (41 KB) still blocks the first paint on the front page, where the report counts 32 KB of it as unused. The header and footer use its rules, so splitting it is left for a later release.

The rest of that report is outside the theme: Google Tag Manager and Google News `publisher.js` (Site Kit and the News plugin), core's navigation block stylesheet, and the server's 670 ms first byte.

The reports of 2026-12-13 (1.210.0 live) scored performance 94 on mobile and 93 on desktop, with accessibility and SEO at 100. A GTmetrix report of the same day (performance 79, structure 94) found the hero backgrounds loading the original uploads on wide screens: 80 KB for an AVIF and 475 KB for an older JPEG. From these reports, 1.212.0 drops WordPress's emoji script (`boi_remove_emoji_script()` in `inc/front.php`) and serves the hero the largest AVIF rendition up to 1536 pixels (`boi_hero_rendition()`). At the owner's rule of the same day, AVIF is the only format for JPEG pictures in the media library (`inc/avif-only.php`): a JPEG upload is converted to AVIF before its attachment is made, and each JPEG attachment already there is converted in place by WP-Cron, four a minute, with its sizes made again in AVIF and every JPEG file deleted. The rest is outside the theme or already done:

- **HTTP/1.1.** The server answers in HTTP/1.1, which the report puts at about a second on mobile, since a browser then fetches six files at a time. HTTP/2 is a host setting (Apache `mod_http2`, or a proxy such as Cloudflare in front).
- **Ads and tags.** AdSense, Funding Choices, Google Tag Manager and Google News `publisher.js` make up the unused JavaScript, the short cache lifetimes, the long main-thread tasks and the one console error (`lidar.js`).
- **Fonts.** The font files are already Latin subsets; subsetting them again saves under 5 per cent.
- **Server response.** GTmetrix timed the first byte at 672 to 903 ms, about half of the largest paint. A page cache on the server (the host's, or a plugin such as WP Super Cache) brings that well down.
- **`/llms.txt`.** It answers in under a second from the database; the report's timeout did not repeat.

## Authoring a listicle

Insert the **Listicle starter** pattern, or add a `Listicle` block and fill its entries. Each entry takes a title, an optional image, an optional objection stated in the objector's terms, an optional outbound link, and free block content for the answer. Assign the article to a section.

## File layout

```
bestofislam/
├── style.css            Theme header (Version)
├── functions.php        BOI_VERSION, the file list, the upload guard, asset loading
├── theme.json           Palette, typography, spacing and listicle tokens
├── screenshot.png       1200 by 900 theme screenshot
├── readme.txt           For site owners (served: the Theme Options footer links it)
├── CHANGELOG.md         History (served: the Theme Options footer links it)
├── README.md            This file (refused by .htaccess)
├── .htaccess            Refuses dot entries, theme PHP, the dev folders and Markdown
├── .gitattributes       export-ignore list for the release zip
├── inc/                 One file per concern, loaded in this order by functions.php:
│                        util, taxonomy, blocks, schema, voting, settings,
│                        setup, schedule, content-sync, appearance, reflections, search, sections,
│                        seo, icons, features, lead-list, contact, front, inline-images,
│                        images, avif-only, questions, reading, anatomy, endmark, abstract, basmala,
│                        structured-data,
│                        schema-graph, social-meta, rank-math, unlist,
│                        search-permalinks, reading-progress, login,
│                        login-screen, favicon,
│                        glossary, glossary-links, renamed-slugs, slugs,
│                        rank-math-redirects, error-pages,
│                        error-page-static, lock, dev-files, llms,
│                        security-headers, security. Loaded by those:
│                        maintenance (first, the upload guard),
│                        contextual-links, glossary-data, security-detector
├── inc/data/            network-links.json (the shared phrase map),
│                        seed.json (topics, categories, tags, 262 articles,
│                        8 pages), questions.json (45), image-credits.json,
│                        abstracts.json (slug to abstract),
│                        schema-entities.json, supersedes.json (old slug to new,
│                        ships empty), seed-manifest.json (the checksums the
│                        content sync trusts). Read, never executed
├── inc/glossary-data/   a.json to z.json: the 818 Glossary entries
├── inc/*.json           images-data.json, glossary-images.json, related-articles.json
├── content/             The 271 seeded articles as block markup, one JSON file each
├── blocks/              abstract, entry, listicle, theme-toggle: block.json and editor scripts
├── templates/           404, archive, front-page, home, page, page-glossary,
│                        search, single, single-listicle, tag, taxonomy-listicle-topic
├── parts/               header, footer
├── patterns/            Listicle starter, Brand lockup, Follow icons, Questions readers ask (FAQ)
├── styles/              Best of Islam, Best of Islam Night
├── assets/css/          One file per concern (front, listicle, glossary, security ...)
├── assets/js/           One file per concern (theme-toggle, voting, questions ...)
├── assets/fonts/        Platypi, Vollkorn, Ysabeau Office, EB Garamond; scripts/ with its README
├── assets/icons/        45 SVG icons and their licence
├── assets/images/       mark.svg, mark-solid.svg, logo-512.png; featured/ and inline/ (AVIF)
├── errors/              Static 403, 500, 502, 503, 504 pages for a site at the domain root
├── bin/                 audit-quality.py, build-error-pages.php, build-related.py, check-content.py, check-voice.py,
│                        commons-api.py, convert-images.py, fetch-commons-images.py,
│                        fetch-stock-images.py, make-original-graphics.py,
│                        install-hooks.sh, seed-manifest.php, subset-fonts.sh, tbe-verse-map.py; the data files
│                        stock-images.json, commons-swaps.json and
│                        glossary-name-baseline.json (own .htaccess; export-ignored)
├── tests/               Command-line self-tests (own .htaccess; export-ignored)
├── docs/                SSOT, UPGRADING (with the content review lists), CREDITS,
│                        SEO (own .htaccess)
├── .github/workflows/   checks.yml, images.yml, package.yml
└── .claude/             Notes for contributors (export-ignored, refused, removed on a live site)
```

No build step is required. Editor scripts use `wp.element.createElement` directly, without JSX.

## Boot sequence

1. `functions.php` defines `BOI_VERSION`, `BOI_DIR` and `BOI_URI`, then hands the full file list (`$boi_need`) to `inc/maintenance.php`.
2. If any file is missing, nothing else loads. Visitors get a 503 page with `Retry-After: 120` and noindex; the admin stays up with a notice naming the missing files. The exception is `inc/maintenance.php` itself: while it is missing, `functions.php` checks the other files and, if one is absent, returns without the 503 page or the notice. The files load inside `try`, so a half-written file (a `ParseError`) gives the same page. The log gets one line per problem every ten minutes. The login screen, AJAX, cron and the command line go on without the page.
3. The `inc/` files load in the order shown above. Each adds its own hooks.
4. On `init` (priority 99) the first request of a new version runs the dev-file clean-up and the `.htaccess` sync, each under the lock in `inc/lock.php`.

## Hooks and filters

The theme's own filters:

| Filter | Effect |
|---|---|
| `boi_author_same_as` | Profile addresses in the author's `sameAs` |
| `boi_avif_quality` | Quality of the AVIF renditions WordPress makes of an upload (default 50) |
| `boi_card_image_sizes` | The `sizes` hint for card images in the query grids (default `(max-width: 600px) calc(100vw - 4.5rem), (max-width: 900px) calc(50vw - 3rem), (max-width: 1280px) calc(33vw - 2.5rem), 270px`) |
| `boi_cl_guards`, `boi_cl_post_types` | Longer names never linked, so a shorter phrase inside them is not taken ("Ismail al Faruqi"); the post types that get contextual links |
| `boi_contextual_links_enabled`, `boi_contextual_links_map` | Switch contextual links off for one post; change the phrase map |
| `boi_deferred_style_handles` | Styles loaded after first paint |
| `boi_dev_paths` | The names, at the top of the theme folder, that the live-server clean-up removes (default: every dot entry but `.htaccess`, `.user.ini` and `.well-known`, and `tools`, `tests`, `bin` and `dist`) |
| `boi_subsizes_batch` | Featured images rendered again per WP-Cron run after the AVIF quality changes (default 4) |
| `boi_dev_files_renew_every` | Seconds between renewals of the clean-up lease while it works (default 60) |
| `boi_front_title_focus` | The front page title's focus phrase (default "Objections to Islam, answered") |
| `boi_gl_always`, `boi_gl_max`, `boi_gl_stoplist`, `boi_glossary_read_more_max` | Glossary: entries linked at first mention whatever the budget, the link budget, words never linked, and the Read more count on an entry (6) |
| `boi_gl_no_epithet` | Glossary: names that link without the honorific epithet, because in an article they usually carry the Christian sense (the Holy Spirit, the Paraclete) |
| `boi_image_sitemap` | False turns `/sitemap-images.xml` off. Rank Math, or a site hidden from search engines, turns it off anyway |
| `boi_renamed_paths` | Old addresses and the articles they now live at; handed to Rank Math as 301 rules |
| `boi_theme_redirect_rules` | The 301 rules the theme hands to Rank Math's Redirections module (renamed, dated and superseded addresses). The theme itself sends no redirect |
| `boi_slug_stop_words` | Small words dropped first when a slug over 60 characters is shortened |
| `boi_seed_renames` | Seeded article slugs that changed, old to current |
| `boi_supersedes` | Pairs of an old seeded article and the new one that replaces it, added to `inc/data/supersedes.json`. While the new article is published, the old one is untouched and the sync's guards pass, the content sync hides and trashes the old one, and Rank Math answers its address with a 301 |
| `boi_sync_replace_edited` | Whether the content sync replaces edited seeded articles with the bundled text. Defaults to the Content tab's Replace edited articles switch |
| `boi_glossary_retired_slugs` | Glossary entry slugs that changed or merged, old to current |
| `boi_schema_nodes` | The nodes of the page graph. `inc/anatomy.php` uses it to add an `FAQPage` node for an article with FAQ-style Details blocks and to add `.boi-answer` to `speakable` |
| `boi_sec_rest_allow` | REST route prefixes that may write with non-cookie authentication, for example `/jetpack/` |
| `boi_security_headers` | The front-end security headers |
| `boi_title_max_length` | The title tag limit |
| `boi_unlist_enabled` | Switch the unlist feature off |

`grep -n "add_action\|add_filter" functions.php inc/*.php` lists every hook the theme uses. The ones a host meets most:

| Hook | Callback | Purpose |
|---|---|---|
| `init` (99) | `boi_remove_dev_files_front`, `boi_sec_sync_htaccess_once` | Clean-up and `.htaccess` sync on the first request of a version |
| `admin_init` | `boi_remove_dev_files`, `boi_sec_sync_htaccess` | The same from the admin, the sync at most hourly |
| `switch_theme` | `boi_sec_remove_htaccess`, `boi_error_remove` | Takes the `.htaccess` sections and the theme's drop-ins out |
| `send_headers` | `boi_send_security_headers` | Security headers |

## Constants

Set these in `wp-config.php`. Each is optional.

| Constant | Effect |
|---|---|
| `BOI_SECURITY_LOCK` | `false` lifts the three Security locks (XML-RPC, application passwords, REST writes) without changing the options |
| `BOI_HIDE_LOGIN` | `false` switches the private login address off |
| `BOI_KEEP_DEV_FILES` | `true` keeps the development files on a live server, and the hourly clean-up event is not scheduled |
| `BOI_BLOCK_DIRECT_FILES` | `false` leaves the "Best of Islam: block direct file access" section out of `.htaccess` |
| `BOI_BROWSER_CACHING` | `false` leaves the "Best of Islam: caching and compression" section out of `.htaccess` |
| `BOI_SPAM_THRESHOLD` | Spam score at which a post is held (default 3) |
| `BOI_DISABLE_CONTENT_SYNC` | `true` stops the content sync: no updates, removals or hiding of seeded articles, and no superseded-article rules for Rank Math. The Content tab says so |
| `WP_ENVIRONMENT_TYPE` | `local` or `development` keeps the development files |

Fixed in code: `BOI_VERSION`, `BOI_DIR`, `BOI_URI`, `BOI_OPTION_KEY` (`boi_settings`), `BOI_GLOSSARY_VERSION` (37), `BOI_TERMS_VERSION` (4), `BOI_UNLISTED_OPTION` (`boi_unlisted`), `BOI_CL_OPTION` (`boi_cl`), `BOI_ERR_MARKER`, `BOI_STATIC_ERRORS` (`bestofislam-errors`), `BOI_SEC_FILES_MARKER`, and the `BOI_SEC_*` option names.

## Security

- Upload guard: see the boot sequence. A theme caught half uploaded answers 503, never a fatal error.
- REST users: visitors who are not logged in get no `/wp/v2/users` routes (404), and `?author=N` gives them a 404 (`boi_sec_hide_user_routes()`, `boi_sec_block_author_query()`).
- XML-RPC is off while "Turn off XML-RPC" is on (the default), and a correct password sent through it is refused even when it is back on.
- The theme folder's `.htaccess` refuses every dot entry but `.well-known`, every theme PHP file, the `tools`, `tests`, `bin`, `docs` and `dist` folders, and every Markdown file but `CHANGELOG.md`. It works with mod_alias or with mod_rewrite (`RewriteOptions Inherit`). With neither, `FilesMatch` still refuses dot files, PHP and Markdown by name, and on Apache 2.4 an `<If>` refuses dot folders; the folders are then covered by their own deny file (`tests/`, `bin/` and `docs/`) or by the live-server clean-up (`tools/` and `dist/`).
- The live-server clean-up (`inc/dev-files.php`) runs on the first request of any kind after the theme version changes. It deletes every dot file and folder at the top of the theme folder except `.htaccess`, `.user.ini` and `.well-known`, and the `tools`, `tests`, `bin` and `dist` folders; `docs`, the data and the code stay. Read-only files are made writable first, and a symlink is removed without being followed.
  - One request runs it, under a lease in the option `boi_dev_files_lock` (`inc/lock.php`): an `INSERT IGNORE` takes a free lease, a lease left unrenewed for five minutes is taken over with one compare-and-set `UPDATE`, and a `DELETE` that matches the holder's token releases it. The holder renews it at most once a minute, and after taking it re-reads the recorded version from the database and stops if another request has finished.
  - The version goes into `boi_dev_files_removed` only when nothing is left. A file PHP cannot remove leaves the version unrecorded and the lease held, so the next try comes five minutes later, and the PHP error log gets one line a day (`boi_dev_files_logged`) with the number of files to delete by FTP.
  - The WP-Cron event `boi_dev_files_hourly`, scheduled on `init` and cleared on `switch_theme`, looks again every hour, because an upload can bring `.git` back. With no development entry it does nothing; with one, it forgets the recorded version and runs the same clean-up. It needs WP-Cron: a host with `DISABLE_WP_CRON` must call `wp-cron.php` from a server cron at least hourly.
  - A local or development site (`wp_get_environment_type()`), or `BOI_KEEP_DEV_FILES`, keeps everything and schedules no event.

### Root .htaccess sections

On Apache the theme keeps three sections in the site's `.htaccess`, through `insert_with_markers()`, and removes them on a theme switch. The Security tab says when the file cannot be written.

```
# BEGIN Block xmlrpc.php
<Files xmlrpc.php>
<IfModule mod_authz_core.c>
Require all denied
</IfModule>
<IfModule !mod_authz_core.c>
Order Deny,Allow
Deny from all
</IfModule>
</Files>
# END Block xmlrpc.php
```

The xmlrpc section follows the "Turn off XML-RPC" switch. Other themes that write the same block use the same marker, so it is never written twice.

The direct-file section, for a site at the domain root with WordPress in the same folder:

```
# BEGIN Best of Islam: block direct file access
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule (^|/)\.(git|claude) - [F]
RewriteRule ^wp-includes/(?!(js/tinymce/wp-tinymce|ms-files)\.php$).+\.php(/|$) - [F]
RewriteRule ^wp-admin/includes/.+\.php(/|$) - [F]
RewriteRule ^(wp-config\.php|wp-settings\.php|wp-config-sample\.php|wp-admin/install\.php|readme\.html|license\.txt)(/|$) - [F]
RewriteRule ^wp-content/themes/.+\.php(/|$) - [F]
RewriteRule ^wp-content/themes/bestofislam/(tools|tests|bin|docs|dist|\.vscode|\.idea|\.editorconfig|\.DS_Store)(/|$) - [F]
</IfModule>
# END Best of Islam: block direct file access
```

The rules carry the site's own folder prefixes, and add a `wp-config.php` rule for the folder above WordPress when WordPress sits in a subfolder. `BOI_BLOCK_DIRECT_FILES` false leaves the section out.

The caching section (1.166.0) compresses HTML, CSS, JavaScript, JSON, XML and SVG with `mod_deflate`. Through `mod_expires` and `mod_headers` it gives images, `woff2` fonts, CSS and JavaScript a year in the browser cache. Pages get no lifetime. Each block applies only where its module is loaded. `BOI_BROWSER_CACHING` false leaves the section out, for a host whose cache or CDN sets these headers already.

```
# BEGIN Best of Islam: caching and compression
<IfModule mod_deflate.c>
AddOutputFilterByType DEFLATE text/html text/plain text/css text/xml text/javascript application/javascript application/json application/ld+json application/xml application/rss+xml application/atom+xml image/svg+xml
</IfModule>
<IfModule mod_expires.c>
ExpiresActive On
ExpiresByType image/avif "access plus 1 year"
(and the same for webp, jpeg, png, gif, svg+xml, x-icon, font/woff2, text/css, text/javascript and application/javascript)
</IfModule>
<IfModule mod_headers.c>
<FilesMatch "\.(avif|webp|jpe?g|png|gif|svg|ico|woff2|css|js)$">
Header set Cache-Control "public, max-age=31536000"
</FilesMatch>
</IfModule>
# END Best of Islam: caching and compression
```

### Nginx

Nginx ignores `.htaccess`, so none of the sections is written and the theme folder's own file does nothing. The PHP side still works: the locks, the upload guard, the clean-up and the security headers. Put the equivalent rules in the server block, ahead of the `location ~ \.php$` block, since Nginx uses the first regular expression that matches:

```
location ~ /\.(?!well-known/) { deny all; }
location = /xmlrpc.php { deny all; }
location ~ ^/wp-includes/(?!(js/tinymce/wp-tinymce|ms-files)\.php$).+\.php { deny all; }
location ~ ^/wp-admin/includes/.+\.php { deny all; }
location ~ (^|/)wp-config\.php$ { deny all; }
location ~ ^/(wp-settings|wp-config-sample)\.php { deny all; }
location ~ ^/(wp-admin/install\.php|readme\.html|license\.txt) { deny all; }
location ~ ^/wp-content/themes/.+\.php { deny all; }
location ~ ^/wp-content/themes/bestofislam[^/]*/(tools|tests|bin|docs|dist)/ { deny all; }
location ~* ^/wp-content/themes/bestofislam[^/]*/(?!changelog\.md$).+\.md$ { deny all; }
location ~* \.(avif|webp|jpe?g|png|gif|svg|ico|woff2|css|js)$ { expires 1y; add_header Cache-Control "public, max-age=31536000"; }
error_page 403 /wp-content/bestofislam-errors/403.html;
error_page 500 /wp-content/bestofislam-errors/500.html;
error_page 502 /wp-content/bestofislam-errors/502.html;
error_page 503 /wp-content/bestofislam-errors/503.html;
error_page 504 /wp-content/bestofislam-errors/504.html;
```

The `bestofislam[^/]*` in the theme lines also covers the `bestofislam-new` and `bestofislam-old` folders of an FTP update, whose Markdown files and development folders Nginx would otherwise serve while they sit beside the live folder. Put these lines in place before the first FTP update.

Nginx serves `error_page` for PHP's own 500 and 503 answers only with `fastcgi_intercept_errors on;` in the FastCGI location; without it those answers reach visitors as PHP sent them. Jetpack needs XML-RPC: leave out the `xmlrpc.php` line and also switch "Turn off XML-RPC" off on the Security tab, since the theme refuses XML-RPC in PHP too. Where the client logs in to XML-RPC, with a password or any other credential, switch the REST lock off as well, since `boi_sec_refuse_remote_password()` refuses every XML-RPC login while either switch is on. These rules do not follow the Security switches or `BOI_SECURITY_LOCK`: to let XML-RPC through, take the `xmlrpc.php` line out by hand as well. The `wp-config.php` rule matches at any depth, so it also covers a `wp-config.php` in the folder above a WordPress that lives in a subfolder. Prefix the other paths when WordPress lives in a subfolder. For compression, `gzip on;` with `gzip_types text/css application/javascript application/json image/svg+xml;` in the `http` block (HTML is compressed by default once gzip is on). The `expires` line has to sit where it does not shadow a `location` that already serves those files.

## Error pages

The Errors and Server errors entries under Settings above describe the drop-ins (`maintenance.php` and `db-error.php` at 503 with `Retry-After: 300`, `php-error.php` at 500), the static pages and the per-site copies in `wp-content/bestofislam-errors/`. Build the copies for a root site with `php bin/build-error-pages.php`. Every page carries the 32px icon as a `data:` link (`boi_error_page_icon()`), so the tab icon needs no path.

## Multisite

Settings, seeded content, votes and the Security records are per site. On a network:

- The drop-ins and the static copies are shared by every site. The admin-page repair (`boi_error_maybe_sync()`) and the Install error pages button run on the main site only. Activating the theme or saving Theme Options on any site runs `boi_error_sync()`, which has no network guard, so a subsite can rewrite the shared files with its own name and address, or remove them if its settings turn the error pages off. A theme switch never removes them, since another site may still use them.
- The private login address is unavailable.
- The lock in `inc/lock.php` lives in the main site's options table, so every site that runs the theme shares one lock, as they share the theme files and `.htaccess`.
- A theme switch on any site removes the two root `.htaccess` sections until another site's next sync writes them back.

## Build, test and release

```
set -e                                               # stop at the first failure
for t in tests/*.php; do php "$t" || exit 1; done   # every self-test; WordPress is stubbed
python3 bin/check-content.py                         # Glossary, links, footnotes, JSON, images (D73)
python3 bin/audit-quality.py                         # content quality audit of every article (D85)
python3 bin/tbe-verse-map.py /path/to/TBE            # rebuild tests/tbe-verses.json from the Bible site's source (D86)
php bin/build-error-pages.php                        # rebuild errors/*.html
python3 bin/build-related.py                         # rebuild inc/related-articles.json
python3 bin/convert-images.py                        # every image to AVIF
python3 bin/commons-api.py info "File:Name.jpg"      # a Commons file's licence and author
sh bin/install-hooks.sh                              # run the image scripts before each commit
git archive --format=zip --prefix=bestofislam/ -o bestofislam-1.224.0.zip HEAD   # the committed files: commit the release first
```

Every PHP script in `tests/` and `bin/` exits unless PHP runs it from the command line. CI runs `checks.yml` (content checks and PHP syntax), `images.yml` (Commons swaps and AVIF conversion, committed back) and `package.yml` on GitHub. The release zip is the one `package.yml` builds: it copies the checkout with `rsync`, leaving out `.git`, `.github`, `.githooks`, `/.claude`, `/.gitattributes`, `/.gitignore`, `/.editorconfig`, `bin`, `tests` and `dist`, then zips `dist/bestofislam`. The `git archive` line above gives the same files for a clean checkout, since `.gitattributes` export-ignores the same paths. `.gitattributes` keeps `.github`, `.githooks`, `.gitattributes`, `.gitignore`, `.editorconfig`, `bin`, `tests` and `.claude` out of the zip.

Deploy through the dashboard (Upload Theme, "Replace active with uploaded") or by FTP: show hidden files, upload to a temporary folder, then rename the old folder away and the new one into place, one straight after the other. The upload guard lives in `functions.php`, so it cannot cover a missing or half-written `functions.php`, or the moment between the two renames. Load one admin page afterwards.
