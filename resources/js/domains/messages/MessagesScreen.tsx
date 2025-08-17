import { useEffect } from "react";
import { useNavigate } from "react-router-dom";

import { ChatComponent } from "~/domains/messages/components/ChatComponent.tsx";
import { useChatContext } from "~/domains/messages/contexts/useChatContext.ts";
import type { Chat } from "~/domains/messages/types/types.ts";
import { useBreakpoint } from "~/hooks";
import { ROUTES } from "~/router";
import { Heading } from "~/ui";

export const MessagesScreen = () => {
  const isLgOrBiggerScreen = useBreakpoint("lg");
  const { setSelectedChat, selectedChat: chat, chats } = useChatContext();
  const navigate = useNavigate();

  useEffect(() => {
    // Pick first chat on large screens
    if (!chat && isLgOrBiggerScreen && chats.length > 0) {
      setSelectedChat(chats[0]);
    }
  }, [chats, isLgOrBiggerScreen, setSelectedChat]);

  const onSelectChat = (chat: Chat) => {
    setSelectedChat(chat);
    if (!isLgOrBiggerScreen) {
      navigate(ROUTES.chatMessages.replace(":chatId", chat.id));
    }
  };

  return (
    <>
      <Heading variant="s">Messages</Heading>
      <ChatComponent>
        <ChatComponent.List onSelectChat={onSelectChat} />
        {isLgOrBiggerScreen && (
          <ChatComponent.Messages
            containerClassName="rounded-2xl"
            header={<ChatComponent.Header chat={chat} />}
            footer={<ChatComponent.Input chat={chat} />}
          />
        )}
      </ChatComponent>
    </>
  );
};
