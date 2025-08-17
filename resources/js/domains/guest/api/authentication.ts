import { getApi } from "~/api";
import type {
  ResetPasswordRequestForm,
  SetPasswordForm,
  SignInForm,
} from "../models";

export const signIn = async (data: SignInForm) => {
  const response = await getApi({ isPrivateApi: false }).post(
    "/auth/login",
    data,
  );

  return response.data.data;
};

export const requestPasswordReset = async (data: ResetPasswordRequestForm) => {
  const response = await getApi({ isPrivateApi: false }).post(
    "/password/forgot",
    data,
  );

  return response.data.data;
};

interface SetPasswordPayload extends SetPasswordForm {
  token: string;
  email: string;
}

export const resetPassword = async (data: SetPasswordPayload) => {
  const response = await getApi({ isPrivateApi: false }).post(
    "/password/reset",
    data,
  );

  return response.data.data;
};

export const setUpPassword = async (data: SetPasswordPayload) => {
  const response = await getApi({ isPrivateApi: false }).post(
    "/password/setup",
    data,
  );

  return response.data.data;
};
