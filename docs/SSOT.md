# Single Source of Truth

Authoritative record of architectural decisions for the Best of Islam child
theme. Amend this file whenever a decision here is superseded.

## 1.226.0 editorial decisions

An article opens with the evidence or question that makes its argument distinct. Its card ends with a specific invitation, within the existing 150-character limit. The voice check compares closing sentences. The Display tab still controls the front-page choices. Without a usable selection, `boi_front_picks()` supplies three investigations with public reserves. Entry count no longer determines prominence.

The review inventory counts checks recorded against each URL in the citation log. It distinguishes a dedicated source field, a reference embedded in an explanation and a claim checked against a passage. Each article and definition still requires an editorial decision before approval.

Only a current, public, correctly synced destination can replace an old glossary spelling. Rank Math owns the redirects. The Site Kit AdSense filters in `inc/site-kit.php` can withhold a tag and leave existing exclusions intact. They never insert one or change indexing.

## Scope

bestofislam.org, a listicle publication. Distinct from bestofislam.com, which
runs a separate theme.

## Fixed facts

| Fact | Value |
|---|---|
| Site | bestofislam.org |
| Theme name and folder | Best of Islam, `bestofislam` (lower case on the server) |
| Parent | Twenty Twenty-Five 1.5 or later (`Template: twentytwentyfive`) |
| Licence | GNU GPL v3 or later (`style.css`, `readme.txt`, the full text in `LICENSE`) |
| Version | 1.226.0, in `style.css`, `functions.php` (`BOI_VERSION`), `readme.txt` (Stable tag and changelog) and `CHANGELOG.md` |
| Requires | WordPress 6.7, PHP 8.4; tested on WordPress 7.1 |
| Author for schema | Mohd Elfie Nieshaem Juferi (`style.css` Author, the `#author` Person) |
| Text domain | `bestofislam` |
| Settings | One option, `boi_settings` (`BOI_OPTION_KEY`); nine tabs under Appearance, Theme Options (`themes.php?page=boi-settings`): Display, Schema, Voting, Content, Search engines, Access, Security, Images, Errors. Contextual Links has its own screen (`boi_cl`) with Domains, Phrases and Rules |
| Seeded content | 8 sections, 23 categories, 164 tags (lowercase names), 271 articles (`inc/data/seed.json`, `content/`), 8 pages, 45 questions (14 on the front page), 818 Glossary entries (`inc/glossary-data/`) |
| Data versions | `BOI_GLOSSARY_VERSION` 39, `BOI_TERMS_VERSION` 4 |
| Votes table | `{prefix}_boi_votes` |
| Root `.htaccess` markers | `Block xmlrpc.php` (shared marker) and `Best of Islam: block direct file access` (`BOI_SEC_FILES_MARKER`) |
| Drop-in marker | `Best of Islam error drop-in` (`BOI_ERR_MARKER`); static copies in `wp-content/bestofislam-errors/` |
| wp-config switches | `BOI_SECURITY_LOCK`, `BOI_HIDE_LOGIN`, `BOI_KEEP_DEV_FILES`, `BOI_BLOCK_DIRECT_FILES`, `BOI_BROWSER_CACHING` (README, Constants) |
| Served documents | `readme.txt` and `CHANGELOG.md`, which the Theme Options footer links. On Apache every other Markdown file is refused by the theme `.htaccess`; on Nginx only if the host adds the rules in the README. `docs/` stays on a live server since 1.128.0, refused there by the theme `.htaccess` (D52). `docs/evidence/` holds the evidence file for an article, added at the owner's request (1.202.0); it is in the public repository and the theme archive, and refused on the live site |
| Release zip | Built by `.github/workflows/package.yml` (`rsync` with exclusions, then `zip`); a local `git archive` of a clean checkout gives the same files, since `.gitattributes` export-ignores `.github`, `.githooks`, `.gitattributes`, `.gitignore`, `.editorconfig`, `bin`, `tests` and `/.claude` |

These names are public identifiers. Renaming one is a breaking change and needs an upgrade note.

## Contributor rules

