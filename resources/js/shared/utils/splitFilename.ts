export const splitFilename = (filename: string) => {
  const lastDot = filename.lastIndexOf(".");

  if (lastDot <= 0) {
    return { name: filename, format: "" };
  }

  return {
    nameWithoutFormat: filename.slice(0, lastDot),
    documentFormat: filename.slice(lastDot + 1),
  };
};
