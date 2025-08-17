import { ChatBadgeStatus } from "~/domains/messages/components/ChatBadgeStatus.tsx";
import { ChatCircle } from "~/domains/messages/components/ChatCircle.tsx";
import type { Chat } from "~/domains/messages/types/types.ts";
import { ArrowBack } from "~/ui/icons/ArrowBack.tsx";

export const ChatHeader = ({
  onBack,
  chat,
}: {
  chat?: Chat;
  onBack?: () => void;
}) => {
  return (
    <div>
      <div className="absolute z-20 flex min-h-chat-header w-full flex-row items-center border-b-[1.5px] border-b-gray-100 bg-white px-6">
        {onBack && (
          <button onClick={() => onBack()}>
            <ArrowBack className="mr-3" />
          </button>
        )}
        {chat && <ChatCircle name={chat?.name} />}
        <div className="ml-2 flex w-full flex-col lg:ml-3">
          <div className="flex flex-row justify-between">
            <div className="flex max-w-[60%] flex-row items-center">
              <p className="font-semibold">{chat?.name}</p>
            </div>
            <div className="flex items-center">
              {chat?.status && <ChatBadgeStatus status={chat.status} />}
            </div>
          </div>
        </div>
      </div>
      <hr />
    </div>
  );
};
