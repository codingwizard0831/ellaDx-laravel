import type { ComponentProps } from "react";
import { tv } from "tailwind-variants";

const tableVariants = tv({
  slots: {
    wrapper:
      "hidden overflow-hidden rounded-xl border border-gray-200 md:block",
    root: "w-full",
    header: "border-b border-gray-200 bg-white",
    body: "",
    footer: "bg-muted/50 border-t font-medium [&>tr]:last:border-b-0",
    row: "odd:bg-white even:bg-[rgba(250,246,246,0.6)] h-14",
    cell: "px-6 py-2 last:w-1 last:whitespace-nowrap last:text-right",
    head: "px-6 py-5 text-left text-gray-800",
  },
});

const { body, cell, footer, head, header, root, row, wrapper } =
  tableVariants();

const Root = ({ className, ...props }: ComponentProps<"table">) => {
  return (
    <div className={wrapper()} data-slot="table-container">
      <table className={root({ className })} data-slot="table" {...props} />
    </div>
  );
};

const Header = ({ className, ...props }: ComponentProps<"thead">) => {
  return (
    <thead
      className={header({ className })}
      data-slot="table-header"
      {...props}
    />
  );
};

const Body = ({ className, ...props }: ComponentProps<"tbody">) => {
  return (
    <tbody className={body({ className })} data-slot="table-body" {...props} />
  );
};

const Footer = ({ className, ...props }: ComponentProps<"tfoot">) => {
  return (
    <tfoot
      className={footer({ className })}
      data-slot="table-footer"
      {...props}
    />
  );
};

const Row = ({ className, ...props }: ComponentProps<"tr">) => {
  return <tr className={row({ className })} data-slot="table-row" {...props} />;
};

const Head = ({ className, ...props }: ComponentProps<"th">) => {
  return (
    <th className={head({ className })} data-slot="table-head" {...props} />
  );
};

const Cell = ({ className, ...props }: ComponentProps<"td">) => {
  return (
    <td className={cell({ className })} data-slot="table-cell" {...props} />
  );
};

export const DesktopTable = {
  Body,
  Cell,
  Footer,
  Head,
  Header,
  Root,
  Row,
};
