import type { Table } from "@tanstack/react-table";
import { flexRender } from "@tanstack/react-table";

import type { AppDocument } from "~/domains/documents/models";
import { DesktopTable, EmptyTableState, SkeletonDesktopTable } from "~/ui";

interface DesktopDocumentsTableProps {
  table: Table<AppDocument>;
  isLoading: boolean;
  isEmpty: boolean;
}

export const DesktopDocumentsTable = ({
  table,
  isLoading,
  isEmpty,
}: DesktopDocumentsTableProps) => {
  if (isLoading) {
    return <SkeletonDesktopTable columnsCount={3} rowsCount={10} />;
  }

  return (
    <DesktopTable.Root>
      <DesktopTable.Header>
        {table.getHeaderGroups().map((headerGroup) => (
          <tr key={headerGroup.id} className="border-b border-gray-200">
            {headerGroup.headers.map((header) => (
              <DesktopTable.Head key={header.id}>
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
                title="No documents found"
                description="Once documents become available, you’ll see them listed here."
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
