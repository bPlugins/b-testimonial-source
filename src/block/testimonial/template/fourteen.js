const { Component } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
import { showDash } from "../plain";

class Edit extends Component {
  render() {
    const {
      attributes: { sliderContent, navPosition, template, color: { [template]: {
        quoteColor, testimonialBorderColor, reviewContentColor, personNameColor
      } }, clientId, sectionBackground },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;


    return (
      <div className="testimonial-bg bg">
        <style>
          {`#block-${clientId} .testimonial-bg.bg:before {background: ${sectionBackground}; color: ${quoteColor}}#block-${clientId} .testimonial-bg.bg {border-color: ${testimonialBorderColor}}#block-${clientId} .testimonial .description:after {background: ${sectionBackground}; border-color: ${reviewContentColor}}#block-${clientId} .testimonial .description:before {border-color: ${reviewContentColor}} `}
        </style>
        <div className={"bts-t14 owl-carousel bTestimonial " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div class="testimonial item">
              <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
              <PersonImage
                isSelected={isSelected}
                onChange={img => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
              />
              <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
              {showDash(this.props.attributes, designation) && <span style={{ color: personNameColor }}> - </span>}
              <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />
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
      </div>
    );
  }

}

const SaveV1 = ({ props }) => {
  const {
    attributes: { sliderContent, navPosition, template, color: { [template]: {
      quoteColor, testimonialBorderColor, reviewContentColor, personNameColor
    } }, clientId, sectionBackground },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;


  return (
    <div className="testimonial-bg bg">
      <style>
        {`#block-${clientId} .testimonial-bg.bg:before {background: ${sectionBackground}; color: ${quoteColor}}#block-${clientId} .testimonial-bg.bg {border-color: ${testimonialBorderColor}}#block-${clientId} .testimonial .description:after {background: ${sectionBackground}; border-color: ${reviewContentColor}}#block-${clientId} .testimonial .description:before {border-color: ${reviewContentColor}} `}
      </style>
      <div id="bts14" className={"owl-carousel bTestimonial " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item">
            <ReviewContent value={reviewContent} />
            <PersonImage
              image={personImageUrl}
            />
            <PersonName value={personName} />
            {showDash(props.attributes, designation, true) && <span style={{ color: personNameColor }}> - </span>}
            <Designation value={designation} />
            {props.attributes.markup >= 3 && <Rating value={ratingStar} id="bTestimonialRating" />}
          </div>
        ))}
      </div>
    </div>
  );
}


export default { Edit, SaveV1 };
