import { __ } from "@wordpress/i18n";
const { Fragment } = wp.element;
const { Dropdown, Button, Dashicon, PanelRow, __experimentalNumberControl: NumberControl } = wp.components;
const PanelLabel = ({ children, fontSize, height, top = "15px", bottom = "10px" }) => {
  return (
    <label className="btstm-panel-label" style={{ fontSize: fontSize, height: height, marginTop: top, marginBottom: bottom }}>
      {children}
    </label>
  );
};
const BSpacer = ({ props, label, enable = {}, value = {} }) => {
  const {
    attributes: {
      sectionMarginTop,
      sectionMarginRight,
      sectionMarginLeft,
      sectionMarginBottom,
      linkBlockMargin = true,
      sectionPaddingTop,
      sectionPaddingRight,
      sectionPaddingLeft,
      sectionPaddingBottom,
      linkBlockPadding = true,
    },
    setAttributes,
  } = props;
  const { top = true, left = true, right = true, bottom = true } = enable;
  return (
    <Fragment>
      <Fragment>
        <PanelRow>
          <PanelLabel>{label}</PanelLabel>
          <Button
            style={{ background: linkBlockMargin && "#333" }}
            className={linkBlockMargin && "btstmLinked"}
            onClick={() => {
              !linkBlockMargin &&
                setAttributes({
                  sectionMarginRight: sectionMarginTop,
                  sectionMarginBottom: sectionMarginTop,
                  sectionMarginLeft: sectionMarginTop,
                });
              setAttributes({ linkBlockMargin: !linkBlockMargin });
            }}
          >
            <Dashicon icon="admin-links" />
          </Button>
        </PanelRow>

        <PanelRow>
          {top && (
            <NumberControl
              label={__("Top", "b-testimonial")}
              value={sectionMarginTop}
              isDragEnabled={false}
              min={0}
              onChange={(value) => {
                !linkBlockMargin
                  ? setAttributes({ sectionMarginTop: value && parseInt(value) })
                  : setAttributes({
                      sectionMarginTop: value && parseInt(value),
                      sectionMarginRight: value && parseInt(value),
                      sectionMarginBottom: value && parseInt(value),
                      sectionMarginLeft: value && parseInt(value),
                    });
              }}
            />
          )}
          {right && (
            <NumberControl
              label={__("Right", "b-testimonial")}
              value={sectionMarginRight}
              isDragEnabled={false}
              min={0}
              onChange={(value) => {
                !linkBlockMargin
                  ? setAttributes({ sectionMarginRight: value && parseInt(value) })
                  : setAttributes({
                      sectionMarginTop: value && parseInt(value),
                      sectionMarginRight: value && parseInt(value),
                      sectionMarginBottom: value && parseInt(value),
                      sectionMarginLeft: value && parseInt(value),
                    });
              }}
            />
          )}
          {bottom && (
            <NumberControl
              label={__("Bottom", "b-testimonial")}
              value={sectionMarginBottom}
              isDragEnabled={false}
              min={0}
              onChange={(value) => {
                !linkBlockMargin
                  ? setAttributes({ sectionMarginBottom: value && parseInt(value) })
                  : setAttributes({
                      sectionMarginTop: value && parseInt(value),
                      sectionMarginRight: value && parseInt(value),
                      sectionMarginBottom: value && parseInt(value),
                      sectionMarginLeft: value && parseInt(value),
                    });
              }}
            />
          )}
          {left && (
            <NumberControl
              label={__("Left", "b-testimonial")}
              value={sectionMarginLeft}
              isDragEnabled={false}
              min={0}
              onChange={(value) => {
                !linkBlockMargin
                  ? setAttributes({ sectionMarginLeft: value && parseInt(value) })
                  : setAttributes({
                      sectionMarginTop: value && parseInt(value),
                      sectionMarginRight: value && parseInt(value),
                      sectionMarginBottom: value && parseInt(value),
                      sectionMarginLeft: value && parseInt(value),
                    });
              }}
            />
          )}
        </PanelRow>
      </Fragment>
      <Fragment>
        <PanelRow>
          <PanelLabel>{__("Block Padding", "b-testimonial")}</PanelLabel>
          <Button
            style={{ background: linkBlockPadding && "#333" }}
            className={linkBlockPadding && "btstmLinked"}
            onClick={() => {
              !linkBlockPadding &&
                setAttributes({
                  sectionPaddingRight: sectionPaddingTop,
                  sectionPaddingBottom: sectionPaddingTop,
                  sectionPaddingLeft: sectionPaddingTop,
                });
              setAttributes({ linkBlockPadding: !linkBlockPadding });
            }}
          >
            <Dashicon icon="admin-links" />
          </Button>
        </PanelRow>

        <PanelRow>
          {top && (
            <NumberControl
              label={__("Top", "b-testimonial")}
              value={sectionPaddingTop}
              isDragEnabled={false}
              min={0}
              onChange={(value) => {
                !linkBlockPadding
                  ? setAttributes({ sectionPaddingTop: value && parseInt(value) })
                  : setAttributes({
                      sectionPaddingTop: value && parseInt(value),
                      sectionPaddingRight: value && parseInt(value),
                      sectionPaddingBottom: value && parseInt(value),
                      sectionPaddingLeft: value && parseInt(value),
                    });
              }}
              min={0}
            />
          )}
          {right && (
            <NumberControl
              label={__("Right", "b-testimonial")}
              value={sectionPaddingRight}
              isDragEnabled={false}
              min={0}
              onChange={(value) => {
                !linkBlockPadding
                  ? setAttributes({ sectionPaddingRight: value && parseInt(value) })
                  : setAttributes({
                      sectionPaddingTop: value && parseInt(value),
                      sectionPaddingRight: value && parseInt(value),
                      sectionPaddingBottom: value && parseInt(value),
                      sectionPaddingLeft: value && parseInt(value),
                    });
              }}
            />
          )}
          {bottom && (
            <NumberControl
              label={__("Bottom", "b-testimonial")}
              value={sectionPaddingBottom}
              isDragEnabled={false}
              min={0}
              onChange={(value) => {
                !linkBlockPadding
                  ? setAttributes({ sectionPaddingBottom: value && parseInt(value) })
                  : setAttributes({
                      sectionPaddingTop: value && parseInt(value),
                      sectionPaddingRight: value && parseInt(value),
                      sectionPaddingBottom: value && parseInt(value),
                      sectionPaddingLeft: value && parseInt(value),
                    });
              }}
            />
          )}
          {left && (
            <NumberControl
              label={__("Left", "b-testimonial")}
              value={sectionPaddingLeft}
              isDragEnabled={false}
              min={0}
              onChange={(value) => {
                !linkBlockPadding
                  ? setAttributes({ sectionPaddingLeft: value && parseInt(value) })
                  : setAttributes({
                      sectionPaddingTop: value && parseInt(value),
                      sectionPaddingRight: value && parseInt(value),
                      sectionPaddingBottom: value && parseInt(value),
                      sectionPaddingLeft: value && parseInt(value),
                    });
              }}
            />
          )}
        </PanelRow>
      </Fragment>
    </Fragment>
  );
};

export default BSpacer;
