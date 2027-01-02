/**
 * Block save, API version 3.
 *
 * Only the outer wrapper differs from V1 (see ./save.js, kept as the deprecation): it
 * now goes through useBlockProps.save(), which apiVersion 3 requires, and the class
 * list no longer contains the literal string "false" that `alignment == "full" &&
 * "alignfull"` used to produce.
 *
 * The inner markup is still produced by the same template components, so the
 * per-design HTML is untouched.
 */
const { useBlockProps } = wp.blockEditor;
import Template from "./template";
import fn, { cleanAttributes } from "./functions";
import { withMarks, newBlockClasses } from "./plain";

function render({ attributes, ...rest }) {
  const props = { ...rest, attributes: cleanAttributes(attributes) };
  const {
    attributes: {
      template,
      layout,
      sliderSettings,
      navFontSize,
      titleFontSize,
      nameFontSize,
      contentFontSize,
      designationFontSize,
      navColor,
      color,
      clientId,
      sectionBackground,
      containerWidth,
      alignment,
      contentFullWidth: cfw,
      sectionMarginTop,
      sectionMarginRight,
      sectionMarginBottom,
      sectionMarginLeft,
      sectionPaddingTop,
      sectionPaddingRight,
      sectionPaddingBottom,
      sectionPaddingLeft,
    },
  } = props;

  const contentColor = color[template] || {};
  const fontSize = { navFontSize, titleFontSize, contentFontSize, nameFontSize, designationFontSize };
  const settings = attributes.markup ? undefined : JSON.stringify(fn.modifySliderSettings({ ...sliderSettings }));
  const TemplateSave = Template(template);

  const classNames = ["bTestimonialSettings", ...newBlockClasses(attributes)];
  // The side margins of new blocks sit on the inner box: themes center the block with margin: auto.
  const inner = attributes.markup >= 3;
  const side = (value) => (!alignment && value ? value + "px" : undefined);

  /**
   * Nothing is appended for the default "slider", so markup saved by every
   * earlier version stays byte-for-byte what it was and the deprecation below
   * keeps validating. The static layouts need no JavaScript, which is why the
   * frontend script skips any wrapper carrying one of these classes.
   */
  if (layout && layout !== "slider") {
    classNames.push("bts-layout", "bts-layout--" + layout);
  }

  if (alignment === "full") {
    classNames.push("alignfull");

    if (cfw === true) {
      classNames.push("contentFullWidth");
    }
  }

  const blockProps = useBlockProps.save({
    className: classNames.join(" "),
    id: "block-" + clientId,
    settings,
    style: {
      marginTop: sectionMarginTop + "px",
      marginRight: inner ? undefined : side(sectionMarginRight),
      marginBottom: sectionMarginBottom + "px",
      marginLeft: inner ? undefined : side(sectionMarginLeft),
    },
  });

  if (!TemplateSave) {
    return null;
  }

  const TemplateSaveComponent = TemplateSave.SaveV1;

  return (
    <div {...blockProps}>
      <div
        id={"content-" + clientId}
        style={{
          paddingTop: sectionPaddingTop + "px",
          paddingRight: sectionPaddingRight + "px",
          paddingBottom: sectionPaddingBottom + "px",
          paddingLeft: sectionPaddingLeft + "px",
          marginRight: inner ? side(sectionMarginRight) : undefined,
          marginLeft: inner ? side(sectionMarginLeft) : undefined,
        }}
      >
        <style>{fn.testimonialStyle(navColor, contentColor, fontSize, sectionBackground, clientId)}</style>
        <div style={cfw !== true ? { maxWidth: "1256px", marginLeft: "auto", marginRight: "auto" } : {}}>
          <TemplateSaveComponent props={props} />
        </div>
      </div>
    </div>
  );
}

/**
 * Blocks with the "markup" attribute save only what WordPress leaves alone for every role.
 * PHP adds the styles, the settings and the drawings, see btstm_restore_block_styles().
 */
export default function Save(props) {
  return props.attributes.markup ? withMarks(render(props)) : render(props);
}
