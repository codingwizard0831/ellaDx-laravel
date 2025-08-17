import type { ReactNode } from "react";
import { useId } from "react";

import { CheckboxListItem } from "./CheckboxListItem";
import { List } from "./Options";

export type MultiSelection = string[];
export type CheckboxListChange = (values: MultiSelection) => void;

interface CheckboxListProps {
  name: string;
  values?: MultiSelection;
  options: Record<string, ReactNode>;
  onChange: CheckboxListChange;
  className?: string;
  additionalListItems?: ReactNode;
}

export const CheckboxList = ({
  name,
  values = [],
  onChange,
  className,
  options,
  additionalListItems,
}: CheckboxListProps) => {
  const baseId = useId();

  return (
    <List className={className}>
      {Object.entries(options).map(([value, label]) => {
        return (
          <CheckboxListItem
            key={value}
            id={`${baseId}-${value}`}
            label={label}
            name={name}
            value={value}
            checked={values.includes(value)}
            onCheckedChange={(checked) => {
              const updatedValue = checked
                ? [...values, value]
                : values?.filter((aValue) => aValue !== value);
              onChange(updatedValue);
            }}
          />
        );
      })}

      {additionalListItems}
    </List>
  );
};
