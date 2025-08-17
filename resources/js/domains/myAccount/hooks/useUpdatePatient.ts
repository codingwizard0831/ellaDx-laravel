import { useMutation, useQueryClient } from "@tanstack/react-query";
import { toast } from "react-toastify";

import { updatePatient } from "../api/patients";

export const useUpdatePatientMutation = () => {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: updatePatient,
    onSuccess: () => {
      toast.success(`Patient information saved successfully!`);
      queryClient.invalidateQueries({ queryKey: ["patient"] });
    },
  });
};
