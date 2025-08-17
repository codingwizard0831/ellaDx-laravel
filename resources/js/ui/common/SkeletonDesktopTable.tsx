import { DesktopTable, Skeleton } from "~/ui";

interface SkeletonDesktopTableProps {
  columnsCount: number;
  rowsCount: number;
}

export const SkeletonDesktopTable = ({
  columnsCount,
  rowsCount,
}: SkeletonDesktopTableProps) => {
  return (
    <DesktopTable.Root>
      <DesktopTable.Header>
        <tr className="border-b border-gray-200">
          {Array.from({ length: columnsCount }).map((_, colIdx) => (
            <DesktopTable.Head key={colIdx}>
              <Skeleton className={"h-8 w-20"} />
            </DesktopTable.Head>
          ))}
        </tr>
      </DesktopTable.Header>
      <DesktopTable.Body>
        {Array.from({ length: rowsCount }).map((_, rowIdx) => (
          <DesktopTable.Row key={rowIdx}>
            {Array.from({ length: columnsCount }).map((__, cellIdx) => (
              <DesktopTable.Cell key={cellIdx}>
                <Skeleton className={"h-8 w-28"} />
              </DesktopTable.Cell>
            ))}
          </DesktopTable.Row>
        ))}
      </DesktopTable.Body>
    </DesktopTable.Root>
  );
};
