=== Testimonial – Build Trust with Rotating Customer Stories ===
Contributors: bplugins, shehabulislam, abuhayat, himur98
Tags: testimonial, reviews, testimonial slider, testimonial form, testimonial grid
Donate link: https://www.buymeacoffee.com/abuhayat/
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.5.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Collect and show customer testimonials. Slider, grid, masonry or list, a submission form, 21 designs, star ratings and Google rich results.

== Description ==

Testimonials are how visitors decide whether to trust you. B Testimonial lets you collect customer stories in one place and show them anywhere on your site. Use the block to edit them live, or a shortcode in a page, post, widget or template.

You can change colours, sizes, columns, navigation arrows, pagination dots, autoplay and slider speed.

= Gutenberg Block =
- Go to Post/Page Editor and add the "Testimonial" block.
- Pick one of the ready-made designs, add your testimonials and customise them live.
- Publish.

= Shortcodes =
`[b_testimonial id="12"]` - a saved design
`[b_testimonial_rating]` - the average rating and review count
`[b_testimonial_form]` - let visitors submit their own

= Shortcode generator =
- After installation you get a "Testimonial" menu in the dashboard.
- Add all the testimonials you want to show.
- Open "Shortcode Generator", pick a design and configure the slider, then copy the shortcode.
- Paste the shortcode into a post, page, widget or template.

= Collect testimonials from your visitors =
Drop `[b_testimonial_form]` on any page and people can write their own testimonial. Every submission waits for your approval; nothing a stranger types goes live on its own unless you say so. Spam is caught by a honeypot, a time check, a link limit and a limit per visitor - no CAPTCHA to put people off.

= Move from another plugin in one click =
Already using Strong Testimonials or Real Testimonials? **Testimonial > Import / Export** copies your testimonials across - names, job titles, ratings, photos, categories and dates. Nothing in the other plugin is changed or deleted. CSV import and export are there too.

= Features =
* Four layouts: slider, grid, masonry and list - the static three do not load the slider script
* 21 ready-made designs, in the block and in the shortcode alike
* Front-end submission form with moderation, email notification and optional auto-publish
* Import and export as CSV, plus one-click migration from Strong Testimonials and Real Testimonials
* Average-rating summary anywhere on your site with `[b_testimonial_rating]`
* Category filter your visitors can click, with no page reload
* Drag and drop your testimonials into the order you want
* Elementor widgets for the slider, the rating summary and the form
* Right-to-left and WPML / Polylang ready
* Gutenberg block with live preview
* Shortcode generator with a visual settings panel
* Responsive columns in the shortcode: set how many testimonials show on desktop, laptop, tablet and mobile
* Star ratings, photo, name and job title. The shortcode can hide each of them, new blocks can hide the job title and the rating in every design that has them
* Colour settings, and font sizes for the name, job title and review in the block
* Autoplay, loop, mouse drag, touch/swipe, pause-on-hover, navigation arrows and dots
* Read more / read less for long reviews, also with Bangla, Arabic and other scripts
* Categories, so one shortcode can show one group of testimonials
* Schema.org JSON-LD review markup that search engines can read
* Unlimited testimonials and unlimited sliders per page
* Works with the block editor, the classic editor, widgets, block themes and page builders

= Developers =
Structured data can be turned off or reshaped with filters:

`add_filter( 'btstm_schema_enabled', '__return_false' );`
`add_filter( 'btstm_schema_item_name', function ( $name ) { return 'My Company'; } );`
`add_filter( 'btstm_schema_data', function ( $data, $reviews ) { return $data; }, 10, 2 );`

== Installation ==

= Install Method 1 =
- Through WordPress Admin > Plugins > Add New, search for "Testimonial – Build Trust with Rotating Customer Stories"
- Click "Install Now", then "Activate"

= Install Method 2 =
- Through WordPress Admin > Plugins > Add New
- Click Upload, choose `b-testimonial.zip`
- Click "Install Now", then "Activate"

== Frequently Asked Questions ==

= How do I install this plugin? =

Exactly like any other WordPress plugin. See the Installation tab.

= How many testimonials can I publish? =

Unlimited. There is no cap.

