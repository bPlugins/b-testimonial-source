const { registerBlockType } = wp.blocks;
//  Import CSS.
import "./../../assets/css/editor.style.css";
import Edit from "./edit";
import Save from "./save-v2";
import { V1 } from "./save";
import { asAuthor, AUTHOR_FORMS } from "./plain";
import Template from "./template";
import { legacyAttributes, withLegacyImages, migrateImages } from "./placeholder";

import metadata from "./../../../blocks/b-testimonial/block.json";

/**
 * Everything saved before 1.4.0 used the apiVersion 1 wrapper in ./save.js. That exact
 * component is registered as a deprecation, so existing blocks keep validating and are
 * migrated to the new markup the next time their post is saved. Do not edit ./save.js
 * or the SaveV1 export of any design template - their output has to keep matching what
 * is already in people's databases byte for byte.
 */
/**
 * The current block type gets its attributes from PHP, where the empty
 * responsive["576"] object in block.json comes back as []. A deprecation does not,
 * so it is set here to print the same settings JSON the old save did.
 */
const { sliderSettings } = metadata.attributes;
const v2Attributes = {
  ...metadata.attributes,
  sliderSettings: {
    ...sliderSettings,
    default: { ...sliderSettings.default, responsive: { ...sliderSettings.default.responsive, 576: [] } },
  },
};

/**
 * Attribute defaults as they shipped before 1.4.0.
 *
 * A deprecation has to regenerate the exact HTML that is in the database, and the save
 * function prints these colours into an inline <style> block. A block whose author
 * never touched the navigation colours stores no `navColor` attribute at all, so it
 * falls back to the default — which means changing the default to the brand colour
 * would have invalidated every one of those blocks. Freezing the old default here is
 * what keeps them valid.
 *
 * Never "tidy" this by pointing it at metadata.attributes.
 */
const v1Attributes = {
  ...v2Attributes,
  navColor: {
    type: "object",
    default: {
      navigationColor: "#ffffff",
      navigationBackground: "#444444",
      navigationHoverColor: "#ffffff",
      navigationHoverBackground: "#4527A4",
    },
  },
};

const deprecated = [
  {
    // Blocks saved before 1.5.2, whose default photo was the remote stock image.
    attributes: legacyAttributes(v2Attributes),
    supports: metadata.supports,
    save: (props) => Save(withLegacyImages(props)),
    migrate: migrateImages,
  },
  {
    // apiVersion has to be pinned here. A deprecation inherits it from the current
    // block type otherwise, so the old save would be re-serialised under apiVersion 3
    // and would never match what is in the database.
    apiVersion: 1,
    attributes: legacyAttributes(v1Attributes),
    supports: metadata.supports,
    // A class, like V1 itself: WordPress renders it and puts the block class on its root div.
    save: class extends V1 {
      constructor(props) {
        super(withLegacyImages(props));
      }

      render() {
        return Template(this.props.attributes.template) ? super.render() : null;
      }
    },
    migrate: migrateImages,
  },
];

// The same blocks saved by an Author or Contributor. They get the form that survives.
[{ attributes: v2Attributes, save: Save }, ...deprecated].forEach(({ save, ...version }) => {
  AUTHOR_FORMS.forEach((form) =>
    deprecated.push({
      supports: metadata.supports,
      ...version,
      save: (props) => {
        const element = version.apiVersion === 1 ? new save(props).render() : save(props);

        return element && asAuthor(element, form);
      },
      migrate: (attributes) => ({ ...migrateImages(attributes), markup: 1 }),
    })
  );
});

// A block with only its comment, as the dashboard button "Create a testimonial page" makes it.
deprecated.push({
  attributes: metadata.attributes,
  supports: metadata.supports,
  save: () => null,
});

registerBlockType(metadata, {
  edit: Edit,
  save: Save,
  deprecated,
});
