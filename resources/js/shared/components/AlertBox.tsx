import type { ReactNode } from "react";
import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";

import { tw } from "~/shared";
import { Close } from "~/ui/icons";

interface InfoBoxProps {
  title: string;
  content: ReactNode;
  icon: ReactNode;
  className?: string;
  storageKey?: string;
  navigateTo?: string;
}

export const AlertBox = ({
  title,
  content,
  icon,
  className = "",
  storageKey,
  navigateTo,
}: InfoBoxProps) => {
  const [isVisible, setIsVisible] = useState(true);
  const navigate = useNavigate();
  useEffect(() => {
    if (!storageKey) return;
    const dismissed = localStorage.getItem(storageKey);
    if (dismissed === "true") {
      setIsVisible(false);
    }
  }, [storageKey]);

  if (!isVisible) return;

  const handleClose = (e: React.MouseEvent<HTMLButtonElement, MouseEvent>) => {
    e.stopPropagation();
    setIsVisible(false);
    if (storageKey) {
      localStorage.setItem(storageKey, "true");
    }
  };

  return (
    <button
      className={tw(
        "flex rounded-xl border border-solid border-secondary-800 p-4 text-left",
        className,
      )}
      onClick={() => navigateTo && navigate(navigateTo)}
    >
      <div className="flex w-full items-start gap-3">
        {icon}
        <div className="flex flex-1 flex-col gap-1 text-secondary-800">
          <h6 className="font-medium">{title}</h6>
          <div className="text-text-base">{content}</div>
        </div>
        <button onClick={handleClose} aria-label="Close">
          <Close className="size-3 text-secondary-800" />
        </button>
      </div>
    </button>
  );
};
