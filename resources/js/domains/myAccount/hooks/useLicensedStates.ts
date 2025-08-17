import { useQuery } from "@tanstack/react-query";

import { getLicensedStates } from "../api/patients";

export const useLicensedStatesQuery = () => {
  return useQuery({
    queryKey: ["states"],
    queryFn: getLicensedStates,
  });
};