= Will it work with my theme? =

It works with most themes, including block themes. If you find a conflict with a third-party theme, tell us and we will ship a fix.

= Will it work with my other plugins? =

It works with most plugins. If you find a conflict, tell us and we will ship a fix.

= Do the testimonials show up in Google as star ratings? =

The plugin outputs Schema.org JSON-LD review markup automatically, which is what Google reads for rich results. Whether Google chooses to show stars is always up to Google. If another plugin on your site already outputs review markup, disable this one with `add_filter( 'btstm_schema_enabled', '__return_false' );`.

== Screenshots ==
1. Design 3 with a coloured header, photo and star rating
2. Design 2 with the review on top and the photo at the bottom
3. Design 11 with speech bubbles
4. Design 5 with a framed review
5. Design 1 with three testimonials in a row
6. Design 4 with a curved line under the review
7. Shortcode settings: design, columns and order
8. Shortcode settings: slider options
9. Shortcode settings: colours and sizes
10. The ready shortcode and the show or hide switches

== External services ==

This plugin does not connect to any external service. Nothing is sent anywhere when you install or activate it, and it loads no remote scripts, styles, fonts or images. The default photo, the dashboard fonts, the icons and the banner ship with the plugin.

The dashboard and the plugin screens only link to bPlugins (docs, support and the bPlugins Facebook group) and WordPress.org (plugin page and reviews). Those pages open in a new tab when you click them, and nothing is sent before that.

Testimonial photos are the images you pick from your own Media Library. Testimonials imported from a CSV file or from another plugin keep their photo URLs as they are. The plugin never downloads them.

== Source Code ==

The files in `dist/` are minified. Their full source is in the `src/` folder of this plugin, together with `package.json`, `package-lock.json` and `webpack.config.js` to build it (`npm ci`, then `npm run build`). The same code is public at https://github.com/bPlugins/b-testimonial-source.

The dashboard uses shared components from bpl-tools, which is public: https://github.com/bPlugins/bpl-tools (GPL-2.0-or-later, version 3.2.1, commit 0d99103). The build expects it next to this plugin's folder.

== Credits ==

