import type { ComponentPropsWithoutRef, ReactNode } from "react";
import type { PatternFormatProps } from "react-number-format";
import { PatternFormat } from "react-number-format";

import { tw } from "~/utils";
import { IconWrapper } from "../common";
import { Skeleton } from "../common/Skeleton";

function inputStyle({
  errored,
  hasLeftIcon,
  disabled,
  className,
}: {
  errored?: boolean;
  hasLeftIcon?: boolean;
  disabled?: boolean;
  className?: string;
}): string {
  return tw(
    "block h-12 w-full rounded-xl px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400",
    "border border-gray-200 bg-white focus:border-primary-500 focus:outline-none focus:ring focus:ring-primary-500 focus:ring-opacity-25",
    errored && "border-error text-error focus:border-error",
    hasLeftIcon && "pl-10",
    disabled &&
      "border-gray-100 bg-gray-50 text-gray-500 disabled:cursor-not-allowed",
    className,
    "ios-input-zoom-fix",
  );
}

export interface InputProps extends ComponentPropsWithoutRef<"input"> {
  leftIcon?: ReactNode;
  containerClassName?: string;
  errored?: boolean;
  maxLength?: number;
  isLoading?: boolean;
}

export const Input = ({
  containerClassName,
  className,
  disabled,
  errored,
  id,
  leftIcon,
  maxLength = 100,
  isLoading,
  ...rest
}: InputProps) => {
  if (isLoading) {
    return <Skeleton className="h-12" />;
  }
  return (
    <div
      className={tw(
        "relative flex flex-row items-center rounded-md shadow-sm",
        containerClassName,
      )}
    >
      {!!leftIcon && (
        <div className="pointer-events-none absolute pl-3">
          <IconWrapper size="sm" className="text-gray-400">
            {leftIcon}
          </IconWrapper>
        </div>
      )}
      <input
        {...rest}
        id={id}
        disabled={disabled}
        maxLength={maxLength}
        className={inputStyle({
          errored,
          hasLeftIcon: !!leftIcon,
          disabled,
          className,
        })}
      />
    </div>
  );
};

export const FormattedInput = ({
  className,
  errored,
  disabled,
  isLoading,
  ...props
}: PatternFormatProps & { errored?: boolean; isLoading?: boolean }) => {
  if (isLoading) {
    return <Skeleton className="h-12" />;
  }
  return (
    <PatternFormat
      mask="  "
      className={inputStyle({ errored, disabled, className })}
      {...props}
    />
  );
};
