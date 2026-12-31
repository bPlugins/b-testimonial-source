import { __, sprintf } from "@wordpress/i18n";
const { RichText } = wp.blockEditor;
const { Button } = wp.components;
import ImageUpload from "./imageUpload";
import { displayImage } from "../../placeholder";
import RemoveButton from "../../../components/RemoveButton";

//PersonName Component
const PersonName = (props) => {
  const { value, style, onChange, tagName, className } = props;
  return (
    <RichText
      style={style || {}}
      placeholder={__("Person Name", "b-testimonial")}
      className={className || "title"}
      value={value}
      tagName={tagName || "h3"}
      onChange={(name) => onChange(name)}
    />
  );
};

//PersonName Component
const ReviewTitle = (props) => {
  const { value, style, onChange, tagName, className } = props;
  return (
    <RichText
      style={style || {}}
      placeholder={__("Title", "b-testimonial")}
      className={className || "reviewtitle"}
      value={value}
      tagName={tagName || "h3"}
      onChange={(title) => onChange(title)}
    />
  );
};

//Designation Component
const Designation = (props) => {
  const { value, style, onChange, className, tagName } = props;
  return (
    <RichText
      style={style}
      placeholder={__("Designation", "b-testimonial")}
      className={className || "post"}
      value={value}
      tagName={tagName || "span"}
      onChange={(designation) => onChange(designation)}
    />
  );
};

//Person Image Component
const PersonImage = (props) => {
  const { isSelected, onChange, image, style, className, imageStyle, imageClass } = props;
  return (
    <div className={className || "pic"} style={style || { position: "relative" }}>
      <img className={imageClass} style={imageStyle || { objectFit: "cover", height: "100px" }} src={displayImage(image)} />
      <ImageUpload isSelected={isSelected} onChange={(newImage) => onChange(newImage)} />
    </div>
  );
};

// ReviewContent Component
const ReviewContent = (props) => {
  const { value, style, onChange, parentClass, parentStyle } = props;
  return (
    <div className={parentClass || "description"} style={parentStyle || {}}>
      <RichText
        style={style}
        placeholder={__("Review content will go here", "b-testimonial")}
        value={value}
        tagName="p"
        key="editable"
        onChange={(newContent) => onChange(newContent)}
      />
    </div>
  );
};

/**
 * One star for the editor preview.
 *
 * The frontend pulls these from the SVG sprite printed in wp_footer; the editor has no
 * such sprite, so the path is inlined. Both are the same shape and both take their
 * colour from CSS, so the preview matches what visitors see.
 */
const StarIcon = ({ filled }) => (
  <svg className="icon" viewBox="0 0 512 480" width="18" height="18" aria-hidden="true" focusable="false" style={{ verticalAlign: "middle", margin: "0 2px" }}>
    <path
      d="M256 36 322 170 470 191 363 295 388 443 256 373 124 443 149 295 42 191 190 170Z"
      fill={filled ? "currentColor" : "none"}
      stroke="currentColor"
      strokeWidth={filled ? 44 : 34}
      strokeLinejoin="round"
    />
  </svg>
);

//Rating Component
const Rating = (props) => {
  const { value, className, onChange, ulStyle, style } = props;
  // translators: %d: number of stars.
  const label = (count) => sprintf(__("%d star", "b-testimonial"), count);
  function star(value) {
    let rating = [];
    for (let i = 1; i <= 5; i++) {
      if (i <= value) {
        rating.push(
          <Button className="bts-star-button" onClick={() => onChange(i)} label={label(i)}>
            <span className="gs-Star-Solid">
              <StarIcon filled />
            </span>
          </Button>
        );
      } else {
        rating.push(
          <Button className="bts-star-button" onClick={() => onChange(i)} label={label(i)}>
            <span className="gs-Star-Empty">
              <StarIcon />
            </span>
          </Button>
        );
      }
    }
    return rating;
  }

  return (
    <div className={"btstm-rating " + (className || "testimonial-rating")} style={style}>
      <ul style={ulStyle || { margin: 0, padding: 0 }}>{star(value)}</ul>
    </div>
  );
};

export default {
  ReviewTitle,
  PersonName,
  Designation,
  ReviewContent,
  PersonImage,
  Rating,
  RemoveButton,
};
