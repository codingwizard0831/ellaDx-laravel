import type { JSX } from "react";
import React from "react";
import type { VariantProps } from "tailwind-variants";
import { tv } from "tailwind-variants";

import { tw } from "~/utils";

const headingVariants = tv({
  variants: {
    variant: {
      s: "text-2xl font-semibold text-secondary-800 md:text-4xl font-poppins",
      xs: "text-xl font-semibold text-gray-800 font-poppins",
    },
  },
  defaultVariants: {
    variant: "s",
  },
});

const variantToTag = {
  s: "h4",
  xs: "h5",
} as const;

export const Heading = ({
  as,
  className = "",
  children,
  variant = "s",
  ...props
}: React.HTMLAttributes<HTMLHeadingElement> &
  VariantProps<typeof headingVariants> & {
    as?: "h1" | "h2" | "h3" | "h4" | "h5" | "h6";
  }) => {
  const Tag: keyof JSX.IntrinsicElements = as ?? variantToTag[variant];

  return (
    <Tag className={tw(headingVariants({ variant }), className)} {...props}>
      {children}
    </Tag>
  );
};
