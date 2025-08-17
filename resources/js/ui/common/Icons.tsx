import type { SVGProps } from "~/shared.types";
import { tw } from "~/utils";

interface IconWrapperProps extends SVGProps {
  size?: "sm" | "md" | "lg" | "xl";
}

export const IconWrapper = ({
  size = "md",
  className,
  style,
  children,
}: IconWrapperProps) => (
  <div
    className={tw(
      "flex flex-row items-center",
      size === "sm" && "h-5 w-5",
      size === "md" && "h-6 w-6",
      size === "lg" && "h-7 w-7",
      size === "xl" && "h-10 w-10",
      className,
    )}
    style={style}
  >
    {children}
  </div>
);
