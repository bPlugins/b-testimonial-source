/**
 * WordPress removes <style>, <svg> and unknown attributes when somebody without the
 * "unfiltered_html" capability (Author, Contributor) saves a post, and the editor then calls
 * the block invalid. These functions turn a saved design into HTML that passes unchanged.
 */
const { Children, cloneElement, isValidElement } = wp.element;
import { Quote } from "../components/icon";

const kebab = (name) => name.replace(/[A-Z]/g, (letter) => "-" + letter.toLowerCase());

// WordPress removes some values from style attributes. They move to an attribute it leaves alone.
// "obejctFit" is a typing error in the designs that never had an effect.
const movedStyle = ({ obejctFit, ...style }) => {
  const kept = {};
  const moved = [];

  Object.entries(style).forEach(([key, value]) => {
    if (key === "display" || key === "boxShadow" || /\(/.test(value)) {
      moved.push(kebab(key) + ":" + value);
    } else {
      kept[key] = value;
    }
  });

  return { style: kept, "data-btstm-style": moved.length ? moved.join(";") : undefined };
};

const removedStyle = (keepDisplay) => ({ obejctFit, ...style }) => ({
  style: Object.fromEntries(Object.entries(style).filter(([key, value]) => (keepDisplay || key !== "display") && (/gradient\(/.test(value) || !/(rgb|hsl)a?\(/.test(value)))),
});

const walk = (node, replace, changeStyle) => {
  if (Array.isArray(node)) {
    return node.map((item) => walk(item, replace, changeStyle));
  }

  if (!isValidElement(node)) {
    return node;
  }

  const { type, props } = node;
  const replaced = replace(node);

  if (replaced !== undefined) {
    return replaced;
  }

  // The parts of the designs are plain functions. RichText.Content and the like stay as they are.
  if (typeof type === "function" && type !== wp.blockEditor.RichText.Content) {
    return walk(type.prototype && type.prototype.render ? new type(props).render() : type(props), replace, changeStyle);
  }

  const changes = props.style ? changeStyle(props.style) : {};

  return typeof type === "function" || !props.children
    ? cloneElement(node, changes)
    : cloneElement(node, changes, ...Children.toArray(walk(Children.toArray(props.children), replace, changeStyle)));
};

// New blocks: no styles, and a mark for PHP where a drawing belongs.
export const withMarks = (element) =>
  walk(element, ({ type, props }) => {
    if (type === "style") {
      return null;
    }

    if (type === Quote) {
      const { size, style = {}, className } = props;
      const names = ["btstm-quote", "btstm-quote-" + size];

      if (style.transform) {
        names.push("btstm-quote-turned");
      }

      if (className) {
        names.push("btstm-quote-" + className);
      }

      return <span className={names.join(" ")}></span>;
    }
  }, movedStyle);

// What the versions of WordPress leave of an older block when an Author saves it.
export const AUTHOR_FORMS = [
  { keepCss: false, keepDisplay: true },
  { keepCss: true, keepDisplay: true },
  { keepCss: true, keepDisplay: false },
];

// Older blocks as an Author saved them: the CSS is gone or left as text, the drawings are gone.
export const asAuthor = (element, { keepCss, keepDisplay }) =>
  walk(
    cloneElement(element, { settings: undefined }),
    ({ type, props: { children } }) => {
      if (type === "style") {
        return keepCss ? children : null;
      }

      if (type === Quote) {
        return null;
      }
    },
    removedStyle(keepDisplay)
  );

// Classes of a block inserted from 1.5.2 on. inc/block-markup.php adds the same on the page.
export const newBlockClasses = ({ markup, layout, sliderSettings = {}, hideDesignation, hideRating }) => {
  if (!(markup >= 3)) {
    return [];
  }

  const names = ["btstm-new"];

  if (hideDesignation) {
    names.push("btstm-hide-designation");
  }

  if (hideRating) {
    names.push("btstm-hide-rating");
  }

  // Cards next to each other are narrow: the wide designs stack their parts.
  if (layout !== "list" && (parseInt(sliderSettings.items, 10) || 1) > 1) {
    names.push("btstm-compact");
  }

  return names;
};

// Designs 10 and 14 put a dash between name and designation. New blocks leave it out with no designation to show.
export const showDash = (attributes, designation, saved) => !(attributes.markup >= 3) || (!attributes.hideDesignation && (!saved || !!designation));
