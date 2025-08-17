import React, { useCallback, useState } from "react";
import { useQueryClient } from "@tanstack/react-query";
import type { FileRejection } from "react-dropzone";
import { ErrorCode, useDropzone } from "react-dropzone";
import { toast } from "react-toastify";

import { tw } from "~/shared";
import {
  Button,
  Dialog,
  DialogClose,
  DialogContent,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "~/ui";
import { Spinner, Upload } from "~/ui/icons";
import { useDocuments } from "../../hooks/useDocuments";

interface UploadDocumentDialogProps {
  open: boolean;
  onOpenChange: (open: boolean) => void;
  onUploaded: () => void;
}
const MAX_FILE_SIZE = 40;

export const UploadDocumentModal = ({
  open,
  onOpenChange,
  onUploaded,
}: UploadDocumentDialogProps) => {
  const [file, setFile] = useState<File | null>(null);

  const queryClient = useQueryClient();

  const { useCreateDocumentMutation } = useDocuments();
  const { mutate: createDocument, isPending: isUploading } =
    useCreateDocumentMutation({
      onSuccess: () => {
        queryClient.invalidateQueries({ queryKey: ["documents"] });
        toast.success("Your document has been successfully uploaded.");
        onOpenChange(false);
        setFile(null);
        onUploaded();
      },
      onError: () => {
        toast.error("Failed to upload document.");
      },
    });

  const onDrop = useCallback((acceptedFiles: File[]) => {
    if (acceptedFiles.length > 0) {
      setFile(acceptedFiles[0]);
    }
  }, []);

  const onDropRejected = useCallback((fileRejections: FileRejection[]) => {
    if (fileRejections.length > 0) {
      setFile(null);
      if (fileRejections[0].errors[0].code === ErrorCode.FileTooLarge) {
        return toast.error(
          `File is too large. Maximum size: ${MAX_FILE_SIZE}MB`,
        );
      }
      if (fileRejections[0].errors[0].code === ErrorCode.FileInvalidType) {
        return toast.error(
          "File format is not supported. Accepted formats: JPG, PNG, PDF ",
        );
      }
      return toast.error(
        "Could not upload file. Please check the requirements list.",
      );
    }
  }, []);

  const { getRootProps, getInputProps, isDragActive } = useDropzone({
    onDrop,
    onDropRejected,
    accept: {
      "image/png": [".png"],
      "image/jpeg": [".jpg", ".jpeg"],
      "application/pdf": [".pdf"],
    },
    maxSize: MAX_FILE_SIZE * 1024 * 1024,
    multiple: false,
  });

  const handleUpload = () => {
    if (file?.name) {
      createDocument({ file, name: file.name });
    }
  };

  return (
    <Dialog open={open} onOpenChange={onOpenChange}>
      <DialogContent className="rounded-xl bg-white md:min-h-upload-modal-desktop">
        <DialogHeader className="flex flex-row justify-between">
          <DialogTitle className="text-2xl text-gray-800">
            Upload document
          </DialogTitle>
          <DialogClose onClick={() => setFile(null)} />
        </DialogHeader>
        <div
          {...getRootProps()}
          className={tw(
            "flex h-40 flex-col items-center justify-center gap-3 rounded-md border border-dashed border-secondary-800 bg-primary-50 p-4 text-center hover:cursor-pointer",
            isDragActive && "border-secondary-600 bg-secondary-100",
          )}
        >
          <Upload className="text-secondary-500" />
          <div>
            <p className="font-medium text-secondary-800">
              Upload your Document here
            </p>
            <p className="text-sm text-secondary-800">{`Maximum size: ${MAX_FILE_SIZE}MB`}</p>
          </div>
          <input {...getInputProps()} />

          {file && (
            <p className="text-sm text-gray-800">Selected file: {file.name}</p>
          )}
        </div>

        <ul className="space-y-1 text-sm text-gray-500">
          <li>• Make sure the document is legible and in good condition.</li>
          <li>• Avoid glare, shadows, or blurry areas in the image.</li>
          <li>• Accepted formats: JPG, PNG, PDF.</li>
        </ul>

        <DialogFooter>
          <div className="flex gap-x-4">
            <Button
              className="w-full"
              variant="outlined"
              disabled={isUploading}
              onClick={() => setFile(null)}
            >
              Cancel
            </Button>
            <Button
              className="w-full"
              onClick={handleUpload}
              disabled={isUploading || !file}
            >
              {isUploading ? <Spinner /> : "Upload"}
            </Button>
          </div>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  );
};
