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

export const SetUpPasswordScreen = () => {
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

  const { setUpPasswordMutation } = useAuthentication();
  const { mutate: setUpPassword, isPending, isSuccess } = setUpPasswordMutation;

  const onSubmit = (data: SetPasswordForm) => {
    if (!token || !email) {
      toast.error(
        "Invalid or expired password set up link. Please request a new reset link.",
      );
      return;
    }
    setUpPassword({ ...data, token, email });
  };

  if (isSuccess) {
    return (
      <SuccessScreen
        title="Your password has been successfully saved"
        subtitle="Your password is saved. You're ready to go!"
        buttonText="Go to Sign in"
        navigateTo={ROUTES.auth.signIn}
      />
    );
  }

  return (
    <Form className="max-w-[400px]" onSubmit={handleSubmit(onSubmit)}>
      <PageHeader
        title="Create password"
        subtitle="You're almost there! Create a strong password to finish setting up your account"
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
          Save password
        </SubmitButton>
        <Button variant="outlined" onClick={() => navigate(ROUTES.auth.signIn)}>
          Cancel
        </Button>
      </div>
    </Form>
  );
};
