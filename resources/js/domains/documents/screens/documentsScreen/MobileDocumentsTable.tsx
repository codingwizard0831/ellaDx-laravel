import type { Table } from "@tanstack/react-table";
import { flexRender } from "@tanstack/react-table";

import { EmptyTableState, MobileTable, SkeletonMobileTable } from "~/ui";
import type { AppDocument } from "../../models";

interface MobileDocumentsTableProps {
  table: Table<AppDocument>;
  isLoading: boolean;
  isEmpty: boolean;
  isUploadedTab?: boolean;
}

export const MobileDocumentsTable = ({
  table,
  isLoading,
  isEmpty,
}: MobileDocumentsTableProps) => {
  if (isLoading) {
    return <SkeletonMobileTable rowsCount={3} columnsCount={3} />;
  }

  if (isEmpty) {
    return (
      <div className="rounded-xl bg-white px-4 py-2 drop-shadow-md md:hidden">
        <EmptyTableState
          title="No documents found"
          description="Once documents become available, you’ll see them listed here."
        />
      </div>
    );
  }

  return (
    <>
      <MobileTable.Root>
        <MobileTable.Body>
          {table.getRowModel().rows.map((row) => (
            <MobileTable.Row key={row.id}>
              {row.getVisibleCells().map((cell) => (
                <MobileTable.Cell
                  key={cell.id}
                  label={String(cell.column.columnDef.header)}
                >
                  {flexRender(cell.column.columnDef.cell, cell.getContext())}
                </MobileTable.Cell>
              ))}
            </MobileTable.Row>
          ))}
        </MobileTable.Body>
      </MobileTable.Root>
    </>
  );
};
