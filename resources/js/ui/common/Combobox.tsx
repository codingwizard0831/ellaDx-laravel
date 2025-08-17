import * as React from "react";

import { tw } from "~/utils";
import { Check } from "../icons/Check";
import { ChevronDown } from "../icons/ChevronDown";
import { Button } from "./Button";
import {
  Command,
  CommandEmpty,
  CommandGroup,
  CommandInput,
  CommandItem,
  CommandList,
} from "./Command";
import { Popover, PopoverContent, PopoverTrigger } from "./Popover";
import { Skeleton } from "./Skeleton";

export interface Option {
  value: string;
  label: string;
}

interface ComboboxProps {
  options: Option[];
  onChange: (value: string) => void;
  value?: string;
  placeholder?: string;
  disabled?: boolean;
  isLoading?: boolean;
}

export const Combobox = ({
  options,
  onChange,
  value,
  placeholder,
  disabled,
  isLoading,
}: ComboboxProps) => {
  const [open, setOpen] = React.useState(false);

  if (isLoading) {
    return <Skeleton className="h-12" />;
  }
  return (
    <Popover open={open} onOpenChange={setOpen}>
      <PopoverTrigger asChild className="w-full">
        <Button
          variant="outlined"
          role="combobox"
          aria-expanded={open}
          disabled={disabled}
          className={tw(
            "flex items-center justify-between border-gray-200 px-3 text-start font-normal text-gray-800 hover:bg-white",
            "shadow-none focus-within:ring focus-within:ring-primary-500 focus:border-primary-500 focus:outline-none focus:ring focus:ring-primary-500 focus:ring-opacity-25",
            "md:px-3",
            !value && "text-gray-400",
          )}
        >
          {value
            ? options.find((option) => option.value === value)?.label
            : placeholder}

          <ChevronDown
            className={tw("transition-all duration-150", open && "rotate-180")}
          />
        </Button>
      </PopoverTrigger>
      <PopoverContent className="popover-content-full-width rounded-xl bg-white p-0">
        <Command>
          <CommandInput placeholder={placeholder} />
          <CommandList>
            <CommandEmpty>No option found.</CommandEmpty>
            <CommandGroup>
              {options.map((option) => {
                const isSelected = option.value === value;
                return (
                  <CommandItem
                    className={tw(
                      "flex justify-between hover:bg-gray-50",
                      isSelected && "bg-primary-50",
                    )}
                    key={option.value}
                    value={option.label}
                    onSelect={() => {
                      onChange(option.value);
                      setOpen(false);
                    }}
                  >
                    {option.label}
                    {isSelected && <Check className="text-primary-600" />}
                  </CommandItem>
                );
              })}
            </CommandGroup>
          </CommandList>
        </Command>
      </PopoverContent>
    </Popover>
  );
};
