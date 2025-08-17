import type { PaginatedServiceResponse, ServiceResponse } from "~/api";
import { getApi } from "~/api";
import { getFileNameFromBlobResponse } from "~/shared/utils/files";
import type { AppDocument, AppDocumentType } from "../models";

export interface ListDocumentsParams {
  type?: AppDocumentType;
  pageSize?: number;
  offset?: number;
  pageIndex?: number;
}

export async function getDocuments(params: ListDocumentsParams = {}) {
  const response = await getApi().get<PaginatedServiceResponse<AppDocument[]>>(
    "/documents",
    {
      params,
    },
  );

  return response.data;
}

export interface CreateDocumentsParams {
  name: string;
  file: File;
}

export async function createDocument({ name, file }: CreateDocumentsParams) {
  const formData = new FormData();
  formData.append("name", name);
  formData.append("file", file);

  const response = await getApi().post<ServiceResponse<AppDocument>>(
    "/documents/upload",
    formData,
    {
      headers: {
        "Content-Type": "multipart/form-data",
      },
    },
  );

  return response.data.data;
}

export interface UpdateDocumentsParams {
  documentId: string;
  name: string;
}

export async function updateDocument({
  documentId,
  name,
}: UpdateDocumentsParams) {
  const payload = { name };
  const response = await getApi().put<ServiceResponse<AppDocument>>(
    `/documents/${documentId}`,
    payload,
  );

  return response.data.data;
}

export async function deleteDocument(documentId: string) {
  const response = await getApi().delete<ServiceResponse<AppDocument>>(
    `/documents/${documentId}`,
  );
  return response.data.data;
}

export async function downloadDocument(documentId: string) {
  const response = await getApi().get(`/documents/${documentId}/download`, {
    responseType: "blob",
  });

  const blobUrl = URL.createObjectURL(response.data);
  const link = document.createElement("a");
  link.href = blobUrl;
  link.setAttribute(
    "download",
    getFileNameFromBlobResponse(response) ?? "document",
  );
  document.body.appendChild(link);
  link.click();
  link.remove();

  setTimeout(() => URL.revokeObjectURL(blobUrl), 5000);
}
