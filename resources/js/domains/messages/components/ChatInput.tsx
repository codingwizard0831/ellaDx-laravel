import { zodResolver } from "@hookform/resolvers/zod";
import { useForm } from "react-hook-form";
import { z } from "zod";

import { ChatReadOnlyBanner } from "~/domains/messages/components/ChatReadOnlyBanner.tsx";
import { useChatApi } from "~/domains/messages/hooks/useChatApi.ts";
import type { Chat } from "~/domains/messages/types/types.ts";
import { CHAT_STATUSES } from "~/domains/messages/types/types.ts";
import { tw } from "~/shared";
import { IconWrapper } from "~/ui";
import { Spinner } from "~/ui/icons";
import { SendIcon } from "~/ui/icons/SendIcon.tsx";

const messageSchema = z.object({
  message: z.string().min(1),
});

type MessageSchemaType = z.infer<typeof messageSchema>;

export const ChatInput = ({ chat }: { chat?: Chat }) => {
  const { mutate: sendChatMessage, isPending } = useChatApi().sendChatMessage(
    chat?.id,
  );

  const {
    handleSubmit,
    register,
    reset,
    formState: { isValid },
  } = useForm<MessageSchemaType>({
    resolver: zodResolver(messageSchema),
    defaultValues: { message: "" },
  });

  const onSubmit = ({ message }: MessageSchemaType) => {
    sendChatMessage(message);
    reset();
  };

  if (chat?.readOnly) {
    return (
      <ChatReadOnlyBanner
        message={
          chat?.status === CHAT_STATUSES.CLOSED
            ? "This chat was closed by the provider. If you have any questions please contact the support team."
            : "This chat is read-only. If you have any questions please contact the support team."
        }
      />
    );
  }

  return (
    <form onSubmit={handleSubmit(onSubmit)}>
      <fieldset className="fixed bottom-0 w-full border-none md:absolute">
        <div className="relative flex h-full w-full flex-row items-center">
          <input
            id="chat-conversation-input"
            className="flex h-chat-input w-full resize-none border-gray-100 py-4 pr-16 align-middle outline-none placeholder:text-gray-500 focus:border-primary-500 focus:outline-none focus:ring focus:ring-primary-500 focus:ring-opacity-25 lg:rounded-b-2xl"
            autoComplete="off"
            placeholder="Write a message"
            {...register("message")}
            disabled={!chat}
          />
          <button
            type="submit"
            disabled={!chat || isPending || !isValid}
            className={tw(
              "absolute right-4 z-10 flex h-10 w-10 flex-row items-center justify-center rounded-[10px] bg-gray-300 disabled:bg-gray-100",
              isValid && "bg-primary-400",
            )}
          >
            {isPending ? (
              <IconWrapper size="sm">
                <Spinner className="size-5" />
              </IconWrapper>
            ) : (
              <SendIcon />
            )}
          </button>
        </div>
      </fieldset>
    </form>
  );
};
