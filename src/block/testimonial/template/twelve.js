const { Component, Fragment } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
import { displayImage } from "../placeholder";
import ImageUpload from "./child/imageUpload";

class Edit extends Component {
  render() {
    const {
      attributes: { sliderContent, navPosition, template,
        color: {
          [template]: { testimonialBackground, personNameColor, designationColor },
        },
        nameFontSize,
        designationFontSize,
        clientId },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>{`#block-${clientId} .testimonial {background: ${testimonialBackground}} #block-${clientId} .testimonial-title{color: ${personNameColor} !important; font-size: ${nameFontSize}px !important} #block-${clientId} .testimonial-title small {color: ${designationColor} !important; font-size: ${designationFontSize}px !important}`}</style>
      <div className={"bts-t12 bTestimonial owl-carousel " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div class="testimonial item">
            <div className="pic" style={{ position: 'relative' }}>
              <img style={{ objectFit: "cover", height: "100px" }} src={displayImage(personImageUrl)} />
              <ImageUpload
                isSelected={isSelected}
                onChange={(newImage) => onChange(index, "personImageUrl", newImage)}
              />
              <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />
            </div>
            <div className="testimonial-review">
              <h4 className="testimonial-title">
                <PersonName
                  value={personName}
                  tagName="span"
                  onChange={(name) => onChange(index, "personName", name)}
                />
                <Designation
                  tagName="small"
                  value={designation}
                  onChange={(post) => onChange(index, "designation", post)}
                />
              </h4>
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

const SaveV1 = ({props}) => {
  const {
    attributes: { sliderContent, navPosition, template,
      color: {
        [template]: { testimonialBackground, personNameColor, designationColor },
      },
      nameFontSize,
      designationFontSize,
      clientId },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>{`#block-${clientId} .testimonial {background: ${testimonialBackground}} #block-${clientId} .testimonial-title{color: ${personNameColor} !important; font-size: ${nameFontSize}px !important} #block-${clientId} .testimonial-title small {color: ${designationColor} !important; font-size: ${designationFontSize}px !important}`}</style>
    <div id="bts12" className={"bTestimonial owl-carousel " + navPosition}>
      {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
        <div class="testimonial item">
          <div className="pic" style={{ position: 'relative' }}>
            <img style={{ objectFit: "cover", height: "100px" }} src={personImageUrl} />
            <Rating value={ratingStar} id="bTestimonialRating"  />
          </div>
          <div className="testimonial-review">
            <h4 className="testimonial-title">
              <PersonName
                value={personName}
                tagName="span"
              />
              <Designation
                tagName="small"
                value={designation}
              />
            </h4>
            <ReviewContent value={reviewContent} />
          </div>
        </div>
      ))}
    </div>
    </Fragment>
  );
}
 

export default { Edit, SaveV1 };
