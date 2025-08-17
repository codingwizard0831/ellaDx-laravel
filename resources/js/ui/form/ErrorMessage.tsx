import type { ComponentPropsWithoutRef } from "react";

import { tw } from "~/utils";

const invisiblePlaceholder = "\u200b";

export const ErrorMessage = ({
  children,
  className,
}: ComponentPropsWithoutRef<"p">) => (
  <p className={tw("block text-left text-sm text-error opacity-80", className)}>
    {children ?? invisiblePlaceholder}
  </p>
);
