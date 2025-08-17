interface ChatInvitee {
  id: string;
  email: string;
  name: string;
  isPatient: boolean;
}

export const CHAT_STATUSES = {
  OPEN: "open",
  CLOSED: "closed",
} as const;

export type ChatStatus = (typeof CHAT_STATUSES)[keyof typeof CHAT_STATUSES];
export interface Chat {
  id: string;
  name: string;
  lastMessageContent: string | null;
  status: ChatStatus;
  invitees: ChatInvitee[];
  readOnly: boolean;
  unreadMessagesCount: number;
}

export interface Message {
  id: string;
  content: string;
  deletedByUser: boolean;
  creator: {
    id: string;
    name: string;
  };
  createdAt: string;
  viewed: boolean;
}

export const CHAT_SORTS = {
  CREATED_AT_DESC: "CREATED_AT_DESC",
  CREATED_AT_ASC: "CREATED_AT_ASC",
} as const;

export type ChatAvailableSorts = keyof typeof CHAT_SORTS;
