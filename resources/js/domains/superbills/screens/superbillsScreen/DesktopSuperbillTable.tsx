import type { Table } from "@tanstack/react-table";
import { flexRender } from "@tanstack/react-table";

import { DesktopTable, EmptyTableState, SkeletonDesktopTable } from "~/ui";
import type { Superbill } from "../../models";

interface DesktopSuperbillTableProps {
  table: Table<Superbill>;
  isLoading: boolean;
  isEmpty: boolean;
}

export const DesktopSuperbillTable = ({
  table,
  isLoading,
  isEmpty,
}: DesktopSuperbillTableProps) => {
  if (isLoading) {
    return <SkeletonDesktopTable columnsCount={6} rowsCount={10} />;
  }

  return (
    <DesktopTable.Root>
      <DesktopTable.Header>
        {table.getHeaderGroups().map((headerGroup) => (
          <tr key={headerGroup.id} className="border-b border-gray-200">
            {headerGroup.headers.map((header) => (
              <DesktopTable.Head>
                {flexRender(
                  header.column.columnDef.header,
                  header.getContext(),
                )}
              </DesktopTable.Head>
            ))}
          </tr>
        ))}
      </DesktopTable.Header>
      <DesktopTable.Body>
        {isEmpty ? (
          <tr className="bg-white">
            <td
              colSpan={table.getAllColumns().length}
              className="px-6 py-4 text-center text-gray-500"
            >
              <EmptyTableState
                title={"No superbills found"}
                description="Once superbills become available, you’ll see them listed here."
              />
            </td>
          </tr>
        ) : (
          table.getRowModel().rows.map((row) => (
            <DesktopTable.Row key={row.id}>
              {row.getVisibleCells().map((cell) => (
                <DesktopTable.Cell key={cell.id}>
                  {flexRender(cell.column.columnDef.cell, cell.getContext())}
                </DesktopTable.Cell>
              ))}
            </DesktopTable.Row>
          ))
        )}
      </DesktopTable.Body>
    </DesktopTable.Root>
  );
};
