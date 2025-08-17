import type { z } from "zod";

import type {
  resetPasswordRequestSchema,
  setUpPasswordSchema,
  signInSchema,
} from "./schemas";

export type ResetPasswordRequestForm = z.infer<
  typeof resetPasswordRequestSchema
>;

export type SignInForm = z.infer<typeof signInSchema>;

export type SetPasswordForm = z.infer<typeof setUpPasswordSchema>;
