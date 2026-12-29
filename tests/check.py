"""Exercise the local WordPress prototype and optionally compare a static export."""
import sys
from urllib.parse import urlparse, parse_qs
from pathlib import Path
from shutil import which

from playwright.sync_api import sync_playwright, expect

output = Path("screenshots")
output.mkdir(exist_ok=True)
reference_sections = ["baslangic", "proje", "galeri", "planlar", "konum", "iletisim"]
sections = ["baslangic", "proje", "miras", "mimari", "konutlar", "galeri", "planlar", "olanaklar", "yasam", "yesilkoy", "konum", "iletisim", "kapanis"]
urls = {"wordpress": "http://127.0.0.1:9401/"}
if len(sys.argv) > 1:
    urls["reference"] = sys.argv[1]


def capture(page, name, width):
    page.goto(urls[name])
    page.evaluate("""async () => {
        await document.fonts.ready;
        await Promise.all([...document.querySelectorAll('main img')].map(img => {
            img.loading = 'eager';
            return img.decode();
        }));
    }""")
    assert page.locator("main section").evaluate_all("els => els.map(e => e.id)") == (sections if name == "wordpress" else reference_sections)
    page.screenshot(path=output / f"{name}-{width}.png", full_page=True)
    return page.locator("main section, footer").evaluate_all(
        "els => els.map(e => [e.id, e.offsetWidth, e.offsetHeight])"
    )


def exercise(page, width):
    track = page.locator(".history-track")
    current = page.locator(".history-years [aria-current]")
    expect(current).to_have_text("1958")
    expect(page.locator(".history-track article")).to_have_count(7)
    page.locator("#miras").screenshot(path=output / f"history-{width}.png")
    page.locator('[data-move="1"]').click()
    expect(current).to_have_text("1959")
    page.locator('[aria-controls="era-1987"]').click()
    expect(current).to_have_text("1987")
    track.press("End")
    expect(current).to_have_text("Bugün")
    track.press("ArrowRight")
    expect(current).to_have_text("1958")
    page.locator('[data-move="-1"]').click()
    expect(current).to_have_text("Bugün")
    track.press("Home")
    expect(current).to_have_text("1958")
    whatsapp = page.locator(".cinar-wa")
    expect(whatsapp).to_have_css("position", "fixed")
    link = urlparse(whatsapp.get_attribute("href"))
    assert link.hostname == "wa.me" and link.path[1:].isdigit()
    assert "Çınar Yeşilköy" in parse_qs(link.query)["text"][0]
    menu = page.locator(".menu-toggle")
    if width <= 960:
        menu.click()
        expect(page.locator("#menu")).to_be_visible()
        page.keyboard.press("Escape")
        expect(menu).to_be_focused()
        menu.click()
    page.locator('#menu a[href$="#galeri"]').click()
    assert page.url.endswith("#galeri")
    for category in ["landscape", "facade", "all"]:
        page.locator(f'[data-filter="{category}"]').click()
        expect(page.locator("[data-category]:visible")).to_have_count(2 if category == "all" else 1)
    page.locator(".gallery-grid a").first.click()
    expect(page.locator("#photo")).to_be_visible()
    page.keyboard.press("ArrowRight")
    expect(page.locator("#photo img")).to_have_attribute("src", page.locator(".gallery-grid a").last.get_attribute("href"))
    page.keyboard.press("Escape")
    expect(page.locator("#photo")).to_be_hidden()
    for index in range(2):
        page.locator("#planlar summary").nth(index).click()
        expect(page.locator(".plan").nth(index)).to_be_visible()
        assert page.evaluate("document.documentElement.scrollWidth") == width
    amenities = page.locator(".amenities-track")
    expect(amenities.locator("li")).to_have_count(6)
    expect(page.locator("[data-auto]")).to_have_attribute("aria-pressed", "false")
    assert page.evaluate("""async () => {
        const image = new Image();
        image.src = getComputedStyle(document.querySelector('.amenity-concept')).backgroundImage.slice(5,-2);
        await image.decode();
        return image.naturalWidth > 0;
    }""")
    page.locator("#olanaklar").screenshot(path=output / f"amenities-{width}.png")
    page.locator('[data-dir="1"]').click()
    page.wait_for_function("document.querySelector('.amenities-track').scrollLeft > 0")
    amenities.press("End")
    page.wait_for_function("() => { const t = document.querySelector('.amenities-track'); return t.scrollWidth - t.clientWidth - t.scrollLeft < 2; }")
    amenities.press("ArrowRight")
    page.wait_for_function("document.querySelector('.amenities-track').scrollLeft < 2")
    page.locator("#yesilkoy summary").last.click()
    expect(page.locator("#yesilkoy .text-link")).to_be_visible()
    assert page.evaluate("document.documentElement.scrollWidth") == width
    expect(page.locator(".enquiry button")).to_be_disabled()
    assert page.locator("#konum a").first.get_attribute("href").startswith("https://www.google.com/maps/")
    page.locator("footer a").last.click()
    assert page.url.endswith("#baslangic")


with sync_playwright() as playwright:
    browser = playwright.chromium.launch(executable_path=which("chromium"))
    for width, height in [(1440, 900), (768, 1024), (390, 844), (320, 568)]:
        page = browser.new_page(viewport=dict(width=width, height=height), reduced_motion="reduce")
        page.set_default_timeout(4000)
        errors = []
        page.on("pageerror", lambda error: errors.append(str(error)))
        sizes = capture(page, "wordpress", width)
        print(width, sizes, flush=True)
        assert sizes[0][2] == height
        expect(page.locator(".hero-media")).to_have_css("background-size", "cover")
        assert page.evaluate("performance.getEntriesByType('resource').some(r => r.name.endsWith('concept.webp') && r.decodedBodySize > 0)")
        exercise(page, width)
        if "reference" in urls:
            original = capture(page, "reference", width)
            assert len(original) == 7
        assert not errors, errors
        page.close()
    browser.close()
