"""Run with python3 tests/editorial-copy-test.py from any directory."""
from pathlib import Path
import runpy
import unittest

check = runpy.run_path(str(Path(__file__).resolve().parents[1] / 'bin/check-voice.py'))['check_editorial_copy']


class EditorialCopy(unittest.TestCase):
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
