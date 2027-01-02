import { __ } from "@wordpress/i18n";
const { Component, Fragment } = wp.element;
const { ColorPicker, PanelBody, PanelRow } = wp.components;
import { BColor } from "../components/BColor";
const PanelLabel = ({ children, fontSize, height, top = "15px", bottom = "10px" }) => {
  return (
    <label className="btstm-panel-label" style={{ fontSize: fontSize, height: height, marginTop: top, marginBottom: bottom }}>
      {children}
    </label>
  );
};

// Names of the colours. The keys are stored in the block.
const LABELS = {
  personNameColor: __("Person Name Color", "b-testimonial"),
  designationColor: __("Designation Color", "b-testimonial"),
  reviewContentColor: __("Review Content Color", "b-testimonial"),
  itemBackgroundColor: __("Item Background Color", "b-testimonial"),
  itemTopBoxBackgroundColor: __("Item Top Box Background Color", "b-testimonial"),
  borderBottomColor: __("Border Bottom Color", "b-testimonial"),
  boxShadowColor: __("Box Shadow Color", "b-testimonial"),
  imageBorderColor: __("Image Border Color", "b-testimonial"),
  testimonialBorderColor: __("Testimonial Border Color", "b-testimonial"),
  testimonialBackground: __("Testimonial Background", "b-testimonial"),
  contentBoxColor: __("Content Box Color", "b-testimonial"),
  contentBoxShadowColor: __("Content Box Shadow Color", "b-testimonial"),
  quoteColor: __("Quote Color", "b-testimonial"),
  nameHoverColor: __("Name Hover Color", "b-testimonial"),
  designationHoverColor: __("Designation Hover Color", "b-testimonial"),
  reviewTitleColor: __("Review Title Color", "b-testimonial"),
  footerBoxHoverBackground: __("Footer Box Hover Background", "b-testimonial"),
  topBottomBorderColor: __("Top Bottom Border Color", "b-testimonial"),
  rightAndBottomBorderColor: __("Right And Bottom Border Color", "b-testimonial"),
  testimonialOneBackground: __("Testimonial One Background", "b-testimonial"),
  testimonialTwoBackground: __("Testimonial Two Background", "b-testimonial"),
  testimonialThreeBackground: __("Testimonial Three Background", "b-testimonial"),
  testimonialRightAndBottomBg: __("Testimonial Right And Bottom Bg", "b-testimonial"),
  imageStandColor: __("Image Stand Color", "b-testimonial"),
  middleLineColor: __("Middle Line Color", "b-testimonial"),
  borderColor: __("Border Color", "b-testimonial"),
  topLeftCornerColor: __("Top Left Corner Color", "b-testimonial"),
  navigationColor: __("Navigation Color", "b-testimonial"),
  navigationBackground: __("Navigation Background", "b-testimonial"),
  navigationHoverColor: __("Navigation Hover Color", "b-testimonial"),
  navigationHoverBackground: __("Navigation Hover Background", "b-testimonial"),
};

class DefaultColorPalette extends Component {
  render() {
    const { setAttributes, template, navColor } = this.props;
    // These saved colours are used nowhere in their design. The values stay stored.
    const unused = { two: ["itemBackgroundColor"], seven: ["quoteColor"], eight: ["reviewTitleColor"], fifteen: ["quoteColor"] };
    const color = Object.fromEntries(Object.entries(this.props.color).filter(([key]) => !(unused[template] || []).includes(key)));

    return (
      <div className="btstmColors">
        <PanelBody title={__("Content Color", "b-testimonial")}>
          {Object.entries(color).map(([property, color]) => (
            <PanelRow>
              <PanelLabel>{LABELS[property] || property}</PanelLabel>
              <BColor label={LABELS[property] || property} value={color} onChange={(color) => this.savePickColor(template, property, color)} />
            </PanelRow>
          ))}
        </PanelBody>
        {navColor && (
          <PanelBody title={__("Navigation Color", "b-testimonial")} initialOpen={false}>
            {Object.entries(navColor).map(([property, color]) => (
              <PanelRow>
                <PanelLabel>{LABELS[property] || property}</PanelLabel>
                <BColor label={LABELS[property] || property} value={color} onChange={(color) => this.saveNavPickColor(property, color)} />
              </PanelRow>
            ))}
          </PanelBody>
        )}
      </div>
    );
  }

  saveNavPickColor(property, newColor) {
    let navColor = { ...this.props.navColor };
    navColor[property] = newColor;
    this.props.setAttributes({ navColor });
  }

  savePickColor(currentTemplate, currentProperty, newColor) {
    let color = { ...this.props.colors };

    Object.entries(color).map(([template, value]) => {
      if (template == currentTemplate) {
        let newObj = Object.assign({}, value, { [currentProperty]: newColor });
        delete color[template];
        this.props.setAttributes({ color: { ...color, [template]: newObj } });
      }
    });
  }
}

export default DefaultColorPalette;
