import { ChatListItem } from "~/domains/messages/components/ChatListItem.tsx";
import { ChatListItemSkeleton } from "~/domains/messages/components/ChatListItemSkeleton.tsx";
import { useChatContext } from "~/domains/messages/contexts/useChatContext";
import type { Chat } from "~/domains/messages/types/types.ts";

interface ChatListsProps {
  onSelectChat: (chat: Chat) => void;
}

export const ChatLists = ({ onSelectChat }: ChatListsProps) => {
  const {
    chats,
    selectedChat,
    queryChat: { isLoading },
  } = useChatContext();

  return (
    <aside className="h-full w-full lg:col-span-2 xl:col-span-1">
      <div className="flex h-full w-full flex-col gap-6">
        <ul className="h-full w-full overflow-hidden rounded-2xl border border-solid border-gray-100 bg-white">
          {isLoading && (
            <li>
              <ChatListItemSkeleton count={4} />
            </li>
          )}
          {chats.map((chat) => (
            <li key={`chat-item-${chat.id}`}>
              <button className="w-full" onClick={() => onSelectChat(chat)}>
                <ChatListItem
                  chat={chat}
                  isOpen={chat.id === selectedChat?.id}
                />
              </button>
            </li>
          ))}
          {!isLoading && chats.length === 0 && (
            <li className="p-4">
              <p className="font-sans text-text-base font-normal text-gray-400">
                No conversations to show.
              </p>
            </li>
          )}
        </ul>
      </div>
    </aside>
  );
};
