import { z } from "zod";

const passwordRule = z.string().nonempty({ message: "Password is required." });

export const resetPasswordRequestSchema = z.object({
  email: z
    .string()
    .nonempty({ message: "Email is required." })
    .email({ message: "Invalid email." }),
});

export const signInSchema = z.object({
  email: z
    .string()
    .nonempty({ message: "Email is required." })
    .email({ message: "Invalid email." }),
  password: passwordRule,
});

export const setUpPasswordSchema = z
  .object({
    password: passwordRule,
    passwordConfirmation: z.string().nonempty({
      message: "Password confirmation is required.",
    }),
  })
  .refine((data) => data.password === data.passwordConfirmation, {
    path: ["passwordConfirmation"],
    message: "Passwords do not match.",
  });
