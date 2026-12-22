=== Best of Islam ===
Contributors: menj
Requires at least: 6.7
Tested up to: 7.1
Requires PHP: 8.4
Stable tag: 1.226.0
Template: twentytwentyfive
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

The child theme of Twenty Twenty-Five that runs bestofislam.org: numbered objections to Islam, each answered from the Quran, the hadith and the historical record.

== Description ==

Best of Islam is a block child theme for one site, bestofislam.org. Each article is a numbered list. An entry states an objection to Islam in the objector's own terms, then answers it.

Apart from its parent theme, Twenty Twenty-Five, everything the site needs ships in this theme. There is no companion plugin. The theme builds the site on activation: 8 sections, the standing pages, the menus and 271 articles, each with a featured image and at least 2 more in its text. A Glossary of 828 Arabic and Islamic terms sits at /glossary/.

Twenty Twenty-Five 1.5 or later must stay installed. Best of Islam takes its templates and base styles from it.

== Features ==

* Listicle and Listicle Entry blocks, rendered on the server, so rank numbers and vote tallies always match the page. Lists count down or up and renumber themselves when you add, move or remove an entry.
* A Theme toggle block for the light and dark appearance.
* A section taxonomy (listicle-topic) at /topic/<section>/, with categories and tags on every seeded article.
* A reading order in 7 parts, with a "Read next" card at the foot of every article.
* 45 questions with short answers, linked to their articles, on the front page and in a panel on each article.
* A Glossary of 828 entries with Arabic script, a search box and an A to Z index, linked from the first mention of a term in an article.
* Contextual links from phrases in articles to other articles here and to inner pages of other sites, set under Appearance, Contextual Links.
* Optional visitor voting, rate limited and stored in its own table. It is off by default.
* A contact form with a nonce, a honeypot and a rate limit, sent with wp_mail().
* Search with readable addresses such as /search/Paul/, filters for kind and section, and links straight to the matching entry.
* Titles, meta descriptions, canonical links, breadcrumbs and one JSON-LD graph per page: Article, ItemList, FAQPage, BreadcrumbList, ProfilePage, Organization, WebSite and a DefinedTermSet for the Glossary. With Rank Math, Yoast SEO, All in One SEO or SEOPress active, the theme hands over what the plugin does and adds only what it cannot know, such as each image's licence and credit.
* On each article: the updated and reviewed dates under the title, an "In short" box of key points with the questions the piece answers, a list of its sections, a next step in the middle, a FAQ style for questions and ruled tables.
* A reading progress bar on single posts and pages, in the palette, with its edge, height, colour and post types set on the Display tab.
* Unlisted posts and pages, a private login address, security headers, a spam gate for gambling spam and a Security tab with a spam scan, clean-up tools and attack reports.
* Branded maintenance, database and PHP error pages, with email alerts.
* Bundled fonts: EB Garamond, Platypi, Ysabeau Office, Vollkorn, Noto Naskh Arabic and KFGQPC HAFS Uthmanic Script for Quranic verses. The script faces are scoped by unicode-range, so a page downloads them only when it has text in that script. 4 more script faces activate when the site owner drops in the licensed files (assets/fonts/scripts/README.md).

== Installation ==

1. Install Twenty Twenty-Five 1.5 or later and leave it in the themes folder.
2. Upload bestofislam-<version>.zip under Appearance, Themes, Add New, and activate it.
3. On activation the theme creates its votes table and fills the site. Images are copied into the media library 3 at a time as pages load. Until a copy arrives, the copy bundled with the theme is shown.
4. Open Appearance, Theme Options and work through the tabs.

To install by FTP, turn on hidden files in your FTP program, upload the bestofislam folder to wp-content/themes/, then activate it under Appearance, Themes.

= Updating from the dashboard =

Upload the new zip under Appearance, Themes, Add New, and choose "Replace active with uploaded". Then open any admin page. The theme brings its tables, terms, error pages and unedited seeded articles up to date by itself. The Content tab lists any seeded article it could not update because it may have been edited.

= Updating by FTP =

1. Turn on hidden files in your FTP program. The theme carries files whose names begin with a dot, such as .htaccess, which keep its private files closed to visitors. In FileZilla: Server, Force showing hidden files.
2. Upload the new bestofislam folder next to the old one under a temporary name, such as wp-content/themes/bestofislam-new. Send its .htaccess files first: the one at the top of the folder, then the one in docs, and those in bin and tests when your copy has them. On Apache they close the theme's private files to visitors while the rest arrives. On Nginx, which ignores them, add the server rules from README.md before the first FTP update. Wait until every file has arrived.
3. Rename the old folder to bestofislam-old and, straight after, rename bestofislam-new to bestofislam. Between the two renames the site has no bestofislam folder and its pages may fail for that moment, so do them one after the other and keep the admin closed until both are done.
4. Open any admin page, check the site, then delete bestofislam-old.

If you upload straight over the live folder and the copy stops halfway, leaving one of the theme's files missing or broken, visitors see a short "Updating, back in a minute" page with a 503 status instead of an error, and the admin names the files still missing. Upload them and the site returns. That page comes from functions.php, so it cannot help while functions.php itself is missing or half written, or in the moment between the two renames above. It checks the PHP files and the data files the theme lists in functions.php: a missing stylesheet, font or image, or a file cut short at a point where it still reads as valid, slips past it. The temporary-folder method avoids those cases: an upload that stops there leaves the live theme untouched.

Never upload a fresh copy of WordPress itself over the site without keeping wp-config.php. That file holds the database details; without it WordPress opens its installer to anyone who visits.

docs/UPGRADING.md has the notes for each version. On a live server the theme removes its docs folder after the update, so read the copy in the zip.

== Usage ==

Appearance, Theme Options holds the settings in 10 tabs. Each tab opens with a note on how to use it, and each saves only its own fields.

* Display: rank badges, the lead and list (category tabs, arrows and motion, an accent colour), the entry image size, article switches (the contents list, the next step in the middle of an article and the Basmala at the head of each article), the front-page hero image, editor's picks, follow links, the reading progress bar and the contact form recipient.
* Abstract: the summary box at the top of each article. Switch it off, change its label, pick one of four styles (Ruled, Card, Academic, Minimal) and choose its colours from the theme azure, six presets or your own accent. To write a different abstract for one article, add the Abstract block to it.
* Schema: the default list markup, ItemList or none. One listicle can override it in its block sidebar.
* Voting: switch voting on, limit it to logged-in users and set the votes per visitor in 10 minutes. The 20 latest votes are listed.
* Content: run population again, see how many images have reached the media library, and choose which seeded articles that differ from this release to replace. Switch on "Replace edited articles" to have every update give your edited articles the new text as well. Your text is kept as a revision first, and an article you chose to keep stays yours.
* Search engines: meta descriptions, Google and Bing verification codes, and readable search addresses.
* Access: the private login address, the security headers and the list of unlisted items.
* Security: switches for XML-RPC, application passwords, REST writes from outside the browser, the spam gate and 410 Gone, then the spam tools and reports.
* Errors: the branded error pages, email alerts and the minutes between 2 alerts. The tab shows whether each page is installed, and gives the lines to paste into .htaccess for the errors the web server answers itself.

Appearance, Contextual Links holds 3 more tabs:

* Domains: the other sites links may lead to.
* Phrases: your own phrase and address pairs, which win over the shared list. Each article also has its own list in the editor.
* Rules: switches and caps for links to this site and to other sites, whether outside links open a new tab, and the pages that never receive links.

To write a list, insert the Listicle starter pattern, or add a Listicle block and fill its entries. Each entry takes a title, an optional image, an optional objection, an optional outbound link and the answer as ordinary blocks. Then assign the article to a section.

Colours and type sizes live in the Site Editor, under Styles. The theme ships 2 style variations, Best of Islam and Best of Islam Night.

== Frequently Asked Questions ==

= Do I need any plugins? =

Every feature is in the theme, so the site runs with none. Rank Math and the other SEO plugins are optional, and the theme steps aside for them where they overlap.

= I installed Unlist Posts & Pages, Pretty Search Permalinks or WPS Hide Login. What happens? =

While one of them is active, the theme leaves that job to the plugin. Deactivate the plugin and the theme takes over, carrying its saved settings across. The private login address still has to be switched on in the Access tab.

= I am locked out after changing the login address. =

Add define( 'BOI_HIDE_LOGIN', false ); to wp-config.php and log in at wp-login.php. Then fix the address in the Access tab.

= A tool I use stopped publishing after an update. =

