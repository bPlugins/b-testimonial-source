# Changes from Codestar Framework 2.3.1

This copy is based on Codestar Framework 2.3.1, Premium edition (its original site is no longer online; free edition: https://github.com/Codestar/codestar-framework), licensed GPLv2. bPlugins changed it in 2026 so it can ship in plugins hosted on WordPress.org. Every modified file carries a one-line notice that points here.

## Removed

- **Fields:** `map`, `typography`, `code_editor`, `icon`, `link`. The first four loaded Leaflet, webfontloader with Google Fonts, CodeMirror and Font Awesome from jsDelivr or Google. `link` included `wp-includes/class-wp-editor.php` directly. They are also gone from the `csf_fields` list.
- **Option classes:** Customizer, widget, nav menu, profile, taxonomy, comment and shortcode, plus `functions/customize.php`. Only admin options and metaboxes remain. The `CSF::create*()` methods for removed types are kept, so a host that calls one doesn't fatal; they do nothing.
- **Extras:** `samples/` and the whole `views/` folder: Codestar's own welcome page (it wrote an option from `$_GET` with no capability check or nonce) with its header, footer, support, release-notes, about, documentation, free-vs-premium and quickstart views and its two logo images. Also `functions/walker.php` (nav-menu option class) and `assets/js/gutenberg.js` (shortcode option class), whose classes are removed.
- **JavaScript:** the handlers for the removed fields (`code_editor` with its jsDelivr URLs, `icon`, `map`, `link`, `typography` with Google Fonts) and for the taxonomy, shortcode, widget and nav-menu frameworks, in `assets/js/main.js`.
- **Styles:** the welcome page section, the styles of every field that does not ship here, and the partials for widgets, the Customizer, taxonomies, nav menus, profiles and modals.
- **flatpickr:** only the `datetime` field used it, and that field does not ship here.
- **Chosen, Chosen Order and ajax-chosen:** no longer maintained. A multiple or ajax `select` with `chosen` uses the picker in `assets/js/main.js` (`csf_picker()`, `assets/scss/partials/_picker.scss`), and a single one is a plain select. The field options and the saved values are the same as before. Saved entries that the query does not return stay in the list.

## Remote assets

- Font Awesome 7.3.1 (Free) ships in `assets/fontawesome/` instead of loading from a CDN. Its icons are CC BY 4.0, its fonts SIL OFL 1.1 and its code MIT.
- Remote web fonts are not loaded.

## Security

- **Saving:** admin options save only for users with the page's `menu_capability`, and network storage also needs `manage_network_options`. Default values are written only for those users.
- **Metaboxes:** save only with `edit_post` on the post, only on the post types the metabox is registered for, never on revisions. The nonce action includes the metabox ID. Input is unslashed when read and slashed again for `update_post_meta()`.
- **Backup:** export, import and reset check the page's capability first and then a nonce bound to the page. They work only for options pages that show a backup field and store their data in the options table. Imported values go through each field's sanitize and validate, like a normal save, and unknown keys are dropped.
- **Ajax select (`csf-chosen`):** a request can no longer choose the function that runs or its arguments. The field signs its data source and query args (`csf_chosen_sign()`, HMAC with the site's nonce salt), and the handler checks the capability, the nonce and that signature before it runs anything. The search term is escaped with `preg_quote()`, and results are inserted as text, not HTML.
- **CSS output:** values of fields with `output` are cleaned before they become front-end CSS (`CSF_Abstract::sanitize_css_value()`): no rule breaks, no extra declarations, no remote `url()`.
- **Escaping:** output is escaped where it is printed. Markup goes through `wp_kses()` with `CSF::allowed_html()` (post HTML plus form controls), and saved values go through `esc_textarea()` or `esc_attr()`. The `wp_editor` field prints its script with `wp_print_inline_script_tag()`; JSON uses `wp_json_encode()`.
- **Robustness:** request values are type-checked before use, the section ID is an integer, and missing attachments no longer raise notices. `extract()` is gone.

## Loading

- The framework URL comes from `plugin_dir_url()` instead of the old theme and plugin path finder.
- The first copy that loads keeps its paths: `CSF_Setup::init()` returns early when the framework is already set up, so a later Codestar copy can't re-point it.
- Output CSS goes through `wp_add_inline_style()` on `wp_enqueue_scripts`, not `wp_head`.
- Assets load only on screens that show framework fields. `csf-plugins` declares its jQuery dependency.
- Translations load with `determine_locale()`, so the admin's profile language is used.
- The text domain is `b-testimonial`, the one of this plugin. Its language pack loads first, the files in `languages/` fill in the rest.

## Bundled libraries (`assets/js/plugins.js`)

| Library | Version | Licence |
|---|---|---|
| jQuery Interdependencies, customized by Codestar | – | MIT |
| jQuery serializeObject, customized by Codestar | 2.5.0 | BSD |
| Font Awesome Free (`assets/fontawesome/`) | 7.3.1 | CC BY 4.0, SIL OFL 1.1, MIT |

The Interdependencies licence line was missing and is restored. `main.min.js` and `plugins.min.js` are rebuilt from their sources with terser.

## Not changed

- The class names `CSF` and `CSF_Setup` and the load guard `class_exists( 'CSF_Setup' )` are kept (only the first Codestar copy that loads runs; the bpl-codestar README explains what that means for plugins).
- `Version: 2.3.1` in `codestar-framework.php`. Plugins' wp.org checks read it for the readme's Third-Party Libraries entry.
