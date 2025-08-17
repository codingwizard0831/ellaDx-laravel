import type { AxiosError } from "axios";
import axios from "axios";
import mem from "mem";
import { toast } from "react-toastify";

import { env } from "~/env";
import { ROUTES } from "~/router";
import { ERROR_MESSAGES } from "~/shared/constants";
import { useUserStore } from "~/stores/useUserStore";
import type { ServiceResponse } from "./api.types";

export const baseApiConfiguration = {
  baseURL: env.VITE_API_URL,
  headers: {
    "Content-Type": "application/json",
  },
};

const privateApi = axios.create(baseApiConfiguration);
const publicApi = axios.create(baseApiConfiguration);

publicApi.interceptors.request.use(
  (config) => {
    if (!navigator.onLine) {
      toast.error(ERROR_MESSAGES.NETWORK);
      return Promise.reject(new Error(ERROR_MESSAGES.NETWORK));
    }
    return config;
  },
  (error) => Promise.reject(error),
);

privateApi.interceptors.request.use(
  (config) => {
    if (!navigator.onLine) {
      toast.error(ERROR_MESSAGES.NETWORK);
      return Promise.reject(new Error(ERROR_MESSAGES.NETWORK));
    }
    const { token } = useUserStore.getState();
    if (token) config.headers.set("Authorization", `Bearer ${token}`);
    return config;
  },
  (error) => Promise.reject(error),
);

interface RefreshTokenResponse {
  expiresIn: number;
  accessToken: string;
  tokenType: string;
}

export const logout = () => {
  useUserStore.getState().reset();
  window.location.href = ROUTES.auth.signIn;
};

const refreshToken = async () => {
  const refreshApi = axios.create(baseApiConfiguration);

  const response = await refreshApi.post<ServiceResponse<RefreshTokenResponse>>(
    "/auth/refresh-token",
    {},
    { headers: { Authorization: `Bearer ${useUserStore.getState().token}` } },
  );

  if (!response.data.success) {
    return logout();
  }

  return response.data.data.accessToken;
};

const memoizedRefreshToken = mem(refreshToken, { maxAge: 10000 });

privateApi.interceptors.response.use(
  (response) => response,
  async (error: AxiosError) => {
    if (error?.response?.status === 401) {
      const { setToken, token: prevToken } = useUserStore.getState();
      try {
        const token = await memoizedRefreshToken();

        if (token === prevToken) {
          return logout();
        }

        if (token) {
          setToken(token);
          return privateApi({
            ...error.config,
            headers: { Authorization: `Bearer ${token}` },
          });
        }
      } catch {
        logout();
      }
    }
    return Promise.reject(error);
  },
);

export const getApi = ({ isPrivateApi } = { isPrivateApi: true }) =>
  isPrivateApi ? privateApi : publicApi;
