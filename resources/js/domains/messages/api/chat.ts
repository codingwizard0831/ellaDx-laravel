import type { ServiceResponse } from "~/api";
import { getApi } from "~/api";
import type {
  Chat,
  ChatAvailableSorts,
  Message,
} from "~/domains/messages/types/types.ts";

interface GetChatsResponse {
  total: number;
  chats: Chat[];
}

export const getChats = async () => {
  const response =
    await getApi().get<ServiceResponse<GetChatsResponse>>("/chats");

  return response.data;
};

export interface GetChatMessagesParams {
  chatId: Chat["id"];
  sort: ChatAvailableSorts;
  page: number;
}

export interface GetChatMessagesResponse {
  messagesTotalCount: number;
  messages: Message[];
}

export const getChatMessages = async ({
  chatId,
  sort,
  page,
}: GetChatMessagesParams) => {
  const response = await getApi().get<ServiceResponse<GetChatMessagesResponse>>(
    `/chats/${chatId}/messages?page=${page}&sort=${sort}`,
  );

  return response.data;
};

export interface SendChatMessagePayload {
  chatId: Chat["id"];
  message: string;
}
export const sendChatMessage = ({ chatId, message }: SendChatMessagePayload) =>
  getApi().post<ServiceResponse<Message>>(`/chats/${chatId}/messages/`, {
    message,
  });
