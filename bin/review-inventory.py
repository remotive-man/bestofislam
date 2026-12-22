#!/usr/bin/env python3
"""Rebuild the December review from a checkout with the baseline commit.

Run python3 bin/review-inventory.py [--out DIR] [--notes PATH].
The optional file is a queue of every numbered note, separate from the
hand-checked CITATION-REVIEW.csv. Never infer claim accuracy from a URL.
"""
import argparse
import csv
import html
import json
from collections import Counter
from datetime import datetime
from pathlib import Path
import re
import subprocess
import unicodedata

ROOT = Path(__file__).resolve().parents[1]
SITE = 'https://bestofislam.org/'
BASE = '3783d2d86d7eb7ef538227798b02e0ef45d4c4f0'
parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('--out', type=Path, default=ROOT / '.github/review')
parser.add_argument('--notes', type=Path)
parser.add_argument('--base', default=BASE)
parser.add_argument('--as-of', default='2026-12-22T11:00:00+08:00')
args = parser.parse_args()
args.out.mkdir(parents=True, exist_ok=True)
as_of = datetime.fromisoformat(args.as_of)


def data(path, previous=False):
    if previous:
        return json.loads(subprocess.check_output(['git', 'show', args.base + ':' + path], cwd=ROOT))
    return json.loads((ROOT / path).read_text(encoding='utf-8'))


def plain(text):
    return ' '.join(html.unescape(re.sub('<[^>]+>', ' ', text)).split())


def argument_text(body):
    text = body.partition('<!-- wp:bestofislam/entry')[2].partition('-->')[2].partition('>Notes</')[0]
    return plain(re.sub(r'</?a\b[^>]*>', '', text, flags=re.I))


def slug(text):
    return re.sub('[^a-z0-9]+', '-', text.lower()).strip('-')


def write(path, rows):
    def safe(value):
        return "'" + value if isinstance(value, str) and value.lstrip().startswith(('=', '+', '-', '@')) else value
    with path.open('w', newline='', encoding='utf-8') as out:
        csv.writer(out, lineterminator='\n').writerows([safe(cell) for cell in row] for row in rows)


# Count documented checks only. Neither a populated field nor an inline link
# establishes that a source supports the surrounding text.
with (ROOT / '.github/review/CITATION-REVIEW.csv').open(encoding='utf-8', newline='') as stream:
    claims = Counter(row['Article URL'] for row in csv.DictReader(stream))


def status(url, scope='Structure checked'):
    n = claims[url]
    if n:
        return f"{scope}. {n} claim {'check' if n == 1 else 'checks'} logged"
    return scope


seed = data('inc/data/seed.json')
baseline = data('inc/data/seed.json', True)
old = {a['slug']: a for a in baseline['listicles']}
items = {a['slug']: a for a in seed['listicles']}
records = [['Content ID', 'URL', 'Title', 'Content type', 'Publication status', 'Identified issues',
            'Original contribution', 'Recommended action', 'Corrective action', 'Verification status',
            'Indexability', 'Advertisement eligibility', 'Remaining issues', 'Publish on', 'Notes']]
notes = [['Article URL', 'Note', 'First citing paragraph', 'Reference', 'Links', 'Status']]
counts = Counter()
links = re.compile(r'\bhref=["\x27](?:https?://(?:www\.)?bestofislam\.org)?/([a-z0-9-]+)/?(?=["\x27?#])')
lead = re.compile('this article aims to provide context', re.I)
closing = lambda a: re.split(r'(?<=[.!?])\s+', a['excerpt'].strip())[-1]
repeated = Counter(map(closing, old.values()))
for key, article in items.items():
    url = SITE + key + '/'
    prior = old.get(key)
    path = 'content/' + key + '.json'
    body = data(path)['content']
    earlier = data(path, True)['content'] if prior else ''
    issues, fixes = [], []
    release = article.get('publish_on', '')
    future = release and datetime.fromisoformat(release.replace('Z', '+00:00')) > as_of
    counts['scheduled' if future else 'due'] += 1
    entries = re.findall(r'<!-- wp:bestofislam/entry (.*?) -->', body)
    counts['entries'] += len(entries)
    if lead.search(earlier):
        issues.append('Stock lead')
    if prior and repeated[closing(prior)] > 1:
        issues.append('Repeated close')
    if earlier.split('<!-- wp:bestofislam/entry')[0] != body.split('<!-- wp:bestofislam/entry')[0]:
        fixes.append('Opening')
    for field in ('title', 'excerpt', 'seo_title'):
        if prior and prior.get(field) != article.get(field):
            fixes.append(field)
    old_links, new_links = (Counter(links.findall(t)) for t in (earlier, body))
    counts['links added'] += sum((new_links - old_links).values())
    counts['links removed'] += sum((old_links - new_links).values())
    if old_links != new_links:
        fixes.append('Links')
    if '<table' in body and '<table' not in earlier:
        fixes.append('Evidence table')
    if key == 'quran-passages-in-christian-missions':
        fixes.append('Yunus reference')
    if key == 'muslims-by-the-numbers':
        fixes.append('Dated estimate')
    if key == 'scrolls-of-abraham':
        fixes.append('HTTPS citation')
    if key == 'sam-shamoun-under-oath':
        issues.append('Unescaped block title')
        fixes.append('Block quotes escaped')
    if earlier.partition('>Notes</')[2] != body.partition('>Notes</')[2]:
        fixes.append('Notes')
    if argument_text(earlier) != argument_text(body):
        fixes.append('Article text')
    counts.update(fixes)
    main, end = re.split(r'<h[2-4][^>]*>Notes</h[2-4]>', body, maxsplit=1)
    paragraphs = re.findall(r'<p\b[^>]*>(.*?)</p>', main, re.S)
    refs = re.findall('<li>(.*?)</li>', end, re.S)
    for n, ref in enumerate(refs, 1):
        para = next((p for p in paragraphs if f'[{n}]' in p), '')
        notes.append([url, n, plain(para), plain(ref), ' | '.join(re.findall('href="(.*?)"', ref)), 'Check against source'])
    records.append([key, url, article['title'], 'Article', 'Scheduled' if future else 'Due', ', '.join(issues),
                    json.loads(entries[0])['title'], 'Verify claims and notes', ', '.join(fixes) or 'Retain',
                    status(url), 'Future' if future else 'Check live', 'Hold' if future else 'Review',
                    'Full source review', release, len(refs)])

