import { tv } from "tailwind-variants";

const unreadMessageVariants = tv({
  base: "flex aspect-square size-5 items-center justify-center rounded-full bg-secondary-500 p-1 text-xs font-semibold text-white",
  variants: {},
  defaultVariants: {},
});

interface UnreadMessagesProps {
  count: number;
}

export const ChatBadgeUnreadMessages = ({ count }: UnreadMessagesProps) => {
  return <span className={unreadMessageVariants()}>{count}</span>;
};
