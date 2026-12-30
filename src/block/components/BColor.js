const { __ } = wp.i18n;
const { useState } = wp.element;
const { Button } = wp.components;

const { Dropdown, ColorPicker } = wp.components;

export const BColor = (props) => {
  const { value, defaultColor, onChange, className, disableAlpha } = props;
  const [state, setState] = useState(value);
  return (
    <Dropdown
      position="top center"
      renderToggle={({ isOpen, onToggle }) => {
        return (
          <div style={{ display: "flex" }}>
            <div className="BColorButtonContainer">
              <button
                className="BColorButton"
                onClick={onToggle}
                aria-expanded={isOpen}
                style={value ? { backgroundColor: value } : { backgroundColor: "transparent" }}
              />
            </div>
            {defaultColor && defaultColor != state && (
              <Button
                icon="image-rotate"
                label="Full Width"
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
