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
        template,
        color: {
          [template]: { reviewContentColor, borderBottomColor, boxShadowColor },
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

    const contentStyle = {
      color: reviewContentColor,
      borderColor: borderBottomColor,
      boxShadow: "0 7px rgba(0, 0, 0, 0.1), 0 5px " + boxShadowColor,
    };
    const picStyle = {
      borderColor: borderBottomColor,
      boxShadow: "0 7px rgba(0, 0, 0, 0.1), 0 5px " + boxShadowColor,
      position: "relative",
    };

    return (
      <div className={"bts-t4 owl-carousel bTestimonial " + navPosition}>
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
            <div class="testimonial item">
              <PersonImage
                isSelected={isSelected}
                onChange={(img) => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
                style={picStyle}
              />
              <div className="description" style={contentStyle}>
                <ReviewContent
                  parentClass="noClass"
                  value={reviewContent}
                  onChange={(c) => onChange(index, "reviewContent", c)}
                />
                {!hideRating && (
                  <Rating
                    value={ratingStar}
                    onChange={(rating) => onChange(index, "ratingStar", rating)}
                  />
                )}
              </div>
              <PersonName
                value={personName}
                onChange={(name) => onChange(index, "personName", name)}
              />
              {!hideDesignation && (
                <Designation
                  value={designation}
                  onChange={(post) => onChange(index, "designation", post)}
                />
              )}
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
      template,
      color: {
        [template]: { reviewContentColor, borderBottomColor, boxShadowColor },
      },
      hideDesignation,
      hideRating,
    },
  } = props.props;

  const contentStyle = {
    color: reviewContentColor,
    borderColor: borderBottomColor,
    boxShadow: "0 7px rgba(0, 0, 0, 0.1), 0 5px " + boxShadowColor,
  };
  const picStyle = {
    borderColor: borderBottomColor,
    boxShadow: "0 7px rgba(0, 0, 0, 0.1), 0 5px " + boxShadowColor,
    position: "relative",
  };
  const { PersonName, Designation, ReviewContent, PersonImage, Rating } =
    componentForSave;

  return (
    <div id="bts4" className={"bTestimonial owl-carousel " + navPosition}>
      {sliderContent.map(
        ({
          personImageUrl,
          personName,
          designation,
          reviewContent,
          ratingStar,
        }) => (
          <div class="testimonial item">
            <PersonImage image={personImageUrl} style={picStyle} />
            <div className="description" style={contentStyle}>
              <ReviewContent parentClass="noClass" value={reviewContent} />
              {!hideRating && (
                <Rating id="bTestimonialRating" value={ratingStar} />
              )}
            </div>
            <PersonName value={personName} />
            {!hideDesignation && <Designation value={designation} />}
          </div>
        ),
      )}
    </div>
  );
};

export default { Edit, SaveV1 };
