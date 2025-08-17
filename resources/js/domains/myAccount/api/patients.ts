import type { ServiceResponse } from "~/api";
import { getApi } from "~/api";
import type { FullPatient, State } from "../models";

export const getPatient = async () => {
  const response =
    await getApi().get<ServiceResponse<FullPatient>>(`/patients`);

  return response.data.data;
};

export const updatePatient = async (data: FullPatient) => {
  const dataWithCountry = {
    ...data,
    address: {
      ...data.address,
      country: "US",
    },
  };

  const response = await getApi().put<ServiceResponse<FullPatient>>(
    `/patients`,
    dataWithCountry,
  );

  return response.data.data;
};

export const getLicensedStates = async () => {
  const response =
    await getApi().put<ServiceResponse<State[]>>("/licensed-states");

  return response.data.data;
};
