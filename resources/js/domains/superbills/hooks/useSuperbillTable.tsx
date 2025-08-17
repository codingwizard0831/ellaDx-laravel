import { useMemo, useState } from "react";
import type { PaginationState } from "@tanstack/react-table";
import {
  createColumnHelper,
  getCoreRowModel,
  useReactTable,
} from "@tanstack/react-table";

import { IconWrapper } from "~/ui";
import { Check, FileDownload, Spinner } from "~/ui/icons";
import { formatDate } from "~/utils";
import { downloadSuperbill } from "../api/superbills";
import type { Superbill } from "../models";
import { useSuperbillsQuery } from "./useSuperbillsQuery";

export const useSuperbillTable = () => {
  const [downloadingIds, setDownloadingIds] = useState<Set<string>>(new Set());
  const [pagination, setPagination] = useState<PaginationState>({
    pageIndex: 0,
    pageSize: 10,
  });
  const {
    data: superbillsResponse,
    isLoading,
    isPlaceholderData,
  } = useSuperbillsQuery({
    pageIndex: pagination.pageIndex,
    pageSize: pagination.pageSize,
  });

  async function handleDownload(superbillId: string) {
    setDownloadingIds((prev) => new Set(prev).add(superbillId));

    try {
      await downloadSuperbill(superbillId);
    } finally {
      setDownloadingIds((prev) => {
        const newSet = new Set(prev);
        newSet.delete(superbillId);
        return newSet;
      });
    }
  }

  const columnHelper = createColumnHelper<Superbill>();

  const columns = useMemo(
    () => [
      columnHelper.accessor("id", {
        header: "Id",
      }),
      columnHelper.accessor("updatedAt", {
        header: "Date",
        cell: (info) => <p>{formatDate(info.getValue())}</p>,
      }),
      columnHelper.accessor("amountInCents", {
        header: "Amount",
        cell: (info) => `$${info.getValue() / 100}`,
      }),
      columnHelper.accessor("status", {
        header: "Status",
        cell: () => (
          <div className="ml-auto flex w-fit gap-x-2 rounded-xl bg-success-100 p-2 text-success-800 lg:ml-0">
            <Check />
            <p>Paid</p>
          </div>
        ),
      }),
      columnHelper.accessor("id", {
        id: "action",
        header: "Actions",
        cell: (info) => {
          const superbillId = info.getValue();
          const isDownloading = downloadingIds.has(superbillId);

          return (
            <button
              className="ml-auto"
              onClick={() => handleDownload(superbillId)}
              disabled={isDownloading}
              title="Download PDF"
            >
              {isDownloading ? (
                <IconWrapper size="sm">
                  <Spinner className="size-5" />
                </IconWrapper>
              ) : (
                <FileDownload className="text-gray-500" />
              )}
            </button>
          );
        },
      }),
    ],
    [downloadingIds],
  );

  const memoizedSuperbills = useMemo(
    () => superbillsResponse?.data ?? [],
    [superbillsResponse?.data],
  );
  const memoizedColumns = useMemo(() => columns ?? [], [columns]);

  const table = useReactTable<Superbill>({
    data: memoizedSuperbills,
    columns: memoizedColumns,
    getCoreRowModel: getCoreRowModel(),
    state: {
      pagination,
    },
    onPaginationChange: setPagination,
    manualPagination: true,
    pageCount: superbillsResponse?.pagination.totalPages,
  });

  return {
    table,
    isLoading: isLoading || isPlaceholderData,
    isEmpty: superbillsResponse?.data.length === 0 && !isLoading,
    pageIndex: pagination.pageIndex,
    setPagination,
    totalPages: superbillsResponse?.pagination.totalPages ?? 1,
  };
};
