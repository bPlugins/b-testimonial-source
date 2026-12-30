const { Button } = wp.components;
const RemoveButton = ({ index, array, onRemove }) => {
  return (
    <span
      className="btRemoveButton"
      onClick={() => {
        let newArray = array.filter((NULL, i) => i !== index);
        onRemove(newArray);
      }}
    >
      X
    </span>
  );
};

export default RemoveButton;
