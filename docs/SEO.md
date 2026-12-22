# Search engine practice

How the theme applies Google's Search Engine Optimization Starter Guide and its
list of structured data that Google Search supports, and how it behaves beside
Rank Math. The theme makes the site legible. It does not try to manipulate
ranking, and the guide itself says to write for readers first.

## Advertising and search visibility

Site Kit applies `googlesitekit_adsense_tag_blocked` and `googlesitekit_adsense_tag_amp_blocked` when registering AdSense tags. Both filters preserve existing blocks. They exclude search, archives, attachments, errors, previews, feeds, embeds, protected and unlisted pages, the glossary directory, contact forms, privacy, memes and the HTML sitemap. Individual glossary definitions remain subject to editorial review. Standalone snippets, tag managers and other plugins have separate controls.

The filters do not alter canonicals, sitemaps, robots directives or consent. Check the active injector and Auto ads settings in the publisher account. Check the privacy notice against the actual vendors before enabling advertising.

## Starter Guide, page by page

| Guide topic | What the theme does | Where |
|---|---|---|
| Unique, accurate page titles | Every title tag reads `<page> | Best of Islam` and stays under 60 characters (D47). Articles use a short `seo_title` from the seed where the headline is too long; Glossary entries with long names carry one in their data; section archives use the section name; the front page leads with its focus ("Objections to Islam, answered | Best of Islam"); an author archive reads "Articles by <name>", or "Who writes Best of Islam" when the author account carries the site's own name, so the tag never repeats it. A Glossary entry named like a section or a tag reads "<name>: definition", so the two pages never share a title. Anything still too long is cut at a word boundary, and `bin/check-content.py` refuses a seed or Glossary title that would overflow. | `inc/seo.php` |
| Description meta tag | One per page: the excerpt on articles, the definition on glossary entries (with a line naming the term when the definition is under 70 characters), every one cut at a word boundary within 160 characters, the section description on archives, a written promise on the front page. None on search results. | `inc/seo.php` |
| URLs with words | Slugs are words (`/who-is-allah/`, `/glossary/hijab/`, `/topic/history/`). Set Settings, Permalinks to Post name so an article has one address; old dated addresses redirect by slug. | WordPress |
| One version of a URL | Canonical link on every indexable view; `redirect_canonical` for the rest. | `inc/seo.php` |
| Navigation and breadcrumbs | Eight sections in the header and footer, breadcrumb trail with BreadcrumbList markup, a "Read next" card and a Keep reading grid of six related articles (two rows of three) on every article, the first mention of each glossary term linked in the text, related terms and articles on glossary entries, and a text link for every article (no drop-downs or image maps). | `parts/`, `inc/seo.php`, `inc/reading.php`, `inc/glossary.php` |
| Sitemap for users and for search engines | An HTML Sitemap page (an index of the sections, then each section's articles grouped by subcategory in reading order, then the standing pages), the core XML sitemap (articles, pages, glossary, sections; users, categories and tags left out; unlisted articles excluded) and an image sitemap at `/sitemap-images.xml` with the featured image and the images in the text of each article. | `inc/setup.php`, `inc/seo.php` |
| Useful 404 page | Real HTTP 404, the site's own design, a way home, the sections and the latest articles. | `templates/404.html` |
| Quality content | Each article is a numbered argument with sources in Notes; each glossary entry defines the term, says what it means, and cites. | `content/`, `inc/glossary-data/` |
| Anchor text | Links in running text are the name of what they point to; the glossary linker links the term itself; the lead card's button carries the article title. | `inc/glossary-links.php`, `inc/features.php` |
| Images: alt text, file names, one directory, common formats | Every image has alt text and a descriptive file name (the article slug), all in `assets/images/`, as AVIF. Credit shown beneath each. | `inc/images.php`, `inc/inline-images.php` |
| Heading tags | One h1 per page (the site name in the header is not a heading); the article title is the h1, entries are h2, notes h3. | `templates/`, `blocks/` |
| robots.txt | Search results disallowed; nothing sensitive is hidden with it. Search results and paged archives also carry noindex. | `inc/seo.php` |
| nofollow | Core adds `rel="nofollow ugc"` to comment links; links the owner configures under Contextual Links go only to approved domains. | core, `inc/contextual-links.php` |
| Mobile | Responsive layout, one URL for every device, no separate mobile site. | `assets/css/` |
| Promotion | RSS feed with autodiscovery, follow links, shareable articles. A shared link previews with its title, description and picture: Open Graph and Twitter Card tags on every indexable view, using the same title, description and canonical address as the search tags. The picture is a JPEG copy of the featured image (link previews do not show AVIF), made once in `uploads/boi-share/` and made again when the image changes. | core, `inc/features.php`, `inc/social-meta.php` |
| Free webmaster tools | Fields for the Search Console and Bing verification codes (Appearance, Best of Islam, Search engines); submit `/wp-sitemap.xml`. | `inc/settings.php`, `inc/seo.php` |

## Structured data Google Search supports

Google's list, as of June 2026, and where each feature applies to this site.

| Feature | Used | Notes |
|---|---|---|
| Article | Yes | Every article: headline, description, dates, author, publisher, section and images. |
| Breadcrumb | Yes | Every page with a trail. |
| Image metadata | Yes | Licence, creator, credit and acquire-licence page on the featured image and on the two images in the text. |
| Organization | Yes | Every page: name, logo, `sameAs` links. WebSite beside it, for the site name and the search. |
| Profile page | Yes | Author archives: ProfilePage with the author as a Person. |
| Carousel, Course, Dataset, Event, Job posting, Local business, Math solver, Movie, Product, Recipe, Review snippet, Software app, Vacation rental, Employer rating | No | The site has none of these things. |
| Discussion forum, Q&A, Education Q&A | No | The site has no user-generated discussion, and its questions are the site's own answers rather than a quiz. |
| Video | No | There is no video. Add VideoObject if videos are embedded later. |
| Speakable | Marked | Google reads it only for news publishers. The page node names the title and, on a Reflection, the summary. |
| Subscription and paywalled content | No | Nothing is paywalled. |

Every page has one graph, built in `inc/schema-graph.php` (SSOT D50). Beside
the features above it holds ItemList for each listicle, FAQPage for the
front-page questions, a DefinedTermSet for the Glossary, the header, footer
and menus, the page type, and the Qur'an quotations and notes an article
cites. They describe their pages
accurately. Google restricts FAQ rich results to a narrow class of sites, so
none is promised. The owner keeps all three for AI answer engines (GEO, AEO).

Validate with the Rich Results Test after any change.

## Rank Math

With Rank Math active, the theme does not repeat what the plugin does, and
supplies the plugin with what only the theme knows (`inc/rank-math.php`):

| Concern | Without Rank Math | With Rank Math |
|---|---|---|
| Titles | Theme | Rank Math, held to `<page> \| Best of Islam` under 60 characters by the theme's `rank_math/frontend/title` filter; the block theme's own title tag is dropped so the page has one (D81) |
| Description | Theme | Rank Math where the owner filled its field for the post, page or term; otherwise the theme's text replaces Rank Math's template output (D81) |
| Canonical link | Theme | Rank Math |
| Robots directives | Theme (`wp_robots`) | Rank Math, told to noindex search results and paged archives |
| XML sitemap | Core, filtered | Rank Math, told to leave out unlisted articles |
| Article, Organization, WebSite, ProfilePage | Theme graph | Rank Math graph, with the theme's properties added where Rank Math has none |
| Image licence and credit | In the theme's Article | Added to Rank Math's primary image |
| Images in the text | ImageObjects in the theme's graph | Added to Rank Math's graph |
| Breadcrumb markup | Theme | Rank Math when its breadcrumbs are on, otherwise the theme |
| Verification codes | Theme settings | Rank Math's Webmaster Tools |
| Open Graph and Twitter Card tags | Theme | Rank Math |
| ItemList, FAQPage, DefinedTermSet, quotations, citations, header, footer and menus | Theme graph | Merged into Rank Math's graph by `@id`; the theme prints no second block |
| Image sitemap | Theme, at `/sitemap-images.xml`, named in robots.txt | Rank Math's sitemap, which lists each post's images |

Rank Math's Image SEO module may rewrite alt text and titles; turn it off for
this site, since every image already carries its own.
