/**
 * Block editor UI.
 *
 * The editor no longer runs a carousel. It used to boot Owl Carousel over the preview,
 * which meant slides were cloned and edits made on a clone were silently lost, and it
 * called `jQuery(document).unbind()` on every render - wiping every jQuery handler
 * registered on the document by WordPress and by every other plugin on the screen.
 *
 * Instead all testimonials are laid out at once so each one can be edited directly;
 * the slider itself runs on the frontend. This is also what makes apiVersion 3
 * (which renders the editor inside an iframe) safe, since nothing here reaches out to
 * the parent frame any more.
 */
const { useEffect } = wp.element;
const { useBlockProps } = wp.blockEditor;
import Settings from "./settings";
import Template from "./template";
import fn, { cleanAttributes } from "./functions";
import { placeholderImage } from "./placeholder";
import { newBlockClasses } from "./plain";

// Whether a block further up in the post has the same stored id.
const isCopy = (clientId, storedId) => {
  const { getClientIdsWithDescendants, getBlockName, getBlockAttributes } = wp.data.select("core/block-editor");
  const same = getClientIdsWithDescendants().filter(
    (id) => getBlockName(id) === "bplugins/b-testimonial" && getBlockAttributes(id).clientId === storedId
  );

  return same.length > 1 && same[0] !== clientId;
};

export default function Edit(props) {
  const { isSelected, clientId } = props;
  const setAttributes = (changes) => props.setAttributes({ clientId, ...changes });
  const attributes = cleanAttributes(props.attributes);

  const {
    template,
    color,
    navFontSize,
    titleFontSize,
    nameFontSize,
    contentFontSize,
    designationFontSize,
    navColor,
    sectionBackground,
    align,
    sectionMarginTop,
    sectionMarginBottom,
    sectionMarginLeft,
    sectionMarginRight,
    sectionPaddingTop,
    sectionPaddingBottom,
    sectionPaddingLeft,
    sectionPaddingRight,
    paginationTopMargin: ptm,
    navigationTopMargin: ntm,
    sliderContent,
    sliderSettings,
    layout,
    markup,
  } = attributes;

  // save() renders `#block-{clientId}` selectors, so the id has to be stored. An id that is
  // already there stays until the block is changed, or opening a post would mark it as changed.
  // A copy inside the same post gets its own id at once.
  useEffect(() => {
    if (!attributes.clientId) {
      // A new block. inc/new-markup.php says what "markup" is for.
      setAttributes({ clientId, markup: 3, hideDesignation: false });
    } else if (attributes.clientId !== clientId && isCopy(clientId, attributes.clientId)) {
      setAttributes({ clientId });
    }
  }, [clientId, attributes.clientId]);

  // A new block starts with empty photos. The bundled avatar URL is stored in them,
  // so save() never depends on the site URL at render time.
  useEffect(() => {
    const avatar = placeholderImage();

    if (avatar && sliderContent.some((item) => !item.personImageUrl)) {
      setAttributes({ sliderContent: sliderContent.map((item) => (item.personImageUrl ? item : { ...item, personImageUrl: avatar })) });
    }
  }, []);

  const TemplateComponent = Template(template);
  const contentColor = color[template] || {};

  const fontSize = {
    navFontSize,
    titleFontSize,
    contentFontSize,
    nameFontSize,
    designationFontSize,
  };

  const updateReviewContent = (currentIndex, field, newContent) => {
    const updated = sliderContent.map((content, index) => (index === currentIndex ? { ...content, [field]: newContent } : content));

    setAttributes({ sliderContent: updated });
  };

  // The side margins of new blocks sit on the inner box: themes center the block with margin: auto.
  const inner = markup >= 3;
  const side = (value) => (!align && value ? value + "px" : undefined);
  const columns = layout === "list" ? 1 : Math.max(1, parseInt(sliderSettings.items, 10) || 1);

  const blockProps = useBlockProps({
    id: "block-" + clientId,
    className: ["btstm-editor", ...newBlockClasses(attributes)].join(" "),
    style: {
      marginTop: sectionMarginTop + "px",
      marginRight: inner ? undefined : side(sectionMarginRight),
      marginBottom: sectionMarginBottom + "px",
      marginLeft: inner ? undefined : side(sectionMarginLeft),
      // The preview shows as many columns as the page.
      "--btstm-cols": columns,
      "--btstm-gap": Math.max(0, parseInt(sliderSettings.margin, 10) || 0) + "px",
    },
  });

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
          background: align ? sectionBackground : undefined,
        }}
      >
        <style>{fn.testimonialStyle(navColor, contentColor, fontSize, sectionBackground, clientId, ptm, ntm)}</style>
        <Settings attributes={attributes} setAttributes={setAttributes} />
        {!TemplateComponent ? (
          <p>{wp.i18n.__("This design is no longer available. Pick another one in the block settings.", "b-testimonial")}</p>
        ) : sliderContent.length === 0 ? (
          <p>{wp.i18n.__("Please add at least one testimonial.", "b-testimonial")}</p>
        ) : (
          <TemplateComponent.Edit
            onChange={updateReviewContent}
            attributes={attributes}
            isSelected={isSelected}
            setAttributes={setAttributes}
            clientId={clientId}
          />
        )}
      </div>
    </div>
  );
}
