import type { Table } from "@tanstack/react-table";
import { flexRender } from "@tanstack/react-table";

import { EmptyTableState, MobileTable, SkeletonMobileTable } from "~/ui";
import type { Superbill } from "../../models";

interface MobileSuperbillTableProps {
  table: Table<Superbill>;
  isLoading: boolean;
  isEmpty: boolean;
}

export const MobileSuperbillTable = ({
  table,
  isLoading,
  isEmpty,
}: MobileSuperbillTableProps) => {
  if (isLoading) {
    return <SkeletonMobileTable rowsCount={5} columnsCount={5} />;
  }

  if (isEmpty) {
    return (
      <div className="rounded-xl bg-white px-4 py-2 drop-shadow-md md:hidden">
        <EmptyTableState
          title="No superbills found"
          description="Once superbills become available, you’ll see them listed here."
        />
      </div>
    );
  }

  return (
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
  );
};
