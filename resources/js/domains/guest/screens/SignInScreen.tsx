import { zodResolver } from "@hookform/resolvers/zod";
import { useForm } from "react-hook-form";
import { Link } from "react-router-dom";

import { ROUTES } from "~/router";
import { SubmitButton } from "~/shared/components/SubmitButton";
import { PageHeader } from "~/shared/layouts/PageHeader";
import { Field, Input, PasswordInput } from "~/ui";
import { Form } from "~/ui/form/Form";
import { handleMutationError } from "~/utils";
import { useAuthentication } from "../hooks";
import type { SignInForm } from "../models";
import { signInSchema } from "../models";

export const SignInScreen = () => {
  const {
    register,
    handleSubmit,
    formState: { errors },
    setError,
  } = useForm<SignInForm>({
    resolver: zodResolver(signInSchema),
  });
  const { signInMutation } = useAuthentication();
  const { mutate: signIn, isPending } = signInMutation;

  const onSubmit = (data: SignInForm) => {
    signIn(data, {
      onError: (error) => handleMutationError(error, setError),
    });
  };

  return (
    <Form className="max-w-[400px]" onSubmit={handleSubmit(onSubmit)}>
      <PageHeader title="Sign in" />

      <Field label="Email" labelFor="email" error={errors.email?.message}>
        <Input
          id="email"
          {...register("email")}
          placeholder="Enter your email"
          errored={!!errors.email?.message}
        />
      </Field>

      <Field
        label="Password"
        labelFor="password"
        error={errors.password?.message}
      >
        <PasswordInput
          {...register("password")}
          placeholder="Enter your password"
          errored={!!errors.password?.message}
        />
      </Field>

      <Link
        to={ROUTES.auth.resetPasswordRequest}
        className="self-end font-medium text-secondary-800 underline underline-offset-2"
      >
        Forgot your password?
      </Link>

      <div className="flex w-full flex-grow flex-col justify-end gap-6 pt-8 text-center sm:flex-grow-0">
        <SubmitButton disabled={isPending} showLoading={isPending}>
          Sign in
        </SubmitButton>
        <p className="text-gray-500">
          Don’t have an account?{" "}
          <Link
            to={""}
            className="font-medium text-secondary-800 underline underline-offset-2"
          >
            Sign up
          </Link>
        </p>
      </div>
    </Form>
  );
};
