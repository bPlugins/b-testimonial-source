const { Component, Fragment } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
class Edit extends Component {
  render() {
    const {
      attributes: {
        sliderContent,
        navPosition,
        template,
        clientId,
        color: {
          [template]: { itemBackgroundColor, itemTopBoxBackgroundColor },
        },
        hideDesignation,
        hideRating,
      },
      onChange,
      isSelected,
      setAttributes,
    } = this.props;
    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;
    return (
      <Fragment>
        <style>{`#block-${clientId} .item .bts3-top-background {background: ${itemTopBoxBackgroundColor}} #block-${clientId} .item {background: ${itemBackgroundColor}}`} </style>
        <div className={"bts-t3 bTestimonial owl-carousel " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div class="testimonial item">
              <div class="bts3-top-background"></div>
              <PersonImage isSelected={isSelected} onChange={(img) => onChange(index, "personImageUrl", img)} image={personImageUrl} className="pic client-image" />
              <div className="client-info">
                <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} setAttributes={setAttributes} />
                {!hideRating && <Rating ulStyle={{ margin: "0 auto" }} value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />}
                {!hideDesignation && <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />}
              </div>
              <div class="testimonial-text description">
                <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
              </div>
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

const SaveV1 = (props) => {
  const {
    attributes: {
      sliderContent,
      navPosition,
      template,
      clientId,
      color: {
        [template]: { itemBackgroundColor, itemTopBoxBackgroundColor },
      },
      hideDesignation,
      hideRating,
    },
  } = props.props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>{`#block-${clientId} .item .bts3-top-background {background: ${itemTopBoxBackgroundColor}} #block-${clientId} .item {background: ${itemBackgroundColor}}`} </style>
      <div id="bts3" className={"bTestimonial owl-carousel " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }) => (
          <div class="testimonial item">
            <div class="bts3-top-background"></div>
            <PersonImage className="pic client-image" image={personImageUrl} />
            <div className="client-info">
              <PersonName value={personName} />
              {!hideRating && <Rating value={ratingStar} id="bTestimonialRating" />}
              {!hideDesignation && <Designation value={designation} />}
            </div>
            <div class="testimonial-text description">
              <ReviewContent value={reviewContent} />
            </div>
          </div>
        ))}
      </div>
    </Fragment>
  );
};
export default { Edit, SaveV1 };
