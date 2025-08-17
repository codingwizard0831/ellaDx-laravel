import sanitize from "sanitize-html";

import { ChatBadgeStatus } from "~/domains/messages/components/ChatBadgeStatus.tsx";
import { ChatCircle } from "~/domains/messages/components/ChatCircle.tsx";
import type { Chat } from "~/domains/messages/types/types.ts";
import { tw } from "~/utils";
import { ChatBadgeUnreadMessages } from "./ChatBadgeUnreadMessages";

interface ChatItemProps {
  chat: Chat;
  isOpen: boolean;
}

export const ChatListItem = ({ chat, isOpen }: ChatItemProps) => {
  const messageSanitized = sanitize(chat.lastMessageContent ?? "", {
    allowedTags: [],
  });

  return (
    <article
      className={tw(
        "flex min-h-22 w-full flex-row items-center border-b border-b-gray-100 p-4 hover:bg-secondary-100",
        isOpen && "bg-secondary-100",
      )}
    >
      <div className="mr-2 flex-shrink-0">
        <ChatCircle name={chat.name} />
      </div>

      <div className="flex min-w-0 flex-1 flex-col justify-center overflow-hidden">
        <p className="truncate text-left font-semibold text-gray-800">
          {chat.name}
        </p>
        <p className="truncate text-left text-sm text-gray-500">
          {messageSanitized}
        </p>
      </div>

      <div className="ml-auto flex min-w-28 flex-shrink-0 items-center justify-stretch gap-2">
        <div className="flex w-8 justify-center">
          {chat.unreadMessagesCount > 0 && (
            <ChatBadgeUnreadMessages count={chat.unreadMessagesCount} />
          )}
        </div>
        <div className="flex w-16 justify-center">
          <ChatBadgeStatus status={chat.status} />
        </div>
      </div>
    </article>
  );
};
