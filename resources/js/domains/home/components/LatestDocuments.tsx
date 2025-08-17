import { Icon } from "@iconify/react";
import { format } from "date-fns";

import { useDocuments } from "~/domains/documents/hooks/useDocuments";
import { splitFilename } from "~/shared/utils/splitFilename";
import { CardSection } from "./CardSection";

export const LatestDocuments = () => {
  const { useDocumentsQuery } = useDocuments();

  const { data: documentsResponse, isLoading } = useDocumentsQuery({
    pageIndex: 0,
    pageSize: 3,
  });

  return (
    <CardSection
      title="Latest documents"
      titleLinkUrl="/documents"
      className="xl:flex-[1_1_0%]"
      isEmpty={!isLoading && documentsResponse?.data.length === 0}
      isLoading={isLoading}
      emptyStateTitle={"No documents yet"}
      emptyStateDescription={
        "Documents shared by your provider will appear here once they are available."
      }
    >
      {documentsResponse ? (
        <div className="flex flex-col gap-y-3">
          {documentsResponse?.data.map((document) => {
            const { nameWithoutFormat, documentFormat } = splitFilename(
              document.name,
            );

            return (
              <div
                className="flex items-center gap-x-2 rounded-2xl border border-gray-100 p-2"
                key={document.id}
              >
                <div className="rounded-xl bg-primary-100 p-5">
                  {documentFormat === "pdf" ? (
                    <Icon
                      icon="ph:file-pdf"
                      className="size-8 text-primary-400"
                    />
                  ) : (
                    <Icon
                      icon="ph:image"
                      className="size-8 text-secondary-600"
                    />
                  )}
                </div>
                <div className="flex flex-col gap-y-2">
                  <p className="font-semibold text-gray-800">
                    {nameWithoutFormat}
                  </p>
                  <p className="text-xs text-gray-500">
                    Upload date <b>{format(document.updatedAt, "M/d/yyyy")}</b>
                  </p>
                </div>
              </div>
            );
          })}
        </div>
      ) : null}
    </CardSection>
  );
};
