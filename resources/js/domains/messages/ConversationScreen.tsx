import { useEffect } from "react";
import { useNavigate, useParams } from "react-router-dom";

import { useChatContext } from "~/domains/messages/contexts/useChatContext";
import { useBreakpoint } from "~/hooks";
import { ROUTES } from "~/router";
import { ChatComponent } from "./components/ChatComponent";

export const ConversationScreen = () => {
  const { chatId } = useParams();

  const isLgOrBiggerScreen = useBreakpoint("lg");

  const { selectedChat, setSelectedChat, chats } = useChatContext();

  const navigate = useNavigate();

  useEffect(() => {
    if (!selectedChat && chatId) {
      const chat = chats.find((chat) => chat.id === chatId);
      if (chat) {
        setSelectedChat(chat);
      } else {
        navigate(ROUTES.messages);
      }
    }
  }, [chats, chatId, selectedChat, navigate, setSelectedChat]);

  useEffect(() => {
    if (isLgOrBiggerScreen) {
      navigate(ROUTES.messages);
    }
  }, [isLgOrBiggerScreen, navigate]);

  if (!selectedChat && !chatId) {
    return null;
  }

  if (!selectedChat) {
    return <p>Loading</p>;
  }

  const onBack = () => {
    setSelectedChat(undefined);
    navigate(ROUTES.messages);
  };

  return (
    <ChatComponent>
      <ChatComponent.Messages
        containerClassName="2xl:w-full lg:col-span-3"
        chatContainerClassName="lg:max-h-[calc(100vh-72px)]"
        header={<ChatComponent.Header onBack={onBack} chat={selectedChat} />}
        footer={<ChatComponent.Input chat={selectedChat} />}
      />
    </ChatComponent>
  );
};
