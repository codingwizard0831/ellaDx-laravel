import type { ButtonHTMLAttributes, PropsWithChildren } from "react";

import { Button, IconWrapper } from "~/ui";
import { Spinner } from "~/ui/icons/Spinner";

interface SubmitButtonProps
  extends PropsWithChildren<ButtonHTMLAttributes<HTMLButtonElement>> {
  showLoading?: boolean;
}

export const SubmitButton = ({
  showLoading = false,
  children,
  ...props
}: SubmitButtonProps) => {
  return (
    <Button {...props} type="submit">
      {showLoading ? (
        <IconWrapper size="sm">
          <Spinner />
        </IconWrapper>
      ) : (
        children
      )}
    </Button>
  );
};
