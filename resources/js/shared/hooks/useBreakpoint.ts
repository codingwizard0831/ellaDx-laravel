import { useLayoutEffect, useState } from "react";
import resolveConfig from "tailwindcss/resolveConfig";

// I don't like this 🥀
import tailwindConfig from "../../../../tailwind.config";

const config = resolveConfig(tailwindConfig);

const screens = config.theme.screens;
type Breakpoint = keyof typeof screens;

export const useBreakpoint = (breakpoint: Breakpoint) => {
  const [match, setMatch] = useState(() => {
    const value = screens[breakpoint] ?? "999999px";
    const query = window.matchMedia(`(min-width: ${value})`);
    return query.matches;
  });

  useLayoutEffect(() => {
    if (!("matchMedia" in window)) return undefined;

    const value = screens[breakpoint] ?? "999999px";
    const query = window.matchMedia(`(min-width: ${value})`);

    setMatch(query.matches);

    function track() {
      setMatch(query.matches);
    }

    query.addEventListener("change", track);

    return () => query.removeEventListener("change", track);
  }, [breakpoint]);

  return match;
};
