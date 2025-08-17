import type { AxiosResponse } from "axios";

export const getFileNameFromBlobResponse = (
  response: AxiosResponse,
): string | null => {
  const contentDisposition = response.headers["content-disposition"];

  if (!contentDisposition) {
    return null;
  }

  const filenameMatch = contentDisposition.match(/filename=([^;]+)/i);

  return filenameMatch ? filenameMatch[1] : null;
};
