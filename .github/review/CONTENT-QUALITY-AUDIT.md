# Best of Islam content review

22 December 2026 · Theme 1.226.0 · Glossary 39 · Baseline `3783d2d86d7eb7ef538227798b02e0ef45d4c4f0`

The strongest improvement is the evidence a reader can examine. The population article now compares changes in shares with changes in headcounts. The article on 2 Peter places the examples in the order each author uses them. Both show the basis for the argument and its limits. The home page offers these articles and the examination of Bill Warner’s figures when the editor has made no usable selection.

## Scope and evidence

The [inventory](CONTENT-REVIEW.csv) contains 1,323 rows. It covers 271 articles, 818 glossary entries, nine page records including the posts page, eight sections, 23 categories, 164 tags, the glossary index, 24 letter groups and five patterns for other views. Paths outside the public sample are estimates from the theme. The first argument or definition identifies the subject in the contribution column. It cannot establish originality. The public [site map](https://bestofislam.org/sitemap/) listed 234 articles in eight sections. The [glossary](https://bestofislam.org/glossary/) initially showed 828 entries. The final check showed 818. The ten old addresses reached the expected destinations. Four were confirmed by public web retrieval and six by following the redirects in a browser. The checks establish the landing page only.

The schedule comparison uses 11 am in Malaysia on 22 December. Of 40 dated articles, three dates had passed and 37 were still ahead. In all, 234 articles were due. An article can be due and still private, unlisted or waiting for WP-Cron. The database counts for these states and the number of conflicts with local edits remain unknown. The 45 questions include 14 featured on the home page.

| Check | Merged baseline | Review branch |
| --- | ---: | ---: |
| Articles screened | 271 | 271 |
| Articles containing the stock phrase “this article aims” | 260 | 0 |
| Distinct excerpt endings | 27 | 271 |
| Excerpts ending in “Read on.” | 174 | 0 |
| Articles flagged by the mechanical quality audit | 135 | 0 |
| Links ahead of the destination’s release date at the snapshot | 11 | 0 |
| Entry blocks with malformed settings | 1 | 0 |
| Unique list entry IDs | 1,661 | 1,661 |
| Numbered notes | 4,082 | 4,082 |
| Glossary entries in the theme | 818 | 818 |
| Entries without dedicated source fields | 95 | 45 |
| Of those, entries without an inline link | 42 | 0 |
| Spelling pairs mapped for consolidation | 10 | 10 |
| Site Kit AdSense filters in the theme | 0 | 2 |

## Editorial decisions

- Considered all 271 excerpts and changed 258. Eight repeated closing sentences appeared on 252 cards. The copy check now flags stock invitations and duplicate endings. A distinct ending alone says little about the body.
- Changed 266 bodies including 265 openings. Corrected six titles, one SEO title and two abstracts. Repaired the quoted heading in the Sam Shamoun article. A valid article file could hide malformed JSON inside the WordPress entry. The content check now parses that layer too.
- Added 183 internal article links across 125 articles, including replacements for 11 premature links to seven future articles. The count measures occurrences in the source text. Check actual responses and published status after sync. Made the reference to Surah Yunus explicit so it reads as a Quran reference.
- Kept article addresses, order of arguments, list settings, votes and all 1,661 entry IDs. Compared 5,035 note markers and 744 figure blocks without changes. Preserved author attribution, About copy, dates and schedule. Seventeen note texts changed across 13 articles. The public author record and votes in the database need a comparison on staging.
- The [claim log](CITATION-REVIEW.csv) records 107 checks against 99 distinct source addresses. These comprise 48 checks in 21 articles, 58 in 56 glossary entries and one on the FAQ page. A single note can contain several claims. The inventory counts checks by URL and keeps full reviews open. It records both dates for the Blue Mosque. Retained the earlier fixes for the manuscript question and Süleymaniye holdings after checking the sources. The repository scan found no split figures of the reported form. Opening the published FAQ answer confirmed 500,000 on screen. The published library article showed 101,451 manuscript volumes and 78,034 printed volumes. The live FAQ shortcut reached the questions anchor and the footer pointed directly to it.
- The follow-up edited twelve articles. For instance, the discussion of jizya now separates the land tax passage on page 122 of Abu Yusuf’s work from the instruction on page 138. The account of Nahrawan distinguishes the similar reply about the Battle of the Camel. The Musnad citation identifies the edition’s assessment of the chain for the number of prophets. The two readings on usefulness to others in the ethics article supported the wording already there.
- No article received a new complete source sign-off. All 271 remain in the review queue. Consult the [earlier citation work](../../docs/CITATIONS.md) for prior readings. Check contested dates, editions, translations and claims about opponents before giving an article final approval. The mechanical audit previously flagged 27 articles under CQ-02, 118 under CQ-16 and three under CQ-27 with overlap. The result measures only the rules in that script.

## Glossary decisions

The ten pairs in the [redirect map](GLOSSARY-REDIRECTS.csv) already belonged to the merged version. Added no merges. All ten destinations have the variant name. No chains or cycles appear in the map. All 818 titles and definitions were screened for exact duplication. We revised the evidence in 56 entries. The initial six concerned the biblical texts and canon. Of the 95 entries that originally lacked a dedicated source field, 42 had no link in the definition, discussion or common misreading. We added evidence to all 42 and revised eight others that already had links. For example, the exchange of letters in September 1993 now documents Yasser Arafat’s role. A general saying about dishonesty could not establish it.

The remaining 45 entries in this group each have an inline reference. Filter the inventory for “Review inline citations” to examine the relationship between those passages and the definitions. The presence of a link alone cannot establish support for the surrounding claims.

The theme checks whether the current public destination matches its saved fingerprint and the intended new copy. A failed update or redirect save must leave the source available. Successful merges use a draft for the older spelling. Keep edited pages and investigate differences individually. Ordinary uses of “custom” and “customs” no longer link automatically. The legal term Urf still does.

## Repeat the checks

Use a full clone with the baseline commit. Local tests used Python 3.12.16 and PHP 8.4.28 with mbstring. The optional notes export lists every numbered note with its first matching paragraph where available. Each row starts as a task for verification. The hand-checked claim log is separate.

```sh
set -e
php bin/seed-manifest.php
python3 bin/check-content.py --summary
python3 bin/check-content.py
python3 bin/check-voice.py
python3 bin/audit-quality.py --json /tmp/boi-quality.json
python3 tests/editorial-copy-test.py
python3 bin/review-inventory.py --notes /tmp/boi-notes.csv
for f in functions.php inc/*.php tests/*-test.php; do php -l "$f" >/dev/null; done
for t in tests/*-test.php; do php "$t"; done
git diff --check 3783d2d
git diff --exit-code -- inc/data/seed-manifest.json .github/review
```

All 32 PHP test files and four editorial tests passed locally. The latter cover stock copy, introduction scope, broken figures and nested or unbalanced links. The link comparison produced the same output in 1,626 runs over 542 article forms and 38 fixed cases. The Bible test checks 2,324 destinations against the local reference data. It does not fetch the remote pages. See the [release assessment](ADSENSE-READINESS.md) for outstanding live checks.
