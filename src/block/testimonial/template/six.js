const { Component, Fragment } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
class Edit extends Component {
  state = {};
  render() {
    const {
      attributes: {
        sliderContent,
        navPosition,
        template,
        color: {
          [template]: { contentBoxShadowColor, contentBoxColor },
        },
        clientId
      },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <div>
        <style>
          {`
            #block-${clientId} .testimonial .description:before, #block-${clientId} .testimonial .description:after {
              border-color: ${contentBoxShadowColor} transparent transparent
            }
          `}
        </style>
        <div className={"bts-t6 owl-carousel bTestimonial " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div class="testimonial item">
              <PersonImage
                isSelected={isSelected}
                onChange={(img) => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
              />
              <div className="testimonial-profile">
                <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
                <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />
              </div>
              <div className="description" style={{ background: contentBoxColor }}>
                <ReviewContent
                  parentClass={" "}
                  value={reviewContent}
                  onChange={(c) => onChange(index, "reviewContent", c)}
                />
                <Rating
                  ulStyle={{ margin: "0 auto" }}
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
      </div>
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
        [template]: { contentBoxShadowColor, contentBoxColor },
      },
      clientId
    },
  } = props.props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>
        {`
            #block-${clientId} .testimonial .description:before, #block-${clientId} .testimonial .description:after {
              border-color: ${contentBoxShadowColor} transparent transparent
            }
          `}
      </style>
      <div id="bts6" className={"bTestimonial owl-carousel " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }) => (
          // (
          //   <div class="testimonial item">
          //     <PersonImage image={personImageUrl} />
          //     <PersonName value={personName} />
          //     <Designation value={designation} />
          //     <Rating value={ratingStar} id="bTestimonialRating" />
          //     <ReviewContent value={reviewContent} />
          //   </div>
          // ),
          <div class="testimonial item">
            <PersonImage image={personImageUrl} />
            <div className="testimonial-profile">
              <PersonName value={personName} />
              <Designation value={designation} />
            </div>
            <div className="description" style={{ background: contentBoxColor }}>
              <ReviewContent parentClass={" "} value={reviewContent} />
              <Rating ulStyle={{ margin: "0 auto" }} id="bTestimonialRating" value={ratingStar} />
            </div>
          </div>
        ))}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
