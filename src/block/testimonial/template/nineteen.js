const { Component, Fragment } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
import { Quote } from "./../../components/icon";

class Edit extends Component {
  render() {
    const {
      attributes: {
        sliderContent,
        navPosition,
        template,
        clientId,
        color: {
          [template]: { designationColor, borderColor: bc, quoteColor },
        },
      },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>{`#block-${clientId} .testimonial {border-left-color: ${bc};} #block-${clientId} .testimonial:before {border-top-color: ${bc}; border-right-color: ${bc}} #block-${clientId} .testimonial:after {border-bottom-color: ${bc}; border-right-color: ${bc}}`}</style>
        <div className={"bts-t19 bTestimonial owl-carousel " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div class="testimonial item">
              <PersonImage
                isSelected={isSelected}
                onChange={(img) => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
                style={{ position: "absolute", borderRadius: "2px", overflow: "hidden" }}
              />
              <div className="testimonial-content">
                <div class="description">
                  <Quote size="30" style={{ fill: quoteColor }} />
                  <ReviewContent
                    className="noClass"
                    value={reviewContent}
                    onChange={(c) => onChange(index, "reviewContent", c)}
                  />
                </div>
                <h3 className="testimonial-title">
                  <PersonName
                    tagName="span"
                    value={personName}
                    onChange={(name) => onChange(index, "personName", name)}
                  />
                  <Designation
                    tagName="small"
                    style={{ color: designationColor }}
                    value={designation}
                    onChange={(post) => onChange(index, "designation", post)}
                  />
                  <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />
                </h3>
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

const SaveV1 = ({ props }) => {
  const {
    attributes: {
      sliderContent,
      navPosition,
      template,
      clientId,
      color: {
        [template]: { designationColor, borderColor, quoteColor },
      },
    },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>{`#block-${clientId} .testimonial {border-left-color: ${borderColor};} #block-${clientId} .testimonial:before {border-top-color: ${borderColor}; border-right-color: ${borderColor}} #block-${clientId} .testimonial:after {border-bottom-color: ${borderColor}; border-right-color: ${borderColor}}`}</style>
      <div id="bts19" className={"bTestimonial owl-carousel " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }) => (
          <div class="testimonial item">
            <PersonImage
              image={personImageUrl}
              style={{ position: "absolute", borderRadius: "2px", overflow: "hidden" }}
            />
            <div className="testimonial-content">
              <div class="description">
                <Quote size="30" style={{ fill: quoteColor }} />
                <ReviewContent className="noClass" value={reviewContent} />
              </div>
              <h3 className="testimonial-title">
                <PersonName tagName="span" value={personName} />
                <Designation tagName="small" style={{ color: designationColor }} value={designation} />
                <Rating value={ratingStar} id="bTestimonialRating" />
              </h3>
            </div>
          </div>
        ))}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
