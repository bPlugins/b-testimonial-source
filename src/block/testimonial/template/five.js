const { Component } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
class Edit extends Component {
  state = {};
  render() {
    const {
      attributes: {
        sliderContent,
        navPosition,
        sectionBackground,
        template,
        color: {
          [template]: { imageBorderColor, testimonialBorderColor },
        },
        hideDesignation,
        hideRating,
      },
      onChange,
      isSelected,
    } = this.props;

    const {
      PersonName,
      Designation,
      ReviewContent,
      PersonImage,
      Rating,
      RemoveButton,
    } = componentForEdit;

    return (
      <div className={"bts-t5 owl-carousel bTestimonial " + navPosition}>
        {sliderContent.map(
          (
            {
              personImageUrl,
              personName,
              designation,
              reviewContent,
              ratingStar,
            },
            index,
          ) => (
            <div
              class="testimonial item"
              style={{ borderColor: testimonialBorderColor }}>
              <PersonImage
                isSelected={isSelected}
                onChange={(img) => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
                style={{ borderColor: imageBorderColor }}
              />
              <ReviewContent
                value={reviewContent}
                onChange={(c) => onChange(index, "reviewContent", c)}
              />
              {!hideRating && (
                <Rating
                  value={ratingStar}
                  onChange={(rating) => onChange(index, "ratingStar", rating)}
                  ulStyle={{}}
                />
              )}

              <h3
                className="title"
                style={{
                  background: sectionBackground,
                  borderColor: testimonialBorderColor,
                }}>
                <PersonName
                  className="noClass"
                  tagName="span"
                  value={personName}
                  onChange={(name) => onChange(index, "personName", name)}
                />
                {!hideDesignation && " - "}
                {!hideDesignation && (
                  <Designation
                    value={designation}
                    onChange={(post) => onChange(index, "designation", post)}
                  />
                )}
              </h3>
              <RemoveButton
                index={index}
                array={sliderContent}
                onRemove={(newArray) => {
                  this.props.setAttributes({ sliderContent: newArray });
                }}
              />
            </div>
          ),
        )}
      </div>
    );
  }
}

const SaveV1 = (props) => {
  const {
    attributes: {
      sliderContent,
      navPosition,
      sectionBackground,
      template,
      color: {
        [template]: { imageBorderColor, testimonialBorderColor },
      },
      hideRating,
      hideDesignation,
    },
  } = props.props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } =
    componentForSave;

  return (
    <div id="bts5" className={"bTestimonial owl-carousel " + navPosition}>
      {sliderContent.map(
        ({
          personImageUrl,
          personName,
          designation,
          reviewContent,
          ratingStar,
        }) => (
          <div
            class="testimonial item"
            style={{ borderColor: testimonialBorderColor }}>
            <PersonImage
              image={personImageUrl}
              style={{ borderColor: imageBorderColor }}
            />
            <ReviewContent value={reviewContent} />
            {!hideRating && (
              <Rating value={ratingStar} id="bTestimonialRating" />
            )}
            <h3
              className="title"
              style={{
                background: sectionBackground,
                borderColor: testimonialBorderColor,
              }}>
              <PersonName
                className="noClass"
                tagName="span"
                value={personName}
              />
              {!hideDesignation && " - "}
              {!hideDesignation && <Designation value={designation} />}
            </h3>
          </div>
        ),
      )}
    </div>
  );
};

export default { Edit, SaveV1 };
