"""Exercise Pera's bilingual Çınar homepage in the local WordPress fixture."""
import json
import re
from pathlib import Path
from shutil import which
from urllib.parse import parse_qs, urlparse
from playwright.sync_api import sync_playwright, expect

base = 'http://127.0.0.1:9401/'
catalogue = json.loads(Path('wp-content/mu-plugins/cinar-ml/en.json').read_text())
for path in Path('wp-content/themes/cinar-yesilkoy').rglob('*.php'):
    for text in re.findall(r"'([^'\n]*)', 'cinar-yesilkoy'\s*\)", path.read_text()):
        assert catalogue.get(text), (path, text)
Path('screenshots').mkdir(exist_ok=True)
with sync_playwright() as pw:
    browser = pw.chromium.launch(executable_path=which('chromium'))
    p = browser.new_page(reduced_motion='reduce')
    p.set_default_timeout(10000)
    errors = []
    p.on('pageerror', lambda error: errors.append(str(error)))
    p.goto(base + '#olanaklar')
    expect(p.locator('html')).to_have_attribute('lang', 'tr-TR')
    expect(p.locator('#amenities-title')).to_have_text('Hizmetler ve olanaklar')
    p.locator('.cinar-language').click()
    assert p.url == base + 'en/#olanaklar', p.url
    expect(p.locator('html')).to_have_attribute('lang', 'en-GB')
    expect(p.locator('link[rel=canonical]')).to_have_attribute('href', base + 'en/')
    for lang in ['tr','en','x-default']:
        expect(p.locator(f'link[hreflang="{lang}"]')).to_have_attribute('href', base + ('en/' if lang=='en' else ''))
    expect(p.locator('#amenities-title')).to_have_text('Services and amenities')
    expect(p.locator('#history-title')).to_have_text('The story of Çınar')
    expect(p.locator('#planlar summary').first).to_have_text('Sample A')
    expect(p.locator('#iletisim button')).to_be_disabled()
    assert 'Hello' in parse_qs(urlparse(p.locator('.cinar-wa').get_attribute('href')).query)['text'][0]
    assert all(link.startswith(base + 'en/#') for link in p.locator('header a:not(.cinar-language), footer a').evaluate_all('els=>els.map(e=>e.href)'))
    p.locator('.cinar-language').click()
    assert p.url == base + '#olanaklar', p.url
    expect(p.locator('#history-title')).to_have_text('Çınar’ın hikâyesi')
    p.goto(base + 'en/?utm_source=local')
    expect(p.locator('#amenities-title')).to_have_text('Services and amenities')
    p.evaluate("window.scrollTo(0,0)")
    p.evaluate("async()=>{await Promise.all([...document.images].filter(i=>i.src).map(i=>{i.loading='eager';return i.decode()}))}")
    for width,height in [(1440,900),(961,800),(768,1024),(390,844),(320,568)]:
        p.set_viewport_size(dict(width=width,height=height))
        p.wait_for_function('document.querySelector(".menu-toggle").hidden === (innerWidth>960)')
        assert p.evaluate('document.documentElement.scrollWidth') == width, width
        assert p.locator('.header-inner').bounding_box()['height'] <= 83, width
        p.screenshot(path=f'screenshots/en-{width}.png',full_page=True)
        print('English',width,flush=True)
    p.locator('.menu-toggle').click()
    p.locator('#menu a[href$="#galeri"]').click()
    assert '/en/#galeri' in p.url
    assert not errors, errors
    browser.close()
