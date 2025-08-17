import { MobileTable, Skeleton } from "~/ui";

interface SkeletonMobileTableProps {
  rowsCount: number;
  columnsCount: number;
  leftSkeletonSize?: string;
  rightSkeletonSize?: string;
}

export const SkeletonMobileTable = ({
  rowsCount,
  columnsCount,
}: SkeletonMobileTableProps) => {
  return (
    <MobileTable.Root>
      <MobileTable.Body>
        {Array.from({ length: rowsCount }).map((_, rowIdx) => (
          <MobileTable.Row key={rowIdx}>
            {Array.from({ length: columnsCount }).map((__, colIdx) => (
              <MobileTable.Cell
                key={colIdx}
                label={<Skeleton className={"h-6 w-1/2"} />}
              >
                <Skeleton className={"ml-auto h-6 w-2/3"} />
              </MobileTable.Cell>
            ))}
          </MobileTable.Row>
        ))}
      </MobileTable.Body>
    </MobileTable.Root>
  );
};
