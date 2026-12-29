# Çınar 107

Reproduce the Turkish [original export](https://drive.google.com/drive/folders/15i3HZDx5KOHDACEs7frttCbzChfJBMQK) in the standalone Çınar Yeşilköy theme. The requested full-viewport background replaces the original split hero. Keep the original visible name and content. The [preview](https://cinar-preview.peraproperty.com) runs WordPress separately from this repository.

## Design audit

Compared main at 291d12b and the preview markup with index.html, styles.css, site.js and assets in the export. All three WebPs match byte for byte. The other remote branches contain deployment tooling, expanded content or a selector absent from the export. Keep the original sequence.

| Area | Reference and review result |
| --- | --- |
| Header | Sticky deep green, two-line wordmark, four anchors and contact link. Restored solid fill in place of the theme's animated gradient, which stayed translucent under reduced motion. The mobile menu opens over the hero to keep its height stable. |
| Hero | Original 5 to 8 column split stacks below 46rem. The theme had an absolute image and enlarged heading. Use concept.webp as a preloaded cover background with a contrast overlay, original heading scale and caption. Keep the text low on phones. |
| Project | Cream split section, heading left, paragraph and plan link right. Matches with fallback copy. A static front page can override the paragraph. |
| Gallery | Sand panel, three filters and two 4 to 3 cropped photos with captions. Single column on phones. Retain the native image dialog. |
| Plans | Cream split section with bordered disclosure and sample four-room grid. No inventory selector in the original. |
| Location | Sage split panel with neighbourhood and map button. The link targets Yeşilköy. |
| Enquiry | Cream split layout with status text and disabled bordered fieldset. Keep the cinar_enquiry_form action for future delivery. |
| Footer | Deep green wordmark and return link. |

The five sections after the hero and footer matched source widths and heights in Chromium at all tested sizes. They retain Georgia with serif fallbacks, system sans body text, 3.75rem to 9rem section padding and the 46rem stacking breakpoint. A symbol font fallback fixes missing diagonal arrows. Small raster and alignment differences remain, especially from fractional vertical offsets at 320px. Smooth anchor scrolling respects reduced motion. WordPress manages page title, language and indexing. The remote site's cookie UI is outside the theme.

## Local review

Use Node 24, Python 3, Chromium and Python Playwright. From the repository root run the following in separate terminals after installing dependencies.

```sh
npm install --no-save --package-lock=false @wp-playground/cli@3.1.68 @wp-playground/wordpress-builds@0.9.19
python3 -m pip install playwright
tests/serve.sh
```

The disposable WordPress 6.5 and PHP 8.3 fixture mounts the theme, parses its PHP templates and disables indexing. For preinstalled modules set MODULES to the absolute node_modules path. Keep this fixture local. Visit http://127.0.0.1:9401/ while it runs.

```sh
node --check wp-content/themes/cinar-yesilkoy/assets/site.js
python3 tests/check.py
git diff --check
```

For comparison serve the downloaded original directory with `python3 -m http.server 9497 --bind 127.0.0.1` and run `python3 tests/check.py http://127.0.0.1:9497/`. Full PNGs go to screenshots/. Review pairs show the original on the left and local WordPress on the right.

[1440 × 900](docs/review/1440.jpg) · [768 × 1024](docs/review/768.jpg) · [390 × 844](docs/review/390.jpg) · [320 × 568](docs/review/320.jpg)

## Expanded homepage · 1.3.0

The original comparison above documents the first prototype. The new homepage intentionally adds neighbourhood heritage, architectural detail, residences, a day in Yeşilköy, the plan selector and the closing banner. Keep the original export as a visual reference. Updated checks compare section order independently for each version.

In Appearance → Customize → Çınar · Proje, choose media library images and enter the verified project address, developer and phone when available. The two additional gallery categories appear only with their own images. All concept imagery remains labelled. Replace the provisional leaf mark and review copy and captions before publication. The address opens a Google Maps search. There is no embedded map or tracking script.

Use the static homepage editor for the introduction and the cinar_project_video_url custom field for an HTTPS MP4. The cinar_apartment_plans filter and cinar_enquiry_form action remain available. Keep test enquiries disabled until delivery is configured. The preview title and noindex filter apply only to cinar-preview.peraproperty.com. Set Turkish as the WordPress site language and review the consent plugin separately.

## Çınar’ın hikâyesi · 1.4.0

The #miras section now tells the hotel story. Its seven stops use native horizontal scrolling, year buttons and arrow controls. The last slide leads into the architectural section. The six illustrated postcards are original interpretations, not historical documents.

Use Appearance → Customize → Çınar · Tarihçe for each cleared image. Use Media Library alt text for a description and the caption for the date, archive and required credit. Removing an override restores the illustration or present-day concept. An old generic heritage image is never treated as a historical photograph.

### Research and image leads

- [İstanbul Ansiklopedisi](https://istanbulansiklopedisi.org/handle/rek/8714) records the wooden predecessor. Accounts differ on the construction start, so the timeline dates the opening instead.
- [Art-Sanat 12, pp. 74–75](https://dergipark.org.tr/tr/download/article-file/773816#page=18) reproduces the entrance and pier views from the Çınar Hotel and Tuna Ultav archives, figures 7 and 8, and the 29 August 1958 Hayat opening feature, figure 9.
- [SALT Research, AHTURAL00629.jpg](https://www.archives.saltresearch.org/handle/123456789/128458) includes a view of the hotel. [1968 postcard](https://fotokart.shop/urun/1968-istanbul-yesilkoy-cinar-oteli-kartpostal-138612/) is a further reference.
- [Türkiye Turizm Ansiklopedisi](https://turkiyeturizmansiklopedisi.com/cinar-otel) records the original 125 rooms, the international meetings and film locations.
- [Cumhuriyet, 15 May 1987, p. 6](https://egazete.cumhuriyet.com.tr/katalog/192/1987/5/15/6) covers expansion plans. The copy makes no claim about a completion date.
- [Turizmin Sesi, July 2008](https://www.turizminsesi.com/haber/efsane-cinar-hotel,-50-yasinda-166.htm) covers the August 1958 opening and 50th anniversary interiors.
- [Serbestiyet, September 2025](https://serbestiyet.com/featured/bilderberg-toplantilarindan-yesilcam-yildizlarina-istanbulun-ikonik-oteli-cinar-66-yillik-seruvenin-ardindan-yikildi-219659/) covers demolition and local recollections.

The links are research references only. No third-party photographs are bundled or hotlinked. Confirm reproduction permission and attribution with the rights holder before publishing any archive material.

The fixed button uses a direct wa.me link. Change or clear WhatsApp numarası in Çınar · Proje to override or hide it. This is separate from the footer phone. The visitor sends the message manually.

## Services and facilities · 1.5.0

The Olanaklar anchor follows apartment plans and precedes the Yeşilköy day section. Under Appearance → Customize → Çınar · Hizmetler ve olanaklar, edit the introduction and each card’s title, description and portrait image. A blank title hides that card. Clearing all six titles also removes the section and menu link.

The six example amenities are editorial suggestions pending the developer’s specification. Keep the qualification in the introduction until confirmed. Replace the labelled generated concepts with approved 4:5 photography or renders. The theme uses its own local WebP and no third-party carousel scripts.

Horizontal scrolling works without JavaScript. With JavaScript, the gallery advances every four seconds while visible, pauses on hover, and stops after direct interaction. Reduced motion disables initial autoplay. Test manual controls with the preview cookie control and WhatsApp button visible.

## Turkish and English

The Çınar adaptation of Pera Multilingual lives in wp-content/mu-plugins. Its loader runs automatically with the Çınar theme. Keep source strings in Turkish under the cinar-yesilkoy domain and maintain cinar-ml/en.json with each copy change. Do not import property listing, provider or queue dependencies. The English editor stores overrides in the local WordPress database. The switcher keeps section anchors.

With the local WordPress fixture running, run `python3 tests/languages.py` alongside the Turkish comparison checks. Verify the two languages on preview after deployment, including cache behaviour and separately managed cookie UI.
