import type { PaginatedServiceResponse } from "~/api";
import { getApi } from "~/api";
import { getFileNameFromBlobResponse } from "~/shared/utils/files";
import type { ListSuperbillsParams } from "../hooks";
import type { Superbill } from "../models";

export const getSuperbills = async (params: ListSuperbillsParams) => {
  const response = await getApi().get<PaginatedServiceResponse<Superbill[]>>(
    `/superbills/history`,
    { params },
  );

  return response.data;
};

export const downloadSuperbill = async (superbillId: string) => {
  const response = await getApi().get(`/superbills/${superbillId}/download`, {
    responseType: "blob",
  });

  const blobUrl = URL.createObjectURL(response.data);
  const link = document.createElement("a");
  link.href = blobUrl;
  link.setAttribute(
    "download",
    getFileNameFromBlobResponse(response) ?? "superbill",
  );
  document.body.appendChild(link);
  link.click();
  link.remove();
  setTimeout(() => URL.revokeObjectURL(blobUrl), 5000);
};
