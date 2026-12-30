const { Component, Fragment } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
import { displayImage } from "../placeholder";
import ImageUpload from "./child/imageUpload";

class Edit extends Component {
  render() {
    const {
      attributes: {
        sliderContent,
        navPosition,
        template,
        color: {
          [template]: {
            testimonialBackground,
            personNameColor,
            designationColor,
          },
        },
        clientId,
        hideDesignation,
        hideRating,
      },
      onChange,
      isSelected,
    } = this.props;

    const {
      PersonName,
      Designation,
      ReviewContent,
      PersonImage,
      Rating,
      RemoveButton,
    } = componentForEdit;

    const picStyle = {
      position: "relative",
      display: "block",
      marginTop: "20px",
    };

    return (
      <Fragment>
        <style>{`#block-${clientId} .testimonial-review:before {border-top-color: ${testimonialBackground}} #block-${clientId} .testimonial-title{color: ${personNameColor}} #block-${clientId} .testimonial-title small {color: ${designationColor}}`}</style>
        <div className={"bts-t11 owl-carousel bTestimonial " + navPosition}>
          {sliderContent.map(
            (
              {
                personImageUrl,
                personName,
                designation,
                reviewContent,
                ratingStar,
              },
              index,
            ) => (
              <div class="testimonial item">
                <div
                  className="testimonial-review"
                  style={{ background: testimonialBackground }}>
                  <ReviewContent
                    value={reviewContent}
                    onChange={(c) => onChange(index, "reviewContent", c)}
                  />
                </div>
                <div class="pic" style={picStyle}>
                  <img
                    style={{ objectFit: "cover", height: "100px" }}
                    src={displayImage(personImageUrl)}
                  />
                  <ImageUpload
                    isSelected={isSelected}
                    onChange={(newImage) =>
                      onChange(index, "personImageUrl", newImage)
                    }
                  />
                  <h4 className="testimonial-title">
                    <PersonName
                      value={personName}
                      tagName="span"
                      onChange={(name) => onChange(index, "personName", name)}
                    />
                    {!hideDesignation && (
                      <Designation
                        tagName="small"
                        value={designation}
                        onChange={(post) =>
                          onChange(index, "designation", post)
                        }
                      />
                    )}
                  </h4>
                </div>
                <RemoveButton
                  index={index}
                  array={sliderContent}
                  onRemove={(newArray) => {
                    this.props.setAttributes({ sliderContent: newArray });
                  }}
                />
              </div>
            ),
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
        [template]: {
          testimonialBackground,
          personNameColor,
          designationColor,
        },
      },
      clientId,
      hideDesignation,
      hideRating,
    },
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } =
    componentForSave;

  const picStyle = {
    position: "relative",
    display: "block",
    marginTop: "20px",
  };

  return (
    <Fragment>
      <style>{`#block-${clientId} .testimonial-review:before {border-top-color: ${testimonialBackground}} #block-${clientId} .testimonial-title{color: ${personNameColor}} #block-${clientId} .testimonial-title small {color: ${designationColor}}`}</style>
      <div id="bts11" className={"owl-carousel bTestimonial " + navPosition}>
        {sliderContent.map(
          (
            {
              personImageUrl,
              personName,
              designation,
              reviewContent,
              ratingStar,
            },
            index,
          ) => (
            <div class="testimonial item">
              <div
                className="testimonial-review"
                style={{ background: testimonialBackground }}>
                <ReviewContent value={reviewContent} />
              </div>
              <div class="pic" style={picStyle}>
                <img
                  style={{ objectFit: "cover", height: "100px" }}
                  src={personImageUrl}
                />
                <h4 className="testimonial-title">
                  <PersonName value={personName} tagName="span" />
                  {!hideDesignation && (
                    <Designation tagName="small" value={designation} />
                  )}
                </h4>
              </div>
            </div>
          ),
        )}
      </div>
    </Fragment>
  );
};

export default { Edit, SaveV1 };
