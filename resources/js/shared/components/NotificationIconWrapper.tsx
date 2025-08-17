import type { ReactNode } from "react";

import { tw } from "~/utils";

interface NotificationIconWrapperProps {
  children: ReactNode;
  className?: string;
}

export const NotificationIconWrapper = ({
  children,
  className,
}: NotificationIconWrapperProps) => {
  return (
    <div className={tw("relative", className)}>
      {children}
      <NotificationDot />
    </div>
  );
};

const NotificationDot = () => (
  <span
    className={
      "absolute -right-0.5 -top-0.5 flex aspect-square size-3 rounded-full bg-notification"
    }
  ></span>
);
