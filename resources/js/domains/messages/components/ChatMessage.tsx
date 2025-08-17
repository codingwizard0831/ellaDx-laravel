import sanitize from "sanitize-html";
import { tv } from "tailwind-variants";

import { ChatCircle } from "~/domains/messages/components/ChatCircle.tsx";
import type { Message } from "~/domains/messages/types/types.ts";
import { tw } from "~/utils";

type ChatMessageVariantTypes = keyof typeof CHAT_MESSAGE_VARIANTS;

interface ChatMessageProps {
  message: Message;
  type: ChatMessageVariantTypes;
}

export const CHAT_MESSAGE_VARIANTS = {
  owner: "owner",
  base: "base",
} as const;

const variants = tv({
  base: "flex flex-row w-full gap-4",
  variants: {
    type: {
      [CHAT_MESSAGE_VARIANTS.base]: "",
      [CHAT_MESSAGE_VARIANTS.owner]: "flex-row-reverse",
    },
  },
});

const variantMessage = tv({
  base: "max-w-[227px] 2xl:max-w-[600px] lg:max-w-[300px] p-4 rounded-2xl font-normal text-sm mb-2 font-sans break-words prose",
  variants: {
    type: {
      [CHAT_MESSAGE_VARIANTS.base]: "bg-primary-50 text-gray-500",
      [CHAT_MESSAGE_VARIANTS.owner]: "bg-primary-400 text-white",
    },
  },
});

export const ChatMessage = ({ message, type }: ChatMessageProps) => {
  const messageSanitized = sanitize(message.content ?? "", {
    allowedTags: [
      "a",
      "p",
      "un",
      "strong",
      "li",
      "ul",
      "ol",
      "i",
      "em",
      "u",
      "br",
    ],
  });

  return (
    <article className={variants({ type })}>
      <ChatCircle
        name={
          type === CHAT_MESSAGE_VARIANTS.owner
            ? undefined
            : message.creator.name
        }
      />
      <div
        className={tw(
          "flex flex-col",
          type === CHAT_MESSAGE_VARIANTS.owner && "justify-items-end",
        )}
      >
        <div
          className={variantMessage({ type })}
          dangerouslySetInnerHTML={{
            __html: messageSanitized,
          }}
        />
        <time
          className="font-sans text-xs text-gray-500"
          dateTime={message.createdAt}
        >
          {new Date(message.createdAt).toLocaleTimeString("en-US", {
            hour: "2-digit",
            minute: "2-digit",
            hour12: true,
          })}
        </time>
      </div>
    </article>
  );
};
