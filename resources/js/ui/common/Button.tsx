import * as React from "react";
import { Slot } from "@radix-ui/react-slot";
import type { VariantProps } from "tailwind-variants";
import { tv } from "tailwind-variants";

import { tw } from "~/utils";

const buttonVariants = tv({
  base: [
    "inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-xl text-sm font-medium transition-colors disabled:pointer-events-none disabled:bg-gray-100 disabled:text-gray-300 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0",
    "focus-visible:outline-none focus-visible:ring focus-visible:ring-ring focus:outline-none focus:ring focus:ring-primary-500 focus:ring-opacity-25",
  ],
  variants: {
    variant: {
      default:
        "bg-primary-500 text-white shadow hover:bg-secondary-800 font-bold",
      outlined:
        "bg-transparent border border-primary-500 text-primary-500 shadow hover:bg-primary-50 font-bold",
      pagination:
        "bg-transparent border border-primary-500 text-primary-500 shadow font-bold bg-white",
      transparent: "bg-primary-100 text-primary-800 w-fit px-8",
    },
    size: {
      default: "px-6 py-2 md:px-[60px]",
      pagination: "px-4 py-3",
    },
  },
  defaultVariants: {
    variant: "default",
    size: "default",
  },
});

export interface ButtonProps
  extends React.ButtonHTMLAttributes<HTMLButtonElement>,
    VariantProps<typeof buttonVariants> {
  asChild?: boolean;
}

const Button = React.forwardRef<HTMLButtonElement, ButtonProps>(
  ({ className, variant, size, asChild = false, ...props }, ref) => {
    const Comp = asChild ? Slot : "button";
    return (
      <Comp
        className={tw(buttonVariants({ variant, size, className }))}
        ref={ref}
        {...props}
      />
    );
  },
);
Button.displayName = "Button";

export { Button, buttonVariants };
