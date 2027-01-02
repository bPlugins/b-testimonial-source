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
        sectionBackground,
        color: {
          [template]: { testimonialBackground: TB, topLeftCornerColor },
        },
      },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>{`#block-${clientId} .testimonial {background: ${TB}}#block-${clientId} .testimonial:before {border-bottom-color: ${topLeftCornerColor}; border-left-color: ${sectionBackground}}`}</style>
        <div className={"bts-t21 bTestimonial owl-carousel " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div class="testimonial item">
              <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
              <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
              <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />
              {/* Blocks inserted from 1.5.2 on show the stars, as the shortcode does. */}
              {this.props.attributes.markup >= 3 && <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />}
              <PersonImage
                style={{ position: "absolute" }}
                isSelected={isSelected}
                onChange={(img) => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
              />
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
      sectionBackground,
      color: {
        [template]: { testimonialBackground: TB, topLeftCornerColor },
      },
    },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>{`#block-${clientId} .testimonial {background: ${TB}}#block-${clientId} .testimonial:before {border-bottom-color: ${topLeftCornerColor}; border-left-color: ${sectionBackground}}`}</style>
      <div id="bts21" className={"bTestimonial owl-carousel " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item">
            <PersonName value={personName} />
            <ReviewContent value={reviewContent} />
            <Designation value={designation} />
            {props.attributes.markup >= 3 && <Rating value={ratingStar} id="bTestimonialRating" />}
            <PersonImage style={{ position: "absolute" }} image={personImageUrl} />
          </div>
        ))}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
