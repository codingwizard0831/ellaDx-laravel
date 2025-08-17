import { useQuery } from "@tanstack/react-query";

import { getPatient } from "../api/patients";

export const usePatientQuery = () => {
  return useQuery({
    queryKey: ["patient"],
    queryFn: () => getPatient(),
  });
};
