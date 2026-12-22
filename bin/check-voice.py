#!/usr/bin/env python3
"""Audits every human-facing text in the theme against the hard rules of the
owner's anti-AI writing style (.claude/skills/anti-ai-writing-style/SKILL.md,
sections 3A to 3G and 4W): banned vocabulary, dead phrases and transitions,
engagement bait, contractions, em dashes, negative parallelisms, decorative
emoji, the bold lead-in shape and unfilled placeholders. Also flags stock
introductions and generic or duplicated closing invitations in excerpts.

Quotations are exempt (the skill keeps a source's wording), so text inside
quotation marks, <blockquote> and <q> is removed before the checks, as are
italicised titles of works and code. A hit that is a legitimate literal use
(transparent glass, a statistically robust result) is listed with its location
in bin/voice-allow.json and passes.

Run: python3 bin/check-voice.py [--all] [--json]
Exit status 1 when any hit is not allowed. --all prints every hit; the default
prints a count per rule and the first hits of each.
"""
import glob
import html
import json
import os
import re
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

VOCAB = r'''delve|delves|delved|delving|realm|realms|harness(?:es|ed|ing)?|unlock(?:s|ed|ing)?|tapestry|paradigms?|cutting-edge|revolutioni[sz]e[sd]?|intricate|intricac(?:y|ies)|showcas(?:e|es|ed|ing)|crucial|pivotal|surpass(?:es|ed|ing)?|meticulous(?:ly)?|vibrant|vivid(?:ly)?|unparalleled|underscor(?:e|es|ed|ing)|leverag(?:e|es|ed|ing)|synerg(?:y|ies|ize)|innovative|game-changer|testament|commendable|highlight(?:s|ed|ing)?|emphasi[sz](?:e|es|ed|ing)|boast(?:s|ed|ing)?|groundbreaking|foster(?:s|ed|ing)?|enhanc(?:e|es|ed|ing)|holistic|garner(?:s|ed|ing)?|accentuat(?:e|es|ed|ing)|pioneering|trailblazing|unleash(?:es|ed|ing)?|versatile|transformative|redefin(?:e|es|ed|ing)|seamless(?:ly)?|optimi[sz](?:e|es|ed|ing)|scalable|robust|breakthroughs?|empower(?:s|ed|ing)?|streamlin(?:e|es|ed|ing)|frictionless|elevat(?:e|es|ed|ing)|effortless(?:ly)?|data-driven|insightful|proactive|mission-critical|visionary|disruptive|reimagin(?:e|es|ed|ing)|unprecedented|intuitive|leading-edge|democrati[sz](?:e|es|ed|ing)|state-of-the-art|immersive|plug-and-play|turnkey|future-proof|paradigm-shifting|supercharg(?:e|es|ed|ing)|interplay|valuable|captivat(?:e|es|ed|ing)|bolster(?:s|ed|ing)?|focal point|indelible mark|deeply rooted|nestled|in the heart of|diverse array|hurdles|bustling|unveil(?:s|ed|ing)?|depicted|demystif(?:y|ies|ied)|insurmountable|beacon|enrich(?:es|ed|ing)?|multifaceted|ever-evolving|dazzl(?:e|es|ed|ing)|utili[sz](?:e|es|ed|ing)|delightful|hon(?:e|es|ed|ing)|grappl(?:e|es|ed|ing) with|embark(?:s|ed|ing)?|journey(?:s)?|navigat(?:e|es|ed|ing|ion)'''
# Words the skill bans only in a puffery or metaphorical sense. They are listed
# so each use is read; a literal use goes on the allow list.
SENSE = r'''landscape|align(?:s|ed|ing)?|accelerat(?:e|es|ed|ing)|dynamic|predictive|transparent|proprietary|integrated|enduring|genuinely|practical|rich|poised|unravel(?:s|led|ling)?|entanglement|eerie|tailored|elegant|transform(?:s|ed|ing)?|architect(?:s|ed|ing)?|adaptive|adventure'''
PHRASES = [r"in today's", r"(?:it is|it's) (?:important|worth) not(?:e|ing)", r'\bworth noting\b', r'\bin order to\b', r'\bstraightforward\b',
           r"\blet(?:'s| us) (?:dive|explore|unpack)\b", r'\bat the end of the day\b', r'\bmoving forward\b', r'\bto put this in perspective\b',
           r'\bwhat makes this particularly\b', r'\bthe implications here\b', r'\bin other words\b', r'\bit goes without saying\b',
           r'\bnobody\b', r"\bmost people don't realize\b", r'\bin this article,? (?:i|we) will\b', r'\bpractical solutions\b',
           r'\bhope this helps\b', r'\bthe power of\b', r'\bnew era\b', r'\bdigital (?:age|landscape)\b', r'\bdeep dive\b',
           r'\bimagine a world\b', r'^picture this\b', r'\bserves as\b', r'\bstands as\b', r'\bmarks a\b', r'\bboasts a\b',
           r'\bchallenges and future prospects\b', r'\b(?:great|wonderful|what an interesting) question\b', r'\bthanks for sharing\b',
           r'\bi appreciate you sharing\b', r'\bi love how you\b', r'\b(?:genuinely captivating|absolutely fascinating|truly remarkable)\b',
           r'\bhope this clarifies\b', r'\bcommon sense solutions\b', r'\binnovative solutions\b', r'\b10x your\b',
           r'\byou(?:\'re| are) not ready for this\b', r'\bare you paying attention\b', r'\bdespite its [^.]{1,60} faces challenges\b']
