import { useId } from "react";

import { tw } from "~/shared";
import { Skeleton } from "~/ui";
import type { RadioGroupProps } from "../RadioGroup";
import { RadioGroup, RadioGroupItem } from "../RadioGroup";
import { List, Option } from "./Options";

interface RadioButtonsListProps extends RadioGroupProps {
  name: string;
  options: Record<string, string>;
  isLoading: boolean;
  direction?: "vertical" | "horizontal";
}

export const RadioButtonsList = ({
  name,
  options,
  direction = "vertical",
  className,
  isLoading,
  ...rest
}: RadioButtonsListProps) => {
  const baseId = useId();

  if (isLoading) {
    return <Skeleton className="h-12" />;
  }

  return (
    <RadioGroup name={name} {...rest}>
      <List
        className={tw(
          direction === "horizontal" && "flex-col sm:flex-row",
          className,
        )}
      >
        {Object.entries(options).map(([value, label]) => {
          const id = `${baseId}-${value}`;

          return (
            <Option key={value} htmlFor={id} hasBorderHighlight={false}>
              <RadioGroupItem value={value} id={id} />
              <span className="m-0 cursor-pointer text-base font-normal leading-6 text-gray-800">
                {label}
              </span>
            </Option>
          );
        })}
      </List>
    </RadioGroup>
  );
};