The Security tab turns off XML-RPC, application passwords and REST writes from outside the browser by default, because spam tools use them. Switch off the one your tool needs. Every login sent through XML-RPC, with a password or any other credential, is refused while either the XML-RPC switch or the REST switch is on (the REST switch guards that route too), so a tool that logs in to XML-RPC needs both off. A tool that writes through the REST API with an application password needs both the REST switch and the application-password switch off; one that uses a logged-in browser session needs neither. In an emergency, define( 'BOI_SECURITY_LOCK', false ); in wp-config.php lifts all 3. That works in PHP at once; on Apache the xmlrpc.php block in .htaccess may stay until the theme next checks it from an admin page, so to let XML-RPC through at once, also delete the lines between # BEGIN Block xmlrpc.php and # END Block xmlrpc.php in the site's .htaccess.

= Why is there no colour picker in Theme Options? =

Colours are theme.json tokens. Change them in the Site Editor under Styles, or pick a style variation, and the whole site follows, the Theme Options screen included.

= How do I add key points or a review date to an article? =

Open the article and find the Key points and review box below the text. Type one key point a line; they show in the "In short" box at the head of the article. Pick the day you last checked the article against its sources; it shows under the title as Reviewed. Leave a field empty to show nothing.

= I chose "Your latest posts" under Settings, Reading. Will an update undo it? =

From 1.98.0 the front page follows Settings, Reading. With "Your latest posts" the site shows the posts index, and later population runs leave that choice alone.

= What are the error pages? =

WordPress shows a plain screen when it is updating, when PHP fails or when the database is down. The theme replaces those screens with its own, and can email you when one appears. It also ships pages for the errors your web server answers before WordPress starts (403, 500, 502, 503 and 504). The Errors tab shows their state and the lines for .htaccess.

= Why did the theme delete .git, tools and tests from its folder? =

They are development files, and a web server can hand them to anyone who asks. On a live server the theme removes them on the first visit after an update, and looks again every hour in case an upload has brought them back. Until then Apache refuses them through the theme's .htaccess; Nginx does so only if the host has added the rules in README.md. A site where you work on the theme keeps them: set WP_ENVIRONMENT_TYPE to local or development in wp-config.php, or add define( 'BOI_KEEP_DEV_FILES', true );.

= What do the security headers do? =

They ask browsers not to show the site inside another site's frame, not to guess file types, and to send other sites only your address, never the page a reader came from. They are on by default under the Access tab. HSTS, which tells browsers to use HTTPS for a year, is off until you switch it on, because it cannot be undone from the site.

= Can I translate the theme? =

Yes. The text domain is bestofislam. Put bestofislam-<locale>.mo in the theme's languages folder or in wp-content/languages/themes.

= My site is in a subfolder. Where does the browser icon go? =

Browsers ask for /favicon.ico at the top of the domain, such as example.com/favicon.ico, even when the site lives in example.com/blog/. WordPress never sees that request, so put a copy of the theme's favicon.ico in the domain root folder. The icon tags in each page cover the pages either way.

== Privacy ==

The theme sends nothing to another server. It loads no fonts, scripts, styles or images from a third party, and it has no analytics, tracking or advertising.

What it does keep:

* Votes, when voting is switched on: the post, the entry, the time and a salted SHA-256 hash of the visitor's IP address and browser string (or of the user ID for a logged-in user). The address itself is never stored. The visitor's browser also keeps a list of the entries it voted for, in localStorage.
* The contact form emails the message to the site's recipient and stores nothing. A hash of the sender's IP address is kept for 1 hour to enforce the rate limit.
* The appearance toggle saves the reader's choice of light or dark in localStorage. It never leaves the browser.
* For security, the theme records failed logins by account name with the IP addresses they came from, for 24 hours; each administrator's last login time and IP address; daily counts of refused requests; and a capped log of held spam and admin actions with IP addresses. Only administrators see them, on the Security tab, and the log can be cleared there.
* Error alerts, when switched on, email the error, the path of the page that failed (never its query string) and the time to the site administrator.

The seeded Privacy page says the same in plain words. If you switch on voting, check that it still matches your site.

== Copyright ==

Best of Islam, Copyright 2026 Mohd Elfie Nieshaem Juferi. The theme's code is licensed under the GNU General Public License v3 or later. The full text is in the LICENSE file.

Bundled resources keep their owners' licences. docs/CREDITS.md lists each one with its source.

* EB Garamond, Platypi, Ysabeau Office, Vollkorn and Noto Naskh Arabic: SIL Open Font License 1.1, with the licence text beside each font.
* KFGQPC HAFS Uthmanic Script: King Fahd Glorious Quran Printing Complex, under its own licence (assets/fonts/scripts/kfgqpc-hafs-uthmanic-script-LICENSE.txt).
* Minimalist Social & Platform Icons Pack 2.8: GNU General Public License (assets/icons/LICENSE.txt).
* LinkedIn and Scribd icons: Font Awesome Free 6.7.2, CC BY 4.0, credited on the site beside the icons.
* Photographs: public domain or CC0 from Wikimedia Commons and Flickr, the Pexels licence and the Pixabay Content Licence, credited under each image and on the Sources and standards page.
* Code carried under GPLv2-or-later and MIT grants: the notices those licences require are kept in docs/CREDITS.md.

== Changelog ==

= 1.226.0 =
Revised article introductions and cards, added two comparisons, checked disputed citations in twelve articles and expanded the evidence in 56 glossary entries. Public lists omit protected articles. Site Kit skips utility screens for AdSense.

= 1.225.0 =
The questions link opens the full list. Ten pairs of Glossary entries now share definitions. Seven articles have revised introductions or evidence.

= 1.224.0 =
* Two new articles: "Asr prayer: 5 things to know about the afternoon prayer" and "Bismillah: 5 things to know about its meaning, Arabic and use", each with questions and answers.
* A new Glossary entry, Mahram: who counts under Quran 4:23, the rules for travel, and how the word is used in Malaysia.

= 1.223.0 =
* The Glossary opens on a card for each letter, and each letter has its own page with its own title, so no page carries all 827 entries. Search suggestions load the first time the box is used.
* Glossary entries get clearer title tags ("Sawm: meaning in Islam") and descriptions that lead with the term, and seven much-searched entries carry their own.
* On the front page, an Article type added by Rank Math is removed.
* Two articles, on whether Allah is the same God and on Paradise in Islam and Christianity, now open with a direct answer.
* Seven Glossary entries are much fuller, each with questions and answers: Taqiyya, Dajjal, Mahdi, Jazakallah khair, Begotten, Fitna and Iman.

= 1.222.0 =
* The foot of each article is tidier. The tags follow the text as a row of chips, the "Add as preferred source" link sits at the end of the share buttons in the same shape, and the previous and next articles are two labelled cards above "Keep reading".

= 1.221.1 =
* The article on Isaiah 7:14 and the virgin birth now argues from the Hebrew, the Greek and the Quran alone, under a new title: "Does Isaiah 7:14 predict the virgin birth? 8 answers".

= 1.221.0 =
* A new listicle answers the case that Isaiah 7:14 has a "double fulfilment" in the virgin birth. It reads the verse in Hebrew and Greek, sets out what that reading concedes about the first fulfilment, and ends with what the Quran teaches about the birth of Jesus.

= 1.220.0 =
* A new listicle answers eight charges against Muhammad from one post on X: child marriage, rape, murder, war, adultery, a slave woman "in his wife's bed", owning and selling slaves, and "60,000 terrorist attacks". Each charge is read against the source it cites, and each points to the full article on the subject. A second new listicle checks nine claims from the bookstore of Bill Warner's Political Islam, from "51% of Islamic doctrine is about non-Muslims" to the slave trade, against the sources it names.

= 1.219.0 =
* Four listicles answer a ministry page that tells readers Islam has killed 270 million people, is 84 percent politics, threatens the US Constitution through sharia, and is exposed by former terrorists: each claim is traced to its source and checked. Tag names are now lowercase. In the Glossary, 1,599 Quran references and 14 hadith citations now link to the text, 716 related-term links run both ways, 44 entries list related articles, and 24 short entries and 7 people without dates are filled in.

= 1.218.0 =
* Every Bible reference in the articles and the Glossary now links to its verse or chapter. References that followed a linked one ("Genesis 6:5; 6:6") and chapter references such as "Acts 9" were plain text; 355 now link. Each link was checked against the source of the Bible site, and three that pointed to the wrong place were corrected.

= 1.217.0 =
* A quality audit of every article. Bible and Quran references that were plain text now link to the verse, hadith notes give the number of the report and link to it, notes that pointed to "the site's article" or to a web page now link to it, and unnamed "scholars" and "historians" are named. Many articles now link to the articles they mention.

= 1.216.0 =
* The article on Adam and Eve in Genesis and the Quran sets the rabbis' verdict on Adam beside the Quran's. The Babylonian Talmud (Sanhedrin 38b) calls him a heretic and a denier of God, and Genesis Rabbah 21:7 records a view that he was shut out of the World to Come. The Quran says his Lord chose him.

= 1.215.0 =
* A Memes page at /memes/ holds memes readers may download and share: five on the claim that the Arabic verb yarkabun ("they ride") is sexual slang. Each shows with its caption and a button that downloads the full-size JPEG. The footer links to it as "Memes to share".

