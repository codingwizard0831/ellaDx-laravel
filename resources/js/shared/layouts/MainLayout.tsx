import { Outlet, useLocation, useMatch } from "react-router-dom";

import { ChatContext } from "~/domains/messages/contexts/useChatContext";
import { useChatInitialState } from "~/domains/messages/hooks/useChatInitialState.ts";
import { useBoolean, useBreakpoint } from "~/hooks";
import { ROUTES } from "~/router";
import { tw } from "~/utils";
import { Navbar } from "./Navigation/Navbar";

export const MainLayout = () => {
  const data = useChatInitialState();
  const {
    value: isNavbarVisible,
    setTrue: setVisible,
    setFalse: setInvisible,
    toggle: toggleVisibility,
  } = useBoolean();
  const isSmOrBiggerScreen = useBreakpoint("sm");
  const { pathname } = useLocation();
  const isHomeRoute = pathname === ROUTES.home;
  const isChatRoute = Boolean(useMatch(ROUTES.chatMessages));

  return (
    <ChatContext.Provider value={data}>
      <div className="relative flex h-full flex-col sm:flex-row sm:px-0">
        <Navbar
          setVisible={setVisible}
          setInvisible={setInvisible}
          isVisible={isNavbarVisible}
          toggleVisibility={toggleVisibility}
        />

        <main
          className={tw(
            "z-0 flex w-full flex-grow pt-h-navbar sm:pl-[280px] sm:pt-0",
            isNavbarVisible &&
              !isSmOrBiggerScreen &&
              "h-screen overflow-hidden",
            isHomeRoute ? "bg-primary-500" : "bg-primary-50",
          )}
        >
          <section
            className={tw(
              "flex w-full flex-col gap-y-8",
              isHomeRoute &&
                "bg-primary-500 xl:bg-primary-50 xl:px-16 xl:py-10",
              !isHomeRoute && !isChatRoute && "px-4 py-10 lg:px-16",
            )}
          >
            {(!isNavbarVisible || isSmOrBiggerScreen) && <Outlet />}
          </section>
        </main>
      </div>
    </ChatContext.Provider>
  );
};
