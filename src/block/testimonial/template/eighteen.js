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
          [template]: { designationColor, testimonialBackground, quoteColor },
        },
      },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>
          {`#block-${clientId} .testimonial {background: ${testimonialBackground};} #block-${clientId} .testimonial .pic {border-color: ${testimonialBackground}}`}
        </style>
        <div className={"bts-t18 bTestimonial owl-carousel " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div class="testimonial item">
              <PersonImage
                isSelected={isSelected}
                onChange={(img) => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
                imageClass="img-responsive"
                style={{ position: "absolute" }}
                imageStyle={{ objectFit: "cover", height: "100%" }}
              />
              <div className="testimonial-title">
                <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
                <Designation
                  tagName="small"
                  style={{ color: designationColor }}
                  value={designation}
                  onChange={(post) => onChange(index, "designation", post)}
                />
                <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />
              </div>
              <div className="description">
                <Quote size="20" style={{ fill: quoteColor }} />
                <ReviewContent
                  parentClass="nothing"
                  value={reviewContent}
                  onChange={(c) => onChange(index, "reviewContent", c)}
                />
                <Quote size="20" style={{ fill: quoteColor, transform: "rotate(180deg)" }} />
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
        [template]: { designationColor, testimonialBackground, quoteColor },
      },
    },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>
        {`#block-${clientId} .testimonial {background: ${testimonialBackground};} #block-${clientId} .testimonial .pic {border-color: ${testimonialBackground}}`}
      </style>
      <div id="bts18" className={"bTestimonial owl-carousel " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item">
            <PersonImage
              image={personImageUrl}
              imageClass="img-responsive"
              style={{ position: "absolute" }}
              imageStyle={{ objectFit: "cover", height: "100%" }}
            />
            <div className="testimonial-title">
              <PersonName value={personName} />
              <Designation tagName="small" style={{ color: designationColor }} value={designation} />
              <Rating value={ratingStar} id="bTestimonialRating" />
            </div>
            <div className="description">
              <Quote size="20" style={{ fill: quoteColor }} />
              <ReviewContent parentClass="nothing" value={reviewContent} />
              <Quote size="20" style={{ fill: quoteColor, transform: "rotate(180deg)" }} />
            </div>
          </div>
        ))}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
