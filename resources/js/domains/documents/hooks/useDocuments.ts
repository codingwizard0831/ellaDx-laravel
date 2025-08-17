import type { UseMutationOptions } from "@tanstack/react-query";
import { keepPreviousData, useMutation, useQuery } from "@tanstack/react-query";

import type {
  CreateDocumentsParams,
  ListDocumentsParams,
  UpdateDocumentsParams,
} from "../api/documents";
import {
  createDocument,
  deleteDocument,
  getDocuments,
  updateDocument,
} from "../api/documents";

export const useDocuments = () => {
  const useDocumentsQuery = (params: ListDocumentsParams) =>
    useQuery({
      queryKey: ["documents", params],
      queryFn: () => getDocuments(params),
      placeholderData: keepPreviousData,
    });

  const useCreateDocumentMutation = (
    options?: UseMutationOptions<unknown, unknown, CreateDocumentsParams>,
  ) =>
    useMutation({
      mutationKey: ["uploadDocument"],
      mutationFn: ({ name, file }: CreateDocumentsParams) =>
        createDocument({ name, file }),
      ...options,
    });

  const useUpdateDocumentMutation = ({
    name,
    documentId,
  }: UpdateDocumentsParams) =>
    useMutation({
      mutationKey: ["updateDocument", documentId],
      mutationFn: () => updateDocument({ name, documentId }),
    });

  const useDeleteDocumentMutation = (
    options?: UseMutationOptions<unknown, unknown, string>,
  ) =>
    useMutation({
      mutationKey: ["deleteDocument"],
      mutationFn: (documentId: string) => deleteDocument(documentId),
      ...options,
    });

  return {
    useDocumentsQuery,
    useCreateDocumentMutation,
    useUpdateDocumentMutation,
    useDeleteDocumentMutation,
  };
};
