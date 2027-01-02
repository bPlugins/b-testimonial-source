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
                  ? setAttributes({ sectionMarginTop: parseInt(value, 10) || 0 })
                  : setAttributes({
                      sectionMarginTop: parseInt(value, 10) || 0,
                      sectionMarginRight: parseInt(value, 10) || 0,
                      sectionMarginBottom: parseInt(value, 10) || 0,
                      sectionMarginLeft: parseInt(value, 10) || 0,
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
                  ? setAttributes({ sectionMarginRight: parseInt(value, 10) || 0 })
                  : setAttributes({
                      sectionMarginTop: parseInt(value, 10) || 0,
                      sectionMarginRight: parseInt(value, 10) || 0,
                      sectionMarginBottom: parseInt(value, 10) || 0,
                      sectionMarginLeft: parseInt(value, 10) || 0,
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
                  ? setAttributes({ sectionMarginBottom: parseInt(value, 10) || 0 })
                  : setAttributes({
                      sectionMarginTop: parseInt(value, 10) || 0,
                      sectionMarginRight: parseInt(value, 10) || 0,
                      sectionMarginBottom: parseInt(value, 10) || 0,
                      sectionMarginLeft: parseInt(value, 10) || 0,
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
                  ? setAttributes({ sectionMarginLeft: parseInt(value, 10) || 0 })
                  : setAttributes({
                      sectionMarginTop: parseInt(value, 10) || 0,
                      sectionMarginRight: parseInt(value, 10) || 0,
                      sectionMarginBottom: parseInt(value, 10) || 0,
                      sectionMarginLeft: parseInt(value, 10) || 0,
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
                  ? setAttributes({ sectionPaddingTop: parseInt(value, 10) || 0 })
                  : setAttributes({
                      sectionPaddingTop: parseInt(value, 10) || 0,
                      sectionPaddingRight: parseInt(value, 10) || 0,
                      sectionPaddingBottom: parseInt(value, 10) || 0,
                      sectionPaddingLeft: parseInt(value, 10) || 0,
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
                  ? setAttributes({ sectionPaddingRight: parseInt(value, 10) || 0 })
                  : setAttributes({
                      sectionPaddingTop: parseInt(value, 10) || 0,
                      sectionPaddingRight: parseInt(value, 10) || 0,
                      sectionPaddingBottom: parseInt(value, 10) || 0,
                      sectionPaddingLeft: parseInt(value, 10) || 0,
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
                  ? setAttributes({ sectionPaddingBottom: parseInt(value, 10) || 0 })
                  : setAttributes({
                      sectionPaddingTop: parseInt(value, 10) || 0,
                      sectionPaddingRight: parseInt(value, 10) || 0,
                      sectionPaddingBottom: parseInt(value, 10) || 0,
                      sectionPaddingLeft: parseInt(value, 10) || 0,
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
                  ? setAttributes({ sectionPaddingLeft: parseInt(value, 10) || 0 })
                  : setAttributes({
                      sectionPaddingTop: parseInt(value, 10) || 0,
                      sectionPaddingRight: parseInt(value, 10) || 0,
                      sectionPaddingBottom: parseInt(value, 10) || 0,
                      sectionPaddingLeft: parseInt(value, 10) || 0,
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
