import type { ReactNode } from "react";

import { ROUTES } from "~/router/constants";
import { Document, House, Message, Superbill, User } from "~/ui/icons";
import { UnreadMessagesNotificationIcon } from "~/ui/icons/UnreadMessagesNotificationIcon";

export interface NavigationItem {
  label: string;
  path: string;
  icon: ReactNode;
  isFooter: boolean;
}

export const NAVIGATION_ITEMS: NavigationItem[] = [
  {
    label: "Home",
    path: ROUTES.home,
    icon: <House />,
    isFooter: false,
  },
  {
    label: "Messages",
    path: ROUTES.messages,
    icon: (
      <UnreadMessagesNotificationIcon>
        <Message />
      </UnreadMessagesNotificationIcon>
    ),
    isFooter: false,
  },
  {
    label: "Superbills",
    path: ROUTES.superbills,
    icon: <Superbill />,
    isFooter: false,
  },
  {
    label: "Documents",
    path: ROUTES.documents,
    icon: <Document />,
    isFooter: false,
  },
  {
    label: "My account",
    path: ROUTES.myAccount,
    icon: <User />,
    isFooter: true,
  },
];
