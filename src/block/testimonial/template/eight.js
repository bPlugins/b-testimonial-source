const { Component, Fragment } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";

class Edit extends Component {
  state = {};
  render() {
    const {
      attributes: {
        sliderContent,
        template,
        color: {
          [template]: { footerBoxHoverBackground, nameHoverColor, designationHoverColor },
        },
        clientId,
        navPosition,
      },
      onChange,
      isSelected,
    } = this.props;
    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>
          {`#block-${clientId} .bts-t8 .testimonial:hover,#block-${clientId} .bts-t8 .testimonial:hover .testimonial-content {border-color: ${footerBoxHoverBackground};} #block-${clientId} .testimonial .testimonial-content:after {background: ${footerBoxHoverBackground}} #block-${clientId} .testimonial:hover .pic {background: ${footerBoxHoverBackground};}#block-${clientId} .bts-t8 .testimonial:hover h3.title {color: ${nameHoverColor} !important;}#block-${clientId} .bts-t8 .testimonial:hover span.post {color: ${designationHoverColor} !important;}`}
        </style>
        <div className={"bts-t8 owl-carousel bTestimonial " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div class="testimonial item">
              <PersonImage
                isSelected={isSelected}
                onChange={(img) => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
                imageStyle={{ height: "80px" }}
                style={{ position: "absolute" }}
              />
              <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
              <div className="testimonial-content">
                <div className="testimonial-profile">
                  <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
                  <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />
                </div>
                <Rating
                  style={{ marginLeft: "auto" }}
                  value={ratingStar}
                  onChange={(rating) => onChange(index, "ratingStar", rating)}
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
          ))}
        </div>
      </Fragment>
    );
  }
}

export const SaveV1 = ({ props }) => {
  const {
    attributes: {
      sliderContent,
      template,
      color: {
        [template]: {
          footerBoxHoverBackground,
          nameHoverColor,

          designationHoverColor,
        },
      },
      clientId,
      navPosition,
    },
  } = props;
  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>
        {`#block-${clientId} #bts8 .testimonial:hover,#block-${clientId} #bts8 .testimonial:hover .testimonial-content {border-color: ${footerBoxHoverBackground};} #block-${clientId} .testimonial .testimonial-content:after {background: ${footerBoxHoverBackground}} #block-${clientId} .testimonial:hover .pic {background: ${footerBoxHoverBackground};}#block-${clientId} #bts8 .testimonial:hover h3.title {color: ${nameHoverColor} !important;}#block-${clientId} #bts8 .testimonial:hover span.post {color: ${designationHoverColor} !important;}`}
      </style>
      <div id="bts8" className={"owl-carousel bTestimonial " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item">
            <PersonImage image={personImageUrl} imageStyle={{ height: "auto" }} style={{ position: "absolute" }} />
            <ReviewContent value={reviewContent} />
            <div className="testimonial-content">
              <div className="testimonial-profile">
                <PersonName value={personName} />
                <Designation value={designation} />
              </div>
              <Rating value={ratingStar} style={{ marginLeft: "auto" }} id="bTestimonialRating" />
            </div>
          </div>
        ))}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
