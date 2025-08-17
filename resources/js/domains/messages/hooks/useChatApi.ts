import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";

import type { GetChatMessagesParams } from "~/domains/messages/api/chat.ts";
import {
  getChatMessages,
  getChats,
  sendChatMessage,
} from "~/domains/messages/api/chat.ts";
import type { Chat } from "~/domains/messages/types/types.ts";
import { CHAT_SORTS } from "~/domains/messages/types/types.ts";
import { handleMutationError } from "~/utils";

export const useChatApi = () => {
  const queryClient = useQueryClient();

  const useGetChatsQuery = () =>
    useQuery({
      queryKey: ["chats"],
      queryFn: getChats,
      staleTime: 10 * (60 * 1000),
    });

  const useGetChatMessagesQuery = (
    chatId?: Chat["id"],
    params: Pick<GetChatMessagesParams, "sort" | "page"> = {
      page: 1,
      sort: CHAT_SORTS.CREATED_AT_DESC,
    },
  ) =>
    useQuery({
      queryKey: ["chatMessages", chatId],
      queryFn: async () => {
        const response = await getChatMessages({
          ...params,
          chatId: chatId!,
        });

        queryClient.invalidateQueries({ queryKey: ["chats"] });

        return response;
      },
      enabled: !!chatId,
      staleTime: 10 * (60 * 1000),
    });

  const useSendMessageMutation = (chatId?: Chat["id"]) =>
    useMutation({
      mutationKey: ["sendMessage", chatId],
      mutationFn: (message: string) => {
        if (!chatId) {
          throw new Error("Chat ID is required");
        }

        return sendChatMessage({ chatId, message });
      },
      onSuccess: () => {
        void queryClient.invalidateQueries({
          queryKey: ["chatMessages", chatId],
        });

        void queryClient.invalidateQueries({
          queryKey: ["chats"],
        });
      },
      onError: (err) => handleMutationError(err),
    });

  return {
    getChats: useGetChatsQuery,
    getChatMessages: useGetChatMessagesQuery,
    sendChatMessage: useSendMessageMutation,
  };
};
