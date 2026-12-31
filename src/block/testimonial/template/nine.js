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
          [template]: { topBottomBorderColor },
        },
      },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <div className={"bts-t9 owl-carousel bTestimonial " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item" style={{ borderColor: topBottomBorderColor }}>
            <PersonImage
              isSelected={isSelected}
              onChange={(img) => onChange(index, "personImageUrl", img)}
              image={personImageUrl}
            />
            <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
            <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />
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
    );
  }
}

const SaveV1 = ({ props }) => {
  const {
    attributes: {
      sliderContent,
      navPosition,
      template,
      color: {
        [template]: { topBottomBorderColor },
      },
    },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <div id="bts9" className={"owl-carousel bTestimonial " + navPosition}>
      {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }) => (
        <div class="testimonial item" style={{ borderColor: topBottomBorderColor }}>
          <PersonImage image={personImageUrl} />
          <PersonName value={personName} />
          <Designation value={designation} />
          <ReviewContent value={reviewContent} />
        </div>
      ))}
    </div>
  );
};

export default { Edit, SaveV1 };
