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
        color: {
          [template]: { personNameColor, testimonialBackground, testimonialRightAndBottomBg },
        },
        clientId,
      },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, ReviewTitle, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>{`#block-${clientId} .testimonial:before {background: ${testimonialRightAndBottomBg}}`}</style>
        <div className={"bts-t15 bTestimonial owl-carousel " + navPosition}>
          {sliderContent.map(
            ({ personImageUrl, personName, designation, reviewContent, ratingStar, reviewTitle }, index) => (
              <div class="testimonial item" style={{ background: testimonialBackground }}>
                <ReviewTitle value={reviewTitle} onChange={(c) => onChange(index, "reviewTitle", c)} />
                <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
                <div className="testimonial-content">
                  <PersonImage
                    isSelected={isSelected}
                    onChange={(img) => onChange(index, "personImageUrl", img)}
                    image={personImageUrl}
                  />
                  <div className="content">
                    <PersonName
                      tagName="h4"
                      className="name"
                      style={{ color: personNameColor }}
                      value={personName}
                      onChange={(name) => onChange(index, "personName", name)}
                    />
                    <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />
                    <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />
                  </div>
                </div>
                <RemoveButton
                  index={index}
                  array={sliderContent}
                  onRemove={(newArray) => {
                    this.props.setAttributes({ sliderContent: newArray });
                  }}
                />
              </div>
            )
          )}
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
      color: {
        [template]: { personNameColor, testimonialBackground, testimonialRightAndBottomBg },
      },
      clientId,
    },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, ReviewTitle, Rating } = componentForSave;

  return (
    <Fragment>
      <style>{`#block-${clientId} .testimonial:before {background: ${testimonialRightAndBottomBg}}`}</style>
      <div id="bts15" className={"bTestimonial owl-carousel " + navPosition}>
        {sliderContent.map(
          ({ personImageUrl, personName, designation, reviewContent, ratingStar, reviewTitle }, index) => (
            <div class="testimonial item" style={{ background: testimonialBackground }}>
              <ReviewTitle value={reviewTitle} />
              <ReviewContent value={reviewContent} />
              <div className="testimonial-content">
                <PersonImage image={personImageUrl} />
                <div className="content">
                  <PersonName tagName="h4" className="name" style={{ color: personNameColor }} value={personName} />
                  <Designation value={designation} />
                  <Rating id="bTestimonialRating" value={ratingStar} />
                </div>
              </div>
            </div>
          )
        )}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
