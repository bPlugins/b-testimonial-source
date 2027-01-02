const { Component, Fragment } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";

class Edit extends Component {
  render() {
    const {
      attributes: {
        sliderContent,
        navPosition,
        clientId,
        template,
        color: {
          [template]: { imageStandColor },
        },
      },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>
          {`#block-${clientId} .testimonial:after {border-bottom-color: ${imageStandColor}}#block-${clientId} .testimonial {border-left-color: ${imageStandColor}}#block-${clientId} .testimonial .pic {border-color: ${imageStandColor}}`}{" "}
        </style>
        <div className={"bts-t16 owl-carousel bTestimonial " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div class="testimonial item">
              <PersonImage
                isSelected={isSelected}
                onChange={(img) => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
                style={{ position: "absolute" }}
              />
              <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
              <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />
              {/* Blocks inserted from 1.5.2 on show the stars, as the shortcode does. */}
              {this.props.attributes.markup >= 3 && <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />}
              <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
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
      clientId,
      template,
      color: {
        [template]: { imageStandColor },
      },
    },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>
        {`#block-${clientId} .testimonial:after {border-bottom-color: ${imageStandColor}}#block-${clientId} .testimonial {border-left-color: ${imageStandColor}}#block-${clientId} .testimonial .pic {border-color: ${imageStandColor}}`}{" "}
      </style>
      <div id="bts16" className={"owl-carousel bTestimonial " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item">
            <PersonImage image={personImageUrl} style={{ position: "absolute" }} />
            <PersonName value={personName} />
            <Designation value={designation} />
            {props.attributes.markup >= 3 && <Rating value={ratingStar} id="bTestimonialRating" />}
            <ReviewContent value={reviewContent} />
          </div>
        ))}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
