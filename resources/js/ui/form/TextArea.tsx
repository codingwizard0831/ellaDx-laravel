import type { ComponentPropsWithoutRef } from "react";
import { forwardRef } from "react";
import { twMerge as tw } from "tailwind-merge";

export interface TextareaProps extends ComponentPropsWithoutRef<"textarea"> {
  errored?: boolean;
  charCount?: number;
}

export const TextArea = forwardRef<HTMLTextAreaElement, TextareaProps>(
  ({ className, errored, disabled, rows = 4, charCount, ...props }, ref) => (
    <div className="relative flex flex-col items-end justify-between gap-1">
      <textarea
        className={tw(
          "block w-full rounded-xl px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400",
          "border border-gray-200 bg-white focus:border-primary-500 focus:outline-none focus:ring focus:ring-primary-500 focus:ring-opacity-10",
          errored && "border-error text-error focus:border-error",
          disabled && "border-gray-500 bg-gray-100 disabled:cursor-not-allowed",
          className,
          "ios-input-zoom-fix",
        )}
        ref={ref}
        disabled={disabled}
        rows={rows}
        {...props}
      />
      <p className="absolute -bottom-5 text-xs text-gray-500">
        {charCount}/{props.maxLength}
      </p>
    </div>
  ),
);

TextArea.displayName = "TextArea";
