import type { ReactNode } from "react";
import type { CheckboxProps } from "@radix-ui/react-checkbox";

import { Checkbox } from "../Checkbox";
import { Option } from "./Options";

interface CheckboxListItemProps extends CheckboxProps {
  label: ReactNode;
}

export const CheckboxListItem = ({
  label,
  ...props
}: CheckboxListItemProps) => {
  return (
    <Option htmlFor={props.id}>
      <Checkbox {...props} />
      <span className="m-0 cursor-pointer text-base font-normal leading-6 text-gray-800">
        {label}
      </span>
    </Option>
  );
};
