import { zodResolver } from "@hookform/resolvers/zod";
import { useForm } from "react-hook-form";
import { useNavigate, useSearchParams } from "react-router-dom";
import { toast } from "react-toastify";

import { ROUTES } from "~/router";
import { SubmitButton } from "~/shared/components/SubmitButton";
import { PageHeader } from "~/shared/layouts/PageHeader";
import { Button, Field, PasswordInput } from "~/ui";
import { Form } from "~/ui/form/Form";
import { useAuthentication } from "../hooks";
import type { SetPasswordForm } from "../models";
import { setUpPasswordSchema } from "../models";
import { SuccessScreen } from "./SuccessScreen";

export const ResetPasswordScreen = () => {
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const token = searchParams.get("token");
  const email = searchParams.get("email");

  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<SetPasswordForm>({
    resolver: zodResolver(setUpPasswordSchema),
  });

  const { resetPasswordMutation } = useAuthentication();

  const { mutate: resetPassword, isPending, isSuccess } = resetPasswordMutation;

  const onSubmit = (data: SetPasswordForm) => {
    if (!token || !email) {
      toast.error(
        "Invalid or expired password reset link. Please request a new reset link.",
      );
      return;
    }

    resetPassword({ ...data, email, token });
  };

  if (isSuccess) {
    return (
      <SuccessScreen
        title="Your password has been successfully reset"
        subtitle="Your password has been reset successfully! Please return to the main screen to sign in"
        buttonText="Back to Sign in"
        navigateTo={ROUTES.auth.signIn}
      />
    );
  }

  return (
    <Form className="max-w-[400px]" onSubmit={handleSubmit(onSubmit)}>
      <PageHeader
        title="Reset password"
        subtitle="Choose a new password to update your account"
      />

      <Field
        label="New password"
        labelFor="password"
        error={errors.password?.message}
      >
        <PasswordInput
          {...register("password")}
          placeholder="Enter your new password"
          errored={!!errors.password?.message}
        />
      </Field>

      <Field
        label="Confirm password"
        labelFor="email"
        error={errors.passwordConfirmation?.message}
      >
        <PasswordInput
          {...register("passwordConfirmation")}
          placeholder="Confirm your new password"
          errored={!!errors.passwordConfirmation?.message}
        />
      </Field>

      <div className="flex w-full flex-grow flex-col justify-end gap-4 text-center sm:flex-grow-0 sm:pt-1">
        <SubmitButton disabled={isPending} showLoading={isPending}>
          Save changes
        </SubmitButton>
        <Button
          type="button"
          variant="outlined"
          onClick={() => navigate(ROUTES.auth.signIn)}
        >
          Cancel
        </Button>
      </div>
    </Form>
  );
};
