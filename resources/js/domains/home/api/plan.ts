import type { PaginatedServiceResponse } from "~/api";
import { getApi } from "~/api";

export async function getLastPatientPlan() {
  const response =
    await getApi().get<PaginatedServiceResponse<Plan>>("/plans/current");

  return response.data.data;
}
