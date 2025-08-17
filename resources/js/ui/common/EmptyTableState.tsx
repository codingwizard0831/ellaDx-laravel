import React from "react";

interface EmptyTableStateProps {
  title: string;
  description: string;
}

export const EmptyTableState = ({
  title,
  description,
}: EmptyTableStateProps) => {
  return (
    <div className="flex w-full flex-col items-center justify-center gap-y-4 py-10 text-center text-gray-600">
      <h2 className="text-xl font-semibold text-gray-800">{title}</h2>
      <p className="max-w-md">{description}</p>
    </div>
  );
};
