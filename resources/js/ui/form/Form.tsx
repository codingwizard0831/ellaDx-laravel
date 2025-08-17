import type { HTMLAttributes } from "react";

import { tw } from "~/utils";

export const Form = ({
  children,
  className,
  ...rest
}: HTMLAttributes<HTMLFormElement>) => {
  return (
    <form
      className={tw(
        "flex h-full w-full flex-col gap-2.5 self-center",
        className,
      )}
      {...rest}
    >
      {children}
    </form>
  );
};
