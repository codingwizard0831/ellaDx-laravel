import { useQuery } from "@tanstack/react-query";

import { getLastPatientPlan } from "../api/plan";

export const usePlan = () => {
  const usePatientPlanQuery = () =>
    useQuery({
      queryKey: ["plan"],
      queryFn: () => getLastPatientPlan(),
    });

  return {
    usePatientPlanQuery,
  };
};
