# Citation ledger

This file records the checks made on the notes of the site's articles, as `.claude/VOICE.md` and SSOT D64 require. Each check asks two questions: does the source exist as cited, and does it say what the article says it says.

## 22 December 2026

The repository review records the precise sources and passages checked for the population figures, the word-count discrepancy, parallels between Jude and 2 Peter, the glossary examples and selected historical dates. Each finding applies only to the claim examined. The note inventory covers 4,082 numbered notes. Use `python3 bin/review-inventory.py --notes /tmp/boi-notes.csv` in a full checkout to list them for review.

The follow-up covered twelve revised articles and the wording already in the ethics article. In the account of Salman, the assessment of a chain through Kathir concerns the household saying. The account of his visit to Abu al-Darda in Bukhari 1968 stands separately. In the entry on Baca, al-Tabari’s reports concern the scope of Bakka. Those reports cannot locate the valley in Psalm 84.

The repository file `.github/review/CITATION-REVIEW.csv` records 107 checks across 21 articles, the FAQ and 56 glossary entries. Some checks concern different uses of the same source. The release archive omits the review records.

## How a note is checked

- **Quran.** Verse read on Quran.com; English translated by A. Yusuf Ali (Quran.com translation 22), read on Quran.com.
- **Hadith.** The report is read in full, and its number is given in the standard numbering: Muḥammad Fuʾād ʿAbd al-Bāqī for Muslim, Ibn Mājah and the main Bukhari numbering. Where the English edition skips a report, the Arabic is read in the OpenITI text of the collection. Gradings for the Sunan are given with the grader's name.
- **Tafsir, fiqh and biography.** The passage is read in the Arabic. Pages are taken from a text that keeps the printed pagination: al-Maktaba al-Shāmila books marked "paginated as the print", or OpenITI page markers. Each note names the edition.
- **Bible.** English from the World English Bible. Hebrew from the Miqra according to the Masorah on Sefaria. Greek Old Testament from Rahlfs' *Septuaginta* (CCAT text). Greek New Testament from the SBL Greek New Testament. Manuscript evidence is cited from Metzger's *Textual Commentary* (2nd edition, 1994) by verse entry.
- **Modern works.** Author, title, journal, volume, pages and DOI are confirmed through Crossref or the publisher's page. A quotation is kept only if it has been read in the source.
- **What fails.** If a claim cannot be traced to a source that was read, it is corrected to what the source says or it is cut. A note never says "from general knowledge".

## Phase 3a: claims stated from general knowledge (2026-11-23)

Some notes and paragraphs said a claim was "stated from general knowledge" or "not checked". Every one of them in the articles below has been traced to a source. Corrections to substance are listed under each article.

