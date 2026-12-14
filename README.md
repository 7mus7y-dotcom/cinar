# Çınar Yeşilköy

A standalone WordPress theme for the project website. The repository layout matches a WordPress installation. WordPress core and site configuration are supplied by the host.

## Install

1. Copy `wp-content/themes/cinar-yesilkoy` into a WordPress installation or ZIP the `cinar-yesilkoy` directory and use Appearance → Themes → Add New → Upload Theme.
2. Activate Çınar Yeşilköy. Set the site language to Türkçe under Settings → General.
3. To edit the project introduction in WordPress, create a page and select it under Settings → Reading as the static homepage. Its block editor content appears in the project overview. Other prototype sections are in `front-page.php`.

## Translation and enquiry

Theme strings use the `cinar-yesilkoy` text domain. The front page renders the selected page through the standard WordPress content filters. Verify the Pera translation plugin's language routing, navigation URL rewriting and template-string integration on staging.

The enquiry form ships disabled. A future CRM or forms plugin can render its form by registering a callback for the `cinar_enquiry_form` action. The integration owns submission, validation, spam prevention, consent and CRM delivery.

The imagery and floor-plan diagram are illustrative. Replace them with approved Çınar assets before launch. The map link points to the neighbourhood.
