import { z } from "zod";

import { GENDERS } from "~/shared/constants";

export const personalInfoSchema = z.object({
  firstName: z.string().min(1, "First name is required"),
  lastName: z.string().min(1, "Last name is required"),
  dateOfBirth: z.string().date("Birthdate must follow the format YYYY-MM-DD"),
  gender: z.preprocess(
    (value) =>
      typeof value === "string" && value.trim() === "" ? undefined : value,
    z
      .enum([GENDERS.MALE, GENDERS.FEMALE], {
        required_error: "Gender is required",
      })
      .nullable(),
  ),
  email: z.string().email("Invalid email"),
  phoneNumber: z
    .string()
    .regex(
      /^\(\d{3}\) \d{3}-\d{4}$/,
      "Phone number must follow the NANP US format (e.g., (123) 456-7890).",
    ),
});

export const shippingAddressSchema = z.object({
  street: z.string().min(1, { message: "Address is required" }),
  apartmentUnit: z.string().optional(),
  zipCode: z
    .string()
    .regex(
      /^\d{5}(-\d{4})?$/,
      "The ZIP code must be in a valid US format (e.g., 12345 or 12345-6789).",
    ),
  city: z.string().min(1, { message: "City is required" }),
  state: z.string().min(1, { message: "Please select a state" }),
});

export const patientSchema = personalInfoSchema.extend({
  address: shippingAddressSchema.nullable().optional(),
});

export const stateSchema = z.object({
  code: z.string(),
});
