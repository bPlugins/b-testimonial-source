const { Component, useEffect } = wp.element;
const { RichText } = wp.blockEditor;
import Template from "./template";
import fn from "./functions";

export class V1 extends Component {
  state = {};
  render() {
    const {
      attributes: {
        template,
        sliderSettings,
        navFontSize,
        titleFontSize,
        nameFontSize,
        contentFontSize,
        designationFontSize,
        navColor,
        color: { [template]: contentColor },
        clientId,
        sectionBackground,
        sectionPadding,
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
    } = this.props;

    const fontSize = { navFontSize, titleFontSize, contentFontSize, nameFontSize, designationFontSize };

    let settings = fn.modifySliderSettings({ ...sliderSettings });

    const TemplateSaveComponent = Template(template).SaveV1;

    return (
      <div
        className={`${alignment == "full" && "alignfull"} bTestimonialSettings ${cfw == true && alignment == "full" ? "contentFullWidth" : ""}`}
        id={"block-" + clientId}
        settings={JSON.stringify(settings)}
        style={{
          marginTop: `${sectionMarginTop + "px"}`,
          marginRight: `${!alignment && sectionMarginRight ? sectionMarginRight + "px" : ""}`,
          marginBottom: `${sectionMarginBottom + "px"}`,
          marginLeft: `${!alignment && sectionMarginLeft ? sectionMarginLeft + "px" : ""}`,
        }}
      >
        <div
          id={"content-" + clientId}
          style={{
            paddingTop: `${sectionPaddingTop + "px"}`,
            paddingRight: `${sectionPaddingRight + "px"}`,
            paddingBottom: `${sectionPaddingBottom + "px"}`,
            paddingLeft: `${sectionPaddingLeft + "px"}`,
          }}
        >
          <style>{fn.testimonialStyle(navColor, contentColor, fontSize, sectionBackground, clientId)}</style>
          <div style={cfw !== true ? { maxWidth: "1256px", marginLeft: "auto", marginRight: "auto" } : {}}>
            <TemplateSaveComponent props={this.props} />
          </div>
        </div>
      </div>
    );
  }
}
