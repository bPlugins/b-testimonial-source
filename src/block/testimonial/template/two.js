const { Component } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
class Edit extends Component {
  render() {
    const {
      attributes: {
        sliderContent,
        navPosition,
        template,
        color: {
          [template]: { designationColor },
        },
        hideDesignation,
        hideRating,
      },
      onChange,
      isSelected,
    } = this.props;
    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;
    return (
      <div className={"bts-t2 bTestimonial owl-carousel " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item">
            <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
            <div className="footer">
              <div className="left">
                <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
                {!hideDesignation && <Designation style={{ color: designationColor }} value={designation} onChange={(post) => onChange(index, "designation", post)} tagName="h4" />}
                {!hideRating && <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />}
              </div>
              <div className="right">
                <PersonImage
                  isSelected={isSelected}
                  onChange={(img) => onChange(index, "personImageUrl", img)}
                  image={personImageUrl}
                  imageStyle={{ obejctFit: "cover", height: "100%" }}
                />
              </div>
              <RemoveButton
                index={index}
                array={sliderContent}
                onRemove={(newArray) => {
                  this.props.setAttributes({ sliderContent: newArray });
                }}
              />
            </div>
          </div>
        ))}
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
        [template]: { designationColor },
      },
      hideDesignation,
      hideRating,
    },
  } = props.props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <div id="bts2" className={"bTestimonial owl-carousel " + navPosition}>
      {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }) => (
        <div class="testimonial item">
          <ReviewContent value={reviewContent} />
          <div className="footer">
            <div className="left">
              <PersonName value={personName} />
              {!hideDesignation && <Designation style={{ color: designationColor }} value={designation} />}
              {!hideRating && <Rating value={ratingStar} />}
            </div>
            <div className="right">
              <PersonImage image={personImageUrl} imageStyle={{ obejctFit: "cover", height: "100%" }} />
            </div>
          </div>
        </div>
      ))}
    </div>
  );
};

export default {
  Edit,
  SaveV1,
};
