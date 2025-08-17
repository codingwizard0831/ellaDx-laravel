import * as React from "react";
import type { VariantProps } from "tailwind-variants";
import { tv } from "tailwind-variants";

import { tw } from "~/utils";

export const badgeVariants = tv({
  base: "w-fit gap-[10px] inline-flex items-center rounded-full border px-4 py-[6px] text-base sm:text-lg font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2",
  variants: {
    variant: {
      default: "leading-5 border-none bg-primary-50 text-primary-500",
      dot: "",
    },
  },
  defaultVariants: {
    variant: "default",
  },
});

export interface BadgeProps
  extends React.HTMLAttributes<HTMLDivElement>,
    VariantProps<typeof badgeVariants> {}

export function Badge({ className, children, variant, ...props }: BadgeProps) {
  return (
    <div className={tw(badgeVariants({ variant }), className)} {...props}>
      {variant === "dot" && (
        <div className="h-2.5 w-2.5 rounded-full bg-primary-500 sm:h-3 sm:w-3"></div>
      )}
      {children}
    </div>
  );
}
