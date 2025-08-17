import { keepPreviousData, useQuery } from "@tanstack/react-query";

import { getSuperbills } from "../api/superbills";

export interface ListSuperbillsParams {
  pageSize?: number;
  offset?: number;
  pageIndex?: number;
}

export const useSuperbillsQuery = (params: ListSuperbillsParams) => {
  return useQuery({
    queryKey: ["superbills", params],
    queryFn: () => getSuperbills(params),
    placeholderData: keepPreviousData,
  });
};
