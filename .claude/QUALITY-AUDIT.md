# Quality audit of version 1.217.0

**Historical record.** Several notes changed after this review. See the [22 December assessment](../.github/review/CONTENT-QUALITY-AUDIT.md) and [claim checks](../.github/review/CITATION-REVIEW.csv) before acting on an old entry. A change of reference still needs a check against the passage.

The owner's AI content quality framework (v2.0) was applied to the whole site
on 2026-12-18 (SSOT D85). `python3 bin/audit-quality.py` reruns the mechanical
checks; `--json FILE` writes every finding. This file keeps what the first pass
left for the owner, because each needs a source read, a judgement on the
argument, or the owner's approval.

## Publication status

Per the framework, AI remediation is not human approval. Status of every
change in 1.217.0: **awaiting human review**. The owner's merge of the pull
request is the approval.

## Notes whose source is weak or unchecked

- `jizya` 4: Zamakhshari and Abu Yusuf quoted from "Academic Kids", a copy of an
  old encyclopedia entry. Should cite al-Kashshaf on 9:29 and Kitab al-Kharaj.
- `jizya` 5: al-Shafiʿi "as generally reported". Needs al-Umm itself or a named
  secondary source.
- `jizya` 23, 24: State Department religious freedom reports, no year or address
  (state.gov refused automated fetches).
- `companions-who-started-with-nothing` 6, 10: "Al-Hakim and others" for "Be
  patient, family of Yasir" and "Salman is one of us". Needs the Mustadrak
  numbers and gradings.
- `prophets-you-may-not-know` 4: Musnad Ahmad, Abu Dharr on 124,000 prophets,
  no number.
- `quranic-ethics` 5: al-Tabarani, "graded acceptable by a number of hadith
  scholars", unnamed. Needs the work, number and the grader.
- `buraq-and-miracle-stories` 8, `kharijites-and-takfir` 8, `sharia-and-hudud` 9:
  "the literature", "later works", "the early books of law": name the work.
- `mosques-adapt-to-place` 5, 12: "see the standard histories". Name one.
- `indonesia` 8 to 10: airline magazine and blog sources for the Istiqlal
  Mosque; a Ministry of Religious Affairs source would be stronger.
- `synagogues-in-the-quran-and-islamic-history` 3, 4: Wikipedia for the Ben Ezra
  Synagogue and the Cairo Geniza; S. D. Goitein's *A Mediterranean Society*
  would be the primary scholarly source.
- `aisha-fatima-and-the-moral-model` 19 and `what-the-talmud-says-about-jesus` 8:
  Wikipedia.
- `library-of-alexandria` 8, `arabic-words-science` 4: pages behind a bot check;
  addresses not added.

## Checks the script cannot make

Accuracy of every claim (CQ-06), originality (CQ-03, CQ-25), experience
(CQ-08), entity coverage (CQ-13) and meaning (CQ-33) need a reader. The articles
already went through the citation checks of 2026-11 and 2026-12 recorded in
`docs/CITATIONS.md`; no new reading pass was made in 1.217.0.

## Findings judged not to need a change

- CQ-02 (26 openings over 180 words): the openings sampled answer the claim in
  their first sentence or two; the length comes from the purpose paragraph that
  VOICE requires.
- CQ-27 (20 left): "it is said" introduces the critic's claim, and "the classical
  commentators said" points to commentators named in the notes.
- CQ-28 (4 left): "last year" and "these days" inside narrative ("in his last
  year", Luke's "In these days"), and "most recently in Xinjiang", which names
  the place and the UN source.
- CQ-29 (about 35 left): a classical work named by author and title (John of
  Nikiu's Chronicle, Ibn al-Haytham's Optics) is a locator a reader can follow.
- CQ-16 (about 115 with one or no in-text link to another article): each article
  also shows six related articles and links every Glossary term; contextual links
  were added where a topic has its own article, and no link was forced.
