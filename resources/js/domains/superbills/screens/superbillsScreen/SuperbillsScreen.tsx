import { Heading, Pagination } from "~/ui";
import { useSuperbillTable } from "../../hooks";
import { DesktopSuperbillTable } from "./DesktopSuperbillTable";
import { MobileSuperbillTable } from "./MobileSuperbillTable";

export const SuperbillsScreen = () => {
  const { table, isLoading, isEmpty, pageIndex, setPagination, totalPages } =
    useSuperbillTable();

  return (
    <>
      <Heading variant="s">Superbills</Heading>
      <div>
        <DesktopSuperbillTable
          table={table}
          isLoading={isLoading}
          isEmpty={isEmpty}
        />

        <MobileSuperbillTable
          table={table}
          isLoading={isLoading}
          isEmpty={isEmpty}
        />
        {!isEmpty ? (
          <Pagination
            pageIndex={pageIndex}
            totalPages={totalPages}
            onPageChange={(newPageIndex) =>
              setPagination((prev) => ({ ...prev, pageIndex: newPageIndex }))
            }
            canPreviousPage={table.getCanPreviousPage()}
            canNextPage={table.getCanNextPage()}
          />
        ) : null}
      </div>
    </>
  );
};
