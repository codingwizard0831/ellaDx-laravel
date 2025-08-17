import type { ComponentPropsWithoutRef, ReactNode } from "react";

import { tw } from "~/utils";

export interface LabelProps extends ComponentPropsWithoutRef<"label"> {
  label: ReactNode;
  description?: ReactNode;
  containerClassName?: string;
  variant?: "default" | "small";
}

export const Label = ({
  label,
  description,
  containerClassName,
  className,
  variant = "default",
  ...props
}: LabelProps) => (
  <div className={tw("flex gap-2", containerClassName)}>
    <label
      {...props}
      className={tw(
        "m-0 leading-6",
        variant === "default" && "text-base font-medium text-gray-800",
        variant === "small" && "text-sm font-normal text-gray-500",
        className,
      )}
    >
      <span>{label}</span>
    </label>
    {description && (
      <span className="text-sm font-normal text-gray-500">{description}</span>
    )}
  </div>
);
