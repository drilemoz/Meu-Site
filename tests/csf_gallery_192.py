from pathlib import Path
from zipfile import ZipFile
import re
from html import unescape
ROOT=Path(__file__).resolve().parents[1]
archive=ROOT/'storage/caminho-do-sao-francisco.zip'
if archive.exists():
    with ZipFile(archive) as z:
        gallery=z.read('galeria.html').decode()
        cards=re.findall(r'<article class="gallery-card"([^>]*)>(.*?)</article>',gallery,re.S)
        assert len(cards)==116
        ids=set()
        for attrs,body in cards:
            id=re.search(r'<img\b[^>]*src="fotos/(CSF-[0-9]{4})\.png"',body).group(1)
            assert id not in ids
            ids.add(id)
            assert 'fotos/'+id+'.png' in z.namelist() and 'ficha-'+id+'.html' in z.namelist()
            assert re.search(r'<h2><a[^>]*>(.*?)</a></h2>',body,re.S)
            assert re.search(r'<p class="note">([^<]*)<br\s*/>([^<]*)</p>',body)
        assert len([x for x,y in cards if 'data-tema="paisagens_e_hidrografia"' in x])==11
        assert len(ids)==116
admin=(ROOT/'public/admin.php').read_text()
assert "'csf_gallery'=>'manage_settings'" in admin and "'csf_review'=>'manage_settings'" in admin
assert "'csf_gallery','csf_review','legal_apps'" in admin
assert "'csf_review'=>'csf'" in (ROOT/'app/admin_controllers/post_routes.php').read_text()
view=(ROOT/'app/admin_views/routes/csf_gallery.php').read_text()
assert 'loading="lazy"' in view and '$size=12' in view and 'csrf_field()' in view
assert 'igua_csf_url($r[\'file\'])' in view
assert 'igua_csf_state($db)' in view
assert 'csf_gallery.php' in (ROOT/'app/admin_views/pages.php').read_text()
assert 'documented' in (ROOT/'app/csf_gallery.php').read_text()
print('116 registros, links, filtros e contratos de integração: OK')