| Article | Sources now cited | Corrections |
|---|---|---|
| safiyya-and-the-women-captured-in-war | Guillaume, *Life of Muhammad*, pp. 450, 464, 466, 514–515; Ibn Saʿd, *al-Ṭabaqāt al-kabīr* (Khānjī ed.), vol. 10, pp. 117, 125–127; Muslim 1456; Tirmidhi 3894 (graded); Open Letter to al-Baghdadi (2014), §12 | Ibn Saʿd's report is an offer of freedom if she chose God and His Messenger. It is not a choice to return to her people. Her father was killed two years before Khaybar, and her husband during the campaign. The Rayḥāna reports are now given as Ibn Isḥāq and Ibn Saʿd have them. |
| was-muhammad-a-narcissist | Guillaume pp. 69–73, 79; Tirmidhi 3331; Muslim 1763, 1767, 1551; APA Principles of Medical Ethics §7.3 (via Kroll and Pouncey, *JAAPL* 44.2, 2016) | The claim that accounts differ on Ḥalīma's nursing was cut. |
| women-in-hell-and-deficient-intelligence-hadith | Ibn Ḥajar, *Fatḥ al-Bārī* (Salafiyya), vol. 1, pp. 406–407; Ibn Rushd, *Bidāyat al-mujtahid* (Dār al-Ḥadīth, 2004), vol. 4, p. 243; Tirmidhi 3883; Muslim 2736–2737 | The claim that the phrase was used in law to bar women from judgeship was replaced by Ibn Rushd's account of the actual grounds of that debate. |
| three-divorces-and-the-one-night-marriage | Ibn Rushd vol. 3, pp. 80, 84; Munir, *International Review of Law* 2013:2; FCDO, "Family law in Egypt" (2025); *Shayara Bano v. Union of India* (2017); Muslim 1433, 1471, 1472; Tirmidhi 1119–1120 (graded) | The unsourced claim about the Twelver Shīʿa and the Ahl-i-Ḥadīth was replaced by Ibn Rushd's report (the Ẓāhirīs and others) and Munir's (Ibn Taymiyya and Ibn al-Qayyim). |
| jews-behind-the-stone-hadith | Muslim 2922 (Arabic, ʿAbd al-Bāqī vol. 4, p. 2239); Muslim 1744, 2944; Ibn Rushd vol. 2, p. 146; Ibn Mājah 4077 (graded weak); Zechariah 14:2–3 | The Dajjal-cycle reading is now tied to Ibn Mājah 4077 and marked weak. |
| can-a-muslim-befriend-a-non-muslim | Wagemakers, *IJMES* 44.1 (2012), doi:10.1017/S0020743811001267; Bukhari 4890 | The occasion of 60:1 is given with Sufyān's caveat as al-Bukhari records it. |
| what-former-muslims-testimonies-show | Human Rights Watch, 2 August 2019 | none |
| a-father-says-this-is-islam | Tirmidhi 3883; Bukhari 7145 | "Scholars differ" was replaced by the Prophet's limit on obedience. |
| why-does-god-allow-suffering | Muslim 2569 | "Scholars add" was replaced by the hadith qudsi. |
| will-every-non-muslim-go-to-hell | al-Ṭabarī on 2:62, report 1114 | none |
| early-christians-charged-others-with-corrupting-scripture | Hebrew Psalm 96:10; Rahlfs Psalm 95:10; Tertullian, *Against Marcion* 1.19, 3.19, 4.2; Metzger on Mark 16:9–20 and John 7:53–8:11; *New Catholic Encyclopedia*, "Pseudo-Clementines" | "Most scholars take them as an addition" was replaced by what the texts show. |
| matthew-fulfilment-quotations-checked | Hebrew and Greek of Isaiah 7:14 and 42:4; Bava Batra 14b; Metzger on Matthew 27:9; Mark 11, Luke 19, John 12 | none |
| trinity-in-the-hebrew-bible-tested | Rashi on Genesis 1:26; Genesis Rabbah 8:8; Hebrew of Isaiah 9:5, 10:21 and Zechariah 12:10 | The unsourced remark about copyists was cut. |
| jeremiah-new-covenant-hebrews-and-the-quran | Hebrew of Jeremiah 31:32–33; Rahlfs Jeremiah 38:32; SBLGNT Hebrews 8:9; Metzger on Luke 22:17–20 | none |
| christian-twin-of-the-islamic-dilemma | Hebrew of Isaiah 11:1 and 7:14; Rahlfs Isaiah 7:14; *New Catholic Encyclopedia* | none |
| nine-questions-from-the-floor-islamic-dilemma-debate | Morey (1992, 1994); Smith–Van Dyck Arabic Bible, John 1:1 | A quotation that could not be read in its source (Lumbard) was cut. |
| temporary-marriage-mutah | al-Kulaynī, *al-Kāfī*, vol. 5, pp. 448–449 | Twelver sources set beside the Sunni report about Jaʿfar al-Ṣādiq. |
| seal-of-the-prophets | Bahá'u'lláh, *Kitáb-i-Íqán* ¶¶172–173; alislam.org; ahmadiyya.org; churchofjesuschrist.org | "And its text as intact" (Bahá'í view) was cut, because it was not found in a source. |
| quran-word-kitab-meanings | Bukhari 4953, 6982; *Fatḥ al-Bārī* vol. 1, p. 25 | none |
| sun-muddy-spring-and-fixed-earth | Ibn Ḥazm, *al-Fiṣal*, part 2, p. 78; Ibn Taymiyya, *Majmūʿ al-Fatāwā*, vol. 6, p. 586 and vol. 25, p. 195 | none |
| does-islam-teach-the-bible-was-corrupted | Qurṭubī (Dār al-Kutub al-Miṣriyya, 1964); Ibn al-Qayyim, *Ighātha*, vol. 2, pp. 351, 358 | none |

### Still marked in the text

Two notes still tell the reader that a statement was taken from a secondary source:

- **Griffith, *The Bible in Arabic* (2013), pp. 41–42**, in quran-verses-on-torah-and-gospel and quran-word-kitab-meanings. These notes stay as they are until the book itself has been read.
- **The gradings in al-zutt-allegation.** These are reported through IslamQA answer 439356, and the note says so.

## Phase 3b: every note, by source type (2026-11-23)

The 194 articles hold 3,133 notes: 785 cite the Quran, 732 hadith, 325 the Bible and 1,291 other works. Each type was checked across the whole site at once.

| Source type | What was checked | Result |
|---|---|---|
| Hadith (674 citations) | Each number looked up in the standard numbering (Bukhari, Muslim by ʿAbd al-Bāqī, Abū Dāwūd, Tirmidhi, Nasāʾī, Ibn Mājah), and the narrator named in the note matched against the report | All found. Muslim 2922 and 2972, which are missing from the English edition, were read in the Arabic (OpenITI). Thirty-two narrator flags were false alarms from short names, and each was checked by eye. |
| Quran references (3,549) | Every *surah:ayah* reference in body and notes checked against the verse count of its surah | No invalid references. |
| Quran quotations (372) | Each quotation compared with A. Yusuf Ali (Quran.com translation 22), allowing for ellipses | Low scores were reviewed one by one. Most are faithful renderings of the Arabic in articles whose notes do not name a translation. Two quotations were corrected: 35:24 in same-god, which had added "a prophet", and 3:52 in will-every-non-muslim-go-to-hell. |
| Bible quotations (123 with a book reference) | Compared with the World English Bible (eBible.org text) | Articles whose notes name the ESV or the KJV match that version. Six articles quoted the ESV without saying so: holy-war-in-the-bible, ishmael-in-the-quran-and-genesis, genealogies-of-jesus, messenger-to-every-nation, gods-attributes-and-anthropomorphism and i-read-the-entire-quran-reply. Their notes now name it. |
| Ibn Isḥāq, trans. Guillaume (32 notes) | Each page checked in the text of the 1955 translation | Two page references corrected: Mukhayriq is at pp. 240 and 384 (apes-and-pigs-and-the-jews); the emigrant lists are at pp. 146–147 and 528–529 (first-muslims-kept-the-faith). |
| al-Ṭabarī report numbers | Checked against the Shākir numbering in the tafsir text for each verse | Found: 2:23 (491–495), 3:54 (7131–7132), 2:62 (1114). Corrected in 1.132.0: the 5:6 reports on "your feet" are 11447 onward in the Shākir numbering, vol. 10, pp. 52–64; the numbers 8959–8970 given before were not found there. |
| Church Fathers (14 notes) | Each chapter read in the Ante-Nicene Fathers text on newadvent.org | All match: Irenaeus 1.26.2 and 1.27.2; Justin, *Dialogue* 71–73; Origen, *Against Celsus* 2.27; Tertullian, *Against Marcion* 1.6, 1.19, 3.19 and 4.2; the Pseudo-Clementine *Homilies* 2.38 and 3.47–50. |
| URLs (25) and DOIs (3) | Each link opened; each DOI looked up in Crossref | All open. Reddit and eScholarship refuse automated requests but are live. The DOI of the 2012 al-Fusul paper is the journal's own and is not registered with Crossref; the journal page is cited beside it. |

| Modern books (427 titles) | Each title, author and year looked up in Open Library (and Crossref) | 216 matched exactly. Each of the 38 year mismatches was reviewed and none is an error: Open Library lists reprints, translations or later editions under other dates (for example Wenham, *Genesis 16–50*, Word, 1994; Tov, *Textual Criticism*, 3rd edition, 2012). The 124 titles not found and the 34 failed lookups are mostly classical Arabic works and older or specialist titles that Open Library does not index; they wait for a check against library catalogues. |

### The Shamela pass, second part (1.133.0)

54 citations in 32 articles:
- Ibn Ḥajar, *Fatḥ al-Bārī* (Shamela book 1673, al-Maṭbaʿa al-Salafiyya): 14 notes. Each commentary was found by the hadith number that opens it ("N - ḥaddathanā"), and the pages run to the next hadith. *Hady al-Sārī*'s count of reports is in the introduction volume, pp. 465–469.
- al-Ṭabarī's tafsir: 40 phrases in notes that cite him beside other sources, which the first count missed because it looked only for the title *Jāmiʿ al-bayān*.

Every named report, gloss and person was found on the cited page: for example the ʿUraniyyīn schools (vol. 1, pp. 336–341), Ibn Shubruma (vol. 9, p. 190), al-Bājī (vol. 7, p. 503), and al-Ṭabarī's reports of Makḥūl (vol. 17, pp. 580–581), of Ibn ʿAbbās on the tooth-stick (vol. 8, p. 314) and on "unbelief short of unbelief" (vol. 10, pp. 355–356). Correction: Ibn Ḥajar's discussion of the *gharānīq* is under sura 22, vol. 8, p. 439, where the satanic-verses note had placed it under sura 53.

A fault in the search tool was found and fixed on the way: it stopped at the first missing Shamela page, so a search could miss a later page. Every negative result that a decision rested on was run again with the fix, and each held.

### The Shamela pass, first part (1.132.0)

85 notes in 50 articles that cited a classical work by verse or episode alone now give volume and page, and for the tafsirs a link to the page on shamela.ws:
- al-Ṭabarī, *Jāmiʿ al-bayān* (Shamela book 43: Dār al-Tarbiya wa-l-Turāth, vols. 1–16 ed. Shākir);
- Ibn Kathīr, *Tafsīr al-Qurʾān al-ʿAẓīm* (book 8473: ed. Salāma, Dār Ṭayba, 1999);
- al-Qurṭubī, *al-Jāmiʿ li-aḥkām al-Qurʾān* (book 20855: Dār al-Kutub al-Miṣriyya, 1964);
- Ibn Isḥāq in Guillaume's translation (Oxford University Press, 1955), paged from the archive.org scan.

The pages are print pages. Each verse was located by its heading in the tafsir, with the ayah number inside the heading, and each specific claim was checked on the page: the reports and their numbers, the gradings, the names of grammarians and the quoted phrases. Corrections:
- al-Ṭabarī's report of Abū al-Jald on the scrolls is printed "Abī al-Khuld" (vol. 24, p. 377);
- Ibn Kathīr on 33:40 gives the meaning of *khātam al-nabiyyīn*, not its readings, so the nabi-and-rasul note now says "meaning";
- the hafs-warsh note on 5:6 had the wrong report numbers (see the table above).

### New articles of 1.125.0

The three articles answering the list of "rules" for converts were written to this standard: before-you-convert-to-islam, before-you-convert-women-and-marriage and before-you-convert-apostates-and-lgbt-friends.
- **Hadith and Quran:** every hadith was read in the hadith-api edition in the standard numbering, and every Quran quotation was copied from Saheeh International (converted to A. Yusuf Ali in 1.196.0).
- **Arabic sources, read in the text:**
  - al-Nawawī on tattoos: *al-Minhāj*, vol. 14, p. 106;
  - al-Nawawī on circumcision: *al-Majmūʿ*, vol. 1, pp. 300–304;
  - Ibn Rushd on dogs: *Bidāyat al-mujtahid*, vol. 1, p. 34.
- **On female circumcision:**
  - Abū Dāwūd's own verdict on report 5271;
  - the Grand Mufti's 2007 interview, reported in *Daily News Egypt*;
  - Dār al-Iftāʾ's published statement.

### New article of 1.130.0: is-the-cross-a-pagan-symbol (2026-11-24)

Checked by web search against the primary texts and catalogue pages:
- Clement, *Paedagogus* 3.11 (dove, fish, ship, lyre, anchor; no cross); Tertullian, *On Baptism* 1 ("little fishes") and *De Corona* 3; Minucius Felix, *Octavius* 29 ("Crosses, moreover, we neither worship nor wish for", with the answer about Roman standards); Socrates, *Ecclesiastical History* 5.17 (the Serapeum hieroglyphs, "life to come", and his own doubt); Eusebius, *Life of Constantine* 1.28 to 31; Sozomen 1.8 and Aurelius Victor 41.4 on the end of crucifixion; Sahih al-Bukhari 2222 and 3448.
- Hurtado on the staurogram in P66 and P75, given as his argument; the Santa Sabina doors, dated about 430 to 435; the Coptic crux ansata from about 400, with the borrowing debate stated; the Rinnegan plaque, seventh or eighth century.
- Augustine, *Retractations* 1.13.3: the reference and its sense are confirmed; the English wording is a common rendering, not checked against a printed translation.
- Graves (1875) and Doane (1882) exist and carry the lists; the specific pagan cross claims (Agni, Siva, Horus, a Mithraic crucifix in Ireland) were searched for and no primary object or inscription was found, so the article reports them as untraceable and does not repeat them as fact.
- The Bible verses (ESV) and Quran 4:157 (A. Yusuf Ali) are quoted from the standard texts.


### New article of 1.127.0

scrolls-of-abraham: every source read in its text. The Shamela pages, all paginated as the print, are:
- Ibn Kathīr, vol. 2, pp. 470–472; vol. 7, p. 465; vol. 8, pp. 382–383;
- al-Qurṭubī, vol. 20, pp. 24–25;
- the *Fihrist*, pp. 37–38, in OpenITI.

The other sources were read as follows:
- al-Ṭabarī on 87:18–19 and 53:37, through the tafsir API;
- Rodwell's preface, from Project Gutenberg;
- the *Jewish Encyclopedia*, from its website;
- Sefaria, Sefer Yetzirah 6:4, from its website;
- M. R. James's 1892 edition, archive.org text, pp. 15, 29 and 55.

Two of Wikipedia's identifications were checked against the sources it cites. The Sefer Yetzirah identification cites the *Jewish Encyclopedia*, which does not mention the Quran. The Testament of Abraham identification cites only the notes of Yusuf Ali and Asad.

### Enrichment of 1.136.0: *Peace-Building* (2009)

Eight articles cite chapters of Mohammed Abu-Nimer and David Augsburger, eds., *Peace-Building by, between, and beyond Muslims and Evangelical Christians* (Lanham, Md.: Lexington Books, 2009). The owner supplied the insertions on 2026-11-26 from a reading of the EPUB, as paraphrase.

- **The book.** The editors, publisher, date and the papers from the consultations of April 2005 and April 2006 were confirmed on Google Books, Inlibra and Amazon.
- **Chapters and pages.** The chapter numbers and titles were confirmed on the contents lists of Google Books and Inlibra. Pages run from each chapter's start page, as Google Books gives it, to the page before the next chapter: ch. 3, pp. 19–48; ch. 7, pp. 91–102; ch. 12, pp. 135–156; ch. 13, pp. 157–170; ch. 14, pp. 171–178; ch. 15, pp. 179–194; ch. 16, pp. 195–202.
- **Authors.**
  - Hassan (ch. 7) is confirmed by the heading of ch. 9.
  - Kadayifci-Orellana (ch. 3) is confirmed by the heading of ch. 4.
  - Reisacher (ch. 13) is confirmed by a course outline that cites her chapter in this volume, at p. 169.
  - Bakar (ch. 12) is confirmed by a later article that cites the chapter title under his name.
  - Woodberry (ch. 14), Omar (ch. 15) and Afsaruddin (ch. 16) are among the book's listed contributors, and their names on these chapters rest on the owner's reading of the EPUB.
  - Omar's 2006 testimony on the Abdul Rahman case argues the same position as ch. 15.
- **Claims.** What each chapter is said to argue rests on the owner's reading, because the text is not available here. The articles attribute every reading to its author and present it as one view.
- **Quran.** The verses quoted in the new paragraphs (2:111; 3:64; 5:8; 5:48; 9:4; 49:13) are A. Yusuf Ali's translation, read on Quran.com (translation 22).

### New articles of 1.137.0 (drafts 11 to 15)

The owner's drafts 11 to 15 were rewritten to `.claude/VOICE.md`, and every note was checked again. Quran quotations are A. Yusuf Ali's translation (Quran.com translation 22); Bible quotations are the World English Bible (bible-api.com). Hadith wording was checked by search, because sunnah.com refuses automated reading; where the English is the site's own, the note says "our translation".

- **jesus-prostrated-in-prayer.** Harkins, *Journal for the Study of the New Testament* 41.2 (2018), pp. 177–203; the Roman Missal, Good Friday no. 5, and the USCCB page on it; Schmemann, *Great Lent* (1969); the ordination prostration.
- **did-jesus-fast.** Didache 8.1; Diamond, *Holy Men and Hunger Artists* (Oxford University Press, 2004); Bukhari 1903, 2004 and 3943 with Muslim 1130; the USCCB rules on fasting; the Orthodox Church in America on Lenten fasting.
- **birth-of-jesus-in-surah-maryam.**
  - Tisdall, *The Original Sources of the Qur'an* (1905), chapter 4.
  - Pseudo-Matthew 20 to 21, dated from the NASSCAL e-Clavis.
  - Mourad, *Oriens Christianus* 86 (2002), pp. 206–216.
  - Shoemaker, *Jerusalem Studies in Arabic and Islam* 28 (2003). His page range could not be confirmed and is not given.
  - Arabic Infancy Gospel 1 (*Ante-Nicene Fathers*, vol. 8).
  - Horn, *Apocrypha* 17 (2006), pp. 113–150.
  - Muslim 2135 and Tirmidhi 3155.
  - Corrected: the draft said al-Tabari "records both views" on who speaks in 19:24. Ibn Kathir reports that al-Tabari preferred the view that the child spoke, and the article says so.
- **jesus-and-the-sabbath.** Mishnah Yoma 8:6; Bryan, *Tyndale Bulletin* 54.2 (2003), pp. 7–22; *Catechism of the Catholic Church* 2174 to 2176. Replaced: the draft cited a 2015 *Biblical Theology Bulletin* article by Nina Collins that could not be found, so her book *Jesus, the Sabbath and the Jewish Debate* (2014) is cited instead.
- **original-sin.**
  - Fitzmyer, *Romans*, Anchor Bible 33 (1993).
  - Cyprian, Epistle 58 (64), read in *Ante-Nicene Fathers* vol. 5 on New Advent. The quotation was corrected to "has not sinned, except in that...", and "not his own sins, but the sins of another" was added.
  - Beatrice, *The Transmission of Sin* (Oxford University Press, 2013).
  - *Catechism of the Catholic Church* 404 to 405, 1250 and 1263 to 1264, read on vatican.va.
  - The Orthodox Church in America on Augustine.
  - *Westminster Confession* 6.3.
  - Bukhari 1359 and 4775 with Muslim 2658.
  - Al-Fārūqī, *Al Tawhid*, chapter 1, matching `.claude/FARUQI.md`.
  - Replaced: the draft attributed a claim to Ahmed Deedat that could not be traced, and the Bismikaa article *Adakah Munasabah?* is cited as the example instead.

### New articles of 1.138.0 (drafts 16 to 20)

The owner's drafts 16 to 20 were rewritten to `.claude/VOICE.md`, and every note was checked again. Quran quotations are A. Yusuf Ali's translation (Quran.com translation 22); Bible quotations are the World English Bible (bible-api.com).

- **does-god-require-blood-to-forgive.** The USCCB note on Hebrews 9:22 was read on bible.usccb.org: "ancient Israel did envisage other means of obtaining forgiveness" and "the author is limiting his horizon to the sacrificial cult". Also read: *Catechism of the Catholic Church* 613 to 615 on vatican.va; the Orthodox Church in America, "Redemption"; and the Christian Research Institute article on equip.org cited as the example of the claim. The conditions of *tawbah* are from al-Nawawī, *Riyāḍ al-Ṣāliḥīn*, chapter 2. The draft quoted the Quran in *The Clear Quran*; it now quotes Yusuf Ali.
- **islamic-repentance-and-christian-atonement.**
  - The Westminster Confession 11.1, 15.3 and 15.6 was read on opc.org.
  - The Catechism 1451, 1456 and 1459 was read on vatican.va.
  - The Orthodox Church in America, "Penance", was read on its site.
  - Bukhari 6463 and Muslim 2816 are paraphrased, because the English wording differs between the narrations.
  - CCC 1491, which the draft cited, was not read and is not cited.
- **are-children-born-sinful.**
  - The Catechism 1250 and 1261 was read on vatican.va.
  - *The Baptist Faith and Message* (2000), articles III and VII, was read on bfm.sbc.net.
  - Steven Kostoff, "An Infant's Burial" (Orthodox Church in America, 2009), was read on its site.
  - The Lutheran Church–Missouri Synod FAQ on baptism was read on lcms.org.
  - Bukhari 7047 (with 1386), including "And also the children of pagans", was confirmed on sunnah.com.
  - The text of Abu Dawud 4403 was confirmed. Its grading could not be read on sunnah.com, so the note gives no grade.
- **adam-and-eve-in-genesis-and-the-quran.**
  - Genesis 3, 1 Timothy 2:14, Sirach 25:24 and Romans 5:12 are in the World English Bible.
  - Bukhari 3330 and Muslim 1470 were confirmed on sunnah.com.
  - The explanation of the "betrayal" as Eve's failure of counsel about the tree is from the Dorar al-Saniyya hadith encyclopedia. A wording attributed to Ibn Hajar could not be found in *Fath al-Bari*, so it is not used.
  - Tisdall (1905) is cited for the claim that the Quran took its stories from earlier sources.
- **jesus-the-word-of-god-in-the-quran.**
  - Ibn Kathir on 3:45 was read in the English abridgement on quran.com: "a son who will come into existence with a word from Allah, 'Be', and he was".
  - Syed M. Waqas, *Teosofi* 10.2 (2020), pp. 179–203, was confirmed through Crossref.
  - The Ubada hadith (Bukhari 3435, Muslim 28) is paraphrased.
  - Not cited: the draft's "Cambridge study" in *BSOAS* could not be identified. The *Encyclopaedia of the Qur'an* entry was not read.

### New articles of 1.152.0 (drafts 6 to 10)

The owner's drafts 6 to 10 (Batch Two) were rewritten to `.claude/VOICE.md`. Bible quotations are the World English Bible; Quran quotations are A. Yusuf Ali's translation. All 80 quotations were checked word for word against those texts. The five journal articles were confirmed through Crossref, and every quotation from them comes from the abstract Crossref holds. Hadith are cited by book, chapter and narrator, and were checked in the open hadith-json dataset (sunnah.com refused automated fetching; the dataset's numbering differs from sunnah.com's).

- **did-paul-receive-his-gospel-from-jesus.**
  - Michael Winger, "Tradition, Revelation and Gospel: A Study in Galatians", *JSNT* 16, no. 53 (1994), pp. 65–86, doi:10.1177/0142064X9401605304. Quoted: tradition as "a human mechanism", the gospel made known "only by divine power", and the apparent contradiction that "results from the different arguments he makes in the two letters".
  - B. J. Oropeza, "The Gospel According to Paul: Over a Hundred Years of Interpretation", *Religions* 15, no. 12 (2024), article 1566, doi:10.3390/rel15121566. Paraphrased: the debate on the origin, content and terminology of Paul's gospel, and the noun *euangelion* missing in a sacred sense from the Jewish Scriptures.
- **paul-and-circumcision.**
  - Paula Fredriksen, "Judaizing the Nations: The Ritual Demands of Paul's Gospel", *New Testament Studies* 56, no. 2 (2010), pp. 232–252, doi:10.1017/S0028688509990294. Quoted: "principled resistance to circumcising Gentiles precisely preserves these distinctions 'according to the flesh'".
  - Peter-Ben Smit, "In Search of Real Circumcision: Ritual Failure and Circumcision in Paul", *JSNT* 40, no. 1 (2017), pp. 73–100, doi:10.1177/0142064X17723488. Quoted: "from an attitude of strong propagation, by way of indifference and a subsequent attitude of rejection, to one of modified reintegration".
  - Hadith: al-Bukhari, Book of Dress, Abu Hurayra, the five practices of the fitrah; Book of Asking Permission, Abu Hurayra, Abraham's circumcision "after he had passed the age of eighty years".
- **pauline-teachings-that-shaped-christian-theology.** Scripture only, with one hadith: Muslim, Book of the Characteristics of the Day of Judgement, Paradise and Hell, Abu Hurayra, on deeds and mercy ("Not even I, but that my Lord wraps me in Mercy").
- **jesus-prayed-at-night-and-before-dawn.**
  - Angela Kim Harkins, "Ritualizing Jesus' Grief at Gethsemane", *JSNT* 41, no. 2 (2018), pp. 177–203, doi:10.1177/0142064X18804433. Quoted: "a reenactment of a recognizable Second Temple ritual that joined emotional prayers of supplication and confession to mourning practices".
  - Hadith: al-Bukhari, Book of Prayer at Night (Tahajjud), Abu Hurayra, the last third of the night; Muslim, Book of Fasting, Abu Hurayra, "the most excellent prayer after what is prescribed is prayer during the night"; Muslim, Book of Prayers, Abu Hurayra, on prostration.
- **religious-practices-of-jesus-muslims-recognise.** Hadith: Muslim, Book of Prayers, Abu Hurayra, on prostration; al-Bukhari, Book of Good Manners (al-Adab), Abu Hurayra, on false speech and fasting; al-Bukhari, Book of the Call to Prayer, Abu Hurayra, the seven whom God will shade.
- **Bible links.** 76 references link to their verses, every anchor fetched and confirmed.
- **Links to apostleofdoom.org.** Two, as the owner asked for the articles on Paul: "Two portraits of ʿĪsā" (/at-the-crossroads-of-the-message/) and "Seven doctrines: God and cross" (/seven-doctrines/). Both were fetched and answer 200.
- **Not cited from the drafts.** The rewrite rests on Scripture, the hadith above and the five Crossref-confirmed articles. The drafts' other sources are not cited, and sentences that rested only on them were cut or restated from the text of Scripture: the *Harvard Theological Review* article on Paul's vision (2018), Dunn's *Cambridge Companion to St Paul* and its chapters (Hurtado on Christology, and those on ecclesiology and ethics), Thiessen, *Paul and the Gentile Problem* (2016), Gaston, *Paul and the Torah*, Larsson in *New Testament Studies* 31, Linebaugh in the *Scottish Journal of Theology* 71 (2018), Parker, *The Living Text of the Gospels*, an Oxford chapter abstract, the *New Catholic Encyclopedia* entries on Encyclopedia.com, and Bible Gateway. The drafts' sunnah.com hadith numbers are replaced by book and chapter, since sunnah.com refused fetching.

### New articles of 1.151.0 (five articles on Paul)

The owner sent five drafts on Paul on 2026-11-27. They were rewritten to `.claude/VOICE.md`. Bible quotations are the World English Bible; Quran quotations are A. Yusuf Ali's translation.

- **saul-of-tarsus-before-conversion.** Paul's letters and Acts only, each fact marked by its source. The American Bible Society page in the draft was read and is not cited: it gives Acts 21 for Tarsus, where the verse is Acts 22:3. The draft's Oxford Handbook chapter (Trebilco, in *The Oxford Handbook of Pauline Studies*) could be read only in its catalogue entry, and is not cited.
- **paul-damascus-road-contradictions.** The New American Bible, Revised Edition, notes on Acts 9:1–19 ("with some differences of detail owing to Luke's use of different sources"), 26:16 (the words "reflect the dialogues between Christ and Ananias ... and between Ananias and Paul") and 26:18 ("no mention is made of Paul's blindness") were read on the USCCB site. The NET Bible note in the draft refused fetching, and Wallace, *Greek Grammar Beyond the Basics*, pp. 133–134, is cited as in `paul-claim-to-apostleship`.
- **paul-peter-antioch-confrontation.** Galatians and Acts only. The IVP commentary page in the draft showed no author and could be read only in outline, and is not cited.
- **paul-james-faith-and-works.** Felix Just, S.J., "Paul & James on Faith & Works", read on catholic-resources.org ("There are differences in emphasis, but no contradictions in teaching, if one understands both properly"). The hadith on deeds and mercy is quoted from the English of al-Bukhari, Book of al-Riqaq, report of Aisha (the draft's number 6463 follows sunnah.com, which refused fetching). The draft's Luther remark and the claim about the phrase "faith only" are cut for want of a source read.
- **epimenides-paradox-in-titus.** The New American Bible note on Titus 1:12 ("quoted from Epimenides, a Cretan poet of the sixth century B.C.") was read on the USCCB site. Confirmed through Crossref: Cook, *Zeitschrift für Antikes Christentum* 25.3 (2021), pp. 367–394, whose abstract is quoted; den Dulk, "Lying Cretans", in *Ethnic Stereotypes and the Letters of Paul* (Cambridge University Press, 2026), pp. 176–209, cited from the book's description.
- **Bible links.** 75 references link to their verses, every anchor fetched and confirmed.
- **Links to apostleofdoom.org.** Added at the owner's request. Each of the six pages linked was fetched and answers 200 at its final address.

### New articles of 1.148.0 (drafts 36 to 40)

The owner's drafts 36 to 40 were rewritten to `.claude/VOICE.md`. Several of the draft's sources refused automated fetching (*The Straits Times*, *The Star*'s paywall, *The Guardian*, AP, Deutsche Welle, *The New Yorker*, the Middle East Forum, the National Library Board's Infopedia, Britannica). The owner chose on 2026-11-27 that the articles keep only what could be confirmed, so cases resting on those sources were left out. Quran quotations are A. Yusuf Ali's translation.

- **from-atheism-to-islam.**
  - Pew Research Center, 26 July 2017, chapter 6, read: 21% of American Muslims are converts; of the converts, 53% were Protestant, one in five Catholic, and 19% unaffiliated; 24% gave a preference for Islam's beliefs and teachings.
  - Michael David Shapiro's testimony, read on IslamReligion.com (5 May 2008) and in *Arab News* (2 September 2016). His words are "My belief in God was uncertain", so the article does not call him an atheist.
  - Corrected or cut: Jeffrey Lang. His books were confirmed through Open Library, *Struggling to Surrender* (Amana, 1994) and *Even Angels Ask* (Amana, 1997), and his post as a professor of mathematics at the University of Kansas on the department's site, but his own account of atheism and suffering could not be read, so he is left out. Sealy's "Susanne" could not be read and is left out. The draft's Ibn Sina sentence is cut for want of a source read.
- **indonesian-conversion-stories.** The draft's five Southeast Asian stories became four Indonesian ones.
  - Read: *iNews*, 24 August 2021 (Iga Mawarni, 23 March 1994, Malang); *ANTARA*, 21 June 2019 (Deddy Corbuzier's words and his eight months with Gus Miftah); the CRCS Gadjah Mada report of 20 September 2017 on Felix Siauw; *Suara.com*, 24 February 2021, and *Okezone*, 31 October 2018 (Roger Danuarta, 29 October 2018, and his mother's condition). Hew Wai Weng, *Chinese Ways of Being Muslim* (NIAS Press, 2017), was confirmed through Open Library.
  - Cut: Syafiq Raffiqin Liow (*The Star*, paywalled) and Muhammad Joy Kumar Paul (*The Straits Times*, refused). Roger Danuarta, confirmed in two Indonesian outlets, is added.
- **opposition-to-islam-to-conversion.** The draft's five became three.
  - Read: *Euronews*, 5 February 2019 (van Klaveren's years in parliament and his words on Dutch radio, and van Doorn's earlier conversion); *SWI swissinfo.ch*, 29 November 2019 (57.5%); Jason Van Boom, *OpEdNews*, 10 February 2010 (Streich).
  - Van Klaveren's book title and van Doorn's part in distributing *Fitna*, his conversion and his hajj are cited from the English Wikipedia articles on them, since the *Guardian* and Deutsche Welle pages refused fetching.
  - Corrected: the draft dated van Doorn's conversion to 2013. He announced it in April 2012; the *Guardian* piece of October 2013 concerned his hajj.
  - Richard McKinney, cut in 1.148.0 and restored in 1.149.0. The owner supplied a social-media post on 2026-11-27, which is not cited. The facts come from two sources. John Blake, CNN, was read in the text republished by *ABC7 Chicago*, 8 October 2022 (the owner supplied CNN's own page of 8 March 2023, which refused automated reading), for the 2009 visit, Bibi Bahrami's part, his conversion "eight months after McKinney's initial visit", the "mosh pit of hugs" after the ceremony and his two years as the center's president. The film's official site was read for "suffering from PTSD and filled with hatred". The post's "sergeant", and its claim that he came only to scout, are not in either source and are not used. The Religion News Service report refused fetching.
  - Leia Azzahra, already marked unverified in the draft, is left out.
- **why-people-convert-to-islam.** Pew 2017, read: the seven reasons with their shares (24%, "one-in-five", 10%, 9%, 9%, 8%, 8%). Corrected: the draft's 25% is 24%, and the reading figure is "one-in-five" with no exact percentage. Pew 2025 (Lesage, Starr and Miner), read: 36 countries surveyed, 13 analysed for Islam, 3% or fewer of adults entering or leaving it. The hadith on intentions is quoted from the English of al-Bukhari's first hadith.
- **maria-hertogh-natrah-case.**
  - SG101, "Maria Hertogh Riots on 11 Dec 1950", read: 18 dead and 173 injured, the crowd of 2,000 to 3,000, and the dates 11 to 13 December.
  - Her birth, family, the custody hearings, the marriage and Justice Brown's judgment (quoted) are cited from the English Wikipedia article "Maria Hertogh", since Infopedia returned nothing. The date of the judgment, 2 December 1950, is the title of a chapter in Hughes, *Tangled Worlds* (ISEAS, 1980), confirmed through Open Library and the publisher's catalogue. Aljunied (Routledge, 2009) is confirmed through Kessler's review in the *American Historical Review* 116.4 (2011), pp. 1111–1112, via Crossref.
  - Not used: the date of her departure for the Netherlands, which no page read gives.

### The Sunni position, 1.147.0

The owner decided on 2026-11-27 that sectarian questions are written from the Sunni position (SSOT D72), which settles the six articles held for that decision. Two of them, seal-of-the-prophets and islam-religion-of-peace, mention the Shia only in passing and are unchanged. The new citations, in two of the other four, were checked in the Arabic and English text of the collections (sunnah.com refused automated fetching, so the open hadith-json dataset was used, and the notes cite book and chapter because its numbering differs from sunnah.com's):

- **ridda-wars-abu-bakr-fadak.** The report of Malik ibn Aws in al-Bukhari, in which Umar asks Ali and al-Abbas whether they know the saying "Our property is not to be inherited, and whatever we leave is to be given in charity" and "They both replied, 'Yes'". Aisha's report of Fatima's request, in al-Bukhari, Book of Military Expeditions, for Ali's words to Abu Bakr, "We know well your superiority and what Allah has given you", his pledge, and the Muslims who "became happy".
- **end-of-time.** Al-Tirmidhi, Book of Tribulations, chapter on the Mahdi, the report of Ibn Masʿud, which al-Tirmidhi grades *ḥasan ṣaḥīḥ* in the Arabic. Abu Dawud, Book of the Mahdi: the longer version of Ibn Masʿud's report ("whose father's name is the same as my father's"), which carries no grade in the text consulted; al-Tirmidhi's grade applies to his shorter wording and Umm Salama's ("The Mahdi will be of my family, of the descendants of Fatimah").
- **taqiyya-myths** and **temporary-marriage-mutah.** No new citations; the Sunni position is stated from the sources already cited.

### New articles of 1.146.0 (drafts 31 to 35)

The owner's drafts 31 to 35 were rewritten to `.claude/VOICE.md`, and every note was checked again. Quran quotations are A. Yusuf Ali's translation; Bible quotations are the World English Bible.

- **was-jesus-born-on-christmas-day.**
  - Clement of Alexandria, *Stromata* I.21, was read in the *Ante-Nicene Fathers* text: the 28th year of Augustus, 25 Pachon, and 24 or 25 Pharmuthi.
  - The Chronography of 354, "Depositio Martyrum", was read in the Latin: "VIII kal. Ian. natus Christus in Betleem Iudeae".
  - Confirmed through Crossref: Nothaft, *Church History* 81.4 (2012), pp. 903–911; Bradshaw, in *The Oxford Handbook of Christmas* (2020), ed. Timothy Larsen, whose abstract opens with the Egyptian feast of 6 January; and Edwards, *Journal of Ecclesiastical History* 75.3 (2024), pp. 427–443.
  - Corrected: the draft did not name the author of "Travelling Festivals in Late Antiquity", and it cited Gregory of Nyssa for the East. The author is Robert G. T. Edwards, and his abstract credits Theodosius I, from 380. Gregory of Nazianzus' Oration 38 is cited instead, from the *Nicene and Post-Nicene Fathers*.
  - The draft's slug had digits, which the site does not allow. The article is `was-jesus-born-on-christmas-day`.
- **christmas-quran-jesus-birth.** The comparison uses only the Quran and the two Gospels, checked verse by verse. Sanders and the Met essay in the draft are not cited, since neither was needed for the comparison.
- **christmas-traditions-historical-origins.**
  - Read and confirmed: Winick (Library of Congress, 2021) on Queen Charlotte's trees by 1800 and on gift-giving "for centuries" before Dickens; Parrish (Library of Congress, 2024) on Sinterklaas and on Nast and the North Pole; Miller (Library of Congress, 2016) on Wesley (1739), Whitefield (1753), Mendelssohn (1840) and Cummings (1855); the *Catholic Encyclopedia* on Nicholas of Myra; the Academy of American Poets on the poem's anonymous publication in 1823; Pliny, *Natural History* 16.95, in the Bostock and Riley translation (the "fifth day of the moon"); and the Rauhes Haus foundation on Wichern's wreath of 1839.
  - Thomas of Celano, *First Life* §84, was read in Spanish translation, and the Greccio passage is paraphrased.
  - The Strasbourg record of 1605 is cited from Tille (1890), as printed in the German Wikipedia article on the Christmas tree. Tille's volume itself was not read.
  - Not cited, because the pages refused automated fetching: the Smithsonian pages and the Met's pages in the draft. The draft's Sélestat 1521 claim is not used, since the record does not mention a Christmas tree.
- **can-muslims-say-merry-christmas.**
  - Read: the Federal Territories Mufti, *Tahqiq al-Masail* 7 (24 December 2018), with its list of scholars on each side; *Tinta Mufti* 47/2025 (18 December 2025), with the National Fatwa Committee's ruling of its 78th meeting, 12 June 2007; Dar al-Ifta fatwas 6710 (18 November 2013) and 21593 (2 December 2024); and Islam Q&A 947, quoting Ibn ʿUthaymin and Ibn al-Qayyim.
  - Ibn al-Qayyim's *Aḥkām ahl al-dhimma* is quoted in the English of Islam Q&A; the Arabic was not read.
- **former-christian-ministers-who-embraced-islam.**
  - Keldani: Betül Avcı's entry in *Christian-Muslim Relations* 18 (Brill, 2021), pp. 223–236, was read. It gives his ordination in 1895, the letter of 1900 signed "Archpriest of Urmia", his time with the Unitarians from 1903, and his conversion in Istanbul in 1904.
  - Dirks: *AboutIslam*, 15 January 2019. His own site did not resolve.
  - Estes: his foundation's own pages; the draft's name for the Egyptian, "Mohamed", is not on them and is not used.
  - Jenkins: *Arab News*, 8 August 2014, and his own account on IslamReligion.com. His account names the shaykh as "Abdullah bin Abdulaziz bin Baz", so the article says only "Shaykh Ibn Baz".
  - Tawfiq: his own words on *AboutIslam* and NewMuslim.net. "Roman Catholic priest" comes from his publisher's note; in his own words he left "the ministry" and "the Church" before embracing Islam.
  - Confirmed through Crossref: Sealy (2021), van Nieuwkerk (2008), and Vamanu and Guzik (2015). They are cited for their subjects only, as given in their titles.
  - The Bismikaa leads named in the draft (Tengker and Al-Hafiz) are left out, as the draft advised.
- **Bible links.** Every reference written as book, chapter and verse links to its verse (`.claude/VOICE.md` section 7). The 23 anchors were fetched and confirmed before they were added.

### New articles of 1.143.0 (drafts 26 to 30)

The owner's drafts 26 to 30 were rewritten to `.claude/VOICE.md`, and every note was checked again. Quran quotations are A. Yusuf Ali's translation; Bible quotations are the World English Bible.

- **camel-method.**
  - Phil Parshall's review of Greeson's 2004 manual, *Evangelical Missions Quarterly*, July 2005, was read. Both quotations ("asking a Muslim to read Surah Al-Imran 3:42-55"; the credibility of the people against "the veracity of these huge numbers") match it.
  - Ken Walker, "Out of Context", *Christianity Today*, April 2010, was read for Rankin, the 2002 survey of 125,000 and Oksnevad's "sloppy missiology and theology".
  - Bob Allen, Associated Baptist Press, 11 February 2010, was read for Ergun Caner's charges, the three points of the method, the camel legend and the IMB guideline of 2007.
  - Al-Ṭabarī on 3:59 is cited in the Shakir edition, vol. 6, pp. 468–469.
  - Bridger, *Christian Exegesis of the Qurʾān* (Pickwick, 2015), is cited only for the general "point of contact" argument.
  - Cut, because they could not be confirmed: the draft's expansion of CAMEL as an acronym, and an interview in the *Christian Post*.
- **quran-passages-in-christian-missions.** Sam Shamoun, "The Quran Confirms the Trinity! Pt. 3a", was read, with the passage he quotes from John Gilchrist, *The Titles of Jesus in the Qur'an and the Bible*, on 58:22. The reading of 10:94 is quoted from the Jesus-Islam site. Parshall and Allen as above.
- **does-the-virgin-birth-make-jesus-divine.**
  - Don Stewart on Blue Letter Bible was read: "If Joseph were His true father, then Jesus would be only a human being".
  - "Virgin-Born Rabbits", *Christianity Today* editorial, 14 December 1984: "The deity of Jesus Christ, of course, does not rest upon his virgin birth."
  - Corrected: the draft placed Oliver Crisp's article in *IJST*. It is in the *Heythrop Journal* 49.2 (2008), pp. 197–221, confirmed through Crossref.
  - Lincoln, *JSNT* 34.3 (2012), pp. 211–231, was confirmed through Crossref. Ibn Kathīr on 21:91 was read in the English abridgement.
- **principles-of-dawah-in-the-quran.**
  - Al-Ṭabarī on 16:125 was read in the Arabic and is paraphrased.
  - Al-Fārūqī, *The Cultural Atlas of Islam*, p. 188, and *Essential Writings*, p. 124: the draft's quotations could not be checked against the books, so the article gives his points in paraphrase. The exact wording waits on the owner's copies (see below).
  - Confirmed through Crossref: Issa Khan and others, *SAGE Open* 10.4 (2020), doi:10.1177/2158244020970560; and Jaeho Chung, *Religions* 17.8 (2026), art. 932, doi:10.3390/rel17080932.
  - Corrected: the draft gave the second author as "Seung-Kyu". The article's author is Jaeho Chung.
- **religious-pluralism-and-islam.**
  - Ibn Kathīr on 2:62 was read in the English abridgement, with Ibn ʿAbbās' report that 3:85 came afterwards.
  - Lumbard, "Qur'anic Inclusivism in an Age of Globalization", *Iqbal Review*, October 2005; Sirry, *Scriptural Polemics* (Oxford University Press, 2014); and Khalil, *Islam and the Fate of Others* (Oxford University Press, 2012), were confirmed.
  - The A. Yusuf Ali text of 17:15 used for checking has a typing error, so the verse is paraphrased.
  - Al-Fārūqī's *Essential Writings*, pp. 192–193, waits on the owner's copy. The tolerance quotation from *Al Tawhid*, ch. 4, matches `.claude/FARUQI.md`.
- **Bible links.** Every reference written as book, chapter and verse links to its verse (`.claude/VOICE.md` section 7). The eight anchors were fetched and confirmed before they were added.

### New articles of 1.142.0 (drafts 21 to 25)

The owner's drafts 21 to 25 were rewritten to `.claude/VOICE.md`, and every note was checked again. Quran quotations are A. Yusuf Ali's translation; Bible quotations are the World English Bible.

- **jesus-sign-of-the-hour.**
  - Al-Ṭabarī on 43:61 was read in the Arabic on quran.com. He records two referents of the pronoun: Jesus' descent, from Ibn ʿAbbās, Mujāhid, Qatāda, al-Suddī, al-Ḍaḥḥāk and Ibn Zayd; and the Quran, from al-Ḥasan. He also records the reading *ʿalam* from Ibn ʿAbbās, Qatāda and al-Ḍaḥḥāk, Ubayy's *dhikr*, and his own preference for *ʿilm*.
  - Ibn Kathīr was read in the English abridgement.
  - Reynolds, *BSOAS* 72.2 (2009), was confirmed through Crossref. Bukhari 3448 was also confirmed.
  - Corrected: the draft listed Abu Hurayra among the readers of *ʿalam*. He is not in al-Ṭabarī's list; Ibn Kathīr cites him for the interpretation only.
  - Cut, because they could not be confirmed: a 2025 study by "Barati", and a 2022 *ICMR* article on the Dajjal. The article exists (Cuciniello), but its claims about 43:61 could not be checked.
- **sons-of-god-in-the-bible.** Three works were confirmed through Crossref: Day, *Hebrew Bible and Ancient Israel* 1.4 (2012); Kim, *Biblical Theology Bulletin* 44.3 (2014); and Peppard (Oxford University Press, 2011). Doedens (Brill, 2019) was also confirmed. Added from the Bible: Luke 3:38, John 10:34–36 and Psalm 82:6.
- **ezekiel-twenty-three-allegory.**
  - Confirmed through Crossref: Crouch, in *The Oxford Handbook of Ezekiel* (2020), pp. 278–294; Bibb, *Review and Expositor* 111.4 (2014); and van Dijk-Hemmes, *Vetus Testamentum* 43.2 (1993). The Biermann article in *lectio difficilior* (2021) was also confirmed, and the author is Bruno Biermann.
  - The draft's Stiebert article of 2002 could not be found and is replaced by van Dijk-Hemmes.
  - The explicit verses are cited by number and not quoted.
- **ezekiel-twenty-three-in-malay-and-indonesian-bibles.**
  - Ezekiel 23:17 and 23:20 were read on the SABDA parallel view in TL (1954), TB (1974), BIS (1985), AYT (2018), Shellabear 2011 and AVB (2015). Every word quoted matches the page.
  - The Malay Alkitab Berita Baik could not be read: the bible.com address in the draft serves the NIV. It is left out, and its wording in the draft is not used.
  - The draft's claim about SABDA's interlinear was not read and is replaced by the World English Bible's literal rendering.
- **biblical-anthropomorphism.** Maimonides, *Guide of the Perplexed* I.26 and I.37–38, on "the language of men", the face and the back. The Bible's correctives are Numbers 23:19, 1 Samuel 15:29 and Exodus 33:20.
- **Captions.** The hadith of the descent at the white minaret east of Damascus is Muslim 2937, from al-Nawwās ibn Samʿān.
- **Bible links.** Every reference written as book, chapter and verse in the four articles that cite the Bible links to its verse (`.claude/VOICE.md` section 7). All 52 anchors were fetched and confirmed before they were added.

### Not yet checkable here

- **Al-Fārūqī's other works.** His quotations from *Al Tawhid* match the transcription in `.claude/FARUQI.md`. About 80 quotations from his other books and articles cannot be checked in this environment: *Christian Mission and Islamic Da'wah*, *Islam and Other Faiths*, *Essential Writings*, *Islam and Christianity: Diatribe or Dialogue* and others. No legitimate copy is available, and they wait on the owner's copies.
- **Page-level faithfulness of modern books.** Each book's existence and date are checked (see below). Whether the page cited says what the article says needs the book itself, and will be done book by book as copies become available.

## Phase 4a: glossary entries that cited unnamed authorities (2026-12-01)

`.claude/VOICE.md` section 3 asks for the person who said a thing to be named. In 113 glossary entries, a sentence such as "most scholars hold", "commentators differ" or "Muslim scholars reject" was rewritten. Where a source was read, the entry now names it; where the sentence needed no authority, it now states the fact or the Quranic text directly.

| Source read | Entries now citing it |
|---|---|
| al-Nawawi, *Sharḥ Ṣaḥīḥ Muslim*: vol. 10, pp. 9–10 (withdrawal), pp. 30–31 (nursing an adult), vol. 15, p. 15 (chess, under Muslim 2260) | azl, birth-rate, adult-breastfeeding, chess |
| al-Nawawi, *al-Majmūʿ*, vol. 1, p. 300 (circumcision) | circumcision |
| Ibn Ḥajar, *Fatḥ al-Bārī*: vol. 9, p. 190 (al-Muhallab; Ibn Shubruma); vol. 12, p. 267 (apostasy) | child-marriage, apostasy |
| al-Ṭabarī, *Jāmiʿ al-bayān* (Shākir): vol. 2, p. 173 (Mujāhid on 2:65); vol. 5, p. 267 (Wahb on 2:243); vol. 13, p. 253 (Ibn Masʿūd on 7:175); vol. 14, p. 202 (Ibn ʿAbbās on 9:30); vol. 14, p. 215 (Abū Hurayra and Ibn ʿAbbās on 9:33); vol. 18, p. 432 (ʿIkrima on 21:30); vol. 23, p. 571 (Mujāhid and Ibn Zayd on 69:5) | apes, ezekiel, balaam, ezra, domination-of-islam, creation, taghiyah |
| al-Rāzī, *Mafātīḥ al-ghayb*: vol. 3, p. 639 (Abū Muslim on abrogation); vol. 21, p. 493 (Dhū al-Qarnayn) | mansukh-al, alexander-the-great |
| al-Suyūṭī, *al-Itqān*, vol. 1, p. 37 (Meccan and Medinan) | makki-al |
| Arthur Jeffery, *The Foreign Vocabulary of the Qurʾān* (1938), pp. 112–115, 225–229 | hanif, furqan |
| Hadith, numbers checked against an independent edition: Bukhari 1, 1243, 4474; Muslim 719, 1066, 2135, 2260; Abū Dāwūd 4739; Tirmidhi 3331, 3620 (graded *munkar* by Aḥmad Shākir and al-Albānī); Ibn Mājah 4082, 4084 (graded weak by al-Albānī) | ikhlas, yaqin, mathani-al, fatihah-al, duha-al, extremism, imran, intercession, abasa, bahira, black-flag |
| Sources already checked for the articles: the Open Letter to al-Baghdadi (2014); Ali Gomaa (2007); Ibn al-Qayyim and Dar al-Iftaʾ on the Christmas greeting; Ata and al-Shafiʿi on 4:34; Ibn Ḥazm, *al-Fiṣal*, part 2, p. 78; Hibat Allāh ibn Salāma, p. 46 | beheading, extremism, slavery-and-concubinage, martyrdom-and-the-dead, apostasy, christmas, domestic-discipline, earth, naskh |

One correction of substance: the chess entry had said that a hadith compares chess to dyeing one's hand in swine's blood. The hadith (Muslim 2260) is about *nardashīr*, backgammon, and the entry now says so, with al-Nawawi's account of the schools.


## Phase 4b: the rest of the glossary's unnamed authorities (2026-12-01)

A second pass rewrote the same kind of sentence in 78 more entries, most of them in the "sources" field. What is left is description, such as "Muslim writers of the time called the invaders Franks", or sentences that already name the person.

| Source read | Entries now citing it |
|---|---|
| Ibn Ḥajar, *Fatḥ al-Bārī*, vol. 12, p. 118 (Ibn Baṭṭāl on the agreement over stoning; the Kharijites and some Muʿtazilites against) | adultery |
| al-Ṭabarī, *Jāmiʿ al-bayān*: vol. 1, p. 449 (*khalīfa*); vol. 6, p. 181 (the stop in 3:7; the opening letters); vol. 19, pp. 155–157 (Ibn Masʿūd and ʿAṭāʾ on 24:31); vol. 23, p. 687 (*tabattul*) | khalifah, awwala, fawatih-al-suwar, modesty-and-dress, tabattala |
| al-Rāzī, *Mafātīḥ al-ghayb*, vol. 23, p. 238 (against the story of the cranes) | pre-islamic-arab-deities |
| al-Suyūṭī, *al-Itqān*, vol. 1, p. 164 (about forty views on the seven *aḥruf*) | sabatu-ahrufin |
| Ludo Rocher, *The Purāṇas* (1986), pp. 152–153 (the Pratisargaparvan, with Hazra's "practically a new work") | bhavishya-purana |
| Wael Hallaq, "Was the Gate of Ijtihad Closed?", *IJMES* 16 (1984), pp. 3–41; W. N. Arafat, *JRAS* 108 (1976), pp. 100–107, both confirmed through Crossref | ijtihad, qurayza |
| Hadith, numbers checked: Bukhari 3331, 4712, 5136, 5896; Muslim 2424; Abū Dāwūd 2178 (graded weak by al-Albānī); Tirmidhi 2954 (graded sound by Aḥmad Shākir) | eve, shafa, aisha-bint-abi-bakr, hair, al-bayt-al, divorce, dall, fatiha |
| Sources already checked for the articles: Ibn Kathīr and Ibn ʿAsākir on Asmāʾ's age; Asma Afsaruddin on apostasy; Abū Yūsuf on the exemptions from jizya | aisha-bint-abi-bakr, apostasy, jizyah |

Three entries had stated as agreed something that is disputed or not so. The household entry said that every view includes the Prophet's wives; it now gives 33:33 and the hadith of the cloak. The entries on the sacrifice of Abraham's son now give the Quran's own order of events (37:112). The entry on Bābur's will no longer cites historians who were not named; its definition already says that the will's authenticity is doubtful.

## Phase 4c: the glossary's hadith citations (2026-12-01)

The glossary cited 210 hadith by collection alone, as "(Sahih al-Bukhari)" or "(Sahih al-Bukhari and Muslim)". Each one now gives the number, and the number links to the report, as in the article notes. For each citation, the wording in the entry was matched against the full text of the reports in an independent edition of the collection (fawazahmed0's hadith-api), and the chosen report was read before its number was written. Muslim is numbered by ʿAbd al-Bāqī. Twenty-six joint citations now give both numbers. One citation to Musnad Ahmad stays without a number.

Two entries changed in substance:
- **trade-and-business.** The saying on the truthful, trustworthy merchant (al-Tirmidhi 1209) is graded weak by al-Albani, and the entry now says so.
- **qurayza.** The entry had said that Saʿd ruled "by the law of the Torah". The report it cites (Sahih al-Bukhari 3043) says that the Prophet called Saʿd's ruling the judgement of God, and the entry now says that.

## Phase 5: the articles' unnamed authorities and concessions (2026-12-01)

A scan of the article bodies found 452 sentences that appeal to unnamed authorities ("many scholars", "most commentators", "scholars differ"), in 158 articles. Each is rewritten to name the source the article's own note cites, or a source read for this pass, or to state the fact directly. The first batch (1.174.0) covers the articles from *a-father-says-this-is-islam* to *camel-urine-hadith*. New names were checked as follows: Abu Muslim's denial of abrogation in al-Razi, vol. 3, p. 639; Ibn Kathir's refusal of the reports on 33:37 in the article's note; and al-Bukhari's chapter on *al-muḥāribūn* for the ʿUranī case (Sahih al-Bukhari 6802).

The second pass (1.204.0, 2026-12-08) covers the remaining articles. A rescan found 422 matching sentences in 154 articles; about 210 in 107 articles were rewritten, and the rest name their source in the same sentence, are method lines, or set out a critic's claim before answering it. Where the article's own note names the source, that name is used (for example Sara Japhet, Susan Niditch, David Aune, Sebastian Günther, Mark Smith, John Day, Thomas Römer, Sid Leiman and Roger Beckwith, Sadeghi and Bergmann, Juynboll, Ziauddin Ahmad, T. C. Skeat, Peter Flint, Carmel McCarthy, Bruce Metzger, al-Qurtubi, Ibn Kathir, Ibn Hajar, Wael Hallaq). Where the note named no one, the sentence names the standard holder of the view from the reference literature, and these attributions await a reading against the primary text at the next citation check: Hibat Allah ibn Salama's abrogation list; al-Tabari on 2:62, 4:159, 22:52 and Mujahid on 4:16 and on Dhu al-Kifl; Justin Martyr on Genesis 32; Frederick Conybeare (1901) on Matthew 28:19 in Eusebius; Albert Sundberg, Geoffrey Hahneman and Joseph Verheyden on the Muratorian fragment; Yusuf al-Qaradawi and the European Council for Fatwa and Research on greetings; al-Bayhaqi and Abu Nuʿaym on the proofs of prophethood; al-Albani on the farewell sermon; Abu Muslim al-Isfahani and al-Suyuti on abrogation; Abu Yusuf on exemptions from the jizya; Fahmi Huwaydi; al-Qarafi and Shah Wali Allah on the Prophet's capacities; al-Juwayni's Irshad; Julius Africanus; Daniel King and Walid Saleh on Luxenberg; Abd al-Aziz Al al-Shaykh (2001) on suicide attacks; al-Shaybani's Siyar; Malik on lineages; Jack Lewis on Jamnia; Abu Ubayda at Homs; G. W. Bowersock and Patricia Crone on Macoraba; D. S. Margoliouth on pre-Islamic poetry; Charles Lee Irons on monogenes; Michael Green on Jude; Nissim of Kairouan; Abraham Geiger; Mahmud Shaltut, Taha Jabir al-Alwani and Muhammad Abu Zahra; Muhammad Abduh and Rashid Rida in Tafsir al-Manar on 47:4; Ubayy ibn Kaʿb and Ibn Abbas on the variant of 4:24; al-Nawawi on the hadith of two caliphs; Tayyar Altıkulaç; Muhammad Mustafa al-Azami; Rick Brown on the moon-god claim; Ibn Taymiyya and Ibn Hajar on the list of the ninety-nine names; Raphael Giveon on Seir; Nicolai Sinai; al-Ghazali on the best possible world; Fazlur Rahman and Muhammad Sayyid Tantawi on bank interest; the International Islamic Fiqh Academy ruling of 1985; Habib ur Rahman Kandhlawi on Aisha's age; al-Bayhaqi and Ibn Masʿud on the poisoning; al-Hasan al-Basri on 5:54; Ahmad Baba of Timbuktu; al-Khattabi on bribery; William Farmer; Christian Hermann Weisse; Martin Noth; N. T. Wright and Dale Allison; W. Montgomery Watt; John Wansbrough; Michael Green; al-Mundhiri.

The check of those attributions (1.205.0, 2026-12-08) confirmed most of them against the published works or their standard descriptions: Rick Brown in IJFM 23:2 (2006); Kandhlawi on Aisha's age; Justin Martyr, *Dialogue with Trypho* 125–126; Conybeare in ZNW 2 (1901); Sundberg, Hahneman and Verheyden; the European Council for Fatwa and Research on greetings; al-Suyuti's count of about twenty in *al-Itqan*; Daniel King in JLARC 3 (2009); Abd al-Aziz Al al-Shaykh's interview of April 2001 in al-Sharq al-Awsat. Seven sentences were corrected. The harmonisation of the poisoning reports credited to al-Bayhaqi is Ibn Hajar's (*Fath al-Bari* 7/622). Ibn Masʿud's view is his oath that the Prophet was killed and died a martyr (Musnad Ahmad 4139, chain graded sound by Shuʿayb al-Arnaʾut). Tafsir al-Manar stops in Surat Yusuf and cannot be cited on 47:4, so the sentence now reads the verse directly. The farewell sermon's grading is al-Arnaʾut's on Musnad Ahmad 23489. Abu Yusuf names the old and the blind; the poor who cannot work come from the Hanafi manuals. Al-Tabari's own view on 2:62 stands: the note in the abrogation article cites his commentary (Dar al-Tarbiya wa-l-Turath edition, vol. 2, p. 155), where he prefers the reading that does not treat the verse as abrogated. Bowersock's position on Macoraba was not found; the sentence now names Samuel Bochart (1646), who first made the identification, and Crone and Ian Morris (2018), who question it. Michael Green's conclusion on Jude was not found; the sentence now names Charles Bigg (ICC, 1901), who held that Jude used 2 Peter.

The rest of the list was checked in 1.205.1 (2026-12-08). Confirmed from the primary text or a source quoting it: al-Khattabi on paying to obtain one's due (*Maʿalim al-Sunan* 5/207, quoted by Ibn Taymiyya); al-Hasan al-Basri on 5:54 and the report of the people of al-Ashʿari, both in Ibn Kathir on that verse; Malik's dislike of tracing lineages to Adam, as Ibn al-Mulaqqin reports it; Mujahid on Dhu al-Kifl as a righteous man, through Ibn Abi Najih in al-Tabari; Ibn Kathir on 300 solar and 309 lunar years; Charles Lee Irons in *Retrieving Eternal Generation* (2017); Ze'ev Herzog on the end of the Arad shrine. The other names were then checked one by one against the work named or a study of it, and all stand:

- al-Bayhaqi and Abu Nuʿaym: each wrote a *Dalāʾil al-Nubuwwa*.
- Abu Muslim al-Isfahani: al-Razi, *Mafatih al-ghayb* on 2:106, as the note cites.
- Fahmi Huwaydi: *Muwatinun la dhimmiyyun* (Citizens, not dhimmis), which replaces the dhimma with equal citizenship.
- Yusuf al-Qaradawi on the jizya: *Ghayr al-muslimin fi al-mujtamaʿ al-islami*.
- al-Qarafi: *Kitab al-Ihkam* separates the Prophet's acts as messenger, judge and head of state (studied in "From Prophetic Actions to Constitutional Theory", IJMES).
- Shah Wali Allah: *Hujjat Allah al-Baligha*, on what the Prophet conveyed as his mission and what he did not, with the pollination report.
- al-Juwayni: *al-Irshad* applies taʾwil to the attributes, and *al-ʿAqida al-Nizamiyya* later prefers tafwid.
- Julius Africanus: *Letter to Aristides*, in Eusebius, *Church History* 1.7.
- al-Shaybani: *al-Siyar*, on non-combatants (Khadduri's translation).
- Jack P. Lewis: "What Do We Mean by Jabneh?", *Journal of Bible and Religion* 32 (1964): 125–132.
- Abu Ubayda: the return of the jizya at Homs, in al-Baladhuri, *Futuh al-Buldan*.
- D. S. Margoliouth: "The Origins of Arabic Poetry", JRAS (1925): 417–449.
- Nissim of Kairouan: the Elijah and Joshua ben Levi tale in his collection, whose Hebrew form is *Hibbur Yafeh me-ha-Yeshuʿah*. Brannon Wheeler, JAOS 1998, finds it closer to the Quran commentaries than to the Quran.
- Abraham Geiger: *Was hat Mohammed aus dem Judenthume aufgenommen?* (1833).
- Mahmud Shaltut and Taha Jabir al-Alwani on apostasy: Shaltut, *al-Islam ʿaqida wa-shariʿa*; al-Alwani, *Apostasy in Islam* (IIIT, 2011).
- Shaltut and Muhammad Abu Zahra on defensive war: Abu Zahra, *al-ʿAlaqat al-dawliyya fi al-Islam*; Shaltut, *al-Qurʾan wa-l-qital*.
- Ubayy and Ibn Abbas on the variant of 4:24: al-Tabari on that verse, who rejects the variant as against the copies.
- al-Nawawi on Sahih Muslim 1853: he rules out two caliphs at once.
- Tayyar Altıkulaç: the IRCICA editions of the Topkapı and Cairo codices.
- Muhammad Mustafa al-Azami: *On Schacht's Origins of Muhammadan Jurisprudence* (1985).
- Ibn Taymiyya and Ibn Hajar: they treat the list of names as added by a narrator (*Majmuʿ al-Fatawa* vol. 6; *Fath al-Bari*, Kitab al-Daʿawat).
- Raphael Giveon: *Les bédouins Shosou des documents égyptiens* (1971), with Seir in the ʿAmara West list.
- Nicolai Sinai: "When did the consonantal skeleton of the Quran reach closure?", BSOAS 77 (2014).
- al-Ghazali: "there is nothing in possibility more wonderful than what is", in the *Ihya*. Eric Ormsby, *Theodicy in Islamic Thought* (1984), studies the dispute over it.
- Fazlur Rahman: "Riba and Interest", *Islamic Studies* 3 (1964): 1–43.
- Muhammad Sayyid Tantawi: his fatwa of 1989 as Mufti of Egypt.
- The International Islamic Fiqh Academy: second session, Jeddah, 22–28 December 1985.
- Ahmad Baba: *Miʿraj al-suʿud* (1615), edited by John Hunwick and Fatima Harrak (2000).
- William Farmer: *The Synoptic Problem* (1964).
- Christian Hermann Weisse: the two-source proposal of 1838.
- Martin Noth: *Überlieferungsgeschichtliche Studien* (1943).
- N. T. Wright: *Jesus and the Victory of God*, chapter 12.
- Dale Allison: *Constructing Jesus* (2010), chapter 5.
- W. Montgomery Watt: *Muhammad at Mecca* (1953).
- John Wansbrough: *Quranic Studies* (1977).
- al-Mundhiri: *Mukhtasar Sunan Abi Dawud*, which grades the reports Abu Dawud left unremarked. One was replaced: Walid Saleh's review of Luxenberg could not be found, and the sentence in "Houris and paradise" now names Federico Corriente (*Collectanea Christiana Orientalia* 1, 2003) with Daniel King.

The same pass applied the owner's rule of 2026-11-29 to thirteen sentences that granted a critic his point in his own terms. The facts in them stay, stated as facts in our frame, in *apostasy-in-islam*, *manuscript-transmission*, *revisionist-case-weighed*, *ridda-wars-abu-bakr-fadak*, *was-muhammad-a-narcissist*, *relationship-with-god* and six others.

## New article: Paradise in Islam and in Christianity (1.206.0, 2026-12-08)

Every quotation in `paradise-in-islam-and-christianity` was read at its source before use. The Bible verses (ESV) were read on their linked pages, each verse anchor present: Matthew 8:11, 22:30 and 26:29; Luke 20:35–36, 22:29–30 and 24:41–43; Isaiah 25:6; 1 Corinthians 2:9, 7:1, 7:7–9, 7:32–33, 15:44 and 15:50; Philippians 3:21; Revelation 4:8, 5:8, 7:15, 14:3–4 and 19:9. The Quran is quoted from A. Yusuf Ali on the linked verse pages. Aquinas is quoted from the English Dominican translation of the *Summa Theologiae*, Supplement, question 81, article 4, body and reply to objection 1. Augustine is quoted from the Dods translation of *The City of God*, 22.17 and 22.30. N. T. Wright is quoted from David Van Biema's interview in *TIME*, 7 February 2008. The hadith (Muslim 181a and 2835a, al-Bukhari 554, 3244, 5063 and 6549) were checked against an independent edition.

## Works from a published bibliography (1.206.2, 2026-12-08)

The owner asked whether the bibliography at almuslih.org/library-backup could serve the existing articles. Its entries link full copies of in-copyright books and papers with no licence shown, so nothing links to those copies; each work was checked instead against Crossref, OpenAlex and the publisher's record. Three citations were added. Patricia Crone, "The Religion of the Qurʾānic Pagans", *Arabica* 57 (2010): 151–200, quoted from its published abstract, in *black-stone-and-kissing*. John Burton, *The Sources of Islamic Law: Islamic Theories of Abrogation* (Edinburgh University Press, 1990), cited by its chapter titles and pages as the publisher lists them, in *abrogation-and-the-sword-verse*. Andrew Rippin, "Syriac in the Qur'an: Classical Muslim Theories" (Routledge, 2008), cited by its title, with Marijn van Putten, "The Development of the Hijazi Orthography", *Millennium* 20 (2023): 107–128, from its abstract, in *houris-and-paradise*.

Not added, because the content could not be read at a reachable source: Uri Rubin on the seal of the prophets (ZDMG, 2014), whose record was not found; Rubin, "The Great Pilgrimage of Muhammad" (*Journal of Semitic Studies* 27, 1982) and "The 'Constitution of Medina': Some Notes" (*Studia Islamica* 62, 1985), and Michael Lecker, *The "Constitution of Medina"* (Darwin Press, 2004), whose records exist but whose arguments could not be read; Joseph Witztum's dissertation (2011) and Ahmad al-Jallad's *Damascus Psalm Fragment* (2020). Al Makin's work on Musaylima (2010) and on Umayya ibn Abi al-Salt (*Al-Jamiʿah* 48, 2010) treats both as claimants to prophethood in their own right and was left out.

The additions of 1.206.4 to `paradise-in-islam-and-christianity` were read at source the same way: John 14:2 (ESV, with the King James wording "many mansions" read on the KJV text), Matthew 6:20, 19:21 and 19:28–29, and Luke 12:33 on their linked pages, and Quran 4:124, 33:35, 2:25, 55:56 and 52:23 in A. Yusuf Ali on the linked verse pages.

The two articles of 1.209.0 were read at source. For `prophet-like-moses-from-israel`: the Septuagint of Deuteronomy 18:15 (Greek text and Brenton's translation, without "from your midst"); Deuteronomy 2:4, 17:15, 18:15, 18:18, 18:19, 18:22, 23:7 and 34:10, Numbers 12:6–8 and 20:14, Genesis 16:12, 17:20 and 25:18, Acts 3:22 and 7:37, and John 1:21 and 7:40–41 on their linked pages; Maimonides, Foundations of the Torah 7:6 (Touger), Sifre Devarim 357 (Jaffee) and Bava Batra 15b (William Davidson edition) on Sefaria; Quran 7:157, 53:3–4 and 30:2–4 in Yusuf Ali's wording; the essay itself from the owner's saved copy. For `name-on-the-forehead-borrowing-claim`: the critic's posts from the owner's saved copy of the thread; al-Bukhari 7131 and 3337 against an independent edition of the English text; Pirkei de-Rabbi Eliezer chapters 4 and 30 (Friedlander) and Sefaria's catalogue description of the work; Revelation 13:16 and 22:4 and Ezekiel 9:4 on their linked pages; Quran 42:13, 25:5 and 25:6 in Yusuf Ali's wording.

## Seven listicles of 1.214.0 (2026-12-13)

Every quotation in the seven new articles was read at its source before use. Quran quotations were taken from A. Yusuf Ali's translation as served by Quran.com (translation 22). Bible quotations were taken from the World English Bible, each checked against its text, and every Bible link was opened to confirm its verse anchor. Hadith texts and numbers were checked against an independent edition of the English translations of al-Bukhari and Muslim; the Abu Dawud, al-Tirmidhi and Ibn Majah gradings are those shown with the reports.

- `song-of-solomon-mahamaddim-muhammad`: Luke Wayne's CARM article of 24 May 2016 (quoted from the page); the Hebrew of Song of Solomon 5:16 and Haggai 2:7 and the JPS rendering "all of him is delightful" (Sefaria); the King James wording of Haggai 2:7. Origen's commentary (Lawson's translation, ACW 26) and Bernard's 86 sermons are cited for their reading of the Song and were not read for a quotation.
- `cain-and-abel-in-the-quran`: Wayne's CARM article of 2 June 2016; Midrash Tanhuma, Bereshit 10 (Berman), Bereshit Rabbah 22:8, Pirkei de-Rabbi Eliezer 21 (Friedlander), Targum Jonathan on Genesis 4:8 (Etheridge), the JPS note on Genesis 4:8, Mishnah Sanhedrin 4:5, and Sefaria's catalogue dates for the Tanhuma and Pirkei de-Rabbi Eliezer; al-Bukhari 3335.
- `salvation-in-islam-by-works-claim`: Matt Slick's CARM article of 12 December 2008; al-Bukhari 6463 and 6491, Muslim 2816a; al-Faruqi, *Al Tawhid*, chapter 1, section I, as summarised in `.claude/FARUQI.md`.
- `is-the-mahdi-the-antichrist`: Slick's CARM article dated 9 October 2026, including "Most scholars do not hold this view" and "similarities are not proof they are the same"; Abu Dawud 4282, 4284 and 4285 with their gradings; al-Bukhari 7131; Muslim 156 and 2937a; the Smalcald Articles II.IV.10 (Book of Concord). Joel Richardson's book is cited for its thesis and title history; no quotation was taken from it.
- `sects-in-islam-hadith-of-the-sects`: Slick's CARM article of 12 December 2008; Abu Dawud 4596, al-Tirmidhi 2640, Ibn Majah 3992; Pew Research Center (7 October 2009) for the Sunni and Shia shares; the Amman Message's three points and the project's account of its adoption; the Lausanne Movement's figure of 47,300 denominations from the Center for Study of Global Christianity.
- `who-sold-joseph-ishmaelites-or-midianites`: Slick's CARM article of 28 November 2008 and the *Harper's Bible Dictionary* (1985) wording it cites; Genesis 25:1–2, 37:25–28, 37:36, 39:1 and 45:4 and Judges 8:24 (WEB); Quran 12:19–21.
- `what-is-chrislam`: Slick's CARM article of 18 May 2021; Marloes Janson, "Unity through diversity", *Africa* 86 (2016), read on the Cambridge Core page for every quotation (the 1970s origin, Ifeoluwa and Oke Tude, Tella's rejection of Oke Tude, the Bible and Qur'an bought by new members, the imam's eight prayers a day); *A Common Word* of 13 October 2007 and its 138 signatories, checked against an encyclopaedia summary; al-Faruqi, *Al Tawhid*, chapter 4, section IV.

The keyword passes of the same release added no new citations. The sentences added to the nine existing articles restate what those articles already source.

## Adam and Eve: the rabbinic verdict on Adam (1.216.0, 2026-12-18)

Three paragraphs added to `adam-and-eve-in-genesis-and-the-quran`, each quotation read at its source before use.

- Babylonian Talmud, Sanhedrin 38b, in the William Davidson translation (Koren, Steinsaltz) on Sefaria: Rav's "was a heretic" and "where has your heart turned", Rabbi Yitzḥak on the foreskin, and Rav Naḥman's "a denier of the fundamental principle". Checked against the owner's screenshot of the Koren-Steinsaltz page.
- Genesis Rabbah 21:7, in Sefaria's Midrash Rabbah translation (2022): Rabbi Yehuda's "and he [also] sent him out of the Garden of Eden of the World to Come", Rabbi Neḥemya's narrower view, and the midrash's naming of the two as harsh and merciful. Checked against the owner's screenshot of the Sefaria page.
- Genesis 3:9 and Hosea 6:7 (WEB), each link opened to confirm its verse anchor.
- Quran 3:33 and 20:122, A. Yusuf Ali, checked on corpus.quran.com.

## Quality audit, first pass (1.217.0, 2026-12-18)

- Bible references: each new link was fetched and its verse anchor found on the page before it was written. Two bare references in `paradise-in-islam-and-christianity` that follow a Gospel and a Pauline quotation link to Matthew 19:28–29 and 1 Corinthians 7:7–9.
- Hadith numbers: each was matched against the English text of the report in an independent edition of the collections (fawazahmed0's hadith-api); Muslim is numbered by ʿAbd al-Bāqī. Al-Bukhari 1, 2, 3, 8, 33, 660, 843, 1145, 1597, 2731, 2947, 3166, 3207, 3634, 3688, 4330, 4986, 4987, 4990, 5133, 5889, 6057, 6094, 6298, 6467; Muslim 8a, 54a, 59a, 162a, 482, 595a, 948, 1059a, 1163a, 1218a, 1598, 2363, 2451, 2607a, 2639a, 2816a; Abu Dawud 3038, 3878; al-Tirmidhi 623, 994, 3193, 3194 (with the gradings of Ahmad Shakir and al-Albani as given there), 3507; al-Nasaʾi 2450; al-Muwatta, Book of Jihad, 8.
- Konrad Hirschler, "The Jerusalem Conquest of 492/1099 in the Medieval Arabic Historiography of the Crusades", *Crusades* 13 (2014): 37–76: both points were checked against the article's introduction, as reproduced by Medievalists.net: the contemporary Arabic texts "contain no evidence of large-scale carnage of the town's population that was any greater" than at Antioch, Caesarea or Maʿarrat al-Nuʿmān, and Ibn al-Athir's account is "to say the least, of limited value for a historical reconstruction of the conquest of Jerusalem". The body of the article was not reachable (SOAS and Academia.edu refused automated fetches). It answers Benjamin Z. Kedar, *Crusades* 3 (2004): 15–75.
- Home Office, *Hate crime, England and Wales, year ending March 2025*: Muslims the most frequent targets of religious hate crime in raw numbers, as in the earlier bulletins.
- GASTAT hajj statistics for 2023 and 2024: between one and a half and two million pilgrims.
- Web sources given addresses: each page was fetched, or found by search at that exact address, and its title matched the note. Pages behind a bot check that could not be confirmed (the State Department reports, Etymonline, the World History Encyclopedia, Smarthistory) were left without an address.

## Four listicles on the "Charlie Kirk Sent Me" page (1.219.0, 2026-12-19)

Each quotation was read at its source before use; where the original could not be fetched, the outlet that printed it is cited and the note says so.

- Transformation Michigan, "Islam", *Charlie Kirk Sent Me* website, read on 18 December 2026: the 270 million, 84 percent, sharia and video claims.
- "Tears of Jihad", Political Islam (Center for the Study of Political Islam), 3 March 2008, with the sources it names (Sowell, Livingstone, Barrett and Johnson, Elst); the Trans-Atlantic Slave Trade Database (NEH, slavevoyages.org); Open Library, searched for Raphael Moore's *History of Asia Minor* (no record); Zylstra, *Christianity Today*, September 2013; Moghul, Al Jazeera, 3 January 2013.
- Bill Warner, *American Thinker*, 9 September 2010; cspii.org and politicalislam.com/trilogy-project/; Ashrof, Countercurrents, 27 July 2026; the book ranges of Sahih al-Bukhari on sunnah.com; al-Faruqi, *Al Tawhid* (2nd ed., 1992).
- Itamar Rosensweig, Beth Din of America blog, 31 July 2019; *Awad v. Ziriax*, 670 F.3d 1111 (10th Cir. 2012), opinion of 10 January 2012, pp. 8 and 28–32, read in full; Pew Research Center, "Identity, assimilation and community", 26 July 2017; the First Amendment at archives.gov.
- Tim Murphy, *Mother Jones*, March/April 2012 and 15 September 2012; Huma Imtiaz, *The Express Tribune*, 11 September 2011 (quoting Shoebat's site, CAIR's letter of May 2011 and CNN's report of July 2011, which could not be fetched); Jennifer Riley, *The Christian Post*, 29 June 2010; Associated Press, 25 June 2010; David Neff, *Christianity Today*, 26 June 2010.
- Quran quotations in A. Yusuf Ali, each checked on corpus.quran.com; hadith matched against fawazahmed0's hadith-api; Exodus 20:16 opened on the Bible site.

## Glossary links and additions (1.219.0, 2026-12-19)

- Quran references: sura and verse checked against the verse counts of the Tanzil metadata (114 suras, 6,236 verses); one Mishnah reference (Sanhedrin 4:5) left unlinked.
- Hadith: Sahih al-Bukhari 1, 1243, 3331, 3539, 4474, 4712, 5013, 5136, 5896, 2924, 3364 and 7; Sahih Muslim 719, 983, 1066, 2135 and 2424; Sunan Abi Dawud 4282 and 4285; Jami' al-Tirmidhi 2230: each read in fawazahmed0's hadith-api, Muslim by ʿAbd al-Bāqī's numbering.
- Short entries: facts checked against the Wikipedia articles on each person, with editions confirmed on Open Library (Faris's *Book of Idols*, Princeton 1952; Barton's *The Christian Approach to Islam*, 1918, and *Story of Near East Relief*, 1930; Ahmad Hasan's *Sunan Abu Dawud*, Lahore 1984; Cairo editions of al-Baydawi's commentary). Translations of 56:29 and 25:38 compared on corpus.quran.com.

## Charges against Muhammad, answered (1.220.0, 2026-12-19)

- Elias (@SirWorkesley), posts on X of 14 December 2026, read in the saved page of the thread.
- Hadith: Sahih al-Bukhari 947, 2141, 2468, 3015, 4450, 4785, 4912, 5086, 5133 and 6716; Sahih Muslim 997a and 2328; Sunan Abi Dawud 3931; Sunan al-Nasa'i 3959: each read in fawazahmed0's hadith-api, Muslim by ʿAbd al-Bāqī's numbering. The six books (al-Bukhari, Muslim, Abu Dawud, al-Tirmidhi, al-Nasa'i, Ibn Majah) were searched in the same English texts for Hafsa together with a slave girl, Mariya, a Coptic woman or a bed; only al-Bukhari 2468 and al-Nasa'i 3959 name the two wives in the matter of 66:1, and none mentions a bed.
- Quran 2:190, 5:32, 22:39, 24:33, 33:28–29, 33:37, 33:50, 66:1 and 66:4 in A. Yusuf Ali, read through api.alquran.cloud (en.yusufali) and linked to corpus.quran.com.
- Numbers 31:17–18 and Leviticus 25:44–46 opened on the Bible site.
- CSPII, cspii.org/attacks (counter "Attacks 50208 Killed 322156" and the entries quoted) and cspii.org/list-of-attacks-methodology, both read on 19 December 2026; thereligionofpeace.com redirects to CSPII.

## Bill Warner's political Islam (1.220.0, 2026-12-19)

- Political Islam (CSPII), bookstore page of politicalislam.com, saved by the owner on 19 December 2026: the banner and the book descriptions quoted.
- "Author Bios", politicalislam.com/about-2/author-bios/, and CSPII, "Amount of Text Devoted to the Kafir", cspii.org, both read on 19 December 2026; the 42 percent is computed from that table's own figures with the Sira removed.
- Word count of the Arabic Quran: the Tanzil "simple clean" text read through api.alquran.cloud, words separated by spaces counted (82,823 in all, with the counts of suras 3 to 9 used in the article).
- Hadith: Sahih al-Bukhari 617, 3166 and 3925; Sahih Muslim 2328; Jami al-Tirmidhi 3895; Sunan Abi Dawud 2146: each read in fawazahmed0's hadith-api.
- Quran 3:75, 3:113–114, 5:8, 17:106, 33:4–5, 33:37, 41:43, 46:9, 98:4 and 98:6 in A. Yusuf Ali, read through api.alquran.cloud (en.yusufali). Daniel 12:2 and Malachi 4:1 opened on the Bible site.
- Wikipedia, "Afonso I of Kongo", "Kingdom of Kongo" and "Dahomey", read on 19 December 2026 (the Afonso sentences read in the article's source text).

## Isaiah 7:14 and double fulfilment (1.221.0, 2026-12-19; revised 1.221.1)

- Hebrew of Isaiah 7:14, 9:5, Genesis 24:16 and 24:43, Proverbs 30:19 and Song of Songs 6:8 (Miqra according to the Masorah), with the Jewish Publication Society's Tanakh and the Koren Jerusalem Bible, read through the Sefaria API.
- Septuagint Genesis 34:2–3 in Rahlfs's text, read in the CCAT morphological file (ccat.sas.upenn.edu).
- Justin Martyr, *Dialogue with Trypho* 71 and 84, Ante-Nicene Fathers vol. 1, newadvent.org/fathers/01286.htm.
- Isaiah 7:14–16, 8:3–4, 8:8 and 8:10, Matthew 1:11–25, 2 Samuel 7:12, Numbers 1:18 and Jeremiah 22:28–30 opened on the Bible site.
- Quran 3:47, 3:59, 6:164, 19:15 and 19:20 in A. Yusuf Ali, read through api.alquran.cloud (en.yusufali) and linked to corpus.quran.com.

## Seven glossary entries expanded (1.223.0, 2026-12-20)

Taqiyya, Dajjal, Mahdi, Jazakum Allah Khayr al-Jaza', Begotten, Fitna and Iman were lengthened to between 620 and 1,010 words each, from an SEO audit of 13 December 2026, with new sections and questions.

- Quran 2:42, 2:177, 2:191, 2:193, 2:217, 2:285, 3:7, 3:28, 3:59, 4:136, 4:171, 6:101, 8:2, 8:25, 8:28, 9:119, 16:91, 16:106, 19:35, 19:88–93, 21:35, 29:2, 33:70, 43:61, 48:4, 49:14, 55:60, 76:9, 85:10 and 112:3 in A. Yusuf Ali, read through the Quran.com API (translation 22) and linked to corpus.quran.com. The quotations already in the Begotten and Fitna entries ("It is not for God to take a son", "fitna is worse than killing", "if they cease, there is no hostility except against the wrongdoers") were not Yusuf Ali's wording and now are.
- Hadith: Sahih al-Bukhari 33, 50, 832, 1881, 2692, 3030, 3601, 3609 and 7131; Sahih Muslim 8, 34, 35, 118, 156, 588, 809, 2589, 2605, 2934 and 2937; Sunan Abi Dawud 1672, 4282, 4285, 4319 and 4811; Jami' al-Tirmidhi 2035 and 2230; Sunan Ibn Majah 4039 and 4085: each read in fawazahmed0's hadith-api, Muslim by ʿAbd al-Bāqī's numbering, with the grades given in that edition (al-Albani). In Muslim 2605 the three cases of permitted untruth are the comment of Ibn Shihab al-Zuhri, and the entry says so.
- Ibn Kathir on 3:28 and 16:106 (the abridged English, Quran.com tafsir 169) and Maarif al-Quran on 16:106 (Quran.com tafsir 168), read on 20 December 2026: Ammar ibn Yasir and his parents, Bilal's "Alone, Alone", the scholars' agreement that refusing is better, and the two degrees of compulsion.
- Thayer's Greek Lexicon, Strong's 3439 (*monogenēs*), on biblehub.com; John 3:16, Hebrews 11:17, Luke 7:12, 1 John 2:18, Exodus 4:22 and Psalm 2:7 opened on the Bible site. The Nicene Creed of 325 ("begotten, not made, consubstantial with the Father") checked in the Wikipedia article's side-by-side text.
- Kamus Dewan, fourth edition, "fitnah", read on prpm.dbp.gov.my on 20 December 2026.
- Dates: Muhammad Ahmad's claim in the Sudan in 1881 and the seizure of the Grand Mosque in 1979, as in the Wikipedia articles on each. Quran 33:40 in A. Yusuf Ali.
- The Iman e Mufassal and Iman e Mujmal are given in their common published form and described as teaching formulas, not hadith.
- Answer-first openings of `same-god` and `paradise-in-islam-and-christianity`: Quran 29:46, 9:72 and 75:22–23 in A. Yusuf Ali, read through the Quran.com API (translation 22); Matthew 26:29 opened on the Bible site.

## Asr prayer, Bismillah and Mahram (1.224.0, 2026-12-20)

- Quran 1:1, 2:238, 4:22, 4:23, 4:24, 4:103, 6:118, 6:121, 7:156, 9:1, 9:128, 11:41, 17:110, 24:31, 27:30, 33:43, 33:55, 50:39 and 103:1–3 in A. Yusuf Ali, read through the Quran.com API (translation 22) and linked to corpus.quran.com.
- Hadith, each read in fawazahmed0's hadith-api with the grades it carries: Sahih al-Bukhari 7, 141, 350, 552, 553, 554, 555, 574, 579, 586, 596, 597, 746, 1088, 1090, 1860, 1862, 3006, 3280, 5232, 5239, 5376 and 6000; Sahih Muslim 400a, 452a, 612a, 622, 627a, 628, 634a, 1339a, 2018, 2022a and 2752a; Sunan Abi Dawud 393 (hasan sahih, al-Albani), 788 (sahih), 1271 (hasan), 3767 (sahih) and 4840 (daif, cited as weak); Jami' al-Tirmidhi 149 (hasan sahih), 430 (hasan) and 3086 (daif per al-Albani, cited as weak).
- Ibn Kathir on 1:1, 2:238 and 9:1 (the abridged English, Quran.com tafsir 169), read on 20 December 2026: the Sunni schools on the basmala as a verse, Ibn Abbas and al-Azrami on al-Rahman and al-Rahim, Musaylima, the majority reading of the middle prayer as asr, and the absence of the basmala from Sura 9 in the copy collected under Uthman.
- The start of asr: Faraz Rabbani, "The Hanafi Asr Time", and Yusuf Weltch, "Why Does the Hanafi School Differ regarding the Prayer Times?", seekersguidance.org, both read on 20 December 2026.
- Mahram in Malay: Kamus Dewan, fourth edition, "mahram" and "muhrim", read on prpm.dbp.gov.my on 20 December 2026. Pejabat Mufti Wilayah Persekutuan, al-Kafi 1118 (wudu and skin contact in the Shafiʿi school) and Bayan Li al-Haj 39 (a woman's umrah without a mahram, citing al-Nawawi's commentary on Sahih Muslim), muftiwp.gov.my, read on 20 December 2026.
- Images: Cleveland Museum of Art open access (CC0), 1924.746, 1933.480.a, 1933.493.a, 2012.184, 2012.194 and 2012.227, records read through its API. The text on 1924.746 (al-Fatiha with the basmala) and 1933.480.a (Sura al-Zumar from 39:42) was read from the images.
