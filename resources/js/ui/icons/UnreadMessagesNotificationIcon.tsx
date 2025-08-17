import type { ReactNode } from "react";
import { useMemo } from "react";

import { useChatApi } from "~/domains/messages/hooks/useChatApi";
import { NotificationIconWrapper } from "~/shared/components/NotificationIconWrapper";

interface UnreadMessagesNotificationIconProps {
  children: ReactNode;
}

export const UnreadMessagesNotificationIcon = ({
  children,
}: UnreadMessagesNotificationIconProps) => {
  const { data: chatsResponse } = useChatApi().getChats();

  const chats = chatsResponse?.data.chats ?? [];

  const areUnreadMessages = useMemo(
    () => chats.some((chat) => chat.unreadMessagesCount > 0),
    [chats],
  );

  return areUnreadMessages ? (
    <NotificationIconWrapper>{children}</NotificationIconWrapper>
  ) : (
    children
  );
};
