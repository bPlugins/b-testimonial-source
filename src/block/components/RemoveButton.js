import { __ } from "@wordpress/i18n";

const RemoveButton = ({ index, array, onRemove }) => (
  <button
    type="button"
    className="btstmRemoveButton"
    aria-label={__("Remove", "b-testimonial")}
    onClick={() => onRemove(array.filter((item, i) => i !== index))}
  >
    X
  </button>
);

export default RemoveButton;