terms, letters = {}, Counter()
for path in sorted((ROOT / 'inc/glossary-data').glob('*.json')):
    rel = path.relative_to(ROOT).as_posix()
    before = {t['slug']: t for t in data(rel, True)}
    for term in data(rel):
        key = term['slug']
        terms[key] = term
        initial = unicodedata.normalize('NFD', term['title'].lstrip("ʿʾ‘’'` "))[0].lower()
        letters[initial if initial.isascii() and initial.isalpha() else 'other'] += 1
        check = not any(term.get(k) for k in ('sources', 'faruqi', 'lexicon', 'quran_ref'))
        url = SITE + 'glossary/' + key + '/'
        issue = ''
        if check:
            text = ' '.join([term['def'], *term.get('what', []), term.get('misread', '')])
            if re.search(r"""<a\b[^>]*\bhref=["']https?://""", text, re.I):
                issue = 'Review inline citations'
            else:
                issue = 'Check for missing evidence'
            counts[issue] += 1
        changed = before.get(key) != term
        counts['glossary edits'] += changed
        counts['no dedicated source field populated'] += check
        records.append(['term/' + key, url, term['title'], 'Glossary', 'Bundled',
                        issue, plain(term['def']),
                        'Check sourcing and distinct use', 'Updated evidence' if changed else 'Retain for review',
                        status(url), 'Check live', 'Review', 'Individual review', '', ''])

# Fixed observations from the 22 December public review. Apply only to a
# matching pair. Regenerating the inventory does not repeat any HTTP check.
observed = {
    'amanah': 'amana', 'hijrah': 'hijra', 'jizyah': 'jizya', 'akhirah-al': 'akhira',
    'jahiliyyah-al': 'jahiliyya', 'fatihah-al': 'fatiha', 'shariah-al': 'sharia',
    'waliyy': 'wali', 'shafaah': 'intercession', 'urf-al': 'custom'
}
redirects = [['Previous URL', 'Destination URL', 'Reason for consolidation', 'Alternative spellings retained',
              'Redirect type', 'Implementation status', 'Verification status']]
for key, rule in data('inc/data/glossary-merges.json').items():
    dest = rule['target']
    aliases = terms[dest]['aliases']
    checked = ('Reached target on 2026-12-22, status code unverified'
               if observed.get(key) == dest else 'Check live')
    redirects.append([SITE + 'glossary/' + key + '/', SITE + 'glossary/' + dest + '/', 'Alternate name of ' +
                      terms[dest]['title'], ' | '.join(aliases), '301 exact', 'Rank Math after successful sync',
                      ('Alias present' if rule['title'] in aliases else 'Check alias') + '. ' + checked])


def screen(kind, route, title, purpose, ads='Exclude', action='Site Kit block'):
    records.append([kind + '/' + route, SITE + route, title, kind, 'Route', '', purpose, 'Review rendering',
                    action, status(SITE + route, 'Template only'), 'Check live', ads, 'Verify live', '', ''])


for key, page in seed['pages'].items():
    route = '' if key == 'home' else page.get('slug', slug(page['title'])) + '/'
    edit = {'home': 'Curated picks', 'privacy': 'Advertising disclosure', 'faq': 'Public destinations'}
    blocked = key in ('contact', 'privacy', 'sitemap', 'memes', 'blog')
    screen('Page', route, page['title'], plain(next((b[1] for b in page.get('blocks', []) if b[0] == 'p'),
           'Dynamic listing'))[:150], 'Exclude' if blocked else 'Review', edit.get(key, 'Site Kit block' if blocked else 'Retain'))
for key, topic in seed['topics'].items():
    screen('Section', 'topic/' + key + '/', topic['name'], topic['description'])
for key, cat in seed['categories'].items():
    screen('Category', 'category/' + (cat['parent'] + '/' if cat.get('parent') else '') + key + '/',
           cat['name'], cat.get('description', ''))
for name, description in seed['tags'].items():
    screen('Tag', 'tag/' + slug(name) + '/', name, description)
screen('Directory', 'glossary/', 'Glossary', 'Term index')
for letter, count in sorted(letters.items()):
    screen('Index', 'glossary/?letter=' + letter, letter.upper(), f'{count} term headings')
for route, view in [('?s={query}', 'Search'), ('author/{slug}/', 'Author'), ('?attachment_id={id}', 'Attachment'),
                    ('page/{n}/', 'Pagination'), ('{missing}/', '404')]:
    screen('View pattern', route, view, 'Query-dependent view')

missing = set(claims) - {row[1] for row in records[1:]}
if missing:
    raise ValueError('Claim log has unknown destinations: ' + ', '.join(sorted(missing)))
write(args.out / 'CONTENT-REVIEW.csv', records)
write(args.out / 'GLOSSARY-REDIRECTS.csv', redirects)
if args.notes:
    write(args.notes, notes)
print(f'{len(records)-1} inventory rows, {len(notes)-1} notes, {len(terms)} terms, {len(redirects)-1} redirect pairs')
print(dict(counts))
