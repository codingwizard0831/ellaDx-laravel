import { Outlet } from "react-router-dom";

import { Background } from "~/ui/common/Background";
import { AuthenticationHero } from "../components";

export const AuthenticationLayout = () => {
  return (
    <div className="relative flex flex-col px-4 sm:flex-row sm:px-0">
      <div className="flex h-full flex-col gap-12 sm:w-1/2 sm:gap-16 sm:pt-6">
        <div className="flex w-full justify-center py-6 sm:justify-start sm:pl-20">
          <img src="/logo.png" alt="ella(dx) company logo" className="h-11" />
        </div>

        <main className="flex flex-grow flex-col px-3 py-6">
          <Outlet />
        </main>
      </div>

      <AuthenticationHero />

      <Background className="absolute -left-[280px] -top-[650px] -z-10 hidden lg:block" />
    </div>
  );
};
