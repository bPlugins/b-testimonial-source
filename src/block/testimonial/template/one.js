const { Component } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
import RemoveButton from "./../../components/RemoveButton";

class Edit extends Component {
  render() {
    const {
      attributes: { sliderContent, navPosition, hideDesignation, hideRating },
      onChange,
      isSelected,
      setAttributes,
      clientId,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <div className={"bts-t1 owl-carousel bTestimonial " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item" key={index}>
            <PersonImage isSelected={isSelected} onChange={(img) => onChange(index, "personImageUrl", img)} image={personImageUrl} />
            <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
            {!hideDesignation && <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />}
            {!hideRating && <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />}
            <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
            <RemoveButton
              index={index}
              array={sliderContent}
              onRemove={(newArray) => {
                setAttributes({ sliderContent: newArray });
              }}
            />
          </div>
        ))}
      </div>
    );
  }
}

const SaveV1 = (props) => {
  const {
    attributes: { sliderContent, navPosition, hideDesignation, hideRating },
  } = props.props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <div id="bts1" className={"bTestimonial owl-carousel " + navPosition}>
      {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }) => (
        <div class="testimonial item">
          <PersonImage image={personImageUrl} />
          <PersonName value={personName} />
          {!hideDesignation && <Designation value={designation} />}
          {!hideRating && <Rating value={ratingStar} id="bTestimonialRating" />}
          <ReviewContent value={reviewContent} />
        </div>
      ))}
    </div>
  );
};

export default {
  Edit,
  SaveV1,
};
