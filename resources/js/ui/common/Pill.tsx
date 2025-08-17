import type { VariantProps } from "tailwind-variants";
import { tv } from "tailwind-variants";

const pillVariants = tv({
  base: "rounded-full border font-semibold px-3 py-1 bg-white w-fit text-center flex items-center",
  variants: {
    variant: {
      primary: "border-primary-200 text-primary-500 ",
      disabled: "border-gray-200 text-gray-500",
    },
    size: {
      sm: "text-sm ",
      md: "text-base",
      lg: "text-lg",
    },
  },
  defaultVariants: {
    variant: "primary",
    size: "md",
  },
});

type PillVariantProps = VariantProps<typeof pillVariants>;

interface PillProps extends PillVariantProps {
  text: string;
  className?: string;
}

export const Pill = ({ text, variant, size, className }: PillProps) => {
  return (
    <span className={pillVariants({ variant, size, className })}>{text}</span>
  );
};
