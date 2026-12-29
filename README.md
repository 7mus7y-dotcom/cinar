# Çınar Yeşilköy

A WordPress theme and a dedicated bilingual homepage plugin for the project website. The repository layout matches a WordPress installation. WordPress core and site configuration are supplied by the host.

## Install

1. Copy `wp-content/themes/cinar-yesilkoy` into a WordPress installation or ZIP the `cinar-yesilkoy` directory and use Appearance → Themes → Add New → Upload Theme.
2. Activate Çınar Yeşilköy. Set the site language to Türkçe under Settings → General.
3. To edit the project introduction in WordPress, create a page and select it under Settings → Reading as the static homepage. Its block editor content appears in the project overview. Other prototype sections are in `front-page.php`.

## Translation and enquiry

For preview, run `bash scripts/deploy-preview.sh` from the checkout. For manual installation, also copy `wp-content/mu-plugins/pera-multilingual-cinar.php` and the adjacent `cinar-ml` directory to the matching WordPress locations. The plugin loads automatically with this theme.

Turkish is served at `/`. English uses `/en/` with pretty permalinks or `/?lang=en` on plain and index.php installations. Keep the two URLs separate in any page cache. Settings → Çınar · English edits the bundled English strings, custom amenity text, media labels and a plain-text version of the static page introduction. An empty translation falls back to the bundled translation or Turkish. Review English again after changing the Turkish source. The plugin only handles the homepage. Manage consent and any external forms separately.

The enquiry form ships disabled. A future CRM or forms plugin can render its form by registering a callback for the `cinar_enquiry_form` action. The integration owns submission, validation, spam prevention, consent and CRM delivery.

The imagery and floor-plan diagram are illustrative. Replace them with approved Çınar assets before launch. The map link points to the neighbourhood.
