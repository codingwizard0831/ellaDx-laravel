import type { ComponentProps, ReactNode } from "react";
import { tv } from "tailwind-variants";

const tableVariants = tv({
  slots: {
    root: "grid w-full gap-y-4 md:hidden",
    body: "grid gap-y-2",
    cell: "grid min-h-10 grid-cols-[1fr_2fr] items-center text-gray-800",
    row: "rounded-xl bg-white px-4 py-2 drop-shadow-md",
    label: "font-semibold",
    value: "text-right",
  },
});

const { cell, root, body, row, label, value } = tableVariants();

const Root = ({ className, ...props }: ComponentProps<"table">) => {
  return <table className={root({ className })} data-slot="table" {...props} />;
};

const Body = ({ className, ...props }: ComponentProps<"tbody">) => {
  return (
    <tbody className={body({ className })} data-slot="table-body" {...props} />
  );
};

const Row = ({ className, ...props }: ComponentProps<"tr">) => {
  return <tr className={row({ className })} data-slot="table-row" {...props} />;
};

interface CellProps extends ComponentProps<"td"> {
  label: ReactNode;
  children: ReactNode;
}
function Cell({ className, label: labelNode, children, ...props }: CellProps) {
  return (
    <td className={cell({ className })} {...props}>
      <span className={label()}>{labelNode}</span>
      <span className={value()}>{children}</span>
    </td>
  );
}

export const MobileTable = {
  Cell,
  Root,
  Row,
  Body,
};
