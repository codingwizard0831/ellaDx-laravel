import { useEffect } from "react";
import { useQueryClient } from "@tanstack/react-query";

import { useEcho } from "~/domains/messages/hooks/useEcho.ts";
import type { Chat } from "~/domains/messages/types/types.ts";
import { useUserStore } from "~/stores/useUserStore.ts";

export const useChatSync = () => {
  const { user } = useUserStore();
  const echo = useEcho();
  const queryClient = useQueryClient();

  useEffect(() => {
    if (echo && user) {
      echo
        .private(`chats.users.${user.id}`)
        .listen(".ChatsUpdatedEvent", async (event: { chat: Chat }) => {
          await queryClient.invalidateQueries({
            queryKey: ["chatMessages", event.chat.id],
          });

          void queryClient.invalidateQueries({
            queryKey: ["chats"],
          });
        });
    }
  }, [echo, user]);
};
