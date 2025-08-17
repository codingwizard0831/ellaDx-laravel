import axios from "axios";
import type { FieldValues, Path, UseFormSetError } from "react-hook-form";
import { toast } from "react-toastify";

import type { ServiceErrorResponse } from "~/api";
import { ERROR_MESSAGES } from "../constants";

export const handleMutationError = <T extends FieldValues>(
  error: Error,
  setFormErrors?: UseFormSetError<T>,
) => {
  if (error.message === ERROR_MESSAGES.NETWORK) {
    return;
  }

  if (!axios.isAxiosError<ServiceErrorResponse>(error) || !error.response) {
    toast.error(ERROR_MESSAGES.GENERIC);
    return;
  }

  const errorData = error.response.data.error;

  if (!setFormErrors) {
    toast.error(errorData.message || "An error occurred. Please try again.");
    return;
  }

  if (errorData.fields) {
    const formErrorFields = Object.entries(errorData.fields);

    formErrorFields.forEach(([fieldName, errorMessage]) => {
      setFormErrors(fieldName as Path<T>, {
        type: "backend_field_error_message",
        message: errorMessage[0],
      });
    });

    return;
  }

  toast.error(errorData.message);
};