- Read `.claude/FARUQI.md` first. Every article, label and design choice answers to it.
- Titles read `<page> | Best of Islam` and stay under 60 characters (D47, `boi_title_max_length()`, 59). Meta descriptions stay within 130 characters.
- English prose follows the anti-AI writing style: no contractions (D34), no em dashes, no banned words, no negative parallelisms, short paragraphs.
- Credit the compilers of material in `docs/CREDITS.md` only. Articles cite the verse, hadith, tafsir entry, manuscript or work itself. Public critics of Islam may be named and confronted directly where the article answers a claim they made, quoting them exactly with a source (owner's rule of 2026-11-27, `.claude/VOICE.md` section 1); their private lives, and private individuals, stay out, except that published court findings on such a critic's own credibility and his handling of money given for his work may be quoted exactly and stated fairly (owner's decision of 2026-11-27, the article `sam-shamoun-under-oath`). Named scholars of record, such as classical authorities and academic writers of reference works, stay.
- Articles never concede the critic's argument. Each answer meets the critic with the strongest case the sources support, and a claim the sources cannot support is left out (owner, 2026-11-20).
- The site's links to other sites are cross-links. Public text never calls those sites related, sister sites or a network.
- Images come from Wikimedia Commons first (D48), then Pexels and Pixabay, are AVIF, are credited, and never depict a prophet (D30).
- A release updates the version in every place listed above, adds a `CHANGELOG.md` entry and its short form in `readme.txt`, adds a note to `docs/UPGRADING.md` when the owner must act, and passes every test in `tests/` and `bin/check-content.py`.

## Decisions

### D1. Everything ships in the child theme

No companion plugin. Directed by the site owner. The consequence is that the
taxonomy, blocks, and votes table are bound to this theme; switching themes
would orphan taxonomy terms and leave block markup unrendered. Mitigation: each
concern lives in a self-contained file under `inc/` that could be moved into a
plugin without modification.

### D2. Blocks rather than a custom post type

Entries live in `post_content` as nested blocks. This keeps content portable,
visible in the editor canvas, and free of meta-box repeaters. Any ordinary post
may become a listicle.

### D3. Server-side rendering for both blocks

`save()` emits inner block content only. Rank numbers, vote tallies, and the
configured image size are resolved at render time, so reordering entries or
changing settings requires no post re-save.

### D4. Schema derived from parsed blocks

`inc/schema.php` walks `parse_blocks()` output rather than reading duplicated
meta. Structured data therefore cannot diverge from visible content.

### D5. Colour configuration through theme.json

Listicle tokens are declared under `settings.custom.listicle` and consumed as
`--wp--custom--listicle--*` custom properties. Recolouring happens through the
Site Editor and style variations. The settings screen deliberately carries no
colour picker.

### D6. Votes in a dedicated table

`{prefix}_boi_votes`, with a unique key on `(post_id, entry_id, voter_hash)`.
Post meta was rejected because a popular list would bloat the meta table and
slow every query touching the post. Tallies are cached in transients for one
hour and invalidated on write.

### D7. Public voting, rate limited

Default is public voting, one vote per entry per visitor hash, capped at ten
votes per ten minutes. A logged-in-only switch is available if coordinated
voting appears. The visitor hash combines address and user agent with
`wp_salt()`; for authenticated users it is derived from the user identifier.

### D8. No build step

Editor scripts are written against `wp.element.createElement` and loaded
directly through `block.json`. No npm toolchain, no compiled bundle.

### D9. Distinct identity from bestofislam.com

The .org property carries its own visual identity. It inherits one constraint
from the .com theme: the chrome must not read as overtly Islamic at first
glance, so religious typography appears only where the content calls for it.
Typography is Platypi for display and EB Garamond for running text (Ysabeau Office remains for labels and interface text), all bundled
from the parent theme's font set as variable woff2. The wordmark is a third
face, Vollkorn at 800, set lowercase and tightened, so the site name reads as a
mark rather than as a heading that happens to sit in the header. It is
typeset rather than drawn, which remains the honest limit of the current
identity.

The palette is navy, azure and gold over white, taken from the Bismika
Allahuma property. The earlier paper and terracotta scheme was dropped because
it read as a house habit across the group rather than as an identity for this
site. Only the colour crosses over: the gradients, bevels, mosque silhouette
and masthead calligraphy of that design stay behind, the last two because they
would breach the chrome constraint above.

Gold fails contrast against white at text sizes, so it is confined to rules,
borders and fills.

Corners are rounded on a four-step token scale in `settings.custom.radius`
(6px, 10px, 16px, pill). Entries are filled cards rather than rule-separated
rows.

### D10. Content model serves apologetics, not product review

The site publishes argumentative listicles. Three consequences follow. Star
ratings are removed, since a rating communicates nothing about a proposition
and `Review` markup on one risks a structured-data penalty. Voting defaults to
off, since a public tally on a contested argument invites organised voting and
reads as a verdict. Each entry carries an optional objection field, rendered
before the response, so the claim-then-answer rhythm is visible on the page.

### D11. Script fonts are range-scoped and unbundled

Six faces covering Arabic, Hebrew, Greek, Syriac, and Akkadian are declared in
`assets/css/scripts.css` under `unicode-range`, so a page without those glyphs
downloads nothing. Noto Naskh Arabic ships with the theme (SIL Open Font Licence
allows it) and sets the Glossary's Arabic. KFGQPC HAFS Uthmanic Script ships
as a woff2 conversion of the original TTF, not subset, and sets Quranic verses only (`.boi-script-quran`,
`.boi-glossary__ar--quran`, through `--boi-font-quran`); every theme of the
network uses it for Quranic verses and for nothing else. The other files are
not shipped, as licence terms put that on the site owner.
`assets/fonts/scripts/README.md` names each expected file.

The owner chose on 2026-10-26 to serve a WOFF2 conversion of the KFGQPC HAFS Uthmanic Script (107 KB, from 298 KB), accepting that the KFGQPC licence forbids modifying the font. The conversion is lossless for glyphs, cmap and OpenType layout; the digital signature (DSIG) is dropped.
Until 1.76.0 the theme shipped the TTF unconverted for that reason; from 1.76.1
it ships the WOFF2.

### D12. Population is idempotent and reversible by hand

`inc/setup.php` runs once on activation, guarded by the `boi_content_populated`
option, and may be re-run from the Content tab. Every creation step checks for
an existing object first, so a second run adds only what is missing. Listicles
are created as drafts rather than published, so nothing reaches the public site
before the author has written the responses.

### D13. Reader-facing dark mode overrides tokens, not stylesheets

The appearance toggle sets `data-theme` on the document element, and
`assets/css/theme-toggle.css` redefines the `--wp--preset--color--*` tokens
under that attribute. Overriding the presets rather than the listicle tokens
means every block on the page follows the switch. The dark values mirror the
Night style variation, so the reader-facing toggle and the editor-facing
variation produce the same palette. A pre-paint script in the head prevents the
light flash; it is inline by necessity, since an external file would load too
late.

### D14. Topics are sections, not subjects

Topic terms name a standing section of the publication rather than the subject
of one article. A term should be able to hold dozens of listicles over time.
Where a section grows large enough to justify subdivision, the taxonomy is
hierarchical and narrower terms nest beneath the section rather than sitting
beside it. The seed set reproduces the section scheme the Best of Islam
property has used since its earlier incarnation: Belief & Practices, Arts &
Culture, History, Science, The Muslim World and Islamophobia, with one
addition. Faith & Reason was added because argument and
rebuttal content serves a different reader and a different search intent from
explanatory content, and routing both into Belief & Practices blurred the
signal for each.

Three rules govern the taxonomy from here. The top level is capped at eight
terms, one row of four on each of two rows on the front page, since beyond that
the navigation wraps and each archive thins. Arts & Culture and Islamophobia
were promoted from children to sections so that each of the eight has its own
latest article. A post
takes exactly one section, because multiple assignment creates duplicate
archive paths for the same content. Child terms are created on evidence rather
than in advance, once a section holds roughly a dozen articles and a recurring
sub-theme is visible in the analytics. Creating children early produces empty
archives, which was the weakness of the earlier scheme.

### D15. Articles ship as files, not as PHP arrays

Finished prose lives in `/content/<slug>.json` as block markup under a
`content` key, and is read at seed time. Embedding articles in PHP string
literals makes both the code and the prose harder to revise, and it puts
editorial work behind a deployment. Files are stored as JSON rather than raw
`.html` for safer handling on disk. The loader resolves the slug through
`sanitize_file_name()` and returns an empty string when the file is absent or
malformed, in which case that post is skipped rather than created empty.

Seeded articles publish rather than draft, because they carry finished content.
Each declares its own slug so the URL is fixed by the theme.

### D16. The mark describes the format, not the subject

The logo is three rounded strokes of descending length inside a rounded frame:
the countdown list, drawn. It was chosen over two alternatives, an eightfold
geometric knot and a pointed arch, because both of those would sit equally well
on any site about Islam, and because both breach the chrome constraint in D9 by
signalling the subject before the content does. The descent mark signals the
format instead.

`mark.svg` takes `currentColor` for its frame and third stroke, so it reverses
on the navy band and holds on white without a second file. `mark-solid.svg`
carries fixed colours for the site icon and share cards, where inheritance is
unavailable.

### D17. The front page and the posts index are separate

The front page is a static page, so it can become a curated landing page
without disturbing anything. The posts index lives on its own page, titled Reflections, assigned
through `page_for_posts` and rendered by `templates/home.html`. Keeping the two
apart means the site always has one URL listing every article, whatever the
front page later becomes.

The first population sets the static front page. After that, Settings,
Reading decides: later runs repair a static front page whose page has gone,
and leave "Your latest posts" alone, and `templates/front-page.html` is used
only while a static front page is set (1.98.0).

### D18. Content type is derived, not declared

The site publishes two kinds of post. Listicles take the ranked format and are
reached through the section archives. Reflections are essays and shorter pieces
and are reached through the posts index.

The distinction is derived from the content: `save_post` checks for the
listicle block and writes `_boi_is_listicle` accordingly, and a `pre_get_posts`
filter excludes flagged posts from the home query. No custom post type, no
editorial checkbox, and no way for the classification to disagree with what the
post actually contains. A separate post type was rejected because it would split
the taxonomy, the feed and the archive logic for a distinction the content
already makes.

Section archives are deliberately unfiltered: a reader browsing History wants
both kinds.

### D19. Search results point at entries, not only at posts

The useful unit on this site is the entry. A reader searching for a specific
objection wants the entry that answers it, and a result that drops him at the
top of a 1,200-word article makes him find it himself.

`boi_matching_entries()` parses the post's blocks, tests each entry's title and
rendered body against the term, and returns up to three with their anchors. The
anchors come from `boi_entry_anchor()`, the same function the entry renderer
and the jump list use, so the three cannot disagree.

Relevance ordering is applied through `posts_orderby` rather than by
post-processing, so it survives pagination. Filters are read from the URL
rather than held in session, so a filtered search is linkable.

### D20. Breakpoints follow the content, and the numeral degrades rather than disappears

The header steps at 1300px, 781px and 600px. Six section links, the search
field and the toggle need about 1,200px beside the wordmark, so up to 1300px
the header takes two rows. Between 600 and 781px the links keep one row that
scrolls sideways, fading at the edge, because WordPress folds them into its
menu button only below 600px. Below 600px the menu button, search and toggle
share a row. Elsewhere, layout steps at 1024px, 781px and 600px; the lower two
match the parent's breakpoints so the child never disagrees with it.

The rank numeral is the element that decides the scale. At full width it is a
display figure in the margin. On a tablet the column narrows and the figure
shrinks. On a phone the column is dropped and the figure becomes a label above
the title, which keeps the reader's position visible inside a long entry. It is
never removed, because the numeral is the format.

Grids take a minimum column width, not a column count, so they reflow instead
of holding a fixed count into a narrow screen. Grid items align to the start
of their row, so opening one question never stretches its neighbour.

### D21. The identity ships in the base, not in a variation

Everything that defines how the site looks by default belongs in the child's
own `theme.json`: the palette, the base styles, the type assignments. A style
variation is an option a user selects, and shipping the identity there meant a
fresh activation inherited the parent's defaults and looked broken. The two
variations remain, and now differ from the base only where they are meant to.

The same reasoning applies to the header and footer. A block theme that relies
on the user assembling its chrome in the Site Editor has not shipped that
chrome. The child supplies both parts, overriding the parent's, so the band,
the wordmark and the toggle are present on activation.

### D22. Navigation ships in the parts, and the seed writes wp_navigation

Block themes resolve the navigation block against the `wp_navigation` post
type. Classic menus are invisible to it. The header and footer parts carry
their links as inner blocks, so the menu exists on activation with nothing to
select; the seed also creates a `wp_navigation` post so an editor who opens
the Site Editor finds the same menu there. Links are written as custom URLs
rather than object references, because the parts are files and cannot know
post or term identifiers in advance.

### D23. Nothing on the front page comes from page content

The front page is entirely template. Rendering page content beneath a
templated hero invites duplication the moment someone edits the page, which
is exactly what happened. The Home page exists only so WordPress has a static
front, and it is seeded empty.

### D24. The starter guide is implemented, not appended

The Google Search Engine Optimization Starter Guide governs the theme's
search-facing behaviour. Its practices are implemented in `inc/seo.php` and
the templates rather than left to a plugin: unique titles, a description per
page, breadcrumbs with structured data, search results kept out of the index,
robots directives, sitemap inclusion, a useful 404, one H1 per page with
entries as H2, and descriptive anchor text. The description tag yields to an
installed SEO plugin, because two descriptions on a page is worse than none.

Titles are sentence case throughout. A listicle title capitalises its first
word and proper nouns only.

### D25. Updates migrate; they do not wait for a reinstall

`boi_maybe_install()` runs on every version change. It creates the votes
table, then re-runs population if the site was populated before. Population
is idempotent, so it creates only what is missing, and `boi_migrate_seed()`
then corrects records an earlier seed left behind: term parents and
descriptions, and the title, excerpt and section of each seeded post. A seed
fix therefore reaches an existing site on the next update with no action from
the owner.

### D26. Two widths, and the chrome uses the wide one

The reading column is 46rem, wide enough for prose without lines running
long. The wide band is 76rem, and the header, footer, front-page grids,
archives and the featured lead all align to it. The parent's 645px column was
never meant to carry a site's chrome, and inheriting it was what made the
site feel confined.

### D27. The front page carries modules that do not depend on post count

Four articles cannot fill a front page, and the front page should not look
empty while the archive grows. Alongside the lead and the latest grid it
carries a mission band, section cards that describe each section and show
its latest piece, a Reflections strip that appears once essays exist, and a
Follow module. Each earns its place with no posts behind it, so the page
reads as a publication on day one rather than as a grid waiting to fill.

### D28. The secondary pages ship with content, and the contact form needs no plugin

About, FAQ, Contact, Sources and standards, and Privacy are seeded with real
prose rather than placeholders, because a site with an empty About page is
not launched. The contact form is native: nonce, honeypot, a per-address rate
limit, and `wp_mail()`. It stores nothing, which is what the Privacy page
promises, and it means one fewer plugin to keep updated.

### D29. The front page borrows the house rhythm from Abrahamic

The front page is a run of full-bleed bands, each with one job and a centred
head of label, title and subtitle, alternating white, tint and dark. The
pattern is taken from the Abrahamic theme, where fifteen such bands give a
long page room without monotony. Features borrowed from Kolofon, editor's
picks, an HTML sitemap and a print stylesheet, sit alongside. Every module
renders from live data and hides itself when it has nothing to show, so no
band can advertise content that does not exist.

The HTML sitemap (redesigned in 1.210.0 at the owner's request) opens with an
index of section cards and their article counts, then gives each section its
own band: name, count, description and a link to the section, and its
articles grouped by subcategory, numbered and in reading order, flowing
through two balanced columns. The summary above the index counts distinct
articles, so one filed under two sections is listed in both and counted
once. Its links are a list, so they sit flush left
in the text colour, and the page carries no contents box, drop cap or
preferred-source button.

### D30. Images are from free sources, are credited, and never depict a prophet

The original bundled images are taken from Wikimedia Commons and accepted only
when their own licence metadata reads public domain or CC0. Later articles use
photographs from Pexels and Pixabay, whose licences allow free use without
attribution; they are bundled with the theme and credited all the same. A file
is never assumed to be free, and every article carries one featured image and
two in its text, placed with the figure block. A second rule sits above the licence: no image depicts a prophet.
Articles about Jesus, Abraham, Moses or Muhammad are illustrated by
manuscripts, places and objects. Credit is shown beneath every image and
collected on the Sources page, although neither licence requires it, because
a site built on citing its sources should cite its pictures too.

One exception, the owner's decision of 2026-12-12: a photograph the owner holds
the rights to may be bundled with the licence "Used with permission", credited
to the photographer or institution the original publication names, with that
publication as its source. The first are the Timna and Tel Dan photographs in
`who-was-yahweh-archaeological-origins`, from the Haaretz reports the owner
supplied.

### D31. The site does not name itself as apologetics

Public copy never labels the site, its editor or its sections as
apologetics. The work speaks for itself: objections stated and answered.
Articles may still describe a critic's argument as polemic, since that
describes the opponent and says nothing about the site.

### D32. Questions are answered once, anonymously, and linked both ways

The site answers the questions its critics raise without naming anyone who
raised them. A question is phrased as it is asked and answered in a few
sentences, and every answer links to the article that argues it in full.
The list in `inc/data/questions.json` is the only copy, read by `inc/questions.php`.
Every question, with its anchor, lives on the FAQ page (`/frequently-asked-questions/#objections`), after the
page's own text (owner's decision, 2026-11-27). The front-page band is a teaser:
a rotating selection of the questions and a button to the FAQ page. Each article's panel links
to the answers there. An answer corrected in the list is corrected everywhere,
including the Markdown export used for replies elsewhere.

FAQPage markup is emitted on the FAQ page, where the answers are. Google limits FAQ rich results to a narrow class of sites,
so the markup should not be expected to produce them. It stays for AI answer engines.

### D33. The site has a reading order

Twenty-four articles arranged by section alone read as islands. The reading
order in `inc/reading.php` gives them a sequence in seven parts, and four
things follow it: the Read next card, the Start here path, the hero, and the
seeded publish dates. Sections remain the way to browse; the order is the way
to read. A new article is placed in the order when it is added.
`tests/reading-story-test.php` fails any seeded article left out of the
order.

From 1.207.0 (the owner's request of 2026-12-09, "a story with an overarching
narrative which goes back to the main premise and interconnected") the order
is one argument that starts from the site's premise, that God is one, and
returns to it: whether belief is reasonable; what Islam teaches; the Prophet
and the hard questions; how scripture was transmitted (the Quran first, then
the Bible); the Bible and the Quran; history and civilisation; the Muslim
world today, which ends with the call to worship one God
(`principles-of-dawah-in-the-quran`). Each part carries a `lead`, one sentence
that ties it to the part before and to the premise; the Read next card shows
it where a new part begins. Within each part the articles run from the first
question a reader asks to the last. The Start here path tells the start of the
same story. The top-level sections sort into the same arc everywhere they are
listed (`boi_section_order()`, filter `boi_section_order`): the sections
block, the HTML sitemap and the search filters. `tests/reading-story-test.php`
holds it. Within each article the entries follow the same rule (D79): each
answers the question the last one leaves, and the bottom line returns to the
question in the title.

### D34. No contractions in any English

The owner's rule excludes contractions from all English the theme contains,
with every word spelt out in full: articles, answers and seeded pages, and
equally the interface text, settings descriptions, code comments and
documentation. It overrides the anti-AI voice skill, which otherwise permits
them. A new article is checked
for contractions, contrastive negation, coordinated triads and anaphoric
runs before it is seeded.

### D35. No newsletter

The site offers no mailing list. Readers follow by RSS or by the channels
set on the Display tab, shown in the Follow links at the foot of the front
page. The privacy position stays simple as a result: the site collects no
email addresses except those a reader sends through the contact form.

### D36. Justified running text at 1.5

Running text is justified with hyphenation, at a line spacing of 1.5.
Headings, navigation, labels and centred elements keep their alignment, and
headings keep their tighter display leading. The rules live in a stylesheet
loaded last, so a later component stylesheet cannot quietly undo them.

### D37. The footer carries the mark

The footer is the one place every page shares, so it states the identity:
the mark's descending bars, the wordmark at display size, the site's promise,
and the reading order numbered in the countdown style. A footer of plain
link columns could belong to any site; this one could belong only to this
one.

### D38. Layout is tested on real WordPress output

Responsive checks run against a working WordPress install in a real browser,
never against mockups, which drifted from the theme twice. The standard at
every width from 320 to 1920px: no sideways scrolling, nothing past the screen
edge even where clipping hides it, no text under 12px, and phone tap targets
of at least 24px.

### D39. Structured data follows Google's supported list

The site emits the structured data features Google Search supports that fit
it: Article, Breadcrumb, Image metadata and Organization, plus WebSite. Each
page's entities form one graph joined by @id. Image metadata is built from the
same credits shown beneath each image, so the licence a reader sees
and the licence Google reads are one record. Markup Google no longer rewards,
FAQ and list carousels, stays only because it describes its page accurately.

### D40. Unlisting, search addresses, the login address and the progress bar are the theme's own

These four features are native, in keeping with D1. Each is built to the
theme's own structure and carries no name, prefix, option or hook of any
plugin; the licence notices the GPL requires are kept in docs/CREDITS.md
and nowhere else (owner, 2026-11-20):

- Unlisting filters at pre_get_posts, which every query passes through,
  get_posts() included, since get_posts() builds most of the theme's modules.
- The search form script keeps every query argument when it sends a search
  to its readable address, since the theme's search filters travel as
  arguments. The theme makes no redirect for it (D80).
- The progress bar is plain JavaScript and aria-hidden. It repeats the
  scrollbar, and a progressbar role would be announced on every scroll.
- The login address intercepts at wp_loaded, which runs before the login
  page does any work.

Detection stays. Each feature stands aside while Unlist Posts & Pages, Pretty
Search Permalinks, WPS Hide Login or Reading Progress Bar is active, says so
on its card, and imports that plugin's saved settings; unlisting re-syncs
whenever that plugin's list changes. The theme reads those plugins' options
and never writes them. The login address is off by default, refuses
any address that would not work, and yields to BOI_HIDE_LOGIN false in
wp-config.php. Because it belongs to the theme, activating another theme
restores wp-login.php; the failure mode is an open door, never a locked one.

### D41. The login page belongs to the site

The login page is the first thing an editor sees and the only part of the
admin a visitor might reach. The whole page carries the site's identity: the
manuscript background covers the screen, and the bars, the wordmark and the
form sit in one centred column, so arriving there feels like arriving at the
site. It keeps to WordPress's own markup and hooks, adding a
panel and a heading and restyling the rest, so core updates to the login
page keep working.

### D42. The hero carries an image, chosen for legibility

The front-page hero has a background image under a navy overlay, darkest
behind the headline. The default is the Birmingham Quran leaves, chosen after
testing six images for legibility behind the headline. It shows Arabic
script, a deliberate exception to D9's neutral chrome that the owner
accepted; the Hubble Deep Field is the neutral alternative, one setting away
on the Display tab. The same image carries the login page.

### D43. Icons come from one pack, inlined in the text colour

Share and follow icons come from the Minimalist Social & Platform Icons Pack
(GPL), bundled as SVG files and inlined filled with currentColor, so each
takes the colour of the text around it in either appearance and costs no
extra request. Icons the pack lacks are drawn to its grid. Icons whose licence
requires a visible credit were left out until the owner added LinkedIn and
Scribd (Font Awesome Free, CC BY 4.0) on 2026-12-05; wherever either is shown,
`boi_icon_credit()` prints the credit beside the icons, in the footer and in
the front-page Follow section.

### D44. Seeded images never depend on the media library

Every seeded article's image ships with the theme. The copy into the media
library runs in the background and can lag or fail on hosts that restrict
uploads, so wherever an attached image is missing, the bundled copy stands in:
in cards, on the article, in its credit, in the hero and in the structured
data. The empty-image placeholder is a plain element, never a link, since the
image block wraps its output in a link of its own.

### D45. The theme compares content as WordPress stores it

WordPress changes content on saving: it removes one level of backslashes and
rewrites the formatting of block settings. So every save slashes its data
first, and every fingerprint is taken from the saved copy after passing
through WordPress's own block parser and serialiser. Where the theme cannot
tell whether the owner edited an article, it leaves the article alone and
asks; an update never overwrites what it cannot prove it wrote.

### D46. Contextual links come from one shared link map

The first mention of a known phrase in the running text links to the inner
page that treats it, here or on one of six other sites, and nothing
else: no "related" section, no list of links. The phrases live in
`inc/data/network-links.json`, which is the same file, byte for byte, in
every theme that uses it; it is changed in all of them together, never in
one. Each phrase belongs to the one site whose subject it is, so no phrase
leads to two places. Own-site addresses go through `home_url()`, so a
staging copy links to itself.

The pass (`inc/contextual-links.php`) runs at 22, before the Glossary links
at 24, and adds at most one link a paragraph or list item, four to this site
and three to other sites a page. The Glossary pass keeps its own rules
and never links inside an existing link; a Glossary link on words this pass
already linked is unwrapped at 26. When this pass takes the first mention of
a name the Glossary gives an epithet (Aisha, Khadija, Gabriel and the
like), the epithet follows this link, and the Glossary link to that entry
later in the text is unwrapped with its epithet, so the epithet appears
once, at the first mention, as before. Headings, quotations, captions,
footnote marks, script blocks marked with `lang` or `dir="rtl"`, the Notes
list and the Glossary index (`boi-glossary__list`) are never linked. A post's own lines win over the site-wide lines, which win
over the map; a name that contains a mapped phrase but means something else
(`boi_cl_guards`) is matched and left alone.

### D47. Title tags read "<page> | Best of Islam" and stay under 60 characters

The owner's rule fixes the form of every title tag: the page title, a keyword
or a short description first, then a spaced pipe and the site name, under 60
characters in all. Most article headlines are longer than the 43 characters
that leaves, so each seed entry with a long headline carries a `seo_title`,
written keyword first; it is used while the article keeps its seeded
headline, and an owner who renames an article gets a title fitted from the
new headline. Glossary entries with long transliterated names carry the same
field in their data. The front page leads with its focus and ends with the
name. Any other view, such as search results, is cut at a word boundary. The
headline on the page itself is unchanged. With Rank Math active the plugin
owns titles (see `docs/SEO.md`), and its title template should follow the
same form.

### D48. New images come from Wikimedia Commons first

The owner's rule for every image added from now on: Wikimedia Commons is
searched first, and a public-domain or CC0 file is used whenever one suits
the subject. Flickr comes next, on the same licence terms: only photographs
marked public domain, "No known copyright restrictions" or CC0 (Flickr's
licence codes 10, 7 and 9), which includes the Walters Art Museum's
manuscripts; its search page carries each photograph's licence, owner and
image addresses, so no key is needed. Pexels is used only when Commons and
Flickr have nothing suitable, and Pixabay after that. `bin/commons-api.py` looks a file up through Magnus
Manske's Commons API, falling back to the MediaWiki API, and installs it as
AVIF with its credit only when its licence is public domain or CC0; it keeps
an image already in place unless told to replace it. When both APIs refuse
requests, the HTML file pages still carry the licence and author, and they
are read there instead.
The rule applies to new images only: images already bundled, whether from
Commons, Pexels or Pixabay, stay as they are and are not swapped. Every image
still follows D30, which means it is credited and never depicts a prophet.

### D49. Addresses carry no digits, and a renamed one redirects through Rank Math

The owner's rule of 3 November 2026: an address names its subject, never a
verse number, a count, a year or a `-2` suffix. The number stays in the title,
the heading and the description. A renamed article or Glossary entry keeps
its post. From 1.207.0 the theme sends no redirect itself (D80): the map in
`inc/renamed-slugs.php`, a regular-expression rule for the dated addresses
of the old permalinks (`/YYYY/MM/DD/<slug>/` to `/<slug>/`), and the
supersedes pairs are handed to Rank Math's Redirections module as 301 rules
by `inc/rank-math-redirects.php`. The renames run from `boi_seed_renames()`
and `boi_glossary_retired_slugs()`. Old addresses stay in the map for good.

The owner's rule of 19 November 2026, on merged Glossary entries: "must delete dupes auto". When an entry is merged into another, the sync deletes the duplicate's page automatically, edited or not and whatever the surviving entry's status, and its address redirects to the surviving entry.

### D50. The owner keeps all schema.org markup, in one graph per page

The owner's rule of 3 November 2026: every schema.org type and property the
site marks stays, including the ones Google Search does not use, since AI
answer engines read them. A type is never removed. A new one goes on a page
only when it describes something that page shows, or a plain fact about it.

Each page has one JSON-LD graph, built in `inc/schema-graph.php` and joined by
`@id`. With Rank Math's schema on, the theme adds its nodes to Rank Math's
graph through `rank_math/json_ld` and prints nothing of its own.
`tests/schema-graph-test.php` checks both cases.

### D51. The front page tells one story

The bands run in the order a reader meets the argument, and a new band takes
its place in that order. The hero states the claim: every objection stated in
its own terms and answered from the sources. The live counts show the size of
the work. Step 1 puts the questions most often asked of Muslims, with short
answers. Step 2, the editor's picks, gives the three pieces that carry the
case in full, and steps 3 and 4 show the newest argument and the rest of the
recent work. Step 5 is the reader's way in, the three-step first visit, and
step 6 opens every section. The mission band closes the page with what the
site is for and where the Reflections are.

The order follows `.claude/FARUQI.md`: Islam's claims are public and open to
test, so the questions come first and the evidence follows them. Each label
carries its step number. Backgrounds alternate tint and white, with the
counts and the picks dark, and a band that moves takes the background its
neighbours need.

### D52. Development files never stay on a live server

The owner uploads the theme over FTP from a working copy, `.git` included. A
web-readable `.git` hands out the whole source history, and the build scripts
and self-tests serve no page. The owner set the present rules on 2026-11-24
(1.128.0), in these words: "On the first request of any kind after the theme
version changes, delete every hidden file and folder at the top of the theme
folder, except .htaccess, .user.ini and .well-known, and delete the tools/ and
tests/ folders." In this theme the build scripts live in `bin/`, so `bin/` goes
with `tools/` and `tests/`, and so does `dist/`, the packaging output, which has
no deny file of its own; `docs/`, the data and the code stay.

`inc/dev-files.php` does it under a lease in `boi_dev_files_lock`, renewed at
most once a minute and taken over after five minutes without renewal. The
version is recorded in `boi_dev_files_removed` only when nothing is left; a
file PHP cannot remove keeps the lease held, brings a retry every five minutes
and one PHP error log line a day. An hourly WP-Cron event,
`boi_dev_files_hourly`, runs the clean-up again whenever an upload has put a
development entry back. It needs WP-Cron, or a server cron calling
`wp-cron.php` at least hourly where `DISABLE_WP_CRON` is set.

The files stay only where they are worked on: `wp_get_environment_type()` is
`local` or `development`, or `BOI_KEEP_DEV_FILES` is true in `wp-config.php`.
`BOI_REMOVE_GIT_DIR` is no longer read (1.128.0).

Until the clean-up deletes them, and on any server where PHP
cannot, the web server refuses them. On Apache the theme keeps a second
`.htaccess` section, "Best of Islam: block direct file access", beside
"Block xmlrpc.php". It answers 403 for PHP files in `wp-includes` (except
`js/tinymce/wp-tinymce.php` and `ms-files.php`), in `wp-admin/includes` and
in the themes folder,
for `wp-config.php`, `wp-settings.php`, `wp-config-sample.php`, `wp-admin/install.php`,
`readme.html` and `license.txt`, for any path segment that starts with `.git`
or `.claude`, and for the theme's `tests`, `bin`, `docs` and `dist` folders and
editor files. The
rules use mod_rewrite inside `<IfModule mod_rewrite.c>`, carry the site's own
folder prefixes, and leave the admin, `admin-ajax.php`, `wp-cron.php`, the
login page, the REST API and the editor's assets alone.
`BOI_BLOCK_DIRECT_FILES` false in `wp-config.php` leaves the section out.
The theme folder also ships its own `.htaccess` (mod_alias `RedirectMatch
403` for every dot entry but `.well-known`, the dev folders and theme PHP;
mod_rewrite for the dev folders by the path below the theme), and `tests/`,
`bin/` and `docs/` each carry one that refuses everything in them. A
`FilesMatch` there also refuses every Markdown file by name (`README.md`, the
font notes), on any module set; `CHANGELOG.md` stays open, since the Theme
Options footer links to it. Apache
applies them before WordPress runs, so the files are refused even on the
first request after an upload. The cleanup and the sync share one lock,
`inc/lock.php`.
Every PHP file in `tests` and `bin` exits unless it runs from the command line.

## Asset conventions

CSS in `assets/css/`, JavaScript in `assets/js/`, fonts in `assets/fonts/`,
icons in `assets/icons/`, images in `assets/images/`; one file per concern.

- Loaded on every page: `theme-toggle`, `navigation`, `front`, `footer`,
  `print`, `scripts`, `listicle`, and `typography`, which loads last so its
  rules on justification and line spacing hold everywhere. The header,
  footer and article cards appear site-wide, so their rules do too.
- Loaded where needed: `search` on search results, and `voting` on articles
  with a list when voting is on. Of the scripts, `theme-toggle` runs on every
  page, `questions` on the front page, and `voting` where its stylesheet
  loads.
- The login page loads `login` alone, with its own font declarations, since
  it does not receive the theme's global styles.
- The editor loads `editor-listicle` and `editor-typography`; the settings
  screen loads `admin-settings`.

## Naming

Prefix `boi_` for functions, `boi-` for CSS classes and handles, `bestofislam/`
for block names, `bestofislam` for the text domain. Package archives follow
`[theme name]-[version].zip`.

### D53. The article anatomy, with no sales step

The owner approved the article anatomy on 2026-11-05, with every sales prompt removed. A single article carries, in order: the breadcrumbs, the title, the excerpt, the meta row (date, reading time, "Updated", "Reviewed", the author), "In short" with the questions it answers, the contents (three sections up, unless a jump list shows), the text with a next step before its third section, the notes, the tags, "Read next", the share row (with the preferred-source link at its end on a post), the author card, the previous and next articles, and the related cards. The tags are a row of chips under a "Tagged" label; the previous and next articles are two cards, each one link with a small label over the title, side by side and stacked on phones (owner's request of 2026-12-20). A next step is only ever the notes, the next piece in the reading order or the Contact page. FAQPage markup is emitted only for FAQ-style Details blocks on the page. The author card keeps the WordPress display name; no name was added.

Each numbered reference with a matching note links to that item under Notes. The renderer uses `note-N` ids where available and preserves existing anchors.

### D54. The theme is licensed GPL version 3 or later

The owner set GNU GPL version 3 or later for every theme on 2026-11-05. `style.css` and `readme.txt` name it, and `LICENSE` holds the full text. Code received under GPLv2-or-later grants is carried under version 3, with the notices in docs/CREDITS.md. Fonts, icons and photographs keep their own licences, listed in `readme.txt`.

### D55. Every theme ships a full favicon set

The owner asked on 2026-11-05: "make sure you have favicon too." While no Site Icon is set, the theme prints its own icon tags (`favicon.svg`, `favicon-32.png`, `apple-touch-icon.png`, `site.webmanifest`, `theme-color` #0D2B4F) on the site, the login screen and the admin, and answers `/favicon.ico` with `assets/images/favicon.ico`. Every icon is rendered from `favicon.svg`, the solid mark. A Site Icon always wins, and the theme then prints none of its own.

### D56. Listings open with a lead and list where it makes sense

The owner asked on 2026-11-05 to "only use this style of layout (not the colours) where it makes sense to do so." An audit marked three templates: Reflections (`home.html`), the sections (`taxonomy-listicle-topic.html`) and the archives (`archive.html`). On their first page the newest piece leads, large, with its credit below, and the next five stand in a list beside it; the grid below leaves those six out. Below five pieces, or with a lead that has neither a featured image nor a bundled one, the grid shows alone. The front page keeps its featured lead and is not changed. Colours, fonts and radii are the theme's own.

### D15. The glossary is pages, not a post type

Version 38 keeps merged spellings in the surviving entry as search aliases. A separate map in `inc/data/glossary-merges.json` keeps these ten pairs out of the historical deletion routine. A successful Rank Math rule precedes archiving an unchanged duplicate as a draft.

The Glossary is a page with one child page per term, an index block that lists
the children, and a related-links block. A custom post type would add an A to Z
archive and structured fields, but it would bind more data to the theme (D1)
and make each entry harder to edit. Ordinary pages stay portable and
editable by anyone. The Arabic script is kept as page meta for the index only.
Entries are seeded once, refreshed only while neither content nor excerpt has been edited (as with D12), and a
trashed entry is never recreated. Content takes a positive but sourced stance:
each term states what it means to Muslims, the misunderstanding it is often
given, and the passage or report that answers it, with Quran and hadith
references that can be checked.

From 1.223.0 the index is split by letter (an SEO audit of 2026-12-13 measured
the one-page index at 1.2 MB). `/glossary/` shows the basis note and a card
for each letter; `/glossary/?letter=x` lists one letter, terms then people,
with the kind tiles and links to the neighbouring letters. The letter is a
query argument, not a rewrite rule, so the pages work as soon as the theme is
updated. Each letter page is its own canonical address with its own title
("Islamic terms starting with M") and description, which override the
Glossary page's Rank Math fields; the root's DefinedTermSet no longer lists
every term, and a letter page lists its own terms in an ItemList. The search
names are served by a read-only REST route and fetched on first use. Old
links to `/glossary/#letter-x` are sent to the letter's page by the script.
An entry may also carry `sections` and `faq` for a fuller treatment; its
questions are marked up as an FAQPage that is part of the entry's page, read
from the entry's content as shown (so an edited entry stays true to its page),
and the DefinedTerm stays the page's main entity.

### D57. Glossary entries may quote the classical word-books

The owner supplied a list of classical Arabic dictionaries and word-books on 2026-11-07 and asked that they be used, especially for the Glossary. An entry may carry a `lexicon` record: the Arabic root and notes of `src` (author, work and date), `ar` (a short excerpt, at most 450 characters), `gloss` (the site's own English paraphrase) and `url` (the entry's permalink on arabiclexicon.hawramani.com). The page shows it as "In the classical dictionaries". Rules: the Arabic is copied from the lexicon page and never retyped; the English is paraphrase and says "he says" where a dictionary is speaking; every note links to its page; no dictionary is presented as the voice of the faith. Prefer al-Raghib's *Mufradat* for Quranic words and Ibn al-Athir's *Nihaya* for words of the hadith. Lane's entries are in English and are cited in articles, not quoted here. Where al-Rāghib has no entry for the word, because it is not Quranic, al-Fayyūmī's *Miṣbāḥ al-munīr* serves for the terms of law and daily life and al-Sharīf al-Jurjānī's *Taʿrīfāt* for technical terms. Persons, prophets, places, books, modern movements and long supplications carry no note, because the word-books treat words. Each excerpt is checked against the page it links to before it ships (1.135.0).

### D60. Seeded articles follow the bundle, safely

`inc/content-sync.php` decides what population may touch. When the theme writes an article it records `_boi_sync_fp` (the fingerprint of the stored title, excerpt and body), `_boi_sync_bfp` (the bundled entry) and `_boi_sync_key` (its bundled slug). An article is edited when its stored text differs from `_boi_sync_fp`, or when no record exists; the older option records (`boi_article_hashes`, `boi_article_text_hashes`) are honoured when both still match. The older rule that took a never-modified article for untouched is gone.

| Event | Untouched article | Edited article, or no record |
|---|---|---|
| The bundle text changes | Takes the new text, logged | Stays. Listed on the Content tab with a diff: Take the bundled text, or Keep mine. With Replace edited articles on (`sync_replace_edited`, off by default, filter `boi_sync_replace_edited`), takes the new text once a revision (or, with revisions off, the `_boi_sync_previous` copy) holds the owner's text; an article kept with Keep mine stays kept |
| The bundle drops it | Moved to the Trash | Stays, listed |
| Renamed in `renamed-slugs.php` or the seed list | The post keeps its identity and the record moves with it; the old address answers 301 from Rank Math (D80) | Same |
| `supersedes` names it as old and the new one is published | 301 from Rank Math (D80), hidden through the unlist module, noindex, then the Trash | Stays, listed |

Only posts that carry `_boi_seeded` are updated and only posts that carry `_boi_sync_key` are ever trashed. Nothing is deleted. `inc/data/supersedes.json` is `{ "post": { old slug: new slug } }` and ships empty; the `boi_supersedes` filter can add pairs. The sync runs when the theme version, the manifest checksum (`inc/data/seed-manifest.json`, written by `php bin/seed-manifest.php`), the supersedes map or the guard state changes, so a corrected article needs no version bump. Removals and the hiding stop when a bundled file fails its checksum, when the bundle lists more than 10 percent fewer articles than at the last good sync (a button accepts the new count), or when `BOI_DISABLE_CONTENT_SYNC` is true; the constant also stops updates. The Content tab card has a dry run, the owner's choices and a log of the last 100 changes. `bin/check-content.py` fails when the manifest is stale.

### D59. Accessibility rests on shared rules and is measured

The theme meets WCAG 2.2 AA. One base rule in `assets/css/front.css` draws the focus ring for every control, in the accent that swaps with the light and dark switch. Field edges use accent-5 and category links are 24 pixels tall. Components add their own focus styles only where the base ring would be hidden. `tests/axe-check.js` runs axe-core on the main templates and exits 1 on a serious or critical violation. A release does not ship with one.

### D58. A Pexels photograph finder sits in Theme Options

The owner asked on 2026-11-07 for the official Pexels JavaScript client (the `pexels` npm package, MIT) to be part of the theme. It is vendored unchanged at `assets/js/vendor/pexels/main.umd.js` and used only by `assets/js/admin-images.js` on the Images tab, which searches Pexels and copies a plan entry (`{"src":"pexels","id":…}`) for `bin/stock-images.json`. The key is the `BOI_PEXELS_KEY` constant or the `pexels_key` setting; it is printed to administrators only, on that screen, and never written into a theme file or onto the public site. The finder does not download or store images: D48 (Commons first, then Pexels, then Pixabay) and D30 (credits, no prophets) still govern what is used, and `bin/fetch-stock-images.py` still does the downloading.

### D61. The theme requires PHP 8.4

The owner set PHP 8.4 as the minimum on 2026-11-08. `style.css` and `readme.txt` declare `Requires PHP: 8.4`, so WordPress will not install or activate the theme on older PHP. The Content checks workflow lints every PHP file and runs every `tests/*-test.php` on PHP 8.4. The code does not yet use syntax that needs 8.4, so a site still on older PHP when it updates keeps running, but that setup is unsupported.

### D62. The contents list

The contents list in `inc/anatomy.php` is the theme's own (owner, 2026-11-08 and 2026-11-20): one list and one graph per page. It takes level-two and level-three headings, nested; keeps ids when present and otherwise makes them from the text, unique against every id in the text, with Arabic headings keeping readable ids; passes over headings marked `no-toc` or `data-no-toc`, empty headings and anything inside a template element. The `[boi_contents]` shortcode places it in the text, with the attributes `tags` (h2, h3), `title`, `depth`, `min`, `collapsible` and `collapsed`; the graph carries a SiteNavigationElement with one WebPageElement per section. The list shows from three level-two headings on articles and pages (not the front page), under the Contents switch, and a listicle keeps its jump list. Detection stays: while the WP TOC plugin is active (`WP_TOC_VERSION`), the theme stands aside, with no contents block, no shortcodes and no contents schema, and texts written with that plugin's `[wp_toc]` or `[auto_toc]` still render under the theme alone. The licence notices are in docs/CREDITS.md.

### D63. Readers can add the site as a preferred source on Google

The owner asked on 2026-11-22 for Google's "preferred sources" (Google Search Central, last updated 2026-09-18) to be applied natively, in the theme's colours. Google offers three methods: its standard button and its advanced script, which both load `news.google.com/swg/js/v1/publisher.js`, and a deeplink to `https://www.google.com/preferences/source?q=<domain>`. The theme uses the deeplink only, because it loads no remote assets and sends no reader data to a third party until the reader clicks. `boi_render_preferred_source()` in `inc/features.php` prints it as a pill link in the theme's palette (pale blue fill, a light outline, navy on hover and focus, the height of the round share buttons), led by Google's G on a white disc and worded "Add as preferred source". The owner asked on 2026-11-23 for the G and the shorter wording. The G is drawn inline by `boi_google_g()` as an SVG of four paths, so nothing is fetched from Google. The full wording, "Add Best of Islam as a preferred source on Google", is the link's title, and screen readers hear "Add as preferred source on Google". On an article it closes the share row, at the far end on a wide screen and on its own line on a phone, and it also appears in the Follow band. The owner asked on 2026-12-20 for the gold leading rule to go and for the link to sit with the share buttons. Only a domain or subdomain can be a preferred source, so `boi_preferred_source_url()` gives no link for a site in a subfolder, on a bare host or at an IP address, and drops `www.`. The `preferred_source` switch on the Display tab turns it off. The link is hidden in print.

### D72. Sectarian questions are written from the Sunni position

The owner decided on 2026-11-27 that where Sunni and Shia Muslims differ, the articles take the Sunni position. The Shia position is stated fairly, from its own sources, and answered from the Sunni sources; Shia Muslims are never denigrated. From 1.147.0 four articles follow this: `ridda-wars-abu-bakr-fadak` (Abu Bakr applied the Prophet's ruling, affirmed by Ali and al-Abbas before Umar), `end-of-time` (the Mahdi reports accepted taken together, the Twelver hidden imam rejected), `taqiyya-myths` (a concession under compulsion only, 16:106) and `temporary-marriage-mutah` (permitted for a time, then forbidden until the Day of Resurrection). New articles follow the same rule.

### D71. New articles are scheduled from December 2026 to December 2027

The owner asked on 2026-11-26 that the posts be scheduled from December 2026 up to December 2027, "the frequency is up to you but must be up to current SEO standards", and chose two things: only the articles of the forty-draft project are scheduled, and the 199 articles already published stay as they are; and the articles are spread evenly across the year.

The schedule has forty slots, one every ten days at 09:00 Malaysia time (01:00 UTC), from 1 December 2026 to 26 December 2027. A steady, predictable rhythm is what search engines and returning readers reward, and ten days apart gives each article time to be crawled and indexed before the next. Within that rhythm an article with a season takes the slot just before it: the birth of Jesus in Surah Maryam and Jesus as a Word from God in December 2026, the fasting and repentance articles before Ramadan and Lent in February 2027, and the Christmas articles (drafts 31 to 34) in November and early December 2027. Drafts 11 to 30 and 35 to 40 take the other slots in their own order, The ten slots left open for drafts 1 to 10, from 18 August to 26 December 2027 around the Christmas articles, went to the owner's five drafts on Paul (1.151.0, 18 August to 27 September 2027) and drafts 6 to 10 (1.152.0, three in October and two in late December 2027), so all forty are taken.

Each scheduled article carries `publish_on` in `inc/data/seed.json`, an ISO 8601 time in UTC. `boi_seed_post_timing()` (`inc/schedule.php`) creates it as Scheduled when that time is still ahead, and WordPress publishes it on the day; a time already past publishes it with that date. The date stagger of D69 leaves a scheduled article alone. An article that already exists is never moved, so one created by an earlier release keeps the date it has. Related links, the reading path, the front page and the sitemap show only published articles, so a scheduled article appears nowhere until its day. `bin/check-content.py` checks that every date falls from December 2026 to December 2027, that no two articles share a day, and that no article links to one scheduled after it. `tests/schedule-test.php` checks the timing.

WordPress publishes scheduled posts from its cron, which runs on page loads. A host that turns off WP-Cron (`DISABLE_WP_CRON`) must run `wp cron event run --due-now` from a real cron job, or a post can miss its time.

### D70. English Quran quotations use A. Yusuf Ali

The owner asked on 2026-11-26 that "all Quranic translations in English" use A. Yusuf Ali. A new English quotation of the Quran is taken from his translation (Quran.com translation 22), word for word, and its note says "translated by A. Yusuf Ali"; a paraphrase is not a quotation and carries the verse number alone. From 1.136.0 every new article and every enrichment follows this. The quotations already in the articles, the Glossary and the pages, most of them from Saheeh International, were converted in two passes: 1.196.0 converted about 480 quotations across the articles and rewrote the translation lines in `docs/CITATIONS.md`, and 1.199.0 and 1.200.0 converted the rest, about 65 more in the articles and about 325 in the Glossary, the pages and the image captions, each matched to Quran.com translation 22. Bible quotations in new work are taken from the World English Bible, which is in the public domain and can be checked word for word.

### D69. The newest article leads the front page

The owner noticed on 2026-11-24 that the latest articles did not show on the front page, and asked for them to. The featured lead, the Latest grid, the archive and the feed order articles by date. Until 1.131.0 the theme restaggered every unedited article by the reading order, one day apart and ending now, whenever that order changed, so each new article took a date months back.

From 1.131.0 `boi_stagger_seed_dates()` (`inc/reading.php`) dates the articles once. On a new site they follow the reading order, one day apart, ending now; the dates are then frozen (`boi_dates_frozen`). An article added by a later release keeps the date it was created, so it leads. On a site staggered by an earlier version (`boi_dates_signature`, removed on the upgrade), every date stays, except the articles in `boi_dates_recent_slugs()`, which move to the day of the upgrade in the order they were created. Edited articles keep their dates. The reading order still sets the reading path, the next-step links and the footer parts.

### D68. The Basmala opens every article

The owner asked on 2026-11-24 for the Basmala above the article text, above the abstract box, on every article, using a calligraphy image the owner stated is in the public domain, served as WebP. `assets/images/basmala.webp` is that image redrawn sharp at three times its display size (809 by 96 pixels, shown at 270 by 32), with the tashkeel and stray specks removed at the owner's request, so it stays crisp on high-density screens, centred, with the English meaning as its alt text; in the dark appearance a CSS invert and hue turn keeps it legible. It is added at `the_content` priority 31, after the abstract, on single posts only. Setting: Theme Options, Display, Basmala (`basmala`). Test: `tests/basmala-test.php`.

### D67. The Excerpt and the Abstract are different texts

The owner set on 2026-11-23: "remember that Excerpt is different from Abstract. Excerpt is meant for general audience and has a mild CTA within 150 char. whereas Abstract is the overall summary of the article and must be more academic inclined". The Excerpt is the post excerpt (`excerpt` in `inc/data/seed.json`): general audience, at most 150 characters, a mild call to action. The Abstract (`inc/data/abstracts.json`, D66) is the academic summary of the whole article, 55 to 110 words, with no call to action. `.claude/VOICE.md` section 6 holds the working rule, and `tests/abstract-test.php` enforces both limits.

### D66. An abstract opens every article

The owner asked on 2026-11-23 for his Abstract Box plugin to be built into the theme, with content written for it and schema markup, and chose that every article gets an abstract and that the box sits at the top of the article. `inc/abstract.php` keeps the plugin's shortcode, block and styles idea and drops its separate settings page, Customizer panel and its own JSON-LD block: the text is the Article node's `abstract` in the theme's graph. The 197 abstracts live in `inc/data/abstracts.json`, keyed by slug, so the article files and their sync fingerprints are untouched; each states the claim, the points and the verdict in 55 to 110 words under `.claude/VOICE.md`. An Abstract block or `[abstract]` shortcode in a post replaces the bundled text. The box is an `<aside>`, so the drop cap stays on the first paragraph. Every colour preset must pass `boi_lead_list_accent_ok()` (navy and sky fail in one appearance and are not offered). Settings: Theme Options, Abstract. Test: `tests/abstract-test.php`.

### D65. An endmark closes every article

The owner asked on 2026-11-23 for his Endmark plugin (GPL-3.0) to be folded into the theme, with nothing left that marks it as separate software, and for a tombstone that reflects the site's identity at the end of the last line of every article, never on FAQs or on pages such as Terms and Policy, Contact or Sitemap. `inc/endmark.php` keeps the plugin's placement logic (the last paragraph with text, before the Notes, outside lists, tables, quotations, figures, code, Details blocks, asides and navigation) and drops its settings page, block, shortcode, schema output, meta box and translations. The mark is the theme's own: a navy square, the typographer's tombstone (∎), carrying the gold eight-pointed star that marks divisions in Quran manuscripts (۞), drawn inline as SVG in the theme's colours and inverted (gold stone, navy star) in the dark appearance. It is added only on a single post that holds the listicle block, so every page and every post without that block is left alone. Switch: Theme Options, Display, Endmark (`endmark`, on by default). Test: `tests/endmark-test.php`.

### D73. Every article has images (fixed rule)

The owner set this on 2026-11-27 as a fixed rule: every article carries one
featured image and two images in its text, placed with the figure block, and
no article is published without them. `bin/check-content.py` fails a seeded
article that lacks a featured image or has fewer than two inline images, and
(from 1.206.0) one whose figure blocks do not place each listed inline image
exactly once. The
licence, credit and no-prophet rules of D30 apply, and the source order of D48
holds: Wikimedia Commons first (no key), then Flickr (licence codes 10, 7 and
9, read from its pages, no key), then Pexels, then Pixabay.

Keys for the image APIs, recorded here on the owner's direct order of
2026-11-27:

- Pixabay: `8705114-0012e3dfeb4dc74f365975260`
- Pexels: `k7ktN9PLJjwYivWXUKB4p4mHm9NsULUYdZRh8YfqWTzhEQH3jEVKfuNy`

### D74. Glossary entries have their own photograph where one fits

An entry's record may carry a `portrait` field (file, alt, artist, licence,
source, width, height) naming an AVIF in `assets/images/glossary/`, 800 pixels
wide. The entry then shows that image in place of a photograph drawn from the
shared pool for its kind (`inc/glossary-images.json`). A person's portrait
keeps its proportions; every other entry's photograph is cut to the banner.
The rules of D30 and the source order of D48 hold: the photographs show the
place, the building or the manuscript, never a prophet, and an event is shown
by the place where it happened. A crowd at a holy site is allowed; a close
picture of one worshipper is not. A topic is shown by its object (an astrolabe
for astronomy, dates for the date palm) and a group by its place of worship or
its land. A person has a photograph only when a real one of him is on file
under a free licence: modern scholars and public figures, never a prophet, a
Companion or a scholar of the early centuries, whose likeness is unknown and is
never invented. Icons and figural paintings are refused. An entry with nothing
fitting to show keeps the pool photograph. `bin/check-content.py` fails a record that
lacks a field, names a missing file or carries a licence outside the free ones
the theme credits, and every such photograph is credited on the Sources page
under its entry's title. The record is read from the bundled data on each
request, so a new photograph needs no Glossary version bump.

### D76. The theme sets browser caching, compression and image weight

A PageSpeed report on the front page (mobile, 2026-12-01) scored performance at 62, with the largest paint at 10.1 seconds. Static files had no cache lifetime, the pages were sent uncompressed, the card and hero images were AVIF renditions at WordPress's default quality (about 210 KB at 768 pixels), and `/llms.txt` timed out. The theme therefore:

- writes a third `.htaccess` section, "Best of Islam: caching and compression", through the same sync as the security sections (`BOI_BROWSER_CACHING` false leaves it out);
- makes AVIF renditions at quality 50 and renders the featured images already in the library again once, by WP-Cron;
- gives grid cards their real `sizes` and the mobile hero the 768 rendition;
- subsets the Latin fonts;
- defers the reading-progress stylesheet;
- serves `/llms.txt` from the database;
- (1.168.0, from the desktop report) fits the card `sizes` hint to the grid's columns, and holds every transition while the deferred stylesheets apply.

The tracking scripts of the Google plugins and the server's response time are the host's and the plugins' to fix, and the README lists them.

The reports of 2026-12-13 scored 94 on mobile and 93 on desktop. A GTmetrix report of the same day scored 79 and found the hero loading original uploads. From them 1.212.0 drops WordPress's emoji script and styles on the front end (`boi_remove_emoji_script()`) and gives the hero the largest AVIF rendition up to 1536 pixels (`boi_hero_rendition()`).

The owner ruled on 2026-12-13 that AVIF is the default and that no JPEG version is kept. `inc/avif-only.php` converts a JPEG upload to AVIF before its attachment exists, and converts each JPEG attachment already in the library in place by WP-Cron, deleting its JPEG files. The attachment ID stays, so featured images, the hero and the cards follow without edits; the article bodies hold no library URLs, since their inline pictures are bundled AVIF files. PNG is left alone. Their largest item, HTTP/1.1, is the server's; the README lists the rest.

### D75. Citations in the Notes link to their sources

The owner asked on 2026-11-30 for the notes to link the standard reference
sites, as the Shamela pass of 1.132.0 did for the Arabic texts. A hadith cited
by collection and number links to its page on sunnah.com, a Quran reference to
its verse on corpus.quran.com, a Dorar grading to its page on dorar.net and an
Arabic root to its entry on arabiclexicon.hawramani.com. The citation is the
anchor; no site is named in visible text (`.claude/VOICE.md` section 5). The
first pass linked 843 hadith citations and 2,050 Quran references across the
articles. Each hadith number was checked against an independent edition of the
six books before it was linked, and 150 narrators named in the notes were
checked against the text the number points to. The second Shamela pass
(1.167.0) linked 55 more classical citations to the page of the printed
edition, giving that edition's volume and page; where a note's page came from
another printing, the note now gives the linked edition's page. In 1.171.0 the glossary's 210 hadith citations, which had named only the collection,
gained their numbers and the same links.

### D77. Never concede a point to a critic of Islam (hard rule)

The owner set this on 2026-11-29 as a hard rule that must never be broken: no
article, abstract, excerpt or glossary entry concedes any point to an
Islamophobe or critic of Islam. No "a fair objection", "that is correct", "he
is right", "an honest admission", and no soft verdict ("moderate", "mixed",
"thin") on Islam's own case. A fact the sources establish is stated in our own
frame and turned against the critic's argument. The purge of 1.161.0 rewrote
about 45 passages in 40 articles and 9 abstracts. `.claude/VOICE.md` section 1
and `.claude/CLAUDE.md` carry the rule.

### D78. Years carry their era where it is needed

The owner set this on 2026-11-30 and refined it the same day: a year before
1500 carries CE (632 CE, 1258 CE), a year before the common era carries BCE
(586 BCE), and BC and AD are never used. Modern years, from 1500 on, take no
marker, since no AH year reaches them. Every Hijri year carries AH (2 AH,
310 AH), and a dual date reads 310 AH/923 CE. Quotations, titles of works and
legal citations keep their own wording. `.claude/VOICE.md` section 4 carries
the rule.

### D79. Listicles answer the next question before it is asked

The owner set this on 2026-12-04: every listicle on the site follows an
implicit form of Socratic questioning without raising the questions
explicitly. Each entry anticipates the question its answer leaves in the
reader's mind, and the next sentence or the next entry answers it, so no
lingering question is left at the close. `.claude/VOICE.md` section 2 carries
the rule. It applies to new articles at once; the existing articles are
brought into line in a review pass.


The titles follow the same chain (owner's rule, 2026-12-04): read in order, each entry title answers the question the title before it leaves open, so the jump list alone reads as one connected argument.

### D80. Slugs run to 60 characters, and redirects are Rank Math's alone

The owner set two rules on 2026-12-09. First, every address slug (article,
Glossary entry, page, section, category and tag) runs to at most 60
characters and is lowercase words joined by single hyphens, with the subject
words first. `bin/check-content.py` fails a bundled slug that breaks it;
`inc/slugs.php` holds every slug WordPress makes or an editor types to it,
through `wp_unique_post_slug` and `wp_unique_term_slug`: the small words go
first (a, the, of, and ...; the `boi_slug_stop_words` filter), then the last
words, and the cut falls only at a hyphen, with room left for a collision
suffix. A stored slug that is not being changed is left alone.

Second, "redirects must be handled by RM plugin ONLY": the theme sends no
redirect of any kind to a visitor. `inc/rank-math-redirects.php` hands the
moved addresses to Rank Math's Redirections module as 301 rules (the
`boi_theme_redirect_rules` filter), on `admin_init` for an administrator and
again only when the list changes (option `boi_rank_math_redirects`); Rank
Math's own save updates a rule with the same source in place. Without the
module those addresses answer 404, and a notice on the dashboard, Themes,
Plugins and Theme Options screens says how many are waiting. Readable search
addresses no longer use a redirect: `assets/js/search-permalinks.js` sends
the search form to `/search/term/` itself, and `/?s=term` still works
without the script. Redirects after a form or an admin action, which return
the user to the screen they came from, are not address redirects and stay.
`tests/slugs-test.php` covers both rules.

### D81. The theme's SEO is the default, and Rank Math's filled fields win

The owner's rule of 2026-12-12: every page follows the Google SEO Starter
Guide by default, and when Rank Math is active the theme defers to it,
except where Rank Math has no such feature or its field is still empty. So a
description the owner typed in Rank Math's field for a post, page or term is
printed as typed; where the field is empty, Rank Math's template output (an
excerpt, often too long or too short) gives way to the theme's description.
The front page and the other archives have no field of their own and keep
Rank Math's settings. Every description is cut at a word boundary within 160
characters, and a Glossary definition under 70 characters gains a line that
names the term. A Glossary entry's title tag reads "<name>: meaning in Islam" where it fits
the budget, and its description leads "<name> in Islam: <definition>"; an
entry named like a section or a tag reads "<name>: definition", so no two
indexable pages share one. An entry may carry `title_tag` and `meta_desc`,
which win (1.223.0, from the audit's list of retitles). On the front page the
theme removes any Article node Rank Math adds, since a static front page can
inherit its Article default.
A block theme prints its title through `_block_template_render_title_tag()`,
which Rank Math does not move into its own block as it moves
`_wp_render_title_tag()`, so every page carried two title tags; the theme
drops the block theme's one whenever Rank Math prints its own.
`tests/seo-description-test.php` covers the rule.

### D87. Tag names are lowercase

The owner asked on 2026-12-19 that tags be lowercase, chosen for search and six at most to a post, and chose on the same day to keep the existing names rather than recast them as search phrases. Every name in the tag list of `inc/data/seed.json` is lowercase, and so is every article's list; slugs were lowercase already, so no address changes. `bin/check-content.py` fails a capitalised tag in the list or on an article, and keeps its rule of three to six tags. Seeding matches a tag term by its slug, and `boi_ensure_seed_terms()` in `inc/setup.php` now renames a term whose name differs from the list only in capitals. `BOI_TERMS_VERSION` is 4 (and `terms_version` in the seed), so the term migration runs once more on a site seeded before 1.219.0 and its tags take the lowercase names; any other name the owner has given a tag is left alone.

### D86. Bible links are checked against the Bible site's own source

The owner restated on 2026-12-19 that every Bible verse cited links to the Bible site (`.claude/VOICE.md` section 7), and named its theme's repository (menj/TBE) as the source. The site gives a verse its `#vN` anchor only when the verse is in its text, so a well-formed address can still land nowhere: the ESV omits John 5:4, and the site's 4 Ezra is 2 Esdras 3 to 14 numbered 1 to 12. `bin/tbe-verse-map.py` reads a checkout of that repository (the 66 books from `data/esv/`, the further books from `data/further/` as listed in `data/canons.json`) and writes `tests/tbe-verses.json`; `tests/bible-links-test.php` fails a link to a chapter or verse not in it, a "Book chapter:verse" reference with no link, and a reference that continues a linked one with no link of its own. Chapter references ("Acts 9") link to the chapter page. A further book cited in its standard numbering keeps that reference as the anchor and links to the site's place for the verse (1 Enoch 1:9 at 2:1, 4 Ezra 14:9 at 12:9). References the site cannot serve (the Ascension of Isaiah, 3 Enoch, a Septuagint numbering, a reference inside a cited title or a plain-text caption) stay unlinked and are listed in the test with the reason. Rebuild the map when the site adds a book.

### D85. Every article is audited against the owner's quality framework

The owner asked on 2026-12-18 for his AI content quality framework (version 2.0: forty checks on intent, evidence, citations, links, claims and accountability) to be applied to the whole site. `bin/audit-quality.py` runs the checks a script can make with evidence: notes that name no source, Bible and Quran references left unlinked, internal links to unknown addresses, articles that link to fewer than two others, unnamed authorities ("scholars say") with no source in the paragraph, filler, undated time words, images without alt text, excerpt length and paragraphs repeated across articles. Quotations are skipped, since a quotation keeps its words. It gives each article a mechanical score and no quality score: accuracy, originality and experience need a reader, and the framework withholds a score where the evidence is short. The owner's rules in `.claude/VOICE.md` and `.claude/FARUQI.md` govern where the two differ; the framework's call to "disclose bias" never means a concession to a critic of Islam. The framework forbids publishing without human approval, so its findings and fixes go to the owner, and a merge is the approval. The first pass (1.217.0) linked 108 scripture references, gave 46 hadith notes their numbers, linked web and internal sources in 28 notes, named the authority in four claims and dated two, and added contextual links between articles, each first mention outside quotations, headings and notes, never to an article scheduled later. The open items are kept in `.claude/QUALITY-AUDIT.md`.

### D84. Memes are shared as JPEG, from the theme's own folder

The owner asked on 2026-12-13 for readers to be able to download and use the
site's memes. They live on the Memes page (`/memes/`), a standing page seeded
like the Sitemap, whose `bestofislam/memes` block (`inc/memes.php`) reads
`inc/data/memes.json`. Each meme ships twice in `assets/images/memes/`: an AVIF
of 800×800 for the page, which keeps it light, and the full-size JPEG for the
download, since the apps where memes are shared take JPEG everywhere and AVIF
only in some. The AVIF-only rule of 1.212.0 governs the media library, so
these theme files sit outside it. The download link carries the `download`
attribute with the name `best-of-islam-{slug}.jpg`, so a phone or browser
saves the file under the site's name. Each meme is a card in the front page's style, on a grid that steps out of the reading column to the wide size, and the page carries no contents box, since its card titles are no outline, and no drop cap: the owner asked for neither (2026-12-13). The first five answer the claim that the
verb yarkabun ("they ride") is sexual slang; their banners carry the owner's
line "Without lies Christianity dies" in place of the address of the site they
first ran on. Captions follow `.claude/VOICE.md`: Bible verses quoted in the
World English Bible and linked as its section 7 sets out. A meme never depicts a
prophet (D30). A new meme needs its entry, both files, a title, alt text that
reads out the words in the picture, and a caption; `bin/check-content.py`
enforces that.

### D83. Gospel and gospel; keywords run at 1 to 3 per cent

The owner's rules of 2026-12-13. "Gospel" with a capital G names the Gospel
given to Jesus, the Injil of the Quran ("the people of the Gospel", "the Torah
and the Gospel"). The books Christians hold as canonical take a small g: the
gospels, the four gospels, the gospel of John, Mark's gospel, the synoptic
gospels, a Greek gospel book. Quotations and the titles of published works
keep their own spelling, and so do the titles of works outside the canon (the
Gospel of Thomas, the Gospel of Barnabas, the Arabic Gospel of the Infancy).
The Glossary linker already leaves "gospel" and "gospels" unlinked
(`boi_gl_stoplist()`), so the Injil entry is reached by "Injil".

Each keyword an article targets runs at 1 to 3 per cent of its words (the
count of the phrase divided by the word count), with the exact figure set by
the length of the article and what reads naturally. The keyword also stands in
the title, the excerpt, the SEO title where it fits, and at least one entry
title. In 1.214.0 seven listicles answer questions found in a competitor's
ranking keywords, nine existing articles carry their own phrase at that rate,
and seven more link to the new pieces. `.claude/VOICE.md` section 4 holds both
rules.

### D82. A Glossary term inside a proper name is never linked

The owner's rule of 2026-12-13, after "Apologetics" was linked inside "Acts
17 Apologetics": a Glossary link never lands on part of a proper name. The
part-of-a-name test (`boi_gl_part_of_name()`) runs for every entry. A
capitalised match beside another capitalised word, with any numbers between
them, is part of a name, unless that word may open a sentence (The, Most,
Prophet and the like) or is a possessive (God's Messenger). A capitalised
match before an Arabic article or a nasab, or after a kunya, a title or an
initial, is part of a name. A part of a hyphenated compound (mid-afternoon,
father-in-law) is never linked. A lowercase match of an entry that is not a
prophet or a person is tested only for the hyphen, so "the caliph
al-Ma'mun" still links caliph. The link goes to the next plain mention.
`tests/glossary-links-test.php` holds fixed cases for each branch, and any
new false link found on the site is added there before it is fixed.

From 1.213.0 a term is found however an article spells it. `boi_gl_needle()`
lets each letter of a Glossary phrase match its marked forms (a as ā, h as
ḥ, s as ṣ and so on) and allows the ʿayn and hamza marks (ʿ ʾ) after any
letter and before the first, so "Qurʾān", "ʿĀʾisha" and "Abū Ḥanīfa" link
as "Quran", "Aisha" and "Abu Hanifa" do; `boi_gl_fold()` gives the quick key
test the same reading. An Arabic article joined by a hyphen is read past
when the guard looks at the word before, so "ʿAbd al-Raḥmān" is a name and
"Surah al-Ikhlas" (surah, sura and surat open no name) still links. A
lowercase nasab or kunya after a capitalised name ("Hisham ibn Saʿd") is part
of that name. The aliases "Al-Hasan" (Hasan ibn Ali) and all aliases of the
divine name al-Hakim were dropped, since the articles use those words for
other men.

### D64. Articles speak in the editorial voice, and every citation is checked

The owner asked on 2026-11-23 for every article, glossary entry and site page to follow three of his writing skills: his voice profile, his anti-AI writing style and his academic-research method. `.claude/VOICE.md` is the working summary. Articles speak as an editorial *we*; they open with the claim being answered and state their purpose once, in paragraph 2 or 3 ("This article aims to provide context to [...], insha'Allah"); contested terms from the opponent's vocabulary are put in quotation marks; paragraphs run to one to three sentences; the verdict comes last, under "The bottom line". The sentence rules ban contractions, em dashes, contrastive negation and a list of overused words and phrases. Every citation is checked against its source for existence and faithfulness, and the results are kept in `docs/CITATIONS.md`. The site's own conventions stay: "(peace be upon him)" at first mention and the rest of D20. The work is done in phases across the 191 articles, the glossary and the pages. From 1.203.0 the full skill is kept at `.claude/skills/anti-ai-writing-style/SKILL.md`, and `bin/check-voice.py` audits every human-facing text against its hard rules in CI; reviewed literal uses are listed by location in `bin/voice-allow.json`. The owner ruled on 2026-12-07 that articles carry no grading labels ("Strength:", "Verdict:", tallies by strength, "graded" in titles); each point is stated plainly. Hadith grading stays.

The site pages followed in 1.172.0 (Phase 4d). Seeded standing pages are kept up to date only while unedited: `boi_migrate_pages()` covers About, FAQ, Contact, Sources and standards, Sitemap, Privacy and Memes, and a page with no stored record counts as unedited when it holds the theme's current text or a version listed under `previous` in `inc/data/seed.json`.

### D20. Articles follow Islamic English conventions

New articles follow the conventions of Ismail al Faruqi's *Toward Islamic
English*: terms that carry a settled Islamic meaning (*salah*, *zakah*, *hajj*,
*fiqh*, *hadith*, *taqwa*, *tawhid*) stay in their Arabic form and are glossed
once on first use, instead of being translated to "prayer", "charity" and the
like; the Prophet's name is spelled Muhammad and is followed by an
invocation of peace at first mention in an article; the words of the call to
prayer and the names of the lunar months are given in Arabic. Where an article
discusses divine transcendence, the Quran's language about God, or Islamic art,
it draws on Faruqi's *Divine Transcendence and Its Expression*, and cites it
in the Notes. The conventions are for clarity and respect, and apply to prose
written for this site. They do not change quotations.
