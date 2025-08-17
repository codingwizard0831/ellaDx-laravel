import type { Dispatch, SetStateAction } from "react";
import { createContext, useContext } from "react";

import type { Chat, Message } from "~/domains/messages/types/types.ts";

export interface ChatContextType {
  chats: Chat[];
  messages: Record<Chat["id"], Message[]>;
  selectedChat: Chat | undefined;
  setSelectedChat: Dispatch<SetStateAction<Chat | undefined>>;
  queryChat: {
    isLoading: boolean;
  };
  queryChatMessages: {
    isLoading: boolean;
  };
  clearContext: () => void;
}

export const ChatContext = createContext<ChatContextType | undefined>(
  undefined,
);

export const useChatContext = () => {
  const context = useContext(ChatContext);

  if (context === undefined) {
    throw new Error("useChatContext must be used within a ChatProvider");
  }

  return context;
};
