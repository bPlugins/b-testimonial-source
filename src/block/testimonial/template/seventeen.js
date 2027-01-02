const { Component, Fragment } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
import { Quote } from "./../../components/icon";

class Edit extends Component {
  render() {
    const {
      attributes: {
        sliderContent,
        navPosition,
        template,
        clientId,
        designationFontSize,
        color: {
          [template]: { middleLineColor, quoteColor, designationColor },
        },
      },
      onChange,
      isSelected,
    } = this.props;
    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>{`#block-${clientId} .testimonial {border-top-color: ${middleLineColor}}#block-${clientId} .testimonial h3 small {color: ${designationColor} !important; font-size: ${designationFontSize}px !important}`}</style>
        <div className={"bts-t17 bTestimonial owl-carousel " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div class="testimonial item">
              <PersonImage
                isSelected={isSelected}
                onChange={(img) => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
                style={{ position: "absolute", borderColor: middleLineColor }}
                imageStyle={{ height: "100%", objectFit: "cover" }}
              />
              <Quote size="80" style={{ fill: quoteColor }} />
              <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
              <h3 className="testimonial-title">
                <PersonName
                  tagName="span"
                  value={personName}
                  onChange={(name) => onChange(index, "personName", name)}
                />
                <Designation
                  tagName="small"
                  value={designation}
                  onChange={(post) => onChange(index, "designation", post)}
                />
              </h3>
              {/* Blocks inserted from 1.5.2 on show the stars, as the shortcode does. */}
              {this.props.attributes.markup >= 3 && <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />}
              <RemoveButton
                index={index}
                array={sliderContent}
                onRemove={(newArray) => {
                  this.props.setAttributes({ sliderContent: newArray });
                }}
              />
            </div>
          ))}
        </div>
      </Fragment>
    );
  }
}

const SaveV1 = ({ props }) => {
  const {
    attributes: {
      sliderContent,
      navPosition,
      template,
      clientId,
      designationFontSize,
      color: {
        [template]: { middleLineColor, quoteColor, designationColor },
      },
    },
  } = props;
  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>{`#block-${clientId} .testimonial {border-top-color: ${middleLineColor}}#block-${clientId} .testimonial h3 small {color: ${designationColor} !important; font-size: ${designationFontSize}px !important}`}</style>
      <div id="bts17" className={"bTestimonial owl-carousel " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item">
            <PersonImage
              image={personImageUrl}
              style={{ position: "absolute", borderColor: middleLineColor }}
              imageStyle={{ height: "100%", objectFit: "cover" }}
            />
            <Quote size="80" style={{ fill: quoteColor }} />
            <ReviewContent value={reviewContent} />
            <h3 className="testimonial-title">
              <PersonName tagName="span" value={personName} />
              <Designation tagName="small" value={designation} />
            </h3>
            {props.attributes.markup >= 3 && <Rating value={ratingStar} id="bTestimonialRating" />}
          </div>
        ))}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
