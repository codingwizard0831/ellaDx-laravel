import React from "react";

import {
  Button,
  Dialog,
  DialogContent,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "~/ui";
import { Spinner } from "~/ui/icons";

interface ConfirmationModalProps {
  open: boolean;
  onOpenChange: (open: boolean) => void;
  onConfirm: () => void;
  onCancel?: () => void;
  title: string;
  message: string;
  isLoading?: boolean;
}

export const ConfirmationModal = ({
  open,
  onOpenChange,
  onConfirm,
  onCancel,
  title,
  message,
  isLoading,
}: ConfirmationModalProps) => {
  const handleCancel = () => {
    onOpenChange(false);
    onCancel?.();
  };

  const handleConfirm = () => {
    onConfirm();
  };

  return (
    <Dialog open={open} onOpenChange={onOpenChange}>
      <DialogContent className="h-fit max-w-md rounded-xl bg-white">
        <DialogHeader className="flex flex-row items-baseline justify-between">
          <DialogTitle className="text-left text-2xl text-gray-800">
            {title}
          </DialogTitle>
        </DialogHeader>

        <div>
          <p className="text-gray-800">{message}</p>
        </div>

        <DialogFooter>
          <div className="flex w-full gap-x-4">
            <Button
              className="w-full"
              variant="outlined"
              onClick={handleCancel}
              disabled={isLoading}
            >
              Cancel
            </Button>
            <Button
              className="w-full"
              onClick={handleConfirm}
              disabled={isLoading}
            >
              {isLoading ? <Spinner /> : "Confirm"}
            </Button>
          </div>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  );
};