= 1.214.0 =
* Seven new articles answer questions readers search for: Song of Solomon 5:16 and Muhammad, Cain and Abel in the Quran, whether salvation in Islam is by works, whether the Mahdi is the Antichrist, the sects of Islam and the hadith of the 73 sects, who sold Joseph in Genesis, and Chrislam. Each has its abstract, three images and its place in the reading order.
* Nine articles carry their search phrase through the text, among them contradictions in the Quran, sharia law, taqiyya, predestination, the Satanic Verses and whether the Quran has been changed; seven more link to the new articles.
* "Gospel" keeps its capital only for the Gospel given to Jesus, the Injil. The four gospels and the other books of the New Testament take a small g across the articles, the Glossary and the image captions.

= 1.213.0 =
* Glossary links now find a term however it is spelled in an article, with or without its accents and the marks for ʿayn and hamza: tafsīr, Qurʾān, ʿĀʾisha and Abū Ḥanīfa link as tafsir, Quran, Aisha and Abu Hanifa do.
* Forty-two new Glossary entries: the Trinity, the Torah (Tawrat), the Psalms (Zabur), the Shiʿa, muhaymin, tawatur, bila kayf and iltifat; eighteen classical scholars, among them al-Tabari, Ibn Kathir, Ibn Hajar, al-Tirmidhi, Malik, al-Shafiʿi and Ibn Taymiyya; and seventeen on the Christian record, among them the Septuagint, the Masoretic Text, the Council of Nicaea, Irenaeus, Origen, Tertullian, Augustine and Codex Sinaiticus.
* "Al-Hasan" and "al-Hakim" no longer link to Hasan ibn Ali and the divine name al-Hakim, since the articles use them for other men, and "Hisham ibn Saʿd" no longer links to the historian Ibn Saʿd.

= 1.212.0 =
* The Sitemap page counts each article once in its summary, even when the article is filed under two sections.
* Pages no longer load WordPress's emoji script, one request fewer on every page.
* AVIF is the only format for JPEG pictures in the media library: a JPEG upload becomes AVIF, and the JPEGs already there are converted in the background, a few a minute, with their JPEG files deleted.
* The front-page hero loads an AVIF picture no wider than 1536 pixels, where it loaded the original upload of up to 475 KB.

= 1.211.0 =
* A Glossary link no longer lands on a word inside a proper name: "Apologetics" in "Acts 17 Apologetics", "Arabia" in "Saudi Arabia", "Rahman" in "Fazlur Rahman" and the like are left as written, and the link goes to the next plain mention.
* The writing check now covers every interface string in the theme's PHP, the section descriptions and the listicle title tags, and catches more stock phrases. Seven articles lose a repeated three-part sentence pattern.

= 1.210.0 =
* The Sitemap page is redesigned: an index of the sections at the top, then each section with its description and its articles grouped by subcategory, numbered and in reading order, in two balanced columns on a wide screen. The contents box, the drop cap and the preferred-source button no longer appear on it.

= 1.209.0 =
* Two new articles: seven answers to the essay that says the prophet like Moses in Deuteronomy 18 must come from Israel, and six facts on the claim that the Prophet borrowed the mark on the Dajjal's forehead from Jewish texts.
* The 51 generated star pictures in 17 articles are replaced with museum pieces and photographs.
* With Rank Math active, every page carried two title tags; it now carries one. The theme's description fills any Rank Math field left empty, every description stays within 160 characters, and a Glossary entry named like a section has a title of its own.

= 1.208.0 =
* New article: the Milwaukee mosque shooting of 11 December 2026, in eight facts, from the guard who died at the door and the rhetoric behind the attack to the Quran's rule that every house where God is remembered must be defended.

= 1.207.0 =
* Every address slug, for articles, Glossary entries, pages, sections, categories and tags, now runs to at most 60 characters, with the subject words first. A longer slug typed in the editor or made from a long title is shortened at a word break, small words first.
* Redirects are now Rank Math's alone. The theme sends none: it hands its moved addresses (renamed articles and Glossary entries, the old dated addresses, replaced articles) to Rank Math's Redirections module as 301 rules.
* The search form goes straight to the readable /search/term/ address without a redirect.
* The reading order now tells one story, from whether there is a God to the call to worship one God. Each part opens with a sentence that ties it to the part before, and the sections are listed in the same order.
* The articles on whether belief is reasonable, on what Islam teaches, on the Prophet and the hard questions and on the keeping of the Quran now read as connected arguments that close on the premise, with the remaining concessions to critics removed.
* The five articles on Yahweh state the site's thesis throughout: Yahweh is Satan, Yahweh is not Allah, and Elohim, the God of Abraham, is Allah.

= 1.206.4 =
* "Paradise in Islam and in Christianity" answers two more charges, that the Quran's Paradise offers nothing to women and that it is an orgy, and sets the mansions, treasure and thrones the Gospels report beside the critic's own measure.

= 1.206.3 =
* "Seal of the prophets" drops its last grading labels, and it and the article on Islam's rites before Islam drop five sentences that granted the critic ground, one of them in "Who wrote the Quran?".

= 1.206.2 =
* Three articles cite further scholarship, each work checked at the publisher's record: Patricia Crone on the religion of the Meccan pagans, John Burton on the theories of abrogation, and Andrew Rippin and Marijn van Putten on Syriac and the Quran's Hijazi spelling.

= 1.206.1 =
* "Paradise in Islam and in Christianity: 7 facts" answers the theologians' picture of heaven with sharper irony, aimed at their argument.

= 1.206.0 =
* New article: "Paradise in Islam and in Christianity: 7 facts", on what the Quran promises, what the Gospels report Jesus promising, and how Christian theology came to a heaven without food, drink or marriage.
* Three inline images that were credited but never shown, in two articles, are now placed, and the content check catches an unplaced image.

= 1.205.2 =
* "6 answers to the claim that the Prophet died from poisoning" now announces six points in its introduction and abstract, matching its title and its six entries.

= 1.205.1 =
* The remaining attributions from 1.204.0 were checked; one name that the sources did not bear out was replaced.

= 1.205.0 =
* The attributions added in 1.204.0 were checked against the sources, and seven sentences in six articles were corrected.
* "Can God die?" closes with a short poem, set in a new verse style.

= 1.204.0 =
* About 210 sentences in 107 articles that leaned on unnamed authorities ("many scholars", "most commentators") now name the source or state the fact.

= 1.203.0 =
* Articles no longer carry strength grades or verdict labels; each point is stated plainly.
* Image alt text and captions are rewritten in plain words, and filler wording is removed from articles and the Glossary.
* The writing-style audit runs in CI.

= 1.202.0 =
* The evidence file for the David Wood article ships in `docs/evidence/`.
* LinkedIn and Scribd can be added as follow links, with the icon credit shown beside them.

= 1.201.1 =
* Ezra and Mary: the 4 Ezra 14:9 citation restored and linked.

= 1.201.0 =
* Ezra and Mary: the unlinked 4 Ezra citation removed.

= 1.200.0 =
* Glossary, page and caption Quran quotations now use A. Yusuf Ali (about 325 quotations), completing SSOT D70.

= 1.199.0 =
* About 65 remaining Quran quotations moved to A. Yusuf Ali; entry titles rewritten where they conceded or answered nothing (45 articles revised in all).

= 1.198.0 =
* Socratic review completed across the remaining 204 articles: concessions to critics removed, three entry titles rewritten.

= 1.197.0 =
* New listicle answering Charlie Kirk's six charges against Islam; Quran 33:57 quoted in the blasphemy article; Sahih Muslim 597 added to the five prayers and relationship with God articles.

= 1.196.0 =
* All English Quran quotations in the articles now use A. Yusuf Ali (SSOT D70): about 480 quotations converted, notes updated.

= 1.195.0 =
* Socratic pass, batch 13 (six articles on Jesus, manuscripts, shared prophets, the disputed verses and Haman): hedges removed, titles chained.

= 1.194.0 =
* Socratic pass, batch 12 (morality without God, instruments, seven libraries, Deuteronomy and the Paraclete): both-sides framing removed from the Paraclete article, titles chained.

= 1.193.0 =
* Socratic pass, batch 11 (five pillars, before you convert, makr, the universe and a creator, suffering): titles chained.

