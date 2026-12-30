const { MediaUpload } = wp.blockEditor;
const { Button } = wp.components;
const ImageUpload = (props) => {
  const { isSelected, onChange } = props;
  return (
    <span>
      {isSelected && (
        <MediaUpload
          type={["image"]}
          onSelect={(newImage) => onChange(newImage.url)}
          render={({ open }) => (
            <Button
              style={{
                color: "#ffffff",
                position: "absolute",
                top: "50%",
                left: "50%",
                transform: "translate(-50%, -50%)",
                width: "100px",
                height: "100px",
                background: "#0000006b",
                borderRadius: "50%",
              }}
              icon="upload"
              onClick={open}
            ></Button>
          )}
        />
      )}
    </span>
  );
};

export default ImageUpload;
