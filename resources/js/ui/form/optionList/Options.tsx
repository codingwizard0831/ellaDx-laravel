import type { HTMLAttributes, LabelHTMLAttributes } from "react";

import { tw } from "~/shared";

export const List = ({ className, children }: HTMLAttributes<HTMLElement>) => {
  return (
    <div
      className={tw("flex w-full flex-col justify-between gap-4", className)}
    >
      {children}
    </div>
  );
};

interface OptionProps extends LabelHTMLAttributes<HTMLLabelElement> {
  hasBorderHighlight?: boolean;
}

export const Option = ({
  children,
  className,
  hasBorderHighlight = true,
  ...rest
}: OptionProps) => {
  return (
    <label
      className={tw(
        "flex w-full cursor-pointer items-center gap-3",
        "box-border rounded-xl border",
        "px-6 py-[10px]",
        hasBorderHighlight &&
          "has-[:checked]:border-2 has-[:checked]:border-primary-600",
        className,
      )}
      {...rest}
    >
      {children}
    </label>
  );
};