= 1.192.0 =
* Socratic pass, batch 10 (early charges of corruption, the word kitab, the Trinity in the Hebrew Bible, the Holy Spirit, Matthew's fulfilment quotations): hedges and concessions removed, titles chained.

= 1.191.0 =
* Socratic pass, batch 9 (miracles, al-Zutt, the corruption question, the Christian twin, Quran verses on the Torah and Gospel): concessions removed, entry titles chained.

= 1.190.0 =
* Socratic pass, batch 8 (Jesus not God, crucifixion, same God, who is Allah, where is the Injil): concessions removed, entry titles chained (D79).

= 1.189.0 =
* Socratic review, batch 7: twelve more articles drop every concession; the site-wide scan is complete.

= 1.188.0 =
* Socratic review, batch 6: thirteen more articles drop every concession.

= 1.187.0 =
* Socratic review, batch 5: ten more articles drop every concession.

= 1.186.0 =
* Socratic review, batch 4: nine more articles drop every concession.

= 1.185.0 =
* Socratic review, batch 3: four more articles drop every concession.

= 1.184.0 =
* Socratic review, batch 2: five more articles drop every concession and answer the reader's next question.

= 1.183.0 =
* The apostasy article gives the full report on Ibn Abi Sarh, the former scribe pardoned at the conquest of Mecca.

= 1.182.0 =
* Socratic review, batch 1 completed: three more articles answer the questions their entries used to leave open.

= 1.181.0 =
* Socratic review, batch 1 redone: four articles gain answers to the questions their entries used to leave open.

= 1.180.0 =
* First batch of the review pass: ten articles on the most-attacked topics now answer the reader's next question before it is asked, and concede nothing to the critic.

= 1.179.0 =
* The article on Aisha, Fatima and the moral model grows to nine answers, and every article now follows a new rule: it answers the reader's next question before it is asked.

= 1.178.0 =
* New article: Aisha, Fatima and the moral model: 6 answers to the "norms of his time" charge.

= 1.177.0 =
* Years before 1500 now carry CE, years before the common era BCE, and every Hijri year AH, in articles, abstracts, excerpts, the Glossary and the questions. Modern years take no marker.

= 1.175.0 =
* New article: David Wood's "Islam Beheaded", seven "facts" checked against his own sources.
* Quran and Bible verse references in the article text are now links.

= 1.174.0 =
* Articles no longer grant critics a point, and more of them name their sources.

= 1.173.0 =
* Five more Glossary entries have their own photograph.

= 1.172.0 =
* The site pages rewritten to the house voice; the Privacy page names the Google scripts the site loads.

= 1.171.0 =
* Glossary hadith citations give their numbers and link to the report.

= 1.170.0 =
* 78 more glossary entries name their sources.

= 1.169.0 =
* 113 glossary entries name their sources in place of "scholars hold".

= 1.168.0 =
* Lighter card images on desktop, and no colour transitions while the page loads.

= 1.167.0 =
* 55 more classical citations link to the page of the Arabic text.

= 1.166.0 =
* Faster on mobile: browser caching and compression, lighter images and fonts, and an llms.txt.

= 1.165.0 =
* New article: "Sam Shamoun against himself": 16 contradictions in two interviews.

= 1.164.0 =
* Article notes link every hadith to its page and every Quran reference to its verse.

= 1.163.0 =
* Forty-one more Glossary entries show a photograph of their own: topics, groups and modern scholars.

= 1.162.0 =
* Glossary entries for places, events and books show a photograph of their own, credited on the Sources page.

= 1.161.0 =
* Five articles drop soft verdicts and wording that granted a critic's frame.

= 1.160.0 =
* Citation corrections in two articles, checked against the primary texts.

= 1.159.0 =
* New article: "A God who hates": 10 attacks on Islam, checked against the sources.

= 1.158.0 =
* The featured questions on the front page are a fresh selection on every visit, and one changes every eight seconds.

= 1.157.0 =
* The FAQ page holds every question answered; the front page shows the featured questions as a teaser with a button to it.
* The hero cycles through several articles, cards and background together.
* The strip under the hero shows four facts of the faith, each linked to its explanation.
* Every article carries a featured image and two inline images, now checked before release.

= 1.156.0 =
* Glossary entries now give the invocation of peace after the first mention of the Prophet, and 327 entries were edited to the site's writing standard. Web addresses in the article notes are now links.

= 1.155.0 =
* Five new articles, published at once: what the Talmud says about Jesus, whether Allah is Baal or Hubal, whether Abraham built the Kaaba, synagogues in the Quran and Islamic history, and the meaning of monogenes.

= 1.154.0 =
* Glossary: Iblis is also listed as Shaitan and Shaytaan, and the Basmala entry as Basmala, Bismillah al-Rahman al-Rahim and Bismillahir Rahmanir Rahim.

= 1.153.0 =
* Glossary: Istighfar is also listed as Astaghfirullah, and Taqiyya as Taqiyah, Taqiya and Taqiyyah, so searches for those spellings reach the entries.

= 1.152.0 =
* Five new articles, scheduled from 7 October to 26 December 2027: did Paul receive his gospel from Jesus, Paul and circumcision, six Pauline teachings that shaped Christian theology, four occasions when Jesus prayed at night or before dawn, and six religious practices of Jesus that Muslims recognise.

= 1.151.0 =
* Five new articles on Paul, scheduled from 18 August to 27 September 2027: Saul of Tarsus before his conversion, the three Damascus road accounts in Acts, the quarrel with Peter at Antioch, Paul and James on faith and works, and the Epimenides paradox in Titus 1:12.

= 1.150.0 =
* Merged the Bryce Crawford Podcast (episode 182) into the Sam Shamoun podcast article, now "Sam Shamoun on two podcasts: 14 claims checked against the sources" at sam-shamoun-on-two-podcasts; the old address redirects.

= 1.149.0 =
* The scheduled article on former opponents of Islam who converted adds a fourth story: Richard McKinney, the Marine who came to a mosque in Muncie, Indiana, to bomb it and became a Muslim.

= 1.148.0 =
* Five new articles, scheduled from 29 June to 8 August 2027: from atheism to Islam, four Indonesian conversion stories, three former opponents of Islam who converted, seven reasons converts give, and the Maria Hertogh (Natrah) case.

= 1.147.0 =
* Four articles on questions where Sunni and Shia Muslims differ now state the Sunni position: the Fadak dispute, the Mahdi, taqiyya and temporary marriage (mutah).

= 1.146.0 =
* Five new articles. Four on Christmas are scheduled from 6 November to 6 December 2027: was Jesus born on 25 December, Christmas and the Quran, six Christmas traditions and their origins, and whether Muslims may say Merry Christmas. The fifth, on five former Christian ministers and priests who embraced Islam, is scheduled for 19 June 2027.

= 1.145.0 =
* A new article: "Sam Shamoun on the PBD Podcast: 9 claims checked against the sources", each claim quoted with its time in the interview.

= 1.144.0 =
* "Sam Shamoun under oath" now has photographs of the Chicago courts in place of the pattern graphics, and its notes give paragraph numbers in words.

= 1.143.0 =
* Five new articles, scheduled from 30 April to 9 June 2027: the Camel Method, five Quranic passages Christian missionaries use, whether the virgin birth makes Jesus divine, six principles of da'wah in the Quran, and religious pluralism and Islam.

= 1.142.0 =
* Five new articles, scheduled from 11 March to 20 April 2027: Quran 43:61 and the sign of the Hour, the sons of God in the Bible, Ezekiel 23 and its allegory, Ezekiel 23 in Malay and Indonesian Bibles, and biblical anthropomorphism.

= 1.141.0 =
* Sixteen articles move to the section and category that fit their subject, so the sections are more even: answers on the Quran and the hadith go to Faith & Reason, articles on the Prophet to History, and answers to Islamophobic charges to Islamophobia. No address changes.

= 1.140.0 =
* A new article: "Sam Shamoun under oath: 7 findings from the Illinois courts", on what the Illinois appellate courts found about his testimony, income and conduct.

= 1.139.0 =
* Every Bible reference in the articles and the Glossary now links to the verse it cites: 1,340 references in 107 articles and 7 Glossary letters.

= 1.138.0 =
* New articles are now scheduled: from December 2026 to December 2027, one every ten days, with seasonal articles placed before Christmas, Ramadan and Lent.
* Five new articles on sin and forgiveness: whether God needs blood to forgive, repentance and atonement, whether children are born sinful, Adam and Eve in Genesis and the Quran, and Jesus as a Word from God.

= 1.137.0 =
* Five new articles on Jesus and the Bible: his prostration in prayer, his fasting, his birth in Surah Maryam, the Sabbath controversies, and original sin.

= 1.136.0 =
* Eight articles on peace, war, religious freedom, apostasy, Christians, friendship, salvation and Islamophobia gain the readings of Muslim and Christian scholars from a 2009 collection on peace-building, with full references.

= 1.135.0 =
* 424 more Glossary entries now show a short passage from the classical Arabic dictionaries, with an English paraphrase and a link to the passage on the Arabic Lexicon. 491 of the 785 entries carry one.

= 1.133.0 =
* 54 more references in 32 articles now give volume and page, with links to the Arabic text.

= 1.132.0 =
* References to the classical commentaries and to the biography of the Prophet in 50 articles now give volume and page, with links to the Arabic text.

= 1.131.0 =
* The newest article now appears first on the front page and in the archive. Articles added by later updates keep the date they arrive, and the five most recent articles move to the top on this update.

= 1.130.0 =
* A new article: "Is the cross a pagan symbol? 6 facts on its history before and after Jesus", with its excerpt, abstract and images.

= 1.129.0 =
* Every article now opens with the Basmala, "In the name of God, the Most Merciful, the Most Compassionate", in calligraphy above the abstract. It reads light in the dark appearance. Switch it off under Theme Options, Display.

= 1.128.0 =
* The theme removes the development files an FTP upload brings along (.git and the other hidden files, and the tools, tests, bin and dist folders) on the first visit after an update, and checks again every hour. The docs folder now stays, still refused to visitors.
* If a file cannot be removed, the theme tries again every five minutes and notes once a day in the PHP error log how many files to delete by FTP.

= 1.127.0 =
* New article: "The Scrolls of Abraham: a lost scripture, the Sefer Yetzirah or the Testament of Abraham? 7 answers", with a featured image and four in-text images.

= 1.126.2 =
* Every article summary shown under the title and in search results now ends with a short invitation to read on.

= 1.126.1 =
* Six article summaries shown under the title and in search results were shortened to 150 characters.

= 1.126.0 =
* Every article now opens with an abstract: a short summary of the claim it answers, the points it walks through and where it comes out. Search engines receive the same text. Choose its label, style and colours under Theme Options, Abstract.
* "Imam Muslim" now links to a new Glossary entry for the scholar, and "Sahih Muslim" to the Sahih entry.

= 1.125.0 =
* Three new articles answering a viral list of "rules" for converts: "Before you convert to Islam: 7 answers on what a convert actually takes on", "Women in the 'rules' for converts: 7 answers on worth, circumcision, co-wives and modesty" and "Apostates and LGBT friends in the 'rules' for converts: 7 answers on hatred and shunning", each with a featured image and four in-text images.
* Sources, second pass: every hadith number, Quran reference and Bible quotation on the site was checked; two Quran quotations, two page references and six Bible translation notes were corrected. The checks are recorded in docs/CITATIONS.md.

= 1.124.0 =
* Glossary links no longer land on part of another person's name (Joseph Smith, David Wood, Raymond Ibrahim, Musnad Ahmad), and no honorific is added there.
* Every article now speaks in the editorial voice: it states its purpose once, speaks as "we", marks the opponent's loaded terms in quotation marks and keeps paragraphs to three sentences or fewer.
* Three new articles: "Is Islam an Arian heresy? 7 answers on the councils and John of Damascus", "Has the Quran's challenge been met? 7 answers on al-Ma'arri and The True Furqan" and "Hafs, Warsh and the other readings: is there more than one Quran? 7 answers", each with a featured image and four in-text images.
* Every article now ends with the site's endmark, a small navy tombstone with the gold eight-pointed star, after its last line. It does not appear on pages or in FAQs, and can be switched off under Theme Options, Display.
* Sources: 21 articles that described a claim as "stated from general knowledge" now cite a source that has been read for each one, and the claims that the sources did not bear out have been corrected. The checks are recorded in docs/CITATIONS.md.

= 1.123.0 =
* New article: "The First and the Last": does Quran 57:3 make Jesus God? 7 answers, with a featured image and four in-text images.
* The preferred source link is shorter, "Add as preferred source", and is led by Google's G.

= 1.122.1 =
* The Bible quotations in "Was Iblis punished for a command that was not his?" now follow the ESV and each reference links to its verse.

= 1.122.0 =
* Two new articles from a public debate: "Can God die? 7 answers on the cross and the eternal God" and "Food offered to idols: did Paul overrule the apostles? 6 answers", each with a featured image and four in-text images.
* A link under each article, and in the follow band, lets readers add the site as a preferred source on Google. It is a plain link in the theme's colours, loads nothing from Google, and can be switched off under Theme Options, Display.
* Articles print cleanly: page margins, paper-sized type, no breaks inside pictures, quotations or table rows, and link addresses shown in full. Save the printed page as a PDF for a PDF copy.

= 1.121.1 =
* The featured card below the front-page hero loads its photo lazily, and when it shows the same article as the hero it reuses the hero image instead of downloading a second one.

= 1.121.0 =
* Numbered footnotes link directly to their notes. Five articles gain source links and corrections, and the homepage answers on Haman and the Birmingham Quran leaves are updated.

= 1.120.0 =
* New article: "Was Iblis punished for a command that was not his? 8 answers". It answers the charge that God condemned Iblis, a jinn, for refusing an order given to angels, from 7:12, the commentaries of Ibn Kathir, al-Qurtubi and al-Tabari, and the Bible. The Arabic of each commentary was checked against its Shamela text and the hadith grading on dorar.net.

= 1.119.0 =
* Four new articles: "Did Muhammad perform miracles? 6 answers", "Is Allah a deceiver? 7 answers on makr", "Who is the Holy Spirit? 7 answers from the Quran and the Bible" and "Did Jesus pray, and to whom? 7 answers", each with a featured image and four in-text images.
* New images may now also come from Flickr, public domain or CC0 only.

= 1.118.0 =
* Nine new articles on questions long argued in online debate: the sun in a muddy spring, the authority of the Sunnah, the Prophet and sin, Islam and evolution, the slander against Mary, the uncreated Quran, honour killing, women leading the prayer, and the oaths of the Quran. Each has a featured image and two in its text, drawn by the theme.
* New articles now take their place in the dated reading order.
* A "Replace edited articles" switch on the Content tab, off by default, lets updates replace edited articles too, keeping your text as a revision.
* About 110 sentences in 65 existing articles rewritten so that no article concedes the critic's argument, and the science article reduced to the four claims that hold up.
* New entries or paragraphs in fourteen existing articles, among them Sawda and 4:128, Pharaoh's wife, the first Muslim, Solomon's wives, The True Furqan, the Night Journey, the Diatessaron and al-Samiri.

= 1.117.0 =
* The contents list, unlisting, readable search addresses, the custom login address and the reading progress bar carry only the theme's own names. A new [boi_contents] shortcode places the contents in the text; texts that use an older contents shortcode keep working.

= 1.116.0 =
* Fourteen Glossary terms that had two entries each, such as Ijma and "Ijma', al-", now have one. The old address of each removed entry sends readers to the one that stays. The Glossary has 784 entries.

= 1.115.2 =
* The four articles on the canon of scripture now have pictures: a featured image and two in the text each, from manuscripts on Wikimedia Commons and from the Cleveland Museum of Art.

= 1.115.1 =
* Wording fixes in thirteen articles: 46 sentences that denied one claim before stating another now state the claim directly. No fact, quotation or note changes.

= 1.115.0 =
* The theme now requires PHP 8.4.
* The contents list is adapted from WP TOC: level-three headings are nested under their section, pages get the list too, headings marked no-toc are left out, Arabic headings keep readable anchors, and [wp_toc] or [auto_toc] places the list in the text. Search engines see the sections in the page's structured data.
* The reply to "I read the entire Quran" gains its featured image and four in-text images.

= 1.114.0 =
* Seeded articles follow the bundle, safely. An article you edited is never overwritten. Content lists it with the differences, and you take the new text or keep yours.
* An article the theme drops goes to the Trash only if you have not edited it. Nothing is deleted.
* A replacement map retires an old article behind a 301, hides it from lists and search, and moves it to the Trash. It ships empty.
* The Content tab has a dry-run card, a log of the last 100 changes and a run button. BOI_DISABLE_CONTENT_SYNC switches it all off.
* A corrected article reaches the site without a version bump.

= 1.113.6 =
* The notes of the article on whether Islam teaches that the Bible was corrupted now give the volume and page for six commentary and hadith references, checked against the Shamela text.

= 1.113.5 =
* Four new articles on how the canon took shape: the meeting at Jamnia, the earliest New Testament lists, the warning at the end of Revelation, and the disputed books. Each cites its sources by page.
* Corrections to the articles on the Septuagint, the second letter of Peter, the letters of Paul and the oldest Bible codices, with page references.

= 1.113.4 =
* Accessibility pass to WCAG 2.2 AA. Every control shows one clear focus ring, form fields have a visible edge, and category links are 24 pixels tall.
* The glossary bar is a named region, so a screen reader announces it.
* A new check, `tests/axe-check.js`, runs axe-core on the main templates.

= 1.113.3 =
* One article no longer names the author of the compilation it draws on. It cites the verses, hadith and tafsir entries themselves.

= 1.113.2 =
* Wide screens: the page no longer jumps down when the menu font loads, because the three fonts every page paints first are now fetched at once.
* Phones: long titles, links and excerpts wrap inside their column, small links in lists, tags and answers are easier to tap, and the home page section cards fit a 320 pixel screen.
* The menu button tells screen readers whether the menu is open.

= 1.113.1 =
* The lead and list reacts. A row under the pointer or the keyboard focus gets a soft tint that grows past it, an accent bar on its left edge, a zoom on its thumbnail, an underlined accent title and an arrow. The first row carries the bar at rest.
* Each piece shows its category as a coloured tab that links to the category, with its date and reading time under the title. The large piece shows a Read arrow on hover and focus.
* The block fades up in turn as it scrolls into view. Visitors who ask for reduced motion see colour changes only.
* The Display tab has a Lead and list card: category tabs, arrows and motion, and an accent colour.

= 1.113.0 =
* A new article, "'I read the entire Quran, the hadith and the Sira': 7 answers", a reply to A. C. Rosenthal's essay of May 2026. Its images follow in a later release.

= 1.112.0 =
* A new article, "Did the Quran borrow the story of Iblis from Jewish and Christian legend? 7 answers", a reply to Leo Jung's Fallen Angels in Jewish, Christian and Mohammedan Literature (1926), with a featured image and four in-text images. The Jinn tag gains a description.

= 1.111.1 =
* The article on why the Quran switches between He, We and I gains its featured image and four in-text images, all public domain from Wikimedia Commons.

= 1.111.0 =
* A new article, "Why does the Quran switch between He, We and I? 6 answers", on iltifat, the changes of grammatical person that the Arab rhetoricians named and explained, from studies by Muhammad Abdel Haleem, Neal Robinson and Mustansir Mir. It has a featured image and four in-text images. The article on the claim of grammatical errors links to it.

= 1.110.1 =
* Documentation only. The three editorial work lists (citations to check, the Shamela and sunnah.com review, and the catalogue of objections) now live in UPGRADING.md under Content review, and three items join the roadmap. Nothing on the site changes.

= 1.110.0 =
* Two new articles: "The new covenant: what Jeremiah, Hebrews and the Quran say in 6 points" and "What did the pagans of Mecca believe about Allah? 8 answers", each with a featured image and four in-text images.

= 1.109.1 =
* Five more Glossary entries show excerpts from al-Raghib's word-book: greed and avarice, deception, inheritance, corruption and hukm. 67 in all.

= 1.109.0 =
* A new article, "Nine questions from the floor on the Islamic dilemma", from the audience question session of the debate transcript, with a featured image and four in-text images. The al-Zutt article gains the chain of the report and the objections to it, with notes that say what was and was not opened.

= 1.108.1 =
* The article on befriending non-Muslims shows its three in-text images again; a later edit of its text had dropped them. README, SSOT and UPGRADING record the link previews and the 164 seeded articles, say that only featured images go into the media library, and describe the links to other sites as plain cross-links. Nothing else changes.

= 1.108.0 =
* A new article, "When a stranger online says Islam is a cult": six claims from a hostile comment thread (cult, deprogramming, "a lie", modesty, hate speech, and a comparison to a killer) checked against the Quran and the data, with a note on how to reply. It names no one and quotes no insult.

= 1.107.0 =
* Twenty-one more Glossary entries show excerpts from al-Raghib's word-book: anger, adultery, bidah, covenant, death, envy, forgiveness, itikaf, khawf, khayr, naskh, qasas, rizq, ruku, sidq, sujud, tafsir, tanzil, tawaf, yaqin and zinah. 62 in all.

= 1.106.1 =
* The content check refuses a new Glossary entry that reuses another entry's title or alias. Nothing changes on the site.

= 1.106.0 =
* Glossary: one new entry (Ruh), and classical-dictionary excerpts on 18 more entries. Forty-two entries now carry them: ihsan, quran, umrah, qiblah, din, ibadah, shahada, taharah, fitna, batil, ilm, adhan, hypocrites, atonement and repentance, justice, divination and the unseen, adversity (the patience entry) and Ruh.

= 1.105.0 =
* Nine more Glossary entries show excerpts from the classical word-books: hikmah, zulm, tawakkul, dhikr, fiqh, riba, rasul, haram and hijrah. Twenty-four in all.

= 1.104.0 =
* Theme Options has an Images tab: save a Pexels key and search Pexels for photographs with the official Pexels client, then copy the plan entry for the image script. Nothing changes on the public site.

= 1.103.0 =
* Glossary entries can now show short excerpts from the classical Arabic word-books (al-Rāghib, Ibn al-Athīr) with an English paraphrase and a link to the Arabic Lexicon. Fifteen entries carry them: islam, iman, tawhid, shirk, kufr, jihad, sawm, wali, kitab, qadar, nabiyy, sunnah, hajj, sharia and hijab.

= 1.102.0 =
* Eight new articles, answering the arguments in a collection of ex-Muslim testimonies without naming any person or the book: non-Muslims and Hell, the hadith of the Jews behind the stone, befriending non-Muslims, women in Hell and "deficient in intelligence", three divorces and the one-night marriage, the narcissism claim, Safiyya and captive women, and what testimonies can show. Each has a featured image and three or four in-text images from Pixabay.

= 1.101.3 =
* The last seven short articles reach at least 1,600 words, so every seeded article carries between 1,600 and 2,500.

= 1.101.2 =
* Three more articles reach at least 1,600 words.

= 1.101.1 =
* The article on Ka'b ibn al-Ashraf and the poets is expanded to 1,604 words; four articles a word or two short gain a sentence, and the Islamic dilemma article drops a repeated sentence to stay under 2,500.

= 1.101.0 =
* Link previews: shared links show a title, description and picture, from a JPEG copy of the featured image. Keep reading shows six related articles in two rows of three. Opening a front-page question no longer leaves a gap beside it. The author page title no longer repeats the site name.

= 1.100.21 =
* Thirteen more articles gain in-text images, and every in-text image in them now has a caption. Every article now meets the image rule. Nothing else changes.

= 1.100.20 =
* Three new articles: what the sources say about a father who cites Islam for his rules, whether it is un-Islamic to feel sad or depressed, and why God allows suffering. Nothing else changes.

= 1.100.19 =
* Ten more articles gain in-text images, and every in-text image in them now has a caption. Nothing else changes.

= 1.100.18 =
* Eleven more articles gain an in-text image, and every in-text image in them now has a caption. Nothing else changes.

= 1.100.17 =
* The settings and the notes speak of the other sites in plain words. Links to them stay.
* The readme says where the browser icon goes on a site in a subfolder: a copy of favicon.ico in the domain root.

= 1.100.16 =
* Reflections, each section and each archive open with the newest piece large, with its image credit, and the next five in a list beside it. The grid carries on below. With fewer than five pieces, or a newest piece without an image, the page looks as before. The front page is unchanged.

= 1.100.15 =
* The browser icon set is complete: favicon.ico, 192px, 512px and maskable icons and a web app manifest, all from the mark. The site answers /favicon.ico with the icon, and the error pages show it in the tab. A Site Icon you set still wins.

= 1.100.14 =
* The FTP update steps send the theme's .htaccess files first, so its private files stay closed while the rest uploads.

= 1.100.13 =
* An article with key points opens with an "In short" box, which now also holds the questions the piece answers. Key points and a review date are typed in the new Key points and review box.
* The line under the title shows when an article was updated and when it was last reviewed.
* An article with three or more sections lists them under the box. A list with a jump list keeps that.
* A next step before the third section points to the notes, the next piece in the reading order and the Contact page.
* A FAQ style for Details blocks, with a Questions readers ask pattern. Its questions are marked up for search engines only while they are on the page.
* Tables in articles are ruled, carry their captions and scroll on their own on a phone.
* The theme is now licensed under the GNU GPL, version 3 or later. The full text is in the LICENSE file.

= 1.100.12 =
* The documentation is up to date with the theme: how to update by FTP, every settings screen, the security switches, the error pages and the files the theme removes from a live server.
* The Content tab gives the right number of seeded articles, 152.

= 1.100.11 =
* The web server refuses the theme's Markdown notes, such as README.md. The changelog the settings page links to stays open.

= 1.100.10 =
* The live-server cleanup keeps its lock while it works, so a long cleanup is never run twice at once.

= 1.100.9 =
* Visitors can no longer list the site's user accounts.
* A theme caught half uploaded shows the short "updating" page instead of an error, even when a file arrived only in part.

= 1.100.8 =
* On a live server the theme deletes its development files again, the .git repository included, and the web server refuses direct requests for core and theme PHP files, .git, .claude and the theme's tests, bin and docs folders. See UPGRADING.md to keep them where you work on the theme.
* Old dated addresses such as /2019/04/12/what-is-the-qibla/ redirect to the article.
* A post with no featured image no longer leaves an unnamed link on the front page and in archives: the placeholder carries the post title for screen readers.
* The All reflections link is large enough to tap on a phone.

= 1.100.7 =
* The front page tells one story. The questions come straight after the hero and the counts, then the editor's picks, the newest and latest articles, the first-visit path and the sections, with each band numbered as a step.

= 1.100.6 =
* The web server error pages work when WordPress sits in a subfolder. The theme writes a copy of each into wp-content/bestofislam-errors with the site's home address, and the .htaccess lines on the Errors tab point there.
* The theme no longer deletes development files from a folder that is a git checkout.

= 1.100.5 =
* An edited or half-restored copy of the error pages is written back on the next admin visit.

= 1.100.4 =
* The theme removes its error pages from wp-content when another theme is activated, and replaces error pages another theme left behind.
* A 504 page for the web server, with its .htaccess line.

= 1.100.3 =
* A new article on Ka'b ibn al-Ashraf, Abu Rafi' and the poets Asma bint Marwan and Abu Afak.
* The article on the first revelation answers the claim that the angel gave no name and no "fear not", and the article on Islam and peace answers the claim that peaceful Muslims are not following real Islam.

= 1.100.2 =
* The Islamic dilemma article no longer calls other websites related to this one. Its links stay.
* The structured data names the author as Mohd Elfie Nieshaem Juferi, at https://menj.bio. Nothing visible changes.

= 1.100.1 =
* Install error pages now says so when it could not write a file, and names the file, in place of the success notice.

= 1.100.0 =
* The Errors tab has an Install error pages button and tells a current error page from an outdated one.
* Static 403, 500, 502 and 503 pages in the errors folder for the web server, with the .htaccess lines on the Errors tab.
* The error pages tell search engines not to index them, and the PHP error page no longer asks browsers to retry.
* The 404 page tells search engines not to index it.

= 1.99.0 =
* A reading progress bar on single posts and pages. Switch it on or off, pick the top or bottom edge, a height from 2 to 12 pixels, a palette colour or your own, and the post types, on the Display tab.
* Unlisting works on every public post type, from Quick Edit and Bulk Edit as well as the editor sidebar. Post lists gain an Unlisted column and an Unlisted view.
* The search base can be set in Settings, Permalinks too, as the plugin allowed. Rewrite rules are rebuilt once after each update.
* The [boi_social_icons] shortcode and the Follow icons pattern put the follow icons anywhere. The icons take their colours from CSS variables and show a focus ring.

= 1.98.1 =
* Structured data: listicle lists and the front page Reflections strip are linked in ways schema.org accepts. The Schema Markup Validator rejected both.

= 1.98.0 =
* Theme Options rebuilt as cards under a tab list. The tabs switch without a reload and follow the arrow keys, Home and End. Booleans are switches, the image size and default schema are picked from cards, and the 2 number settings are sliders that show their value. The screen stacks below 782px.
* Every tab opens with a note on how to use it.
* "Settings saved" now shows after a save, and so does the error for a login address that cannot work. Neither appeared before.
* The front page follows Settings, Reading, and population on an update no longer turns "Your latest posts" back into a static front page.
* The theme declares title-tag and automatic-feed-links and loads its translations.
* Links in comment text are underlined, as links in article text are.
* Licence files for Platypi, Ysabeau Office and Vollkorn, and docs/CREDITS.md now carries the theme's copyright and every bundled resource.
* This readme.txt.

= 1.97.0 =
* Mobile-first and WCAG 2.2 AA fixes: the Glossary search box, tap targets of 44px in the footer, and focus kept clear of the sticky Glossary bar.

= 1.96.1 =
* With Rank Math on, the page graph carries one WebSite node.

Earlier releases are in CHANGELOG.md.

== Upgrade Notice ==

= 1.226.0 =
Back up the database and theme. Let Glossary version 39 finish, check the Rank Math redirects and compare local edits with the new articles. Review the privacy notice and any advertising plugins in use.

= 1.225.0 =
Back up the database. Once the Glossary update finishes, visit the dashboard with Rank Math Redirections active. Check old addresses and any entries you edited.

= 1.224.0 =
Replace the theme files, publish the two new articles under Theme Options, Content, then visit the admin once so the Glossary pages update.

= 1.223.0 =
Replace the theme files, then visit the admin once so the Glossary pages update. If a caching plugin is active, clear its page cache.

= 1.222.0 =
Replace the theme files. If a caching plugin is active, clear its page cache.

= 1.221.1 =
Replace the theme files, then update the Isaiah 7:14 article under Theme Options, Content.

= 1.221.0 =
Replace the theme files, then publish the new article under Theme Options, Content.

= 1.220.0 =
Replace the theme files, then publish the two new articles under Theme Options, Content.

= 1.219.0 =
Replace the theme files, then publish the four new articles under Theme Options, Content. Tags take their lowercase names and the Glossary pages update on the first admin visit.

= 1.218.0 =
Replace the theme files, then update the changed articles under Theme Options, Content. The Glossary pages update on the first admin visit.

= 1.217.0 =
Replace the theme files, then update the changed articles under Theme Options, Content.

= 1.216.0 =
Replace the theme files, then update the changed article under Theme Options, Content.

= 1.215.0 =
Replace the theme files. The Memes page is created on the next page load.

= 1.214.0 =
Replace the theme files. The seven new articles are created on the next page load, and the Glossary pages are updated on the first admin visit.

= 1.213.0 =
Replace the theme files. The Glossary pages are made again on the first admin visit, and article links are rebuilt on first view.

= 1.212.0 =
Replace the theme files. JPEG pictures in the media library are converted to AVIF in the background, and the JPEG files deleted. Clear any page cache once the conversion ends.

= 1.211.0 =
Replace the theme files. Glossary links skip words inside proper names.

= 1.210.0 =
Replace the theme files. The Sitemap page has a new layout.

= 1.209.0 =
Replace the theme files. Two new articles, new pictures, and one title tag per page under Rank Math.

= 1.208.0 =
Replace the theme files. One new article.

= 1.207.0 =
Replace the theme files, then switch on Rank Math's Redirections module (Rank Math, Dashboard, Modules) and open the dashboard once as an administrator, so the theme can hand over its moved addresses. Without it those addresses answer 404.

= 1.206.4 =
Replace the theme files. Unedited articles take the new text.

= 1.206.3 =
Replace the theme files. Unedited articles take the new text.

= 1.206.2 =
Replace the theme files. Unedited articles take the new text.

= 1.206.1 =
Replace the theme files. Unedited articles take the new text.

= 1.206.0 =
Replace the theme files. One new article.

= 1.205.2 =
Replace the theme files. Unedited articles take the new text.

= 1.205.1 =
Replace the theme files. Unedited articles take the new text.

= 1.205.0 =
Replace the theme files. Unedited articles take the new text.

= 1.204.0 =
Replace the theme files. Unedited articles take the new text.

= 1.203.0 =
Replace the theme files. Unedited articles take the new text.

= 1.202.0 =
Replace the theme files.

= 1.201.1 =
Replace the theme files.

= 1.201.0 =
Replace the theme files.

= 1.200.0 =
Replace the theme files. Glossary entries and seeded pages update where the owner has not edited them.

= 1.199.0 =
Replace the theme files. The revised articles update where the owner has not edited them.

= 1.198.0 =
Replace the theme files. The revised articles update where the owner has not edited them.

= 1.197.0 =
Replace the theme files. The new article and three updated articles arrive on the next seed.

= 1.189.0 =
Replace the theme files. The twelve articles update where the owner has not edited them.

= 1.188.0 =
Replace the theme files. The thirteen articles update where the owner has not edited them.

= 1.187.0 =
Replace the theme files. The ten articles update where the owner has not edited them.

= 1.186.0 =
Replace the theme files. The nine articles update where the owner has not edited them.

= 1.185.0 =
Replace the theme files. The four articles update where the owner has not edited them.

= 1.184.0 =
Replace the theme files. The five articles update where the owner has not edited them.

= 1.183.0 =
Replace the theme files. The article updates where the owner has not edited it.

= 1.182.0 =
Replace the theme files. The three articles update where the owner has not edited them.

= 1.181.0 =
Replace the theme files. The four articles update where the owner has not edited them.

= 1.180.0 =
Replace the theme files. The ten articles update where the owner has not edited them.

= 1.179.0 =
Replace the theme files. The article updates where the owner has not edited it.

= 1.178.0 =
Replace the theme files. One new article is created on the next admin visit.

= 1.177.0 =
Replace the theme files. Articles and the Glossary update where the owner has not edited them.

= 1.175.0 =
Replace the theme files. The new article is created on the next admin visit, and unedited articles take the linked verse references.

= 1.174.0 =
Replace the theme files. Unedited articles take the new text.

= 1.173.0 =
Replace the theme files.

= 1.172.0 =
Replace the theme files. Unedited site pages take the new text.

= 1.171.0 =
Replace the theme files.

= 1.170.0 =
Replace the theme files.

= 1.169.0 =
Replace the theme files.

= 1.168.0 =
Replace the theme files.

= 1.167.0 =
Replace the theme files. Unedited articles take the linked notes.

= 1.166.0 =
Replace the theme files. The .htaccess gains a caching section on the first request, and the featured images are re-rendered smaller in the background.

= 1.165.0 =
Replace the theme files. The new article is created on the next admin visit.

= 1.164.0 =
Replace the theme files. Unedited articles take the linked notes.

= 1.163.0 =
Replace the theme files. Nothing else changes.

= 1.162.0 =
Replace the theme files. Nothing else changes.

= 1.161.0 =
Replace the theme files. Unedited articles take the new wording.

= 1.160.0 =
Replace the theme files. Unedited articles take the corrections.

= 1.159.0 =
Replace the theme files. One new article is created on the next admin visit.

= 1.158.0 =
Replace the theme files. Nothing to configure.

= 1.157.0 =
Replace the theme files. The FAQ page shows every question; nothing to configure.

= 1.156.0 =
Replace the theme files. The Glossary updates the changed entries over the next page loads, where you have not edited them.

= 1.155.0 =
Replace the theme files. Five new articles are created on the next admin visit.

= 1.154.0 =
Replace the theme files. The Glossary sync runs once (BOI_GLOSSARY_VERSION 26).

= 1.153.0 =
Replace the theme files. The Glossary sync runs once (BOI_GLOSSARY_VERSION 25).

= 1.152.0 =
Replace the theme files. Five new articles are scheduled and publish on their dates.

= 1.151.0 =
Replace the theme files. Five new articles are scheduled and publish on their dates.

= 1.150.0 =
Content only: one article merged and renamed, with a 301 from the old address.

= 1.149.0 =
Replace the theme files. A scheduled article takes its new text before it publishes.

= 1.148.0 =
Replace the theme files. Five new articles are scheduled and publish on their dates.

= 1.147.0 =
Replace the theme files. Unedited copies of four articles take the new text; an edited copy is listed on the Content tab.

= 1.146.0 =
Replace the theme files. Five new articles are scheduled and publish on their dates.

= 1.145.0 =
Replace the theme files. The new article is created when the version changes.

= 1.144.0 =
Replace the theme files. The article refreshes if you have not edited it.

= 1.143.0 =
Replace the theme files. Five new articles are scheduled and publish on their dates.

= 1.142.0 =
Replace the theme files. Five new articles are scheduled and publish on their dates.

= 1.141.0 =
Replace the theme files and open the dashboard once. Sixteen articles move section and category; an article you filed yourself keeps your choice.

= 1.140.0 =
Replace the theme files. The new article is created when the version changes.

= 1.139.0 =
Replace the theme files. Articles you have not edited take the new links when the version changes, and the Glossary pages are rebuilt once.

= 1.138.0 =
Replace the theme files. The new articles are scheduled and publish on their dates.

= 1.137.0 =
Replace the theme files. Five new articles are added and lead the front page.

= 1.136.0 =
Replace the theme files. The eight enriched articles refresh where you have not edited them.

= 1.135.0 =
Replace the theme files. The Glossary entry pages gain their dictionary notes where you have not edited them.

= 1.133.0 =
Replace the theme files. The corrected notes refresh where you have not edited the article.

= 1.132.0 =
Replace the theme files. The corrected notes refresh where you have not edited the article.

= 1.131.0 =
Replace the theme files. The five most recent articles move to the top of the front page; every other date stays as it is.

= 1.130.0 =
Replace the theme files. The new article is created when the version changes.

= 1.129.0 =
Replace the theme files. The Basmala appears above every article at once.

= 1.128.0 =
Replace the theme files. The hourly check uses WP-Cron; if your host turns WP-Cron off, ask it to run wp-cron.php from a server cron at least once an hour.

= 1.127.0 =
Replace the theme files. The new article is created when the version changes.

= 1.126.2 =
Replace the theme files. The 90 updated summaries refresh where you have not edited the article.

= 1.126.1 =
Replace the theme files. The six shortened summaries refresh where you have not edited the article.

= 1.126.0 =
Replace the theme files. Every article opens with its abstract straight away. If you use the Abstract Box plugin, deactivate it first so articles do not show two boxes.

= 1.125.0 =
Replace the theme files. The three new articles are created and the corrected articles refresh where you have not edited them when the version changes.

= 1.124.0 =
Replace the theme files. The three new articles are created and the rewritten articles refresh where you have not edited them when the version changes.

= 1.123.0 =
Replace the theme files. The new article is created when the version changes.

= 1.122.1 =
Replace the theme files. The revised article refreshes where you have not edited it.

= 1.122.0 =
Replace the theme files. The two new articles are created when the version changes. The preferred source link is on by default.

= 1.121.1 =
Replace the theme files. Nothing else to do.

= 1.121.0 =
Replace the theme files. The regular content update applies the new text to articles the owner has not edited.

= 1.120.0 =
Replace the theme files. The new article is created when the version changes.

= 1.119.0 =
Replace the theme files. The four new articles are created when the version changes.

= 1.118.0 =
Replace the theme files. The nine new articles are created when the version changes, and the changed articles refresh where you have not edited them.

= 1.117.0 =
Replace the theme files. Code that hooked unlist_posts_enabled should hook boi_unlist_enabled.

= 1.116.0 =
Replace the theme files. Fourteen duplicate Glossary pages are removed and their addresses redirect to the entry that stays. If you rewrote one of them, copy your text into the surviving entry first.

= 1.115.2 =
Replace the theme files. The four canon articles gain their featured images; the pictures in the text arrive where the owner has not edited the article.

= 1.115.1 =
Replace the theme files. The thirteen reworded articles refresh where the owner has not edited them.

= 1.115.0 =
Requires PHP 8.4: check the server's PHP version first. If the WP TOC plugin is active, deactivate it; the theme now does the same work. Then replace the theme files.

= 1.114.0 =
Replace the theme files. Open Theme Options, Content: articles you edited are listed there with a diff.

= 1.113.6 =
Replace the theme files. Nothing else to do.

= 1.113.5 =
Replace the theme files. Nothing else to do. The four new articles appear on the next admin page load; an edited article keeps your text.

= 1.113.4 =
Replace the theme files. Nothing else to do.

= 1.113.3 =
Replace the theme files. Nothing else to do. An article you have edited keeps your text; the Content tab lists it so you can choose to refresh it.

= 1.113.2 =
Replace the theme files. The new file is `assets/js/nav-state.js`. Nothing else to do.

= 1.113.1 =
Replace the theme files. Nothing else to do; the new Lead and list card on the Display tab starts with everything on.

= 1.113.0 =
Replace the theme files. The new article is created when the version changes.

= 1.112.0 =
Replace the theme files. The new article is created when the version changes.

= 1.111.1 =
Replace the theme files. The featured image is added to the media library when the version changes.

= 1.111.0 =
Replace the theme files. The new article is created, and the changed grammar article refreshed where the owner has not edited it, when the version changes.

= 1.110.1 =
Replace the theme files. Nothing else to do.

= 1.110.0 =
Replace the theme files. The two new articles are created when the version changes.
= 1.109.1 =
Replace the theme files. The Glossary rebuilds once on the version change to show the new notes.
= 1.109.0 =
Replace the theme files. The new article is created, and the changed al-Zutt article refreshed where the owner has not edited it, when the version changes.
= 1.108.1 =
Replace the theme files. The restored images reach existing sites through the seed migration on this version change, for an article the owner has not edited.

= 1.108.0 =
Replace the theme files. The new article reaches existing sites through the seed migration on this version.

= 1.107.0 =
Replace the theme files. The new notes reach existing sites through the Glossary sync on this version.

= 1.106.1 =
Tooling only. Replace the theme files; nothing else to do.

= 1.106.0 =
Replace the theme files. The new entry and the new notes reach existing sites through the Glossary sync on this version.

= 1.105.0 =
Replace the theme files. The new notes reach existing sites through the Glossary sync on this version.

= 1.104.0 =
Replace the theme files. Nothing else to do.

= 1.103.0 =
Replace the theme files. The new Glossary section reaches existing sites through the Glossary sync on this version.

= 1.102.0 =
Replace the theme files. The new articles reach existing sites through the seed migration on this version.

= 1.100.21 =
Replace the theme files. Nothing else to do.

= 1.100.20 =
Replace the theme files. Nothing else to do.

= 1.100.19 =
Replace the theme files. Nothing else to do.

= 1.100.18 =
Replace the theme files. Nothing else to do.

= 1.100.17 =
Replace the theme files. On a site in a subfolder, also put a copy of assets/images/favicon.ico in the domain root folder; otherwise nothing to do.

= 1.100.16 =
Replace the theme files. Nothing else to do.

= 1.100.15 =
Replace the theme files. The error pages pick up the icon on the next admin page.

= 1.100.14 =
Documentation only. Replace the theme files; nothing else to do.

= 1.100.13 =
Two new switches on the Display tab, both on: Contents and Next step. Nothing else to do.

= 1.98.0 =
A new Theme Options screen with the same settings and the same saved values. If you set Settings, Reading to "Your latest posts", the front page now shows your posts.