TRANSITIONS = [r'\bfurthermore\b', r'\badditionally\b', r'\bmoreover\b', r'\bthat (?:being )?said\b', r'\bwith that in mind\b',
               r'\bit is also worth mentioning\b', r'\bon top of that\b', r'(?:^|[.!?]\s+)(?:in summary|in conclusion|overall|all in all)\b']
BAIT = [r'\blet that sink in\b', r'\bread that again\b', r'\bthis changes everything\b', r'\bfull stop\b']
CONTRACTION = r"\b(?:\w+n['’]t|(?:it|that|there|here|what|who|he|she|let)['’]s|i['’]m|(?:you|we|they)['’]re|(?:i|you|we|they)['’](?:ve|ll|d)|(?:he|she|it)['’](?:ll|d)|gonna|wanna|kinda|y['’]all)\b"
NEGPAR = [r"\b(?:is|was|are|were) not (?:just |only |merely |simply )?[^.;:]{1,60}?[,;] (?:but|it is|it was|they are) ",
          r"\bnot only\b[^.]{1,80}\bbut also\b", r"\bit is not about\b", r"\bless [a-z]+, more [a-z]+\b",
          r"(?:^|[.!?]\s)(?:This|It|That) (?:is|was) not [^.]{1,60}\. (?:This|It|That) (?:is|was) ",
          r"\bwhile [^.]{3,60} might seem\b", r"\bnot [a-z]+ but [a-z]+\b",
          r"\bthe question (?:is not|isn't) [^.]{1,60}[.;,] the question is\b", r"(?:^|[.!?]\s)Stop thinking [^.]{1,40}\. Start thinking\b",
          r"(?:^|[.!?]\s)Forget [^.]{1,40}\. (?:This|It) is\b", r"\bno [a-z]+, no [a-z]+, just [a-z]+\b",
          r"\byou do(?:n't| not) need [^.]{1,40}\. you need\b"]
EMOJI = r'[\U0001F300-\U0001FAFF☀-➿]'
PLACEHOLDER = r'\[(?:your|insert|describe|todo)[^\]]*\]|\b(?!BOI_|WP_|WPLANG)[A-Z]{3,}_HERE\b|\b\d{4}-XX-XX\b'
EMDASH = '—'

RULES = [('vocabulary', re.compile(r'\b(?:' + VOCAB + r')\b', re.I)),
         ('sense', re.compile(r'\b(?:' + SENSE + r')\b', re.I)),
         ('phrase', re.compile('|'.join(PHRASES), re.I | re.M)),
         ('transition', re.compile('|'.join(TRANSITIONS), re.I | re.M)),
         ('bait', re.compile('|'.join(BAIT), re.I)),
         ('contraction', re.compile(CONTRACTION, re.I)),
         ('negative-parallelism', re.compile('|'.join(NEGPAR), re.M)),
         ('emoji', re.compile(EMOJI)),
         ('placeholder', re.compile(PLACEHOLDER)),
         ('em-dash', re.compile(EMDASH))]


