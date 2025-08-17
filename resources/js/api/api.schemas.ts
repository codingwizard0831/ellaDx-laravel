import { z } from "zod";

export const apiFormErrorsSchema = z.record(z.array(z.string()));

export const apiErrorSchema = z.object({
  code: z.string(),
  message: z.string(),
  fields: apiFormErrorsSchema.optional(),
});

export const apiErrorResponseSchema = z.object({
  status: z.number(),
  success: z.literal(false),
  error: apiErrorSchema,
});
