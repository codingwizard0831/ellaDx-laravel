import { format, parse } from "date-fns";

export const dateWithoutTimezone = (input: string) => {
  const date = new Date(input).toISOString();
  const withoutTimezone = date.substring(0, date.length - 1);
  return new Date(withoutTimezone);
};

export const parseDate = (date: string) => {
  return parse(date, "MM/dd/yyyy", new Date());
};

export const formatDate = (date: Date) => {
  return format(date, "MM/dd/yyyy");
};
