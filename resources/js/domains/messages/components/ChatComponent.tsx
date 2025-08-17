import type { PropsWithChildren } from "react";

import { ChatHeader } from "~/domains/messages/components/ChatHeader.tsx";
import { ChatInput } from "~/domains/messages/components/ChatInput.tsx";
import { ChatLists } from "~/domains/messages/components/ChatLists.tsx";
import { ChatMessages } from "~/domains/messages/components/ChatMessages.tsx";

const ChatComponent = ({ children }: PropsWithChildren) => {
  return (
    <div className="grid h-full w-full grid-flow-col grid-cols-1 flex-row gap-0 lg:grid-cols-4 lg:gap-6 xl:grid-cols-3">
      {children}
    </div>
  );
};

ChatComponent.Header = ChatHeader;
ChatComponent.Messages = ChatMessages;
ChatComponent.Input = ChatInput;
ChatComponent.List = ChatLists;

export { ChatComponent };
