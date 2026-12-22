"""Checks for visible numbers and links in strings from the content JSON."""
import html
import re
from html.parser import HTMLParser


class Links(HTMLParser):
    def __init__(self):
        super().__init__()
        self.depth = 0
        self.errors = []

    def handle_starttag(self, tag, attrs):
        if tag == 'a':
            if self.depth:
                self.errors.append('nested link at line %d' % self.getpos()[0])
            self.depth += 1

    def handle_endtag(self, tag):
        if tag == 'a':
            if not self.depth:
                self.errors.append('unexpected link end at line %d' % self.getpos()[0])
            else:
                self.depth -= 1


def check_text(value):
    """Check each HTML fragment separately so tags cannot pair across fields."""
    if isinstance(value, dict):
        for item in value.values():
            yield from check_text(item)
    elif isinstance(value, list):
        for item in value:
            yield from check_text(item)
    elif isinstance(value, str):
        if re.search(r'</?a\b', value, re.I):
            parser = Links()
            parser.feed(value)
            parser.close()
            yield from parser.errors
            if parser.depth:
                yield 'unclosed link'
        # Inline formatting is invisible between a figure and its date label.
        text = re.sub(r'</?(?:span|abbr|b|i|strong|em|small)\b[^>]*>', '', value, flags=re.I)
        for broken in re.findall(r'\b\d+\s+(?:CE|BCE|AH|BH)[,.]\d+', html.unescape(text)):
            yield 'date marker in number ' + broken
