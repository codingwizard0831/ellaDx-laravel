import * as React from "react";
import * as RadioGroupPrimitive from "@radix-ui/react-radio-group";

import { tw } from "~/utils";
import { IconWrapper } from "../common";
import { Check } from "../icons/Check";
import { Circle } from "../icons/Circle";
import { Label } from "./Label";

type Variants = "default" | "check";

export interface RadioGroupProps
  extends React.ComponentPropsWithoutRef<typeof RadioGroupPrimitive.Root> {
  label?: string;
}

const RadioGroup = React.forwardRef<
  React.ElementRef<typeof RadioGroupPrimitive.Root>,
  RadioGroupProps
>(({ className, label, ...props }, ref) => {
  return (
    <div>
      {label && <Label label={label} />}
      <RadioGroupPrimitive.Root
        className={tw("grid gap-2", className)}
        {...props}
        ref={ref}
      />
    </div>
  );
});
RadioGroup.displayName = RadioGroupPrimitive.Root.displayName;

interface RadioGroupItem
  extends React.ComponentPropsWithoutRef<typeof RadioGroupPrimitive.Item> {
  variant?: Variants;
}

const RadioGroupItem = React.forwardRef<
  React.ElementRef<typeof RadioGroupPrimitive.Item>,
  RadioGroupItem
>(({ className, variant = "default", ...props }, ref) => {
  return (
    <RadioGroupPrimitive.Item
      ref={ref}
      className={tw(
        "aspect-square size-4 rounded-full text-base",
        "ring-offset-background focus-visible:ring-ring border border-primary-500 focus:outline-none focus:ring-primary-500 focus:ring-opacity-25 focus-visible:ring-2 focus-visible:ring-offset-2",
        variant === "check" && "data-[state=checked]:bg-primary-500",
        className,
      )}
      {...props}
    >
      <RadioGroupPrimitive.Indicator className="flex items-center justify-center">
        <IconWrapper className="size-3">
          {variant === "check" && (
            <Check className="size-full fill-white font-medium" />
          )}
          {variant === "default" && (
            <Circle className="size-full fill-primary-500 stroke-none" />
          )}
        </IconWrapper>
      </RadioGroupPrimitive.Indicator>
    </RadioGroupPrimitive.Item>
  );
});
RadioGroupItem.displayName = RadioGroupPrimitive.Item.displayName;

export { RadioGroup, RadioGroupItem };
