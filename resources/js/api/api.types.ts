import type { z } from "zod";

import type { apiErrorResponseSchema } from "./api.schemas";

export interface ServiceResponse<T> {
  data: T;
  status: number;
  success: true;
}

export interface PaginatedServiceResponse<T> extends ServiceResponse<T> {
  pagination: {
    count: number;
    total: number;
    perPage: number;
    currentPage: number;
    totalPages: number;
    links: {
      previous?: string;
      next?: string;
    };
  };
}
export type ServiceErrorResponse = z.infer<typeof apiErrorResponseSchema>;
