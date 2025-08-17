import { useState } from "react";

import { IconWrapper } from "../common";
import { NotVisible } from "../icons/NotVisible";
import { Visible } from "../icons/Visible";
import type { InputProps } from "./Input";
import { Input } from "./Input";

export type PasswordInputProps = Omit<InputProps, "type">;

export const PasswordInput = (props: PasswordInputProps) => {
  const [isVisible, setIsVisible] = useState(false);

  return (
    <div className="relative">
      <Input type={isVisible ? "text" : "password"} {...props} />
      <button
        type="button"
        onClick={() => setIsVisible((prev) => !prev)}
        className="absolute bottom-3 right-0 pr-3"
        aria-label={isVisible ? "Hide password" : "Show password"}
      >
        <IconWrapper size="sm" className="text-gray-400">
          {isVisible ? <Visible /> : <NotVisible />}
        </IconWrapper>
      </button>
    </div>
  );
};
