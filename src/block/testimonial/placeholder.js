import { validColor, validItems } from "./functions";

/**
 * Default testimonial photo.
 *
 * New testimonials get assets/images/avatar.svg, which ships with the plugin. Releases
 * before 1.5.2 used a random stock photo from picsum.photos instead. LEGACY_IMAGE is
 * kept only so blocks saved with it still validate. It is never loaded: the editor
 * shows the local avatar in its place and inc/block-markup.php does the same on the
 * frontend.
 */
export const LEGACY_IMAGE = "https://picsum.photos/150";

const isLegacy = (url) => /^https?:\/\/picsum\.photos\//.test(url || "");

// Set from PHP in src/init.php. block.json cannot know the plugin URL.
export const placeholderImage = () => (window.btstmBlock && window.btstmBlock.placeholder) || "";

// What the editor shows for a photo.
export const displayImage = (url) => (!url || isLegacy(url) ? placeholderImage() : url);

// The default content as saved by earlier releases, for the deprecations.
export const legacyAttributes = (attributes) => ({
  ...attributes,
  sliderContent: {
    ...attributes.sliderContent,
    default: attributes.sliderContent.default.map((item) => ({ ...item, personImageUrl: LEGACY_IMAGE })),
  },
});

// These designs print the photo with a plain <img src> and never had a fallback.
const DIRECT_SRC = ["eleven", "twelve", "thirteen"];

/**
 * Props as the old save() saw them. Its PersonImage fell back to LEGACY_IMAGE when a
 * photo was empty, so the deprecations rebuild that to match what is in the database.
 */
export const withLegacyImages = (props) => {
  const { attributes } = props;
  const items = validItems(attributes.sliderContent);

  return {
    ...props,
    attributes: {
      ...attributes,
      color: validColor(attributes),
      sliderContent: DIRECT_SRC.includes(attributes.template)
        ? items
        : items.map((item) => (item.personImageUrl ? item : { ...item, personImageUrl: LEGACY_IMAGE })),
    },
  };
};

// Deprecation migrate: missing and stock photos become the local avatar.
export const migrateImages = (attributes) => ({
  ...attributes,
  sliderContent: validItems(attributes.sliderContent).map((item) =>
    !item.personImageUrl || isLegacy(item.personImageUrl) ? { ...item, personImageUrl: placeholderImage() } : item
  ),
});
