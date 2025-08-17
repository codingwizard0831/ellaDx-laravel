import type { z } from "zod";

import type {
  patientSchema,
  personalInfoSchema,
  shippingAddressSchema,
  stateSchema,
} from "./schemas";

export type PersonalInfoForm = z.infer<typeof personalInfoSchema>;
export type ShippingAddressForm = z.infer<typeof shippingAddressSchema>;
export type FullPatient = z.infer<typeof patientSchema>;
export type State = z.infer<typeof stateSchema>;
