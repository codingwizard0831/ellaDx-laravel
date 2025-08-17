import { useMemo, useState } from "react";
import { useQueryClient } from "@tanstack/react-query";
import type { PaginationState } from "@tanstack/react-table";
import {
  createColumnHelper,
  getCoreRowModel,
  useReactTable,
} from "@tanstack/react-table";
import { toast } from "react-toastify";

import { IconWrapper } from "~/ui";
import { FileDownload, Spinner, Trash } from "~/ui/icons";
import { formatDate } from "~/utils";
import { downloadDocument } from "../api/documents";
import type { AppDocument, AppDocumentType } from "../models";
import { TABS } from "../models";
import { useDocuments } from "./useDocuments";

export const useDocumentsTable = (
  tabType: AppDocumentType,
  setDeleteTargetId: (documentsId: string | null) => void,
) => {
  const [downloadingIds, setDownloadingIds] = useState<Set<string>>(new Set());
  const [deletingIds, setDeletingIds] = useState<Set<string>>(new Set());
  const queryClient = useQueryClient();
  const [pagination, setPagination] = useState<PaginationState>({
    pageIndex: 0,
    pageSize: 10,
  });

  const { useDocumentsQuery, useDeleteDocumentMutation } = useDocuments();
  const {
    data: documentsResponse,
    isLoading,
    isPlaceholderData,
  } = useDocumentsQuery({
    type: tabType,
    pageIndex: pagination.pageIndex,
    pageSize: pagination.pageSize,
  });

  const { mutateAsync: deleteDocument, isPending: isDeleting } =
    useDeleteDocumentMutation({
      onSuccess: () => {
        queryClient.invalidateQueries({ queryKey: ["documents"] });
        setDeleteTargetId(null);
        toast.success("Your document has been successfully deleted.");
      },
    });

  async function handleRowAction(
    documentsId: string,
    action: (id: string) => Promise<unknown>,
    setState: React.Dispatch<React.SetStateAction<Set<string>>>,
  ) {
    setState((prev) => new Set(prev).add(documentsId));

    try {
      await action(documentsId);
    } finally {
      setState((prev) => {
        const newSet = new Set(prev);
        newSet.delete(documentsId);
        return newSet;
      });
    }
  }

  const handleDownload = (rowId: string) =>
    handleRowAction(rowId, downloadDocument, setDownloadingIds);
  const handleDelete = (rowId: string) =>
    handleRowAction(rowId, deleteDocument, setDeletingIds);

  const columnHelper = createColumnHelper<AppDocument>();

  const columns = useMemo(
    () => [
      columnHelper.accessor("name", {
        header: "Name",
      }),
      columnHelper.accessor("updatedAt", {
        header: "Date",
        cell: (info) => <p>{formatDate(info.getValue())}</p>,
      }),

      columnHelper.accessor("id", {
        id: "action",
        header: "Actions",
        cell: (info) => {
          const documentsId = info.getValue();
          const isDownloading = downloadingIds.has(documentsId);
          const isDeleting = deletingIds.has(documentsId);

          return (
            <div className="flex justify-end gap-x-2">
              <button
                onClick={() => handleDownload(documentsId)}
                disabled={isDeleting || isDownloading}
                title="Download document"
              >
                {isDownloading ? (
                  <IconWrapper size="sm">
                    <Spinner className="size-5" />
                  </IconWrapper>
                ) : (
                  <FileDownload className="text-gray-500" />
                )}
              </button>
              {tabType === TABS.UPLOADED ? (
                <button
                  onClick={() => setDeleteTargetId(documentsId)}
                  disabled={isDeleting || isDownloading}
                  title="Delete document"
                >
                  {isDeleting ? (
                    <IconWrapper size="sm">
                      <Spinner className="size-5" />
                    </IconWrapper>
                  ) : (
                    <Trash className="text-gray-500" />
                  )}
                </button>
              ) : null}
            </div>
          );
        },
      }),
    ],
    [downloadingIds, deletingIds, tabType, setDeleteTargetId],
  );

  const memoizedDocuments = useMemo(
    () => documentsResponse?.data ?? [],
    [documentsResponse?.data],
  );
  const memoizedColumns = useMemo(() => columns ?? [], [columns]);

  const table = useReactTable<AppDocument>({
    data: memoizedDocuments,
    columns: memoizedColumns,
    getCoreRowModel: getCoreRowModel(),
    state: {
      pagination,
    },
    onPaginationChange: setPagination,
    manualPagination: true,
    pageCount: documentsResponse?.pagination.totalPages,
  });

  return {
    table,
    isLoading: isLoading || isPlaceholderData,
    isEmpty: documentsResponse?.data?.length === 0 && !isLoading,
    pageIndex: pagination.pageIndex,
    setPagination,
    totalPages: documentsResponse?.pagination.totalPages ?? 1,
    handleDelete,
    isDeleting,
  };
};
