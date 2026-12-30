const { FontSizePicker, RangeControl } = wp.components;
import { __ } from "@wordpress/i18n";
const BFontSizePicker = (props) => {
  const { fontSize, fallback, onChange, withSlider, value } = props;
  return (
    <FontSizePicker
      // fontSizes={ fontSize || [
      //     {
      //         name: __( 'Small' ),
      //         slug: 'small',
      //         size: 12,
      //     },
      //     {
      //         name: __( 'Big' ),
      //         slug: 'big',
      //         size: 26,
      //     },
      // ] }
      // disableCustomFontSizes={true}

      value={value || 17}
      withSlider={withSlider || true}
      fallbackFontSize={fallback || 16}
      onChange={(newFontSize) => onChange(newFontSize)}
    />
  );
};

export default BFontSizePicker;
