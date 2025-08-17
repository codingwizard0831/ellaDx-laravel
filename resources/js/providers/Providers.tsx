import type { PropsWithChildren } from "react";
import React from "react";

import { ReactQueryProvider } from "./ReactQueryProvider";
import { SentryProvider } from "./sentry/SentryProvider";

import "react-loading-skeleton/dist/skeleton.css";

import { SkeletonTheme } from "react-loading-skeleton";

import tailwindConfig from "../../../tailwind.config.ts";

export const Providers = ({ children }: PropsWithChildren) => {
  return (
    <SkeletonTheme baseColor={tailwindConfig.theme.colors.primary["100"]}>
      <ReactQueryProvider>
        <SentryProvider>{children}</SentryProvider>
      </ReactQueryProvider>
    </SkeletonTheme>
  );
};
