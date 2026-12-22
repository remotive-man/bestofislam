"""Run with python3 tests/editorial-copy-test.py from any directory."""
from pathlib import Path
import runpy
import unittest

check_text = runpy.run_path(str(Path(__file__).resolve().parents[1] / 'bin/content_checks.py'))['check_text']
check = runpy.run_path(str(Path(__file__).resolve().parents[1] / 'bin/check-voice.py'))['check_editorial_copy']


class EditorialCopy(unittest.TestCase):
    def test_figures(self):
        for broken in ['400 CE,000', '100 CE,000', '2&nbsp;<abbr>AH</abbr>,000',
                       '82 <span class="era">BCE</span>.5', '12&#8239;BH,500']:
            self.assertEqual(len(list(check_text({'answer': [broken]}))), 1, broken)
        for valid in ['400,000', '101,451 and 78,034', '1.8%', 'Quran 2:255–256',
                      '391 CE, 642 CE', '44 BCE.', '7 BH', '622 CE (1 AH)', 'T-S AS 146.18']:
            self.assertEqual(list(check_text(valid)), [], valid)

    def test_links(self):
        self.assertEqual(list(check_text('<a href="a">One</a> <a href="b">Two</a>')), [])
        self.assertEqual(list(check_text('<!-- <a> --> <abbr>CE</abbr> &lt;a&gt;')), [])
        self.assertEqual(len(list(check_text(['<a href="a">One', 'Two</a>']))), 2)
        errors = list(check_text('<a href="a"><b>One <A href="b">Two</A></b></a>'))
        self.assertEqual(errors, ['nested link at line 1'])

    def test_invitations(self):
        endings = {}
        for last in ['Read on.', '<b>READ</b>&nbsp;on!', 'Read the sources…', 'Weigh the answers.']:
            self.assertEqual(check('excerpt:a', 'A specific question? ' + last, endings)['rule'], 'stock-invitation')
        self.assertIsNone(check('excerpt:b', 'Read on. Compare the two manuscripts.', endings))
        hit = check('excerpt:c', 'Which ones? Compare  the two manuscripts!', endings)
        self.assertEqual(hit['rule'], 'repeated-invitation')
        self.assertIn('excerpt:b', hit['context'])
        self.assertIsNone(check('abstract:d', 'Read on.', endings))

    def test_intro_scope(self):
        stock = 'This article aims to provide context to the reader.'
        self.assertEqual(check('article:a', '<p>' + stock + '</p>', {})['rule'], 'stock-lead')
        for case in ['<blockquote>' + stock + '</blockquote>', '“' + stock + '”',
                     '<!-- wp:bestofislam/entry {} -->' + stock]:
            self.assertIsNone(check('article:a', case, {}))
        self.assertIsNone(check('notes:a', stock, {}))


if __name__ == '__main__':
    unittest.main()
