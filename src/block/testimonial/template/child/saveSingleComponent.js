const { RichText } = wp.blockEditor;
const { Button } = wp.components;
const PersonName = ({ value, style, className, tagName }) => {
  return (
    <span>
      <RichText.Content style={style || {}} className={className || "title"} value={value || ""} tagName={tagName || "h3"} />
    </span>
  );
};

//PersonName Component
const ReviewTitle = (props) => {
  const { value, style, onChange, tagName, className } = props;
  return <RichText.Content style={style || {}} className={className || "reviewtitle"} value={value} tagName={tagName || "h3"} />;
};

const Designation = ({ value, style, className, tagName }) => {
  return (
    <span>
      <RichText.Content style={style || {}} className={className || "post"} value={value || ""} tagName={tagName || "span"} />
    </span>
  );
};

const ReviewContent = (props) => {
  const { value, style, parentClass, className } = props;
  return (
    <div className={parentClass || "description"}>
      <RichText.Content style={style} value={value} tagName="p" className={className} />
    </div>
  );
};

const PersonImage = (props) => {
  const { image, style, className, imageStyle, imageClass } = props;
  return (
    <div className={className || "pic"} style={style || { position: "relative" }}>
      <img className={imageClass} style={imageStyle || { objectFit: "cover", height: "100px" }} src={image} />
    </div>
  );
};

//Rating Compoent
const Rating = (props) => {
  const { value, className, ulStyle, id, style } = props;
  function star(value) {
    let rating = [];
    for (let i = 1; i <= 5; i++) {
      if (i <= value) {
        rating.push(
          <li>
            <span class="dashicons dashicons-star-filled"></span>
          </li>
        );
      } else {
        rating.push(
          <li>
            <span class="dashicons dashicons-star-empty"></span>
          </li>
        );
      }
    }
    return rating;
  }

  // console.log("star", star(value));
  return (
    <div className={className || "testimonial-rating"} style={style} id={id}>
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
};
