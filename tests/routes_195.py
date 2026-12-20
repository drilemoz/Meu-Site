"""Regressão offline da lista explícita de componentes do teste PHP 144."""
from pathlib import Path
import re
ROOT=Path(__file__).resolve().parents[1]
source=(ROOT/'tests/refactor_144.php').read_text()
assert 'count(glob(' not in source
for area in ('admin','public'):
    m=re.search(r"'"+area+r"'\s*=>\s*\[(.*?)\]",source,re.S)
    assert m,area
    expected=set(re.findall(r"'([a-z_]+)'",m.group(1)))
    actual={p.stem for p in (ROOT/f'app/{area}_views/routes').glob('*.php')}
    assert expected <= actual,(area,expected-actual)
    assert len(expected)>0
    if area=='admin':
        assert {'csf_card','csf_gallery'} <= expected
    for name in expected:
        assert (ROOT/f'app/{area}_views/routes/{name}.php').stat().st_size>0
    print(f'{area}: {len(expected)} componentes obrigatórios presentes; expansão permitida')
assert "require __DIR__.'/routes/csf_gallery.php';" in (ROOT/'app/admin_views/pages.php').read_text()
assert "require __DIR__.'/csf_card.php';" in (ROOT/'app/admin_views/routes/legal_apps.php').read_text()
workflow=(ROOT/'.github/workflows/integration-mariadb.yml').read_text()
assert 'php "$file"' in workflow and '::group::$file' in workflow
assert 'python3 tests/routes_195.py' in workflow
