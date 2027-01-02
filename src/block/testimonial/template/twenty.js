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
        clientId,
        template,
        color: {
          [template]: { quoteColor, testimonialBackground: TB },
        },
      },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>{`#block-${clientId} .testimonial .description {background: ${TB}}#block-${clientId} .testimonial .description:before,#block-${clientId} .testimonial .description:after {background: ${TB}}#block-${clientId} .testimonial .testimonial-content:after {border-top-color: ${TB}}#block-${clientId} .testimonial .testimonial-profile {border-color: ${TB}}#block-${clientId} .testimonial .title:before {background: ${TB}} `}</style>
        <div className={"bts-t20 bTestimonial owl-carousel " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div class="testimonial item">
              <div className="testimonial-content">
                <div className="description">
                  <Quote size="20" style={{ fill: quoteColor }} className="after" />
                  <Quote size="20" style={{ fill: quoteColor }} className="before" />
                  <ReviewContent className="nothing" value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
                </div>
              </div>
              <div className="testimonial-profile">
                <PersonImage
                  isSelected={isSelected}
                  onChange={(img) => onChange(index, "personImageUrl", img)}
                  image={personImageUrl}
                  style={{ borderColor: TB, position: "relative" }}
                />
                <h3 className="title">
                  <PersonName className="noting" tagName="span" value={personName} onChange={(name) => onChange(index, "personName", name)} />
                  <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />
                </h3>
              </div>
              {/* Blocks inserted from 1.5.2 on show the stars, as the shortcode does. */}
              {this.props.attributes.markup >= 3 && <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />}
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
      clientId,
      template,
      color: {
        [template]: { quoteColor, testimonialBackground: TB },
      },
    },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>{`#block-${clientId} .testimonial .description {background: ${TB}}#block-${clientId} .testimonial .description:before,#block-${clientId} .testimonial .description:after {background: ${TB}}#block-${clientId} .testimonial .testimonial-content:after {border-top-color: ${TB}}#block-${clientId} .testimonial .testimonial-profile {border-color: ${TB}}#block-${clientId} .testimonial .title:before {background: ${TB}} `}</style>
      <div id="bts20" className={"bTestimonial owl-carousel " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item">
            <div className="testimonial-content">
              <div className="description">
                <Quote size="20" style={{ fill: quoteColor }} className="after" />
                <Quote size="20" style={{ fill: quoteColor }} className="before" />
                <ReviewContent className="nothing" value={reviewContent} />
              </div>
            </div>
            <div className="testimonial-profile">
              <PersonImage image={personImageUrl} style={{ borderColor: TB }} />
              <h3 className="title">
                <PersonName className="noting" tagName="span" value={personName} />
                <Designation value={designation} />
              </h3>
            </div>
            {props.attributes.markup >= 3 && <Rating value={ratingStar} id="bTestimonialRating" />}
          </div>
        ))}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
