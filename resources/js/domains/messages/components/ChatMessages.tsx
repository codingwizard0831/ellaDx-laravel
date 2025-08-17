import type { ReactElement } from "react";
import { useEffect, useMemo, useRef } from "react";
import { format, formatISO, parseISO } from "date-fns";

import {
  CHAT_MESSAGE_VARIANTS,
  ChatMessage,
} from "~/domains/messages/components/ChatMessage.tsx";
import { useChatContext } from "~/domains/messages/contexts/useChatContext.ts";
import type { Message } from "~/domains/messages/types/types.ts";
import { useUserStore } from "~/stores/useUserStore.ts";
import { tw } from "~/utils";

export interface ChatConversationProps {
  header?: ReactElement;
  containerClassName?: string;
  chatContainerClassName?: string;
  footer?: ReactElement;
}

export const ChatMessages = ({
  header,
  footer,
  containerClassName,
  chatContainerClassName,
}: ChatConversationProps) => {
  const divRef = useRef<HTMLDivElement>(null);
  const user = useUserStore((s) => s.user)!;
  const { selectedChat: chat, messages } = useChatContext();

  const chatMessages = chat ? (messages[chat.id] ?? []) : [];
  const messagesGroupedByDay = useMemo(() => {
    return chatMessages.toReversed().reduce(
      (acc, message) => {
        const day = formatISO(message.createdAt).split("T")[0];
        acc[day] = acc[day] ?? [];
        acc[day].push(message);
        return acc;
      },
      {} as Record<string, Message[]>,
    );
  }, [chatMessages]);

  const scrollDown = () => {
    if (divRef.current) {
      divRef.current.scrollTop = divRef.current.scrollHeight;
    }
  };

  useEffect(() => {
    scrollDown();
  }, [messagesGroupedByDay]);

  return (
    <section
      className={tw(
        "relative col-span-3 h-full w-full justify-between overflow-hidden border border-gray-100 bg-white md:col-span-1 lg:col-span-2 2xl:w-auto 2xl:min-w-[600px]",
        containerClassName,
      )}
    >
      {header}
      <div
        className={tw(
          "flex h-full max-h-[calc(100vh-72px)] w-auto flex-col overflow-hidden pb-[72px] md:pb-0 lg:max-h-[calc(100vh-72px-100px)] lg:pb-0",
          header && "pt-chat-header",
          chatContainerClassName,
        )}
      >
        <div
          ref={divRef}
          className={tw(
            "overflow-y-auto overscroll-none pb-8",
            footer && "lg:mb-chat-input",
          )}
        >
          {Object.keys(messagesGroupedByDay).map((day) => (
            <div
              className="px-4 pb-4 pt-[22px] lg:px-6 lg:pb-7 lg:pt-8"
              key={day}
            >
              <div className="relative my-8 flex h-[17px] flex-row items-center justify-center">
                <p className="z-10 flex bg-white px-4 font-sans text-text-base font-normal text-gray-400">
                  {format(parseISO(day), "MMMM d")}
                </p>
                <hr className="absolute w-full border-[.5px] border-gray-200" />
              </div>
              <ul key={day} className="flex flex-col gap-8">
                {messagesGroupedByDay[day].map((message) => (
                  <li key={`day-${day}-message-${message.id}"}`}>
                    <ChatMessage
                      message={message}
                      type={
                        message.creator.id === user.id
                          ? CHAT_MESSAGE_VARIANTS.owner
                          : CHAT_MESSAGE_VARIANTS.base
                      }
                    />
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>
        {footer}
      </div>
    </section>
  );
};
