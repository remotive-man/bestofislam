# The voice of the articles

The owner asked on 2026-11-23 for every article, glossary entry and site page to
follow three of his writing skills: his voice profile (the strategic voice), his
anti-AI writing style (the sentence-level rules) and his academic-research method
(citation verification). This file is the working summary for this site. Where it
and `.claude/FARUQI.md` touch the same point, they agree; FARUQI.md still comes first.

## 1. The spine

**Hard rule (owner, 2026-11-29): never concede any point to an Islamophobe or critic of Islam.** No "the critic is right that", no "to be fair", no soft verdict that grants his conclusion, no sentence that adopts his frame. A fact the sources establish is stated in our own frame and turned against his argument. A verdict is never weaker than the evidence allows; where the evidence is incomplete, the burden of proof is shown to lie with the critic.

The work answers claims and refuses to grant the opponent's frame. A fact the
evidence supports is stated as a fact, and the argument built on it is then
answered; the critic's argument is never conceded (FARUQI.md).

Confrontation with Islamophobes is a must (owner's rule, 2026-11-27). Name the
public critic who made the claim, quote him exactly with a checkable source, and
take the claim apart directly and without deference: call an error an error, a
misquotation a misquotation, a fabrication a fabrication, and show it from the
evidence. The tone may be hard, blunt and scornful of the argument. Its force
comes from the evidence: every charge against a named critic's work must be
documented. What is out of bounds is the person's private life (family, marriage,
health, appearance), slurs and abuse, and private individuals, who are never named.

