import { Pill } from "~/ui";

const CHAT_STATUS_VARIANTS = {
  open: { text: "Open", variant: "primary" },
  closed: { text: "Closed", variant: "disabled" },
} as const;

type ChatBadgeStatus = keyof typeof CHAT_STATUS_VARIANTS;

interface ChatBadgeStatusProps {
  status: ChatBadgeStatus;
}

export const ChatBadgeStatus = ({ status }: ChatBadgeStatusProps) => {
  const { text, variant } = CHAT_STATUS_VARIANTS[status];
  return <Pill text={text} variant={variant} />;
};
