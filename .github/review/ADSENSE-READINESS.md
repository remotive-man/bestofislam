# AdSense review decision

**Further remediation required** as of 22 December 2026. Keep this change in review. The public checks predate deployment of this branch. Google’s notice gives no individual URL or confirmed cause.

## Reasons to hold the review

1. The earlier public snapshot changed during review. The [short FAQ address](https://bestofislam.org/faq/) now opens the [questions section](https://bestofislam.org/frequently-asked-questions/#objections). The glossary count now matches all 818 bundled entries. All ten old spellings reached their intended pages in the final check. The exact HTTP status and number of hops still need confirmation. This verifies selected public results from the previous work. The changes on this branch still need staging and deployment.
2. The [editorial review](CONTENT-QUALITY-AUDIT.md) found recurring introductions, disconnected reading paths and an unreadable entry heading. The branch addresses these issues. Check the actual WordPress copies for edits that the theme preserves. Review source coverage and the distinctive contribution of remaining articles and definitions, especially the 45 entries marked for inline source checks. The [claim log](CITATION-REVIEW.csv) records 107 specific checks. None grants clearance to a whole page.
3. Neither active ad placement nor the account’s Auto ads settings were confirmed. No audience history was established in this review. Examine actual returning readers, referrals and page use over time. There is no traffic target inferred here from the rejection.

## Advertising and search

[Google Publisher Policies](https://support.google.com/adsense/answer/9335564?hl=en_US) cover inventory and privacy disclosures. The [inventory policy](https://support.google.com/publisherpolicies/answer/11112688) addresses low-value, empty and navigation screens. [AdSense content and user experience guidance](https://support.google.com/adsense/answer/10015918) describes editorial value and navigation. [Search guidance](https://developers.google.com/search/docs/fundamentals/creating-helpful-content) is useful for editors. Its recommendations do not establish the cause of this decision.

The branch takes a conservative approach to ads. Two Site Kit filters withhold the web and AMP AdSense tags on search results, archives, the posts index, error and attachment views, previews, embeds, feeds, protected or unlisted posts, the contact form, privacy notice, sitemap, image collection, glossary directory and empty ordinary content. The filtered routes are an editorial choice. A public definition or article still needs a page-level decision. The home page and FAQ render through blocks. Check that both contain useful text on the deployed site.

The integration respects existing blocks and adds no ad script. Inspect the upstream [web](https://github.com/google/site-kit-wp/blob/develop/includes/Core/Modules/Tags/Module_Web_Tag.php) and [AMP](https://github.com/google/site-kit-wp/blob/develop/includes/Core/Modules/Tags/Module_AMP_Tag.php) filters against the installed plugin. A tag manager, hand-inserted tag or another plugin can place ads independently. Check the real settings, consent flow and privacy notice. No change to indexing rules is part of the exclusions.

## Checks before a request

- Back up theme and database. Follow [the upgrade procedure](../../docs/UPGRADING.md) on staging. Test a new installation and an upgrade with an edited entry, an interrupted batch and a retry. Review skipped records individually. Preserve any later votes and edits during rollback.
- After sync, inspect the ten exact 301s, the FAQ shortcut and question anchors as a signed-out reader. Each old URL should reach its own public destination directly. Verify canonical URLs, breadcrumbs, search suggestions, pagination, 404s and the XML sitemap. Compare the visible lists, question answers and author with the rendered Rank Math and theme schema.
- Check keyboard use, mobile tables, long Arabic text, image credits and navigation with scripts disabled. Measure the home page, an article and a glossary entry on mobile. Confirm the selected articles and all linked answers are public.
- Check page source and network requests with the actual ad provider and applicable consent states. Confirm excluded pages have no ad requests. Verify that the privacy notice accurately describes the services in use. Review any other placements and the remaining editorial queue before considering a submission.

The branch has no deployment or review action. Approval is Google’s decision.
