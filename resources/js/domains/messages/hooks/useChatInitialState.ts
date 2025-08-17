import { useEffect, useState } from "react";

import type { ChatContextType } from "~/domains/messages/contexts/useChatContext.ts";
import { useChatApi } from "~/domains/messages/hooks/useChatApi.ts";
import { useChatSync } from "~/domains/messages/hooks/useChatSync.ts";
import type { Chat, Message } from "~/domains/messages/types/types.ts";
import { CHAT_SORTS } from "~/domains/messages/types/types.ts";

export const useChatInitialState = (): ChatContextType => {
  const [selectedChat, setSelectedChat] = useState<Chat>();
  const [messages, setMessages] = useState<Record<Chat["id"], Message[]>>({});

  const { data: chatsResponse, isLoading: isLoadingChatList } =
    useChatApi().getChats();

  const { data: responseMessages, isLoading: isLoadingChatMessages } =
    useChatApi().getChatMessages(selectedChat?.id, {
      page: 1,
      sort: CHAT_SORTS.CREATED_AT_DESC,
    });

  const chats = chatsResponse?.data.chats ?? [];

  useEffect(() => {
    if (selectedChat && responseMessages) {
      setMessages((prevMessages) => ({
        ...prevMessages,
        [selectedChat.id]: responseMessages.data.messages,
      }));
    }
  }, [selectedChat, responseMessages]);

  useChatSync();

  const clearContext = () => {
    setSelectedChat(undefined);
    setMessages({});
  };

  return {
    chats: chats,
    selectedChat,
    messages,
    setSelectedChat,
    queryChat: {
      isLoading: isLoadingChatList,
    },
    queryChatMessages: {
      isLoading: isLoadingChatMessages,
    },
    clearContext,
  };
};
