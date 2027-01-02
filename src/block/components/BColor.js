import { __ } from "@wordpress/i18n";
const { useState } = wp.element;
const { Button } = wp.components;

const { Dropdown, ColorPicker } = wp.components;

export const BColor = (props) => {
  const { value, defaultColor, onChange, label, className, disableAlpha } = props;
  const [state, setState] = useState(value);
  return (
    <Dropdown
      popoverProps={{ placement: "left-start", shift: true }}
      renderToggle={({ isOpen, onToggle }) => {
        return (
          <div style={{ display: "flex" }}>
            <div className="btstmColorButtonContainer">
              <button
                type="button"
                className="btstmColorButton"
                aria-label={label}
                onClick={onToggle}
                aria-expanded={isOpen}
                style={value ? { backgroundColor: value } : { backgroundColor: "transparent" }}
              />
            </div>
            {defaultColor && defaultColor != state && (
              <Button
                icon="image-rotate"
                label={__("Reset", "b-testimonial")}
                onClick={() => {
                  onChange(defaultColor);
                  setState(defaultColor);
                }}
              />
            )}
          </div>
        );
      }}
      renderContent={() => (
        <ColorPicker
          color={value || ""}
          onChangeComplete={(c) => {
            onChange(`rgba(${c.rgb.r}, ${c.rgb.g}, ${c.rgb.b}, ${c.rgb.a})`);
            setState(c.hex);
          }}
          disableAlpha={disableAlpha ? disableAlpha : false}
        />
      )}
    />
  );
};
