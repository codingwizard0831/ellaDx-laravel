import { useMutation } from "@tanstack/react-query";
import { useNavigate } from "react-router-dom";
import { toast } from "react-toastify";

import { ROUTES } from "~/router";
import { useUserStore } from "~/stores/useUserStore";
import { handleMutationError } from "~/utils";
import {
  requestPasswordReset,
  resetPassword,
  setUpPassword,
  signIn,
} from "../api/authentication";

export const useAuthentication = () => {
  const navigate = useNavigate();
  const setUser = useUserStore((s) => s.setUser);
  const setToken = useUserStore((s) => s.setToken);

  const requestPasswordResetMutation = useMutation({
    mutationFn: requestPasswordReset,
    onError: (err) => handleMutationError(err),
  });

  const resetPasswordMutation = useMutation({
    mutationFn: resetPassword,
    onError: (err) => handleMutationError(err),
  });

  const setUpPasswordMutation = useMutation({
    mutationFn: setUpPassword,
    onError: (err) => handleMutationError(err),
  });

  const signInMutation = useMutation({
    mutationFn: signIn,
    onSuccess: (data) => {
      const {
        accessToken,
        patient: { firstName, lastName, email, id, recordIdentifier },
      } = data;

      setUser({
        email,
        id,
        firstName,
        lastName,
        isFromMigration: Boolean(recordIdentifier),
      });
      setToken(accessToken);

      toast.success(`Welcome back ${firstName} ${lastName}!`);
      navigate(ROUTES.home);
    },
  });

  return {
    requestPasswordResetMutation,
    resetPasswordMutation,
    setUpPasswordMutation,
    signInMutation,
  };
};