* [Roboto](https://github.com/googlefonts/roboto-3-classic) and [Lato](https://www.latofonts.com/) fonts - SIL Open Font License 1.1. Bundled in `assets/fonts` for the dashboard, with their licenses.
* The default testimonial photo (`assets/images/avatar.svg`), the star, quote and column icons, the plugin icon and the banner are our own artwork, GPLv2 or later.

== Third-Party Libraries ==

= Codestar Framework 2.3.1 =
Builds the settings boxes of the testimonials and the shortcodes.

* **Folder:** `admin/codestar-framework/`
* **Source:** Premium edition, whose site is no longer online (free edition: https://github.com/Codestar/codestar-framework), modified by bPlugins (build v2.3.1-bpl.2). The unminified source ships in the folder, and `admin/codestar-framework/CHANGES.md` lists every change from upstream.
* **License:** GPLv2 - https://github.com/Codestar/codestar-framework/blob/master/LICENSE.md
* **Bundling:** Codestar allows both the free and the premium edition to be bundled in free plugins on WordPress.org. See the License section of https://github.com/Codestar/codestar-framework#license
* **Changes in this copy:** Font Awesome 7.3.1 ships locally instead of loading from a CDN; remote web fonts are not loaded; handlers check capability and nonce; output is escaped where it is printed; the welcome page and its styles are removed; flatpickr is removed and the Chosen library is replaced by a small select with search; the text domain is `b-testimonial`. Only these fields ship in this plugin: button_set, color, color_group, number, select, spacing, switcher, text, textarea, upload.
* **Bundled in it:** jQuery Interdependencies (MIT), jQuery serializeObject 2.5.0 (BSD), Font Awesome Free 7.3.1 (CC BY 4.0, SIL OFL 1.1, MIT).

== Changelog ==

= 1.5.2 =
* Fixed: new blocks no longer use a remote stock photo as the default picture. A plain avatar that ships with the plugin is used instead, and blocks saved with the old picture show the avatar too, with nothing to re-save.
* Fixed: the dashboard and the settings screens load nothing from other sites. The icon, banner and fonts ship with the plugin, and the settings icons now use WordPress' own Dashicons.
* Removed: the opt-in screen that opened after activation. It no longer sent anything. Activation now opens the Demo & Help page once.
* Removed: the "Upgrade" buttons on the dashboard. There is no Pro version.
* Security: exported CSV files can no longer run formulas when opened in a spreadsheet.
* Security: a testimonial with a password no longer appears in sliders, grids or the rating summary.
* Security: square brackets in a testimonial sent from the form, also when written as HTML codes, can no longer run as a shortcode in page builders.
* Security: the block builds its styles only for the block ids the editor gives, and each block gets its own, so a block cannot change the colors of another block.
* Security: a testimonial with a password is exported and moved from another plugin as private, and the password is not written into the file.
* Security: the submission form now limits each visitor to five testimonials in ten minutes and does not store the same submission again when the page is reloaded.
* Fixed: uninstalling with "delete data" switched on now also removes trashed testimonials and the categories.
* Fixed: Elementor form and rating widgets showed apostrophes as HTML codes.
* Fixed: a broken #bts-filter= link no longer stops the category filter.
* Fixed: blocks from 1.2.4 with untouched slider settings open in the editor without the "invalid content" message.
* Fixed: sending the testimonial form no longer ends on a "page not found" page.
* Fixed: a draft or password protected shortcode is no longer shown to visitors.
* Fixed: the last card of a slider is no longer cut off, and cards have no extra empty space.
* Fixed: on older WordPress versions, saving a testimonial no longer clears its star rating.
* Fixed: a CSV file with HTML in the reviews can be imported on every server.
* Fixed: "Read more" works on pages with the grid, masonry and list layouts.
* Fixed: long reviews are no longer cut at 1000 characters when opened with "Read more".
* Fixed: styles no longer change other parts of the theme or the admin area.
* Fixed: the settings boxes stay and saved settings no longer get lost when another plugin or theme on the site brings its own copy of Codestar Framework.
* Security: the email address of a visitor who sent a testimonial is only shown to people who can edit that testimonial.
* Fixed: deleting a second copy of the plugin no longer removes the settings or the testimonials of the active copy.
* Fixed: two active copies of the plugin no longer stop the site on servers with OPcache.
* Fixed: the texts of the block settings can be translated on WordPress.org.
* Fixed: names with an "&" and the site title are right in the structured data, and designs without stars leave the rating out of it.
* Fixed: a CSV row with the status "Draft" or "Private" is no longer published. Scheduled testimonials are exported too.
* Fixed: the "Shortcode" steps of the Demo & Help page show up on right-to-left sites.
* Fixed: long reviews can be read in full when JavaScript is switched off in the browser.
* Fixed: a slider with Loop switched on goes on to the first testimonial after the last one again, as before 1.5.2.
* Fixed: the block preview in the editor shows the columns and the space of the block settings.
* Fixed: the color picker of the block settings opens inside the screen.
* Fixed: with the grid, masonry and list layouts, the block settings show a "Layout" tab and no slider navigation settings.
* Fixed: a masonry with no more testimonials than columns fills every column.
* Fixed: the "Create a testimonial page" button gives the page a title that can be translated.
* Fixed: new blocks can hide the designation and the rating in every design, show the stars in designs 13, 14, 16, 17, 20 and 21 as the shortcode does, use the left and right block margins, and leave out the dash of designs 5, 10 and 14 when there is no designation. New shortcodes of designs 5 and 14 leave it out too.
* Fixed: in new blocks and shortcodes, the stars of design 7 are yellow, five stars fit under the photo of design 12, the photo of design 18 no longer covers the name, designs 12, 18 and 19 fit in narrow columns, the stars of shortcode design 1 and design 20 are centered, and the name and job of shortcode design 20 no longer overlap.
* Added: the shortcode has color settings for all 21 designs. The colors of your pages stay as they are.
* Added: a testimonial can be removed in the block editor in every design, not only in six of them.
* Fixed: blocks saved by Authors and Contributors open in the editor without the "invalid content" message. This works for blocks saved before too.
* Fixed: opening a post with a testimonial block no longer marks the post as changed.
* Fixed for new shortcodes: "Hide" and "Off" of the arrows, dots and autoplay also count on phones, the order by "Testimonial ID" goes by the ID, and testimonials selected by hand keep the order of the list. Shortcodes you already have stay as they are.
* Fixed for new shortcodes and new blocks: design 7 shows its quote sign, and the class names have the prefix of the plugin, so a theme cannot change the testimonials by accident.
* Fixed for new shortcodes: testimonials without a photo show the avatar of the plugin.
* Fixed for new blocks: sliders with several columns show one testimonial on phones and two on tablets.
* Fixed: the example reviews of a new block are not in the structured data of the page.
* Fixed: blocks saved by Authors and Contributors keep their design, colors and slider on the page.
* Fixed: sliders start when another plugin delays the scripts.
* Fixed: the category filter works in the masonry layout and in design 18, and with the same shortcode twice on a page.
* Fixed: two testimonial forms on one page no longer mix up their ratings and categories.
* Fixed: with auto_publish the thank-you text and the email say that the testimonial is online.
* Fixed: designs 2 to 5 of the shortcode no longer show empty stars when there is no rating.
* Fixed: CSV files from Excel can be imported with semicolons or tabs, accents and dates such as 25/12/2025.
* Fixed: the hover colors of design 8 work in the block and show in the editor.
* Fixed: the stars of the rating summary have their normal size, and its structured data shows an "&" in the site name right.
* Fixed: the stars in the editor have the same size as on the page, so five stars fit in a column as they do there.
* Fixed: in a slider with Loop, every testimonial on screen can be clicked, and the arrows work again after the window size changes.
* Fixed: upright photos in design 3 are round again, as before 1.5.2.
* Fixed: in new blocks and shortcodes, a short review no longer cuts off the stars of design 12, and a long name no longer covers the stars of design 5.
* Fixed: a very long review no longer empties the structured data of the page, and new blocks leave a hidden job title or rating out of it.
* Fixed: a CSV row with an unknown status waits for approval instead of going online.
* Fixed: a slider in a closed tab, accordion or popup shows its testimonials when it is opened.
* Fixed: the "Create a testimonial page" button opens a working block.
* Fixed: a block with missing or wrong settings no longer stops the editor.
* Fixed: an emptied margin or padding field no longer breaks the block.
* Fixed: the "Visitor" badge in the testimonial list has its color.
* Fixed: the export text says that importing adds the testimonials again, and fields saved as a list by older versions are exported with their value, not "Array".
* Fixed: the columns and the gap of the grid, masonry and list layouts can be changed in the block settings.
* Fixed: "Select Testimonials Manually" lists all testimonials, not only the ten newest, and dragging no longer drops the ones that were not in the list.
* Fixed: all options of the "Slider Settings" tab are visible when the slider layout is chosen.
* Fixed: the slider arrows placed in the middle are visible again on both sides, in every design.
* Fixed: the star ratings show up in the Elementor editor.
* Fixed: the last characters of an exported CSV file are no longer cut off.
* Fixed: on right-to-left sites the slider no longer goes blank when it moves.
* Fixed: the grid and masonry layouts of the block now make columns, and design 2 keeps its card style in them.
* Fixed: importing from Real Testimonials finds its testimonials again.
* Fixed: testimonials waiting for approval stay unpublished when they are imported. The CSV file has a new status column.
* Fixed: dragging a testimonial no longer mixes up the order when the list has more than one page.
* Fixed: names, job titles, reviews and ratings you hide are no longer in the structured data of the page.
* Fixed: "Off on mobile" now works for the arrows, dots and autoplay of the block.
* Fixed: "Navigation Top Margin" and "Pagination Top Margin" of the block now work on the site, not only in the editor.
* Fixed: the block no longer breaks the Widgets screen of classic themes.
* Fixed: the testimonial form keeps the text when it could not be sent.
* Fixed: uninstalling on a multisite network cleans every site.
* Removed: the "Lazy Load" and "Show Testimonial Title" settings, which never did anything.
* Changed: the block settings only show the switches, colors and font sizes that the selected design uses.
* Changed: the stars, quotes and column icons are redrawn.
* Changed: Codestar Framework updated to 2.3.1.
* Changed: the boxes that select testimonials and categories no longer use the Chosen library. They also work with the keyboard, and your selections stay as they are.
* Changed: more labels in the slider and the settings can be translated, also the texts of the settings boxes and the dashboard.
* Changed: internal names, including the bts_schema_ and bts_submission_ filters added in 1.3.0 and 1.5.0, now start with btstm_. Shortcodes, blocks and saved data are unchanged.
* Note: empty the page cache after the update. Pages cached with an older version ask for script files that are gone, so their sliders do not start.

= 1.5.1 - 25 Oct, 2026 =
* Security: Backup, import and reset actions now require administrator permission; fixed a crash caused by custom rating sentences; hardened structured-data output; restricted REST access to internal post types; removed unused code.

= 1.5.0 - 1 Sep, 2026 =
* Added: **front-end submission form** - `[b_testimonial_form]`, or the Elementor widget. Submissions are held for review, with a honeypot, a time check and a link limit instead of a CAPTCHA, an email to you when one arrives, and optional auto-publish above a rating you choose. The submitter's email is stored apart from the testimonial so no design can ever print it
* Added: **grid, masonry and list layouts** for the block and the shortcode. All three are pure CSS - a page using them loads neither the slider script nor its stylesheet. Columns come from the same setting the slider uses
* Added: **import and export**. CSV in both directions, with flexible column names, and one-click migration from Strong Testimonials and Real Testimonials that copies names, job titles, ratings, photos, categories and dates. Nothing at the source is changed or deleted
* Added: `[b_testimonial_rating]` - the average rating, the review count and an optional breakdown, with its own AggregateRating markup so a page with no reviews on it can still earn rich results
* Added: **category filter** for visitors. Everything is already on the page, so filtering hides rather than reloads; deep links like `#bts-filter=hosting` work
* Added: **drag and drop ordering** on the testimonial list, with Alt+Up / Alt+Down for keyboard users, and a "Custom order" option in the shortcode's Order By
* Added: **Elementor widgets** for the slider, the rating summary and the submission form
* Added: **right-to-left stylesheets**, so Arabic, Hebrew, Farsi and Urdu sites lay out correctly
* Added: **wpml-config.xml**, so WPML and Polylang can translate the name, job title and review text. Without it only the post title was translatable
* Added: fifteen designs that were built but never selectable - the plugin has always shipped their stylesheets. All 21 are now available in the block and in the shortcode
* Fixed: star ratings needed the dashicons icon font, 45KB for five stars. They now use the same SVG the shortcode designs already used, so the block and the shortcode finally look the same
* Fixed: the shortcode showed only the stars a review earned, so three out of five read as a perfect score. It now draws five, filled and outlined
* Fixed: design 1 ignored the "show rating" setting and never showed a rating at all even though its block version did
* Fixed: 29 strings in the editor used the old `bts` text domain and one used another plugin's, so none of them were ever translated
* Fixed: a debug `console.log` shipped in the editor bundle
* Fixed: design 18 asked for an `img-responsive` class on the photo but it was written to an `imageClass` attribute the browser ignores, so the class never arrived
* Fixed: a testimonial whose stored meta held an array rather than a string - possible on a site upgraded from an old release, or one whose meta another plugin has written to - took the whole page down with a PHP 8 fatal instead of simply rendering. The value is now coerced
* Changed: the slider script is now loaded only by pages that actually contain a slider
* Changed: `npm run build` no longer deletes the translation files before a step that may not run, and the packaging step no longer needs gulp

= 1.4.0 - 1 Sep, 2026 =
* Added: a proper admin dashboard at **Testimonial > Dashboard** - welcome and getting-started guides for both the block and the shortcode, the changelog, our other plugins, and a setting that controls whether your testimonials are deleted when the plugin is uninstalled
* Changed: the whole plugin now uses the bPlugins brand palette and follows the bPlugins design system - admin screens, option controls, the block editor panel and the slider's default navigation colour. Every colour reads from CSS variables in one file, so the plugin can be re-skinned by editing that file alone
* Changed: the Shortcode Generator screen was rebuilt as a flat card, and the shortcode is now a real click-to-copy button. The old "Copy To Clipboard" label never copied anything
* Note: sliders you have already published keep the colours they were saved with; only newly added ones pick up the new default
* Changed: replaced jQuery and Owl Carousel 2.3.4 (unmaintained since 2018) with a dependency-free slider. Around 90KB of JavaScript less on every page, and no jQuery requirement at all. The new slider builds the same DOM and uses the same class names, so every design and every saved block renders as before
* Changed: the block moved to block API version 3. Everything saved by earlier versions is registered as a deprecation and keeps validating; blocks are migrated to the new markup the next time their post is saved
* Fixed: every design hardcoded an element id (`id="bts1"` to `id="bts11"`) and every star rating used `id="bTestimonialRating"`, so two sliders of the same design on one page emitted duplicate ids. Ids are now rewritten to classes on output, which fixes old and new content without anyone having to re-save
* Fixed: the editor called `jQuery(document).unbind()` on every render, removing every jQuery event handler registered on the document by WordPress and by every other plugin on the screen
* Fixed: the editor ran the carousel over the live preview, which cloned slides - edits made on a cloned slide were silently discarded. All testimonials are now laid out at once and are directly editable
* Fixed: the editor wrote a block attribute on every render, permanently marking the post as having unsaved changes
* Fixed: the block's wrapper class list contained the literal string "false"
* Added: keyboard navigation (arrow keys), proper ARIA roles and labels on the slider, and autoplay that respects `prefers-reduced-motion`, the tab's visibility and keyboard focus
* Added: the slider degrades to a horizontally scrollable list when JavaScript does not load. Owl hid the whole slider until its script ran
* Changed: the frontend script is registered as `viewScript`, so it is no longer loaded in the editor
* Changed: `#btsN` design selectors became `.bts-tN`. Custom CSS that targeted `#bts3` and similar needs updating to `.bts-t3`

= 1.3.0 - 1 Sep, 2026 =
* Security: removed leftover demo code that could overwrite the content of an existing post when an administrator opened it in the editor
* Security: escaped all colour and size values printed into inline `<style>` blocks
* Security: removed two unauthenticated AJAX endpoints that exposed testimonial content and were never used by the frontend
* Security: added CSRF protection to the opt-in / opt-out links and a capability check to the admin redirect
* Security: `uninstall.php` now refuses to run outside WordPress' uninstall routine and no longer contacts our server unless the site opted in
* Fixed: star ratings were invisible to logged-out visitors because the dashicons stylesheet is only loaded in wp-admin
* Fixed: sliders did not start when the shortcode was placed in a widget, an FSE template part, a synced pattern or a page builder, settings are now collected as the shortcode renders instead of by scanning the post content
* Fixed: "read more" truncation broke multibyte text (Bangla, Arabic, emoji) mid-character
* Fixed: hardcoded testimonial ID in the "read less" links of every design template
* Fixed: the admin footer review notice used a comparison that never matched the shortcode screen
* Fixed: testimonial and shortcode post types registered public URLs and archives that always returned 404
* Fixed: the opt-in screen's own script and stylesheet were enqueued under handles that did not exist
* Fixed: the block's `editor_style` pointed at an unregistered handle
* Fixed: `readMoreText` defaulted to "Read Less"
* Fixed: an admin redirect fired on AJAX, REST and cron requests, without an `exit`
* Added: Schema.org JSON-LD review and aggregate-rating markup for Google rich results, for both the block and the shortcode
* Changed: text domain is now `b-testimonial` so translations from translate.wordpress.org load automatically
* Changed: replaced the deprecated `wp-editor` script dependency with `wp-block-editor`
* Changed: asset version now follows the plugin version instead of sniffing the HTTP host
* Removed: unused debug script and dead read-more AJAX code

= 1.2.4 - 11 Jan, 2025 =
* Fixed: showing a tag on the testimonial content

= 1.2.3 =
* Fixed: vulnerability issue

= 1.2.2 =
* Changed: tested with WordPress 6.7

= 1.2.1 =
* Fixed: star issue

= 1.0.0 =
* Initial Release
