/**
 * Dashboard configuration.
 *
 * `dashboardInfo` is plugin identity, `welcomeInfo` is Welcome-page content, and
 * `settingsInfo` is the uninstall toggle. Keep them separate — that is the convention
 * the shared bpl-tools Admin components expect.
 */
import { __ } from "@wordpress/i18n";
import { gutenbergTabIcon, shortcodeTabIcon } from "./icons";

const slug = "b-testimonial";

// ─── Identity & shared props ────────────────────────────────────────────────
export const dashboardInfo = (info) => {
  const { version, adminUrl = "", newPageNonce, logo, banner } = info;

  return {
    name: __("Testimonial", "b-testimonial"),
    displayName: __("Testimonial: Build trust with rotating customer stories", "b-testimonial"),
    description: __(
      "Collect your customer stories in one place and show them anywhere, as a block, or as a shortcode in any post, page, widget or template.",
      "b-testimonial"
    ),
    slug,
    version,
    adminUrl,
    displayOurPlugins: false,
    // Shipped with the plugin, so the dashboard loads no remote images.
    media: {
      logo,
      banner,
      thumbnail: banner,
    },
    pages: {
      org: `https://wordpress.org/plugins/${slug}/`,
      docs: "https://bplugins.com/docs/",
      support: "https://bplugins.com/support/",
    },
    startButton: {
      label: __("Create a testimonial page", "b-testimonial"),
      url: `${adminUrl}post-new.php?post_type=page&title=${encodeURIComponent(__("Testimonials", "b-testimonial"))}&content=${encodeURIComponent(
        "<!-- wp:bplugins/b-testimonial /-->"
      )}&nonce=${newPageNonce}`,
    },
  };
};

// ─── Welcome page content ───────────────────────────────────────────────────
export const welcomeInfo = (adminUrl) => ({
  keywordsLabel: __("Includes", "b-testimonial"),
  keywords: [
    __("Slider", "b-testimonial"),
    __("Carousel", "b-testimonial"),
    __("Star ratings", "b-testimonial"),
    __("Categories", "b-testimonial"),
    __("Rich snippets", "b-testimonial"),
    __("No jQuery", "b-testimonial"),
  ],
  gettingStarted: {
    tabs: [
      {
        key: "gutenberg",
        label: __("Block editor", "b-testimonial"),
        icon: gutenbergTabIcon,
        steps: [
          {
            num: 1,
            title: __("Insert the block", "b-testimonial"),
            body: __("Click <strong>+</strong> in the editor and search for <strong>Testimonial</strong>.", "b-testimonial"),
            link: { url: `${adminUrl}post-new.php?post_type=page`, label: __("Open the editor", "b-testimonial") },
          },
          {
            num: 2,
            title: __("Pick a design", "b-testimonial"),
            body: __("Choose one of the ready-made designs in the block sidebar, then add your testimonials.", "b-testimonial"),
          },
          {
            num: 3,
            title: __("Style it", "b-testimonial"),
            body: __("Set colours, font sizes, columns, autoplay and navigation, all in the sidebar.", "b-testimonial"),
          },
          { num: 4, title: __("Publish", "b-testimonial"), body: __("Hit Publish and you are done.", "b-testimonial") },
        ],
      },
      {
        key: "shortcode",
        label: __("Shortcode", "b-testimonial"),
        icon: shortcodeTabIcon,
        steps: [
          {
            num: 1,
            title: __("Add your testimonials", "b-testimonial"),
            body: __("Go to <strong>Testimonial &rsaquo; Add New</strong> and enter the name, photo, rating and review.", "b-testimonial"),
            link: { url: `${adminUrl}post-new.php?post_type=btstestimonial`, label: __("Add a testimonial", "b-testimonial") },
          },
          {
            num: 2,
            title: __("Generate a shortcode", "b-testimonial"),
            body: __("Open <strong>Shortcode Generator</strong>, pick a design and configure the slider.", "b-testimonial"),
            link: { url: `${adminUrl}post-new.php?post_type=btsshortcode`, label: __("Generate one", "b-testimonial") },
          },
          {
            num: 3,
            title: __("Copy it", "b-testimonial"),
            body: __("Click the shortcode chip to copy <code>[b_testimonial id=…]</code> to your clipboard.", "b-testimonial"),
          },
          {
            num: 4,
            title: __("Paste it anywhere", "b-testimonial"),
            body: __("Any post, page, widget, template part or page builder will render it.", "b-testimonial"),
          },
        ],
      },
    ],
  },
  changelogs: [
    {
      version: "1.5.2",
      type: "fix",
      list: [
        __("Sliders work on right-to-left sites, and the block shows real grid and masonry columns.", "b-testimonial"),
        __("Blocks saved by 1.2.4 open in the editor without the invalid content message.", "b-testimonial"),
        __("Draft and password protected shortcodes are hidden from visitors.", "b-testimonial"),
        __("The testimonial form no longer ends on a page not found page.", "b-testimonial"),
        __("The plugin loads nothing from other sites: photo, banner, fonts and icons ship with it.", "b-testimonial"),
      ],
    },
    {
      version: "1.5.1 - 25 Oct 2026",
      type: "fix",
      list: [
        __("Security: Backup, import and reset actions now require administrator permission; fixed a crash caused by custom rating sentences; hardened structured-data output; restricted REST access to internal post types; removed unused code.", "b-testimonial"),
      ],
    },
    {
      version: "1.4.0 - 01 Sep 2026",
      type: "update",
      list: [
        __("jQuery and Owl Carousel replaced with a dependency-free slider, around 90KB less JavaScript per page.", "b-testimonial"),
        __("The block moved to block API version 3; everything already saved keeps working.", "b-testimonial"),
        __("Duplicate element IDs removed from slider and rating markup.", "b-testimonial"),
        __("Keyboard navigation, ARIA labels, and autoplay that respects reduced-motion.", "b-testimonial"),
        __("Admin screens restyled to the bPlugins design system.", "b-testimonial"),
      ],
    },
    {
      version: "1.3.0 - 01 Sep 2026",
      type: "fix",
      list: [
        __("Star ratings were invisible to logged-out visitors — the icon font was never loaded on the frontend.", "b-testimonial"),
        __("Sliders did not start when the shortcode was used in a widget, template part or page builder.", "b-testimonial"),
        __("Read more truncation broke multibyte text such as Bangla, Arabic and emoji.", "b-testimonial"),
        __("Several security fixes, including escaping of all colour and size values.", "b-testimonial"),
        __("Added Schema.org review markup for Google rich results.", "b-testimonial"),
      ],
    },
    {
      version: "1.2.4 - 11 Jan 2025",
      type: "fix",
      list: [__("Fixed a stray tag showing in testimonial content.", "b-testimonial")],
    },
  ],
  changelogsLimit: 2,
  changelogsReadMoreLabel: __("Show older releases", "b-testimonial"),
});

// ─── Settings page ──────────────────────────────────────────────────────────
export const settingsInfo = (info) => ({
  ajaxAction: info.ajaxAction,
  uninstallNonce: info.uninstallNonce,
  deleteDataOnUninstall: info.deleteData,
  cleanupItems: [
    __("Every testimonial you have created", "b-testimonial"),
    __("Every saved shortcode preset", "b-testimonial"),
    __("Testimonial categories", "b-testimonial"),
    __("All plugin options", "b-testimonial"),
  ],
});
