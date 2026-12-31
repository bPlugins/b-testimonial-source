const { Component, Fragment } = wp.element;
import { Quote } from "../../components/icon";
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
          [template]: { contentBoxColor },
        },
      },
      onChange,
      isSelected,
      clientId,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>
          {`#block-${clientId} .testimonial {background: ${contentBoxColor}}#block-${clientId} .testimonial:before,#block-${clientId} .testimonial:after {border-top: 40px solid ${contentBoxColor}}`}
        </style>
        <div className={"bts-t7 owl-carousel bTestimonial " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div className="testimonial item">
              {this.props.attributes.markup >= 2 ? <span className="icon"><Quote size="80" style={{ fill: "currentColor" }} /></span> : <span className="icon fa fa-quote-left"></span>}
              <div className="description">
                <ReviewContent
                  parentClass="noClass"
                  value={reviewContent}
                  onChange={(c) => onChange(index, "reviewContent", c)}
                />
                <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />
              </div>
              <div className="testimonial-content">
                <PersonImage
                  isSelected={isSelected}
                  onChange={(img) => onChange(index, "personImageUrl", img)}
                  image={personImageUrl}
                  imageStyle={{ position: "relative", height: "90px" }}
                />
                <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
                <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />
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
      color: {
        [template]: { contentBoxColor },
      },
      clientId,
    },
  } = props.props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>
        {`#block-${clientId} .testimonial {background: ${contentBoxColor}}#block-${clientId} .testimonial:before,#block-${clientId} .testimonial:after {border-top: 40px solid ${contentBoxColor}}`}
      </style>
      <div id="bts7" className={"owl-carousel bTestimonial " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div className="testimonial item">
            <span className="icon fa fa-quote-left"></span>
            <div className="description">
              <ReviewContent parentClass="nothing" value={reviewContent} />
              <Rating value={ratingStar} id="bTestimonialRating" />
            </div>
            <div className="testimonial-content">
              <PersonImage image={personImageUrl} imageStyle={{ position: "relative", height: "90px" }} />
              <PersonName value={personName} />
              <Designation value={designation} />
            </div>
          </div>
        ))}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