def strip_quotes(t):
    """Removes quotations, titles and code, which keep their own wording."""
    t = re.sub(r'(?is)<(blockquote|q|code|pre|em|i|cite)\b[^>]*>.*?</\1>', ' ', t)
    t = re.sub(r'<[^>]+>', ' ', t)
    t = html.unescape(t)
    t = re.sub(r'`[^`\n]*`', ' ', t)
    t = re.sub(r'“[^”]{0,1500}”', ' ', t)
    t = re.sub(r'"[^"\n]{0,1500}"', ' ', t)
    t = re.sub(r'‘[^’]{0,400}’(?!\w)', ' ', t)
    t = re.sub(r'https?://\S+', ' ', t)
    # Proper names that contain a banned word.
    t = re.sub(r'\b(?:New|Old|Alten|Neuen) Testament(?:s)?\b|\bTestament(?:s)? of\b|\bTestaments\b|\bthe genre of the testament\b|\bthe Testament\b|\bNight Journey\b|\bKinda\b|\bZheng He\b', ' ', t)
    return t


def sources():
    """Yields (location, raw text) for every human-facing text."""
    for f in sorted(glob.glob(os.path.join(ROOT, 'content', '*.json'))):
        c = json.load(open(f, encoding='utf-8'))['content']
        slug = os.path.basename(f)[:-5]
        body = re.split(r'<h3[^>]*>Notes</h3>', c)
        yield 'article:' + slug, body[0]
        if len(body) > 1:
            yield 'notes:' + slug, body[1]
    for f in sorted(glob.glob(os.path.join(ROOT, 'inc', 'glossary-data', '*.json'))):
        for e in json.load(open(f, encoding='utf-8')):
            for k in ('def', 'what', 'misread', 'sources'):
                v = e.get(k)
                for s in (v if isinstance(v, list) else [v or '']):
                    yield 'glossary:%s:%s' % (e['slug'], k), s
            for sec in e.get('sections') or []:
                yield 'glossary:%s:sections' % e['slug'], sec.get('h', '')
                for s in (sec.get('p') or []) + (sec.get('ul') or []):
                    yield 'glossary:%s:sections' % e['slug'], s
            for qa in e.get('faq') or []:
                yield 'glossary:%s:faq' % e['slug'], qa.get('q', '')
                yield 'glossary:%s:faq' % e['slug'], qa.get('a', '')
            for n in (e.get('lexicon') or {}).get('notes', []):
                yield 'glossary:%s:lexicon' % e['slug'], n.get('gloss', '')
    seed = json.load(open(os.path.join(ROOT, 'inc', 'data', 'seed.json'), encoding='utf-8'))
    for x in seed['listicles']:
        yield 'title:' + x['slug'], x['title']
        yield 'excerpt:' + x['slug'], x.get('excerpt', '')
    for k, pg in seed['pages'].items():
        for b in pg.get('blocks', []):
            if b[0] in ('p', 'h'):
                yield 'page:' + k, b[1]
    for k, t in seed['topics'].items():
        yield 'section:' + k, t.get('description', '')
    for k, a in json.load(open(os.path.join(ROOT, 'inc', 'data', 'abstracts.json'), encoding='utf-8')).items():
        yield 'abstract:' + k, a
    q = json.load(open(os.path.join(ROOT, 'inc', 'data', 'questions.json'), encoding='utf-8'))
    # The live data groups questions by subject. Keep older flat files readable.
    groups = q if isinstance(q, dict) and 'questions' not in q else {
        'questions': {'items': q if isinstance(q, list) else q['questions']}
    }
    for group, section in groups.items():
        for i, item in enumerate(section.get('items', [])):
            for k in ('q', 'a', 'question', 'answer', 'short'):
                if isinstance(item.get(k), str):
                    yield 'question:%s:%d:%s' % (group, i, k), item[k]
    for slug, rec in json.load(open(os.path.join(ROOT, 'inc', 'images-data.json'), encoding='utf-8')).items():
        for img in ([rec.get('featured')] if rec.get('featured') else []) + rec.get('inline', []):
            yield 'caption:' + slug, img.get('caption', '') + ' ' + img.get('alt', '')
    for m in json.load(open(os.path.join(ROOT, 'inc', 'data', 'memes.json'), encoding='utf-8')):
        yield 'meme:' + m['slug'], m.get('title', '') + '. ' + m.get('caption', '') + ' ' + m.get('alt', '')
    for f in sorted(glob.glob(os.path.join(ROOT, 'templates', '*.html')) + glob.glob(os.path.join(ROOT, 'parts', '*.html'))):
        yield 'template:' + os.path.basename(f), re.sub(r'<!--.*?-->', ' ', open(f, encoding='utf-8').read(), flags=re.S)
    for k, c in seed.get('categories', {}).items():
        yield 'category:' + k, c.get('description', '')
    for x in seed['listicles']:
        yield 'seo-title:' + x['slug'], x.get('seo_title', '')
    # The theme's own interface strings: every translatable string in PHP.
    # _n() and _nx() also carry a plural, the second argument.
    gettext = re.compile(r"\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e|_x|_ex|_n|_nx)\(\s*'((?:[^'\\]|\\.)*)'"
                         r"(?:\s*,\s*'((?:[^'\\]|\\.)*)')?")
    for f in sorted(glob.glob(os.path.join(ROOT, 'inc', '**', '*.php'), recursive=True) + glob.glob(os.path.join(ROOT, 'patterns', '*.php'))
                    + [os.path.join(ROOT, 'functions.php')]):
        for m in gettext.finditer(open(f, encoding='utf-8').read()):
            # The second string is the plural of _n(), or else a context note
            # or the text domain; reading those too is harmless.
            text = m.group(1) + (' ' + m.group(2) if m.group(2) else '')
            yield 'php:' + os.path.relpath(f, ROOT), re.sub(r'%(?:\d+\$)?[sd]', 'X', text.replace("\\'", "'"))
    for f in ['README.md', 'CHANGELOG.md', 'readme.txt', 'docs/UPGRADING.md', 'docs/SSOT.md', 'docs/CITATIONS.md',
              'docs/SEO.md', 'docs/CREDITS.md']:
        p = os.path.join(ROOT, f)
        if os.path.exists(p):
            t = re.sub(r'```.*?```', ' ', open(p, encoding='utf-8').read(), flags=re.S)
            yield 'doc:' + f, t