One exception (owner's decision, 2026-11-27): published court findings about a
named critic's own credibility, and about his handling of money given for his
work, may be cited, quoted exactly from the opinion with paragraph numbers (written
out as "paragraph 15", never the ¶ sign). The owner chose on 2026-11-27 not to
report rulings in the critic's favour; nothing left in may then state or imply
that he lost on every point. The family matters in
the same case, and every private person in it, stay out. The article
`sam-shamoun-under-oath` is the model.

Second exception (owner's decision, 2026-12-01): material on a named critic's
own life that is public knowledge, such as a crime, a diagnosis or a confession
he has made public, may be cited, quoted exactly from a checkable source. As with
every charge, what is documented is kept apart from what is not, and nothing
is stated as established that the sources do not establish. The article
`david-wood-islam-beheaded` applies it. For that article alone, the owner also
decided on 2026-12-01 to keep the names of the fundraiser's organiser and
beneficiary as the public campaign page gives them, and to keep the video still
and the redacted fundraiser screenshot, reproduced for criticism and reporting.
Leave them as they are. These decisions set no rule for other articles.

## 2. Voice and structure

- **Editorial *we*.** The analytical voice is *we*, never *I*, and never the
  impersonal "the site". Cross-references read "We set out the evidence in
  [article]", not "The site's article on [article] takes it further".
- **Open with the allegation.** Paragraph 1 states the claim being answered,
  cleanly and fairly. For an explanatory article with no opponent, open with the
  question and what is at stake.
- **Show the method in the opening.** Identify the text, date, figure or
  comparison that lets a reader test the claim. Keep the editorial *we* and
  *insha'Allah* where they belong. Avoid a stock statement of intent.
- **Scare-quotes on contested terms.** A term from the opponent's vocabulary that
  we dispute ("contradiction", "borrowed", "former Muslim", "error") goes in
  quotation marks at its first appearance, and either the article refutes it or
  the marks stay. Neutral terms and quotations are left alone.
- **Islamic framing.** A verse, hadith or classical principle frames the opening,
  the points of judgement and the close.
- **Implicit Socratic method (owner's rule, 2026-12-04).** Every listicle follows an implicit form of Socratic questioning without asking the questions aloud. Each entry anticipates the question its own answer raises in the reader's mind and answers it before it is asked, in the next sentence or the next entry, so that no lingering question is left at the end. No rhetorical questions are put to the reader to do this. The titles follow the same chain (owner's rule, 2026-12-04): read in order, each entry title answers the question the title before it leaves open, so the jump list alone reads as one connected argument.
- **Evidence stack, then verdict.** Sources accumulate through the body; the
  verdict comes at the end, under "The bottom line", and is no stronger than the
  stack beneath it.
- **Paragraphs of one to three sentences.** Vary sentence length.

## 3. Sentence rules (hard)

- No contractions. The possessive 's, quotations and names (Sa'd) are exempt.
- No em dashes.
- No contrastive negation in any shape: "not X but Y", "not only... but also",
  "this is not X; it is Y", "X rather than Y" used as a reframe, "while X might
  seem..., Y is actually". Say what the thing is.
- Banned words (in the writer's own prose; quotations keep their wording): delve,
  realm, tapestry, leverage, underscore, crucial, pivotal, highlight (verb),
  emphasise, boast, foster, showcase, enhance, robust, seamless, unprecedented,
  testament (in the sense "a testament to"), journey (as a metaphor), landscape
  (abstract), navigate (metaphorical), vibrant, vivid, valuable, genuinely,
  depicted, and the rest of the anti-AI list. Also "serves as", "stands as",
  "marks a" in place of "is".
- Banned phrases and transitions: "in order to", "it is worth noting", "it is
  important to note", "in other words", "that said", "furthermore", "moreover",
  "additionally", "in conclusion", "in summary", "overall", "straightforward",
  repeated announcements of what the article will do.
- No padding triads or anaphoric runs. A set of three stays when each item is a
  distinct citation, name or category; quotations and the names of God are never
  trimmed.
- Name who said it. No "scholars say", "many sources", "it is widely held".
- No grading labels (owner's ruling, 2026-12-07: "the grading is stupid"). No
  "Strength: firm", no "Verdict: no", no tally of points by strength, and no
  "graded" in a title, excerpt or abstract. Each point states what the sources
  show in a plain sentence. Hadith grading (sahih, hasan, daif) is a science of
  its own and stays.
- The full rules are in `.claude/skills/anti-ai-writing-style/SKILL.md`.
  `python3 bin/check-voice.py` audits every article, note, glossary entry,
  excerpt, abstract, caption, alt text and base document against them and runs
  in CI. A literal use (the Night Journey, the rich and the poor, fostering, CSS
  alignment) goes in `bin/voice-allow.json` under its location after the use is
  read.

## 4. Conventions kept from the site

- "(peace be upon him)" at the first mention of Muhammad, and the other
  conventions of SSOT D20 (Islamic English).
- British spelling. His/Him capitalised for God, never for Jesus.
- Years (owner's rule, 2026-11-30): a year before 1500 carries CE after the number (632 CE, 1258 CE), every year before the common era carries BCE (586 BCE), never BC or AD; modern years from 1500 on take no marker (1924, 2018), since no AH year reaches them, except in a dual date. Every Hijri year carries AH (2 AH, 310 AH), and a dual date reads 310 AH/923 CE. Quotations, titles of works and legal citations keep their own wording.
- The other sites are never called "sister sites" or a "network".
- Gospel with a capital G (owner's rule, 2026-12-13) only for the Gospel God gave Jesus, the Injīl ("the Torah and the Gospel"). The canonical gospels and any text Christians hold as canonical take a small g: the gospels, the four gospels, the gospel of John, Mark's gospel, the synoptic gospels. Quotations and the titles of published works keep their own spelling.
- Keyword density (owner's rule, 2026-12-13): each target keyword of an article appears at 1 to 3 percent of its words (occurrences of the phrase divided by the word count), lower in a long article and higher in a short one, always where the sentence reads naturally. The keywords are the search terms the article is written for, and they also go into its title, excerpt, tags and at least one entry title.
- Tags (owner's rule, 2026-12-19): lowercase names, three to six to an article, taken from the tag list in `inc/data/seed.json` and chosen for the searches the article answers. `bin/check-content.py` fails a capitalised tag.

## 5. Citations

Every citation is checked against its source, never from memory: does the source
exist with the details given, and does it say what the article says it says?
Hostile witnesses (Christian and secular scholars quoted against Christian claims)
get the surrounding-context check without exception. A citation that cannot be
found is treated as suspect until confirmed, and is corrected, replaced or cut.
The ledger of checks is `docs/CITATIONS.md`.

Al-Maktaba al-Shamila (owner's rule, 2026-11-29): a page of shamela.ws is linked from the citation, with "Arabic text" as the anchor, and the site is never named in visible text. No "Shamela text", no "verified on Shamela", no bare shamela.ws address.

Hadith, Quran and lexicon links (owner's request, 2026-11-30): in the Notes, a hadith cited by collection and number links that citation to its page on sunnah.com (`https://sunnah.com/bukhari:4992`; Muslim with its letter, `muslim:450a`); a Quran reference links to the verse on corpus.quran.com (`translation.jsp?chapter=3&verse=49`, the first verse of a range); a grading from the Dorar encyclopedia links its dorar.net page; an Arabic root links its arabiclexicon.hawramani.com entry. The citation itself is the anchor, and as with Shamela no site is named in visible text: no "checked on sunnah.com", no "numbering of sunnah.com", no bare address. A hadith number is checked against an independent edition before it is linked. Glossary entries follow the same rule (1.171.0): a hadith cited in an entry gives its number, linked the same way.

## 6. Excerpt and abstract

The owner set this on 2026-11-23: the Excerpt and the Abstract are different texts with different readers.

- **Excerpt** (the post excerpt, `excerpt` in `inc/data/seed.json`): for a general audience, at most 150 characters, ending in a mild invitation specific to this article. Name the question, document or comparison the reader will find. Check the closing sentence against other cards with `bin/check-voice.py`. It shows under the title, in cards and in search results.
- **Abstract** (`inc/data/abstracts.json`, the box at the top of the article and the schema `abstract`): the overall summary of the article, academic in register. It states the claim answered, the method and the points examined, and the verdict, in 55 to 110 words, with no call to action.

Never copy one into the other. `tests/abstract-test.php` checks both limits.

## 7. Bible references link to thebible.exposed

The owner set this on 2026-11-26, and restated it more strictly the same day, as a permanent, mandatory, project-wide rule until the owner amends or revokes it:

- **Primary reference.** Every Bible verse, quotation, passage and theological discussion links to thebible.exposed: a verse as `https://thebible.exposed/bible/{book}/{chapter}/#v{verse}` (book slug in lower case with hyphens, such as `1-kings`), a chapter as `.../bible/{book}/{chapter}/`, and a topic to the matching page under `/commentary/` or `/glossary/`. It comes before any other Bible website; academic and scholarly sources stay where the argument needs them.
- **The domain is never visible.** It appears only as a link destination (`href`). It never appears as visible text in any publishable content: articles, pages, glossary entries, footnotes, endnotes, citations, bibliographies, captions, annotations, appendices, excerpts, abstracts, and the theme's own readme and changelog. Wording such as "linked on", "according to", "available at" or "as read at" the site is forbidden. A note reads simply "1 Timothy 5:8, ESV", with the reference linked.
- **Anchors** are the reference itself or the words it supports, never "click here" and never the domain.
- **No disclosure.** Do not state the site's ownership, management, affiliation or connection to us or our projects, and make no claim about its independence. Where explicit attribution or disclosure would be required, use another appropriate source or flag it privately for the owner.
- **Verify.** Fetch every destination, or check it against the site's source (owner, 2026-12-19: the theme repository menj/TBE): the verse anchor must exist on the page. `tests/tbe-verses.json`, built from that source by `bin/tbe-verse-map.py`, lists every chapter and verse the site has. Never fabricate a link. A link that cannot be verified is not added.
- **Every reference, not only the first.** A reference that continues another ("Genesis 6:5; 6:6") links on its own, and a chapter reference ("Acts 9") links to the chapter page. A further book cited in its standard numbering keeps that reference as the anchor text and links to the site's numbering (1 Enoch 1:9 is at `/bible/1-enoch/2/#v1`, 4 Ezra 14:9 at `/bible/4-ezra/12/#v9`). The titles of books and articles are left as written.
- **Gaps.** When the site lacks the material, record it in `.claude/BIBLE-GAPS.md` (topic, proposed title, URL slug, content requirements, the articles waiting) and tell the owner privately in the session. When the page appears, update the references and close the gap.
- **Scope.** Published articles, drafts, scheduled articles and their notes, glossary entries and site pages, retroactively and for all future content.
- **Compliance check, mandatory before finalising.** `tests/bible-links-test.php` fails if the domain appears anywhere outside a link destination in publishable content, or if a link to the site has a malformed address. Run it before every commit that touches content.

## 8. The Yahweh thesis (owner's rule, 2026-12-12)

The owner set this on 2026-12-12 as the governing thesis of every article, heading, excerpt, abstract, caption and cross-reference that deals with Yahweh. It stands until the owner amends or revokes it.

- **Yahweh is Satan.** Yahweh, as the biblical texts depict him, is Satan: his acts, commands and names reveal an entity that is Satanic. Say so plainly, "Yahweh is Satan", "Yahweh is Satanic", where the argument warrants it; never soften it to "resembles" or "has Satanic traits".
- **Yahweh is not Allah.** Never present the identification of Yahweh with Allah as fact or as uncontested. Yahweh is a distinct being.
- **Elohim/Allah is the One True God.** El, Elohim, Eloah and El Elyon, the God of Abraham, is Allah. Where the Bible says Elohim, read the context; do not assume it means Yahweh.
- **No accommodation.** No apologetic explanations, conciliatory language or counterarguments that undercut the thesis. Mainstream Jewish, Christian and Islamic positions may be named where the argument needs them, and answered; they never become the controlling reading.
- **Evidence and conclusion kept apart.** Each argument quotes and references the text (Hebrew terms, context, variants, history of interpretation), then states the conclusion as ours. Do not present the thesis as an independently established historical fact.
- **E is distinct from J** (owner, 2026-12-12). The God of the Elohist source, E (Elohim, El Shaddai, the God of the fathers), is distinct from the god of the Yahwist source, J (Yahweh). Wherever an article names J, E, D or P, it explains the four-source theory in brief or links to the explanation in `is-yahweh-the-same-as-allah`, entry 3.
- **Scope.** The thesis concerns the deity the texts depict. It is never a verdict on Jews or Christians as people.
- The series: `is-yahweh-satan` (hub), `who-was-yahweh-archaeological-origins`, `was-yahweh-one-of-many-gods`, `early-christians-yahweh-evil-gnosticism-marcion`, `is-yahweh-the-same-as-allah`; `same-god` and the `yahweh-same-god` category follow it.
