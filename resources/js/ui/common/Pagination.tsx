import { tw } from "~/shared";
import { Button } from "~/ui";

export interface PaginationProps {
  pageIndex: number;
  totalPages: number;
  onPageChange: (newPageIndex: number) => void;
  canPreviousPage: boolean;
  canNextPage: boolean;
}

export const Pagination = ({
  pageIndex,
  totalPages,
  onPageChange,
  canPreviousPage,
  canNextPage,
}: PaginationProps) => {
  const visiblePages = () => {
    if (totalPages <= 3) {
      return Array.from({ length: totalPages }, (_, i) => i);
    }

    if (pageIndex < 2) {
      return [0, 1, 2];
    }

    if (pageIndex >= totalPages - 2) {
      return [totalPages - 3, totalPages - 2, totalPages - 1];
    }

    return [pageIndex - 1, pageIndex, pageIndex + 1];
  };

  return (
    <div className="flex items-center justify-center gap-x-1 py-4 md:ml-auto md:max-w-72">
      <Button
        onClick={() => onPageChange(pageIndex - 1)}
        disabled={!canPreviousPage}
        className="w-4/12 bg-white disabled:border-gray-300 disabled:bg-white disabled:text-gray-300"
        variant="pagination"
        size="pagination"
      >
        Prev
      </Button>

      {visiblePages().map((page) => {
        const isActive = page === pageIndex;
        return (
          <Button
            key={page}
            onClick={() => onPageChange(page)}
            variant="pagination"
            size="pagination"
            className={tw(
              isActive ? "bg-primary-500 text-white" : "",
              "w-1/12 max-w-11",
            )}
          >
            {page + 1}
          </Button>
        );
      })}

      <Button
        onClick={() => onPageChange(pageIndex + 1)}
        disabled={!canNextPage}
        className="w-4/12 bg-white disabled:border-gray-300 disabled:bg-white disabled:text-gray-300"
        variant="pagination"
        size="pagination"
      >
        Next
      </Button>
    </div>
  );
};
