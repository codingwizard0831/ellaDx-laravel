import type { PropsWithChildren, ReactNode } from "react";

import { tw } from "~/utils";
import { ErrorMessage } from "./ErrorMessage";
import { Label } from "./Label";

interface FieldProps extends PropsWithChildren {
  label?: ReactNode;
  labelFor?: string;
  error?: ReactNode;
  className?: string;
  isDisplay?: boolean;
  displayValue?: string | null;
}

export const Field = ({
  label,
  labelFor,
  children,
  error,
  className,
  isDisplay,
  displayValue,
}: FieldProps) => {
  return (
    <div className={tw("flex w-full flex-col gap-2", className)}>
      {!!label && (
        <Label htmlFor={labelFor} label={label} className="leading-none" />
      )}

      {isDisplay ? (
        <p className="leading-none text-gray-500">{displayValue || "—"} </p>
      ) : (
        children
      )}

      <ErrorMessage>{error}</ErrorMessage>
    </div>
  );
};
