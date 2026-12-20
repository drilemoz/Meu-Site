"""Validação offline da integração e do acervo privado opcional."""
import hashlib
import json
import re
from html.parser import HTMLParser
from pathlib import Path
from urllib.parse import urlsplit
from zipfile import ZipFile
ROOT = Path(__file__).resolve().parents[1]
manifest = json.loads((ROOT / 'app/csf_manifest.json').read_text())
entries = manifest['entries']
assert len(entries) == 243
assert sum(n.endswith('.png') for n in entries) == 116
assert sum(n.endswith('.html') for n in entries) == 125
assert all(re.fullmatch(r'(?:(?:index|acervo|cronologia|fontes|galeria|iguatama|mapas|restauracao|temas|ficha-CSF-[0-9]{4})\.html|estilo\.css|site\.js|fotos/CSF-[0-9]{4}\.png)', n) for n in entries)
assert not (ROOT/'public/fotos').exists()
assert not (ROOT/'public/caminho-do-sao-francisco.zip').exists()
for path in ['public/admin.php','app/admin_controllers/post_routes.php','app/admin_views/routes/csf_card.php']:
    s=(ROOT/path).read_text()
    assert all(a in s for a in ['csf_toggle','csf_delete','csf_install']), path
class Links(HTMLParser):
    def handle_starttag(self, tag, attrs):
        for key, value in attrs:
            if key in ('href','src') and value:
                url=urlsplit(value)
                if not url.scheme and not url.netloc and url.path:
                    assert url.path in entries, value
            assert key!='style' and not key.startswith('on'), (tag,key)
archive = ROOT/'storage/caminho-do-sao-francisco.zip'
if archive.exists():
    assert archive.stat().st_size == manifest['size']
    assert hashlib.sha256(archive.read_bytes()).hexdigest() == manifest['sha256']
    with ZipFile(archive) as z:
        assert set(z.namelist()) == set(entries)
        assert len(z.namelist()) == len(entries)
        assert z.testzip() is None
        for name, meta in entries.items():
            b=z.read(name)
            assert len(b)==meta['size']
            assert hashlib.sha256(b).hexdigest()==meta['sha256']
            if name.endswith('.html'):
                Links().feed(b.decode())
        assert 'id="paisagens_e_hidrografia"' in z.read('temas.html').decode()
    print('243 entradas, hashes, links e navegação: OK')
else:
    print('Acervo opcional ausente: manifesto e integração verificados')
