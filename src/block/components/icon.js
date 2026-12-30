export const Quote = ({ size = 50, style, className }) => (
  <svg style={style} xmlns="http://www.w3.org/2000/svg" width={size} height={size} viewBox="0 0 24 24" className={className}>
    <path d="M10 3 9 5.5C6.5 6.5 5 8.5 5 11h5v9H1v-9c0-4.5 3-7 9-8zM23 3l-1 2.500c-2.5 1-4 3-4 5.500h5v9h-9v-9c0-4.5 3-7 9-8z" />
  </svg>
);

/** As many bars as there are columns. */
export const ColumnIcon = ({ size = 20, column = 1 }) => {
  const width = (24 - 3 * (column - 1)) / column;

  return (
    <svg xmlns="http://www.w3.org/2000/svg" width={size} height={size} viewBox="0 0 24 24">
      {Array.from({ length: Number(column) }, (_, i) => (
        <rect key={i} x={i * (width + 3)} width={width} height="24" rx="1" />
      ))}
    </svg>
  );
};
