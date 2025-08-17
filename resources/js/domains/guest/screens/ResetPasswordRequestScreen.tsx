import { zodResolver } from "@hookform/resolvers/zod";
import { useForm } from "react-hook-form";
import { useNavigate } from "react-router-dom";

import { ROUTES } from "~/router";
import { SubmitButton } from "~/shared/components/SubmitButton";
import { PageHeader } from "~/shared/layouts/PageHeader";
import { Button, Field, Input } from "~/ui";
import { Form } from "~/ui/form/Form";
import { useAuthentication } from "../hooks";
import type { ResetPasswordRequestForm } from "../models";
import { resetPasswordRequestSchema } from "../models";
import { SuccessScreen } from "./SuccessScreen";

export const ResetPasswordRequestScreen = () => {
  const navigate = useNavigate();

  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<ResetPasswordRequestForm>({
    resolver: zodResolver(resetPasswordRequestSchema),
  });
  const { requestPasswordResetMutation } = useAuthentication();
  const {
    mutate: requestPasswordReset,
    isPending,
    isSuccess,
  } = requestPasswordResetMutation;

  const onSubmit = (data: ResetPasswordRequestForm) => {
    requestPasswordReset(data);
  };

  if (isSuccess) {
    return (
      <SuccessScreen
        title="Request received!"
        subtitle="If an account exists for the email address you provided, a link to reset your password will be sent to that address"
        buttonText="Back to Sign in"
        navigateTo={ROUTES.auth.signIn}
      />
    );
  }

  return (
    <Form className="max-w-[400px]" onSubmit={handleSubmit(onSubmit)}>
      <PageHeader
        title="Reset password"
        subtitle="Enter your email to receive instructions for resetting your password"
      />

      <Field label="Email" labelFor="email" error={errors.email?.message}>
        <Input
          {...register("email")}
          placeholder="Enter your email"
          errored={!!errors.email?.message}
        />
      </Field>

      <div className="flex w-full flex-grow flex-col justify-end gap-4 text-center sm:flex-grow-0 sm:pt-1">
        <SubmitButton disabled={isPending} showLoading={isPending}>
          Send email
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
