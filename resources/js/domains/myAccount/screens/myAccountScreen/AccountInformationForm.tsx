import { useEffect } from "react";
import { zodResolver } from "@hookform/resolvers/zod";
import { Controller, useForm, useWatch } from "react-hook-form";

import { handleMutationError } from "~/shared";
import { GENDERS, STATES_OPTIONS } from "~/shared/constants";
import {
  Button,
  Field,
  FormattedInput,
  Heading,
  Input,
  RadioButtonsList,
} from "~/ui";
import { Combobox } from "~/ui/common/Combobox";
import { Form } from "~/ui/form/Form";
import { usePatientQuery, useUpdatePatientMutation } from "../../hooks";
import type { FullPatient } from "../../models";
import { patientSchema } from "../../models";

interface AccountInformationFormProps {
  isEditing: boolean;
  setIsEditing: (isEditing: boolean) => void;
}

export const AccountInformationForm = ({
  isEditing,
  setIsEditing,
}: AccountInformationFormProps) => {
  const { data: patientData, isLoading } = usePatientQuery();

  const { mutate: updatePatient, isPending: isUpdatingPatient } =
    useUpdatePatientMutation();

  const {
    register,
    handleSubmit,
    reset,
    formState: { errors },
    control,
    setError,
  } = useForm<FullPatient>({
    resolver: zodResolver(patientSchema),
  });

  const onSubmit = (values: FullPatient) => {
    updatePatient(values, {
      onSuccess: () => setIsEditing(false),
      onError: (error) => handleMutationError(error, setError),
    });
  };

  useEffect(() => {
    if (patientData) {
      const sanitizedData = Object.fromEntries(
        Object.entries(patientData).map(([key, value]) => [
          key,
          value === null ? "" : value,
        ]),
      );

      reset(sanitizedData);
    }
  }, [patientData, reset]);

  const isFormDisabled = isLoading || isUpdatingPatient;
  const [
    firstName,
    lastName,
    dateOfBirth,
    gender,
    email,
    phoneNumber,
    address,
  ] = useWatch({
    name: [
      "firstName",
      "lastName",
      "dateOfBirth",
      "gender",
      "email",
      "phoneNumber",
      "address",
    ],
    control,
  });
  const isDisplay = !isEditing && !isFormDisabled;
  return (
    <Form
      id="patient-form"
      onSubmit={handleSubmit(onSubmit)}
      className="flex flex-col gap-y-8 lg:gap-y-10"
    >
      <div>
        <div className="grid grid-cols-1 rounded-2xl bg-white p-4 pt-6 lg:grid-cols-2 lg:gap-x-6">
          <Heading variant="xs" className="pb-6 lg:col-span-2">
            Personal information
          </Heading>

          <Field
            label="First Name"
            labelFor="firstName"
            error={errors.firstName?.message}
            isDisplay={isDisplay}
            displayValue={firstName || patientData?.firstName}
          >
            <Input
              isLoading={isFormDisabled}
              {...register("firstName")}
              errored={!!errors.firstName?.message}
            />
          </Field>
          <Field
            label="Last name"
            labelFor="lastName"
            error={errors.lastName?.message}
            isDisplay={isDisplay}
            displayValue={lastName || patientData?.lastName}
          >
            <Input
              isLoading={isFormDisabled}
              {...register("lastName")}
              errored={!!errors.lastName?.message}
            />
          </Field>
          <Field
            label="Date of birth"
            labelFor="dateOfBirth"
            error={errors.dateOfBirth?.message}
            isDisplay={isDisplay}
            displayValue={dateOfBirth || patientData?.dateOfBirth}
          >
            <Controller
              name="dateOfBirth"
              control={control}
              render={({ field }) => (
                <FormattedInput
                  id="dateOfBirth"
                  format="####-##-##"
                  placeholder="YYYY-MM-DD"
                  errored={!!errors.dateOfBirth?.message}
                  isLoading={isFormDisabled}
                  {...field}
                />
              )}
            />
          </Field>
          <Field
            label="Sex at birth"
            labelFor="gender"
            error={errors.gender?.message}
            isDisplay={isDisplay}
            displayValue={gender || patientData?.gender}
          >
            <Controller
              name="gender"
              control={control}
              render={({ field }) => (
                <RadioButtonsList
                  options={{
                    [GENDERS.MALE]: GENDERS.MALE,
                    [GENDERS.FEMALE]: GENDERS.FEMALE,
                  }}
                  value={field.value ?? undefined}
                  onValueChange={field.onChange}
                  disabled={isFormDisabled}
                  direction="horizontal"
                  name="gender"
                  isLoading={isFormDisabled}
                />
              )}
            />
          </Field>
          <Field
            label="Email"
            labelFor="email"
            error={errors.email?.message}
            isDisplay={isDisplay}
            displayValue={email || patientData?.email}
          >
            <Input
              disabled
              {...register("email")}
              errored={!!errors.email?.message}
              isLoading={isFormDisabled}
            />
          </Field>
          <Field
            label="Phone number"
            labelFor="phoneNumber"
            error={errors.phoneNumber?.message}
            isDisplay={isDisplay}
            displayValue={phoneNumber || patientData?.phoneNumber}
          >
            <Controller
              name="phoneNumber"
              control={control}
              render={({ field }) => (
                <FormattedInput
                  format="(###) ###-####"
                  placeholder="(NXX) NXX-XXXX"
                  errored={!!errors.phoneNumber?.message}
                  isLoading={isFormDisabled}
                  {...field}
                  onChange={(e) => field.onChange(e)}
                />
              )}
            />
          </Field>
        </div>
      </div>
      <div>
        <div className="grid grid-cols-1 rounded-2xl bg-white p-4 pt-6 lg:grid-cols-2 lg:gap-x-6">
          <Heading variant="xs" className="pb-6 lg:col-span-2">
            Shipping Address
          </Heading>
          <Field
            label="Street Address"
            labelFor="address.street"
            error={errors.address?.street?.message}
            isDisplay={isDisplay}
            displayValue={address?.street || patientData?.address?.street}
          >
            <Input
              isLoading={isFormDisabled}
              {...register("address.street")}
              errored={!!errors.address?.street?.message}
            />
          </Field>
          <div className="grid grid-cols-1 gap-y-4 lg:grid-cols-2 lg:gap-x-4">
            <Field
              label="Apt/Unit (optional) "
              labelFor="apartmentUnit"
              error={errors.address?.apartmentUnit?.message}
              isDisplay={isDisplay}
              displayValue={
                address?.apartmentUnit || patientData?.address?.apartmentUnit
              }
            >
              <Input
                isLoading={isFormDisabled}
                {...register("address.apartmentUnit")}
                errored={!!errors.address?.apartmentUnit?.message}
              />
            </Field>
            <Field
              label="Zip Code"
              labelFor="zipCode"
              error={errors.address?.zipCode?.message}
              isDisplay={isDisplay}
              displayValue={address?.zipCode || patientData?.address?.zipCode}
            >
              <Input
                isLoading={isFormDisabled}
                {...register("address.zipCode")}
                errored={!!errors.address?.zipCode?.message}
              />
            </Field>
          </div>
          <Field
            label="City"
            labelFor="city"
            error={errors.address?.city?.message}
            isDisplay={isDisplay}
            displayValue={address?.city || patientData?.address?.city}
          >
            <Input
              isLoading={isFormDisabled}
              {...register("address.city")}
              errored={!!errors.address?.city?.message}
            />
          </Field>
          <Field
            label="State"
            labelFor="address.state"
            error={errors.address?.state?.message}
            isDisplay={isDisplay}
            displayValue={address?.state || patientData?.address?.state}
          >
            <Controller
              name="address.state"
              control={control}
              render={({ field }) => (
                <Combobox
                  options={STATES_OPTIONS}
                  onChange={field.onChange}
                  value={field.value}
                  placeholder="Select your state"
                  isLoading={isFormDisabled}
                />
              )}
            />
          </Field>
        </div>
      </div>
      {isEditing && (
        <Button type="submit" className="w-full self-end lg:w-1/12">
          Save
        </Button>
      )}
    </Form>
  );
};
