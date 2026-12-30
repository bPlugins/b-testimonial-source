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

class DefaultColorPalette extends Component {
  render() {
    const { color, setAttributes, template, navColor } = this.props;

    return (
      <div className="bcolor">
        <PanelBody title="Content Color">
          {Object.entries(color).map(([property, color]) => (
            <PanelRow>
              <PanelLabel>{property.split(/(?=[A-Z])/).map((word) => word[0].toUpperCase() + word.slice(1) + " ")}</PanelLabel>
              <BColor value={color} onChange={(color) => this.savePickColor(template, property, color)} />
            </PanelRow>
          ))}
        </PanelBody>
        <PanelBody title="Navigation Color" initialOpen={false}>
          {Object.entries(navColor).map(([property, color]) => (
            <PanelRow>
              <PanelLabel>{property.split(/(?=[A-Z])/).map((word) => word[0].toUpperCase() + word.slice(1) + " ")}</PanelLabel>
              <BColor value={color} onChange={(color) => this.saveNavPickColor(property, color)} />
            </PanelRow>
          ))}
        </PanelBody>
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
