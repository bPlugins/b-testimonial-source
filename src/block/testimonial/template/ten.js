const { Component, Fragment } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
import { showDash } from "../plain";

class Edit extends Component {
  render() {
    const {
      attributes: {
        sliderContent,
        navPosition,
        template,
        color: {
          [template]: { rightAndBottomBorderColor, quoteColor, testimonialBackground },
        },
        clientId,
      },
      onChange,
      isSelected,
    } = this.props;

    const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

    return (
      <Fragment>
        <style>{`#block-${clientId} .testimonial .description:before { color: ${quoteColor}}`}</style>
        <div className={"bts-t10 owl-carousel bTestimonial " + navPosition}>
          {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
            <div
              class="testimonial item"
              style={{ boxShadow: `8px 4px 0 0 ${rightAndBottomBorderColor}`, background: testimonialBackground }}
            >
              <PersonImage
                isSelected={isSelected}
                onChange={(img) => onChange(index, "personImageUrl", img)}
                image={personImageUrl}
                style={{ position: "absolute", borderColor: rightAndBottomBorderColor }}
                imageStyle={{ objectFit: "cover", height: "110px" }}
              />
              <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
              <div className="testimonial-profile">
                <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
                {showDash(this.props.attributes, designation) && " - "}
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

const SaveV1 = ({ props }) => {
  const {
    attributes: {
      sliderContent,
      navPosition,
      template,
      color: {
        [template]: { rightAndBottomBorderColor, quoteColor, testimonialBackground },
      },
      clientId,
    },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>{`#block-${clientId} .testimonial .description:before { color: ${quoteColor}}`}</style>
      <div id="bts10" className={"owl-carousel bTestimonial " + navPosition}>
        {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
          <div
            class="testimonial item"
            style={{ boxShadow: `8px 4px 0 0 ${rightAndBottomBorderColor}`, background: testimonialBackground }}
          >
            <PersonImage
              image={personImageUrl}
              style={{ position: "absolute", borderColor: rightAndBottomBorderColor }}
              imageStyle={{ objectFit: "cover", height: "110px" }}
            />
            <ReviewContent value={reviewContent} />
            <div className="testimonial-profile">
              <PersonName value={personName} />
              {showDash(props.attributes, designation, true) && " - "}
              <Designation value={designation} />
            </div>
          </div>
        ))}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
