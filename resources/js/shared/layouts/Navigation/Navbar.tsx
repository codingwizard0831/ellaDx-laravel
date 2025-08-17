import { useEffect } from "react";
import { useQueryClient } from "@tanstack/react-query";

import { logout } from "~/api";
import { useChatContext } from "~/domains/messages/contexts/useChatContext.ts";
import { useBreakpoint, useShowAtTop } from "~/hooks";
import { ROUTES } from "~/router";
import { SignOut } from "~/ui/icons";
import { tw } from "~/utils";
import { NavbarHeader } from "./NavbarHeader";
import { NavbarItem } from "./NavbarItem";
import type { NavigationItem } from "./navigationItems";
import { NAVIGATION_ITEMS } from "./navigationItems";

interface NavbarProps {
  setVisible: () => void;
  setInvisible: () => void;
  isVisible: boolean;
  toggleVisibility: () => void;
}

export const Navbar = ({
  setVisible,
  setInvisible,
  isVisible,
  toggleVisibility,
}: NavbarProps) => {
  const isSmOrBiggerScreen = useBreakpoint("sm");
  const show = useShowAtTop();

  const { clearContext, setSelectedChat } = useChatContext();

  const queryClient = useQueryClient();

  useEffect(() => {
    if (isSmOrBiggerScreen) {
      setVisible();
    } else {
      setInvisible();
    }
  }, [isSmOrBiggerScreen]);

  const handleItemClick = (path: NavigationItem["path"]) => {
    if (path !== ROUTES.messages) {
      setSelectedChat(undefined);
    }

    if (!isSmOrBiggerScreen) {
      setInvisible();
    }
  };

  const topNavigationItems = NAVIGATION_ITEMS.filter(
    ({ isFooter }) => !isFooter,
  );
  const footerNavigationItems = NAVIGATION_ITEMS.filter(
    ({ isFooter }) => isFooter,
  );

  return (
    <div
      className={tw(
        "fixed z-10 flex w-full bg-white sm:w-[280px] sm:flex-col",
        "transition-transform duration-150 ease-in-out",
        isVisible && !isSmOrBiggerScreen && "flex-grow flex-col",
        isVisible && "h-dvh",
        !isSmOrBiggerScreen && (show ? "translate-y-0" : "-translate-y-full"),
      )}
    >
      <NavbarHeader show={isVisible} toggleVisibility={toggleVisibility} />

      {(isVisible || isSmOrBiggerScreen) && (
        <nav className="flex flex-grow flex-col justify-between pb-4 text-lg text-gray-500">
          <ul className="flex flex-col items-start">
            {topNavigationItems.map(({ label, path, icon }) => (
              <NavbarItem
                key={label}
                to={path}
                icon={icon}
                label={label}
                onClick={() => handleItemClick(path)}
              />
            ))}
          </ul>

          <ul className="flex flex-col items-start justify-start">
            {footerNavigationItems.map(({ label, path, icon }) => (
              <NavbarItem
                key={label}
                to={path}
                icon={icon}
                label={label}
                onClick={() => handleItemClick(path)}
              />
            ))}
            <NavbarItem
              key="Sign out"
              to={ROUTES.auth.signIn}
              label={"Sign out"}
              icon={<SignOut />}
              onClick={() => {
                logout();
                clearContext();
                queryClient.clear();
              }}
            />
          </ul>
        </nav>
      )}
    </div>
  );
};
