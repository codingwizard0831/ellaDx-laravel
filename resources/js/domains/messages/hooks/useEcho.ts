import { useEffect, useState } from "react";
import Echo from "laravel-echo";
import Pusher from "pusher-js";

import { env } from "~/env.ts";
import { useUserStore } from "~/stores/useUserStore.ts";

// @ts-ignore
window.Pusher = Pusher;

export const useEcho = () => {
  const { token } = useUserStore();
  const [echo, setEcho] = useState<Echo<"reverb">>();

  useEffect(() => {
    const appKey = env.VITE_REVERB_APP_KEY;
    const host = env.VITE_REVERB_HOST;

    if (appKey && host) {
      setEcho(
        new Echo({
          broadcaster: "reverb",
          key: env.VITE_REVERB_APP_KEY,
          wsHost: env.VITE_REVERB_HOST,
          wsPort: env.VITE_REVERB_PORT ?? 80,
          wssPort: env.VITE_REVERB_PORT ?? 443,
          forceTLS: (env.VITE_REVERB_SCHEME ?? "https") === "https",
          enabledTransports: ["ws"],
          bearerToken: token,
        }),
      );
    }
  }, []);

  return echo;
};
