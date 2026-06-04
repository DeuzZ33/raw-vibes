import re
from pathlib import Path
static_path = Path('assets/checkout-build/pagos-envios.html')
html = static_path.read_text(encoding='utf-8')
body = re.search(r'<body[^>]*>(.*)</body>', html, re.S | re.I)
print('body found', bool(body))
print('body len', len(body.group(1)) if body else 'N/A')
print(body.group(1)[:400] if body else '')
tags = re.findall(r'<(link|script)[^>]+(?:href|src)=["\"][^"\"]*/_next[^"\"]*["\"][^>]*>', html, re.I)
print('asset tags count', len(tags))
