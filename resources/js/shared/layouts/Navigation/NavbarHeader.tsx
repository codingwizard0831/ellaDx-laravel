import { Icon as Iconify } from "@iconify/react";
import { useLocation } from "react-router-dom";

import { useBreakpoint } from "~/hooks";
import { ROUTES } from "~/router";
import { tw } from "~/shared";
import { Menu } from "~/ui/icons";
import { Close } from "~/ui/icons/Close";
import { UnreadMessagesNotificationIcon } from "~/ui/icons/UnreadMessagesNotificationIcon";

interface NavbarHeaderProps {
  show: boolean;
  toggleVisibility: () => void;
}

export const NavbarHeader = ({ show, toggleVisibility }: NavbarHeaderProps) => {
  const isSmOrBiggerScreen = useBreakpoint("sm");
  const { pathname } = useLocation();
  const isNotHomeRoute = pathname !== ROUTES.home;
  const showFullLogo = isSmOrBiggerScreen || show || isNotHomeRoute;
  const showWhiteHamburgerMenu = isSmOrBiggerScreen || show || !isNotHomeRoute;

  const iconClassName = showWhiteHamburgerMenu
    ? "text-white"
    : "text-primary-700";

  const getBgColor = () => {
    if (isSmOrBiggerScreen || show) return "bg-white";
    return pathname === ROUTES.home ? "bg-primary-500" : "bg-primary-50";
  };
  return (
    <div
      className={tw(
        "flex max-h-h-navbar w-full items-center justify-between px-4 py-7 sm:py-6",
        getBgColor(),
      )}
    >
      <img
        src={showFullLogo ? "/logo.svg" : "/logo-icon.svg"}
        alt="Logo"
        className={showFullLogo ? "w-40 px-2 md:h-11 md:w-fit" : "size-16"}
      />

      <button className="block sm:hidden" onClick={toggleVisibility}>
        {show ? (
          <Close className={iconClassName} />
        ) : (
          <UnreadMessagesNotificationIcon>
            <Menu className={iconClassName} />
          </UnreadMessagesNotificationIcon>
        )}
      </button>

      {show ? (
        <Iconify
          icon={"ph:x-bold"}
          className="size-6 text-gray-500 sm:hidden"
          onClick={toggleVisibility}
        />
      ) : null}
    </div>
  );
};
