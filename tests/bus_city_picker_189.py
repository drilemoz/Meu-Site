#!/usr/bin/env python3
"""Exercise the real public city picker markup and assets in Chromium, without database or IBGE."""
from pathlib import Path
import re
from playwright.sync_api import sync_playwright

root = Path(__file__).resolve().parents[1]
php = (root/'app/bus_public.php').read_text()
form = re.search(r'<form method="get" action="/index.php" class="bus-search-form">.*?</form>', php, re.S).group()
form = form.replace('<?=h($origin)?>', 'Iguatama').replace('<?=h($dest)?>', '')
options = ''.join(f'<option value="{name}"></option>' for name in ['Arcos','Bambuí','Formiga','Iguatama','Piumhi','Luz','Uberlândia','Doresópolis'])
form = re.sub(r'<\?php foreach\(\$cities as \$city\):\?>.*?<\?php endforeach;\?>', options, form, flags=re.S)
assert '<?' not in form
css = (root/'public/assets/css/style.css').read_text()
js = (root/'public/assets/js/bus-city-picker.js').read_text()
html = f'''<!doctype html><html class="public-page" lang="pt-BR"><head><meta name="viewport" content="width=device-width,initial-scale=1"><style>{css}</style></head><body><main class="portal-transport" style="padding:12px"><h1>Próximos ônibus</h1><details class="bus-search-surface bus-search-collapsible" open><summary class="bus-search-toggle">Buscar ônibus</summary><div class="bus-search-expanded">{form}</div></details><p id="outside">Quadro de partidas</p></main></body></html>'''
with sync_playwright() as p:
    browser = p.chromium.launch(executable_path='/usr/bin/chromium',args=['--no-sandbox','--disable-dev-shm-usage'])
    page = browser.new_page(viewport={'width':360,'height':700},is_mobile=True,has_touch=True)
    errors=[]
    page.on('pageerror',lambda error: errors.append(str(error)))
    page.set_content(html)
    assert page.locator('#busOrigin').get_attribute('list') == 'bus-origin-list', 'fallback sem JS'
    page.evaluate('''window.fetch = async (url) => {const q = new URL(url, 'https://example.test').searchParams.get('q'); if(q==='erro') throw new Error('offline'); if(q==='Ar') {await new Promise(r=>setTimeout(r,650));return {ok:true,json:async()=>[{name:'Aracaju',uf:'SE'}]};} return {ok:true,json:async()=>[{name:'Bambuí',uf:'MG',source:'IBGE'},{name:'Bambuzal',uf:'MG',source:'IBGE'}]};}''')
    page.add_script_tag(content=js)
    origin=page.locator('#busOrigin'); dest=page.locator('#busDestination')
    ot=page.locator('[aria-controls="busOrigin-options"].bus-city-toggle'); dt=page.locator('[aria-controls="busDestination-options"].bus-city-toggle')
    op=page.locator('#busOrigin-options'); dp=page.locator('#busDestination-options')
    assert origin.get_attribute('list') is None
    ot.tap(); assert op.is_visible() and op.locator('[role=option]').count()==8
    assert op.evaluate('(e)=>e.scrollHeight>e.clientHeight')
    assert page.evaluate('document.documentElement.scrollWidth <= innerWidth')
    op.get_by_text('Arcos',exact=True).tap(); assert origin.input_value()=='Arcos' and not op.is_visible()
    dt.tap(); assert dp.get_by_text('Todos os destinos',exact=True).is_visible()
    dp.get_by_text('Bambuí',exact=True).tap(); assert dest.input_value()=='Bambuí' and not dp.is_visible()
    dt.tap(); dp.get_by_text('Todos os destinos',exact=True).tap(); assert dest.input_value()==''
    origin.fill('Bambui'); assert op.get_by_text('Bambuí',exact=True).is_visible()
    page.wait_for_timeout(400); assert op.locator('[role=option]').count()==1
    origin.fill('Bam'); page.wait_for_timeout(400); assert op.locator('[role=option]').count()==2
    origin.fill('Ar'); page.wait_for_timeout(350); origin.fill('Bam'); page.wait_for_timeout(800)
    assert op.get_by_text('Aracaju',exact=True).count()==0 and op.get_by_text('Bambuí',exact=True).count()==1
    origin.press('ArrowDown'); origin.press('Enter'); assert origin.input_value()=='Bambuí' and not op.is_visible()
    origin.fill('erro'); page.wait_for_timeout(400); assert 'indisponível' in page.locator('[data-bus-city]').first.locator('[role=status]').inner_text()
    ot.tap(); ot.tap(); assert op.get_by_text('Iguatama',exact=True).count()==1
    page.locator('#outside').tap(); assert not op.is_visible()
    # Form submission names and current values remain compatible with PHP.
    assert page.locator('form').evaluate('(f)=>Object.fromEntries(new FormData(f))') == {'p':'onibus','origem':'erro','destino':''}
    page.evaluate("document.documentElement.dataset.portalTheme='dark'")
    ot.tap(); assert op.is_visible(); assert page.evaluate('document.documentElement.scrollWidth <= innerWidth')
    page.set_viewport_size({'width':1100,'height':800}); assert op.is_visible(); assert page.evaluate('document.documentElement.scrollWidth <= innerWidth')
    assert not errors, errors
    browser.close()
print('Seletor de cidades 1.0.189: Chromium móvel/desktop, toque, teclado, API, falha e corrida aprovados.')
