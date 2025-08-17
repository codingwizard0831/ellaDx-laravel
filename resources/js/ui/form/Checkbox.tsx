"use client";

import * as React from "react";
import * as CheckboxPrimitive from "@radix-ui/react-checkbox";

import { tw } from "~/utils";
import { Check } from "../icons/Check";

type CheckboxProps = React.ComponentPropsWithoutRef<
  typeof CheckboxPrimitive.Root
> & {
  errored?: boolean;
};

const Checkbox = React.forwardRef<
  React.ElementRef<typeof CheckboxPrimitive.Root>,
  CheckboxProps
>(({ className, errored, ...props }, ref) => (
  <CheckboxPrimitive.Root
    ref={ref}
    className={tw(
      "peer size-6 shrink-0 rounded-lg disabled:cursor-not-allowed disabled:opacity-50 data-[state=checked]:bg-primary-500 data-[state=checked]:text-white",
      "focus-visible:ring-ring border shadow focus:ring-primary-500 focus:ring-opacity-25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2",
      className,
      errored ? "border-error" : "border-primary-500",
    )}
    {...props}
  >
    <CheckboxPrimitive.Indicator className="text-current flex items-center justify-center">
      <Check className="size-full font-medium" />
    </CheckboxPrimitive.Indicator>
  </CheckboxPrimitive.Root>
));
Checkbox.displayName = CheckboxPrimitive.Root.displayName;

export { Checkbox };
