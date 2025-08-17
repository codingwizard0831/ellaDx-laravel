import { format, subYears } from "date-fns";

import { tw } from "~/utils";
import { Button } from "../common";
import { Calendar } from "../common/Calendar";
import { Popover, PopoverContent, PopoverTrigger } from "../common/Popover";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "../common/Select";
import { CalendarIcon } from "../icons/Calendar";

const years = Array.from(
  { length: 100 },
  (_, index) => new Date().getFullYear() - index,
);

const months = [
  "January",
  "February",
  "March",
  "April",
  "May",
  "June",
  "July",
  "August",
  "September",
  "October",
  "November",
  "December",
];

interface DatePickerProps {
  value?: Date;
  onChange: (date: Date) => void;
}

const maxDate = subYears(new Date(), 15);

export const DatePicker = ({ value, onChange }: DatePickerProps) => {
  const currentYear = value ? value.getFullYear() : maxDate.getFullYear();
  const currentMonth = value ? value.getMonth() : new Date().getMonth();

  return (
    <Popover>
      <PopoverTrigger asChild className="w-full">
        <Button
          variant="outlined"
          className={tw(
            "flex items-center justify-between border-gray-200 px-3 text-start font-normal text-gray-800 shadow-none",
            !value && "text-muted-foreground",
          )}
        >
          {value ? (
            format(value, "MM/dd/yyyy")
          ) : (
            <span className="font-normal text-gray-400">Pick a date</span>
          )}
          <CalendarIcon className="fill-gray-700 stroke-gray-700" />
        </Button>
      </PopoverTrigger>

      <PopoverContent className="w-auto rounded-xl bg-white p-0">
        <div className="flex justify-between p-3">
          <Select
            value={currentYear.toString()}
            onValueChange={(newYear) => {
              const yearNum = parseInt(newYear);
              const newDate = value ? new Date(value) : new Date();
              newDate.setFullYear(yearNum);
              onChange(newDate);
            }}
          >
            <SelectTrigger className="w-[100px]">
              <SelectValue placeholder="Year" />
            </SelectTrigger>
            <SelectContent className="bg-white">
              {years.map((year) => (
                <SelectItem key={year} value={year.toString()}>
                  {year}
                </SelectItem>
              ))}
            </SelectContent>
          </Select>
          <Select
            value={currentMonth.toString()}
            onValueChange={(newMonth) => {
              const monthNum = parseInt(newMonth);
              const newDate = value ? new Date(value) : new Date();
              newDate.setMonth(monthNum);
              onChange(newDate);
            }}
          >
            <SelectTrigger className="w-[130px]">
              <SelectValue placeholder="Month" />
            </SelectTrigger>
            <SelectContent className="bg-white">
              {months.map((month, index) => (
                <SelectItem key={month} value={index.toString()}>
                  {month}
                </SelectItem>
              ))}
            </SelectContent>
          </Select>
        </div>
        <Calendar
          className="rounded-xl bg-white"
          mode="single"
          selected={value}
          onSelect={(newDate) => newDate && onChange(newDate)}
          month={value || maxDate}
          onMonthChange={(newMonth) => {
            const newDate = value ? new Date(value) : maxDate;
            newDate.setMonth(newMonth.getMonth());
            newDate.setFullYear(newMonth.getFullYear());
            onChange(newDate);
          }}
          initialFocus
        />
      </PopoverContent>
    </Popover>
  );
};
