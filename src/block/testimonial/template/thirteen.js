const { Component, Fragment } = wp.element;
import componentForEdit from "./child/editSingleComponent";
import componentForSave from "./child/saveSingleComponent";
import { displayImage } from "../placeholder";
import ImageUpload from './child/imageUpload';
const Edit = (props) => {

  const {
    attributes: { sliderContent, navPosition, template, color: {[template]: {
      testimonialOneBackground:oneBG,testimonialTwoBackground:twoBG,testimonialThreeBackground:threeBG
    }} ,clientId},
    onChange,
    isSelected,
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating, RemoveButton } = componentForEdit;

  return (
    <Fragment>
      <style>
        {`#block-${clientId} .testimonial .content {background: ${oneBG};}#block-${clientId} div.owl-item:nth-child(2n) .content {background: ${twoBG};}#block-${clientId} div.owl-item:nth-child(3n + 1) .content {background: ${threeBG};}`}
      </style>
    <div className={"bts-t13 bTestimonial owl-carousel " + navPosition}>
      {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
        <div class="testimonial item">
          <div class="content">
            <div class="testimonial-pic" style={{position: 'relative'}}>
            <img style={{ objectFit: "cover", height: "100%" }} src={displayImage(personImageUrl)} />
                <ImageUpload
                  isSelected={isSelected}
                  onChange={(newImage) => onChange(index, "personImageUrl", newImage)}
                />
            </div>
            <div class="testimonial-prof">
            <PersonName value={personName} onChange={(name) => onChange(index, "personName", name)} />
            <Designation value={designation} onChange={(post) => onChange(index, "designation", post)} />
            {/* Blocks inserted from 1.5.2 on show the stars, as the shortcode does. */}
            {props.attributes.markup >= 3 && <Rating value={ratingStar} onChange={(rating) => onChange(index, "ratingStar", rating)} />}
            <ReviewContent value={reviewContent} onChange={(c) => onChange(index, "reviewContent", c)} />
            </div>
        </div>
          <RemoveButton
            index={index}
            array={sliderContent}
            onRemove={(newArray) => {
              props.setAttributes({ sliderContent: newArray });
            }}
          />
        </div>
      ))}
    </div>
    </Fragment>
  );
}

const SaveV1 = ({props}) => {
  const {
    attributes: { sliderContent, navPosition, template, color: {[template]: {
      testimonialOneBackground:oneBG,testimonialTwoBackground:twoBG,testimonialThreeBackground:threeBG
    }} ,clientId},
  } = props;

  const { PersonName, Designation, ReviewContent, PersonImage, Rating } = componentForSave;

  return (
    <Fragment>
      <style>
        {`#block-${clientId} .testimonial .content {background: ${oneBG};}#block-${clientId} div.owl-item:nth-child(2n) .content {background: ${twoBG};}#block-${clientId} div.owl-item:nth-child(3n + 1) .content {background: ${threeBG};}`}
      </style>
    <div id="bts13" className={"bTestimonial owl-carousel " + navPosition}>
      {sliderContent.map(({ personImageUrl, personName, designation, reviewContent, ratingStar }, index) => (
        <div class="testimonial item">
          <div class="content">
            <div class="testimonial-pic" style={{position: 'relative'}}>
            <img style={{ objectFit: "cover", height: "100%" }} src={personImageUrl} />
            </div>
            <div class="testimonial-prof">
            <PersonName value={personName} />
            <Designation value={designation} />
            {props.attributes.markup >= 3 && <Rating value={ratingStar} id="bTestimonialRating" />}
            <ReviewContent value={reviewContent} />
            </div>
        </div>
        </div>
      ))}
    </div>
    </Fragment>
  );
}
 
export default {Edit, SaveV1};