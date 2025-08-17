import type { HTMLAttributes } from "react";

import { tw } from "~/utils";

interface PageHeaderProps extends HTMLAttributes<HTMLDivElement> {
  title: string;
  subtitle?: string;
}

export const PageHeader = ({ title, subtitle, className }: PageHeaderProps) => {
  return (
    <div
      className={tw(
        "mb-10 flex flex-col items-center gap-4 text-gray-800",
        className,
      )}
    >
      <h2 className="text-center font-poppins text-3xl font-semibold">
        {title}
      </h2>
      {subtitle && (
        <p className="text-center text-base leading-5 text-gray-500">
          {subtitle}
        </p>
      )}
    </div>
  );
};