STOCK_ENDINGS = {
    'read on', 'read them', 'read the sources', 'weigh the answers',
    'see the evidence', 'read the list', 'read the case', 'read their stories',
}
STOCK_LEAD = re.compile(r'\bthis article aims to provide context (?:to|for)\b', re.I)


def check_editorial_copy(loc, raw, endings):
    """Check authorial copy only. Keep quotations, notes and abstracts out."""
    if loc.startswith('article:'):
        lead = raw.split('<!-- wp:bestofislam/entry', 1)[0]
        lead = ' '.join(strip_quotes(lead).split())
        match = STOCK_LEAD.search(lead)
        if match:
            return dict(rule='stock-lead', loc=loc, match=match.group(), context=lead[:240])
    if not loc.startswith('excerpt:'):
        return
    plain = ' '.join(html.unescape(re.sub('<[^>]+>', '', raw)).split())
    last = re.split(r'(?<=[.!?])\s+', plain)[-1]
    key = last.casefold().rstrip('.?!…')
    if not key:
        return
    if key in STOCK_ENDINGS:
        return dict(rule='stock-invitation', loc=loc, match=last, context=plain)
    if key in endings:
        return dict(rule='repeated-invitation', loc=loc, match=last,
                    context='Also used in ' + endings[key] + ' | ' + plain)
    endings[key] = loc


def audit():
    allow = {}
    p = os.path.join(ROOT, 'bin', 'voice-allow.json')
    if os.path.exists(p):
        allow = json.load(open(p, encoding='utf-8'))
    hits = []
    endings = {}
    for loc, raw in sources():
        issue = check_editorial_copy(loc, raw or "", endings)
        if issue:
            hits.append(issue)
        text = strip_quotes(raw or '')
        for name, rx in RULES:
            for m in rx.finditer(text):
                word = m.group(0).strip().lower()
                ok = allow.get(loc.split(':')[0] + ':' + loc.split(':')[1] if ':' in loc else loc, [])
                if word in [w.lower() for w in ok] or word in [w.lower() for w in allow.get('*', [])]:
                    continue
                ctx = re.sub(r'\s+', ' ', text[max(0, m.start() - 70):m.end() + 70])
                hits.append({'rule': name, 'loc': loc, 'match': m.group(0), 'context': ctx})
    return hits


if __name__ == '__main__':
    hits = audit()
    if '--json' in sys.argv:
        json.dump(hits, sys.stdout, ensure_ascii=False, indent=1)
        sys.exit(1 if hits else 0)
    from collections import Counter
    c = Counter(h['rule'] for h in hits)
    for rule, n in c.most_common():
        print('%-22s %5d' % (rule, n))
    shown = Counter()
    for h in hits:
        if '--all' in sys.argv or shown[h['rule']] < 5:
            shown[h['rule']] += 1
            print('  %s | %s | ...%s...' % (h['rule'], h['loc'], h['context']))
    print('total', len(hits))
    sys.exit(1 if hits else 0)
