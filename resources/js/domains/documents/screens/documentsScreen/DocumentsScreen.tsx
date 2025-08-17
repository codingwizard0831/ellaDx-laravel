import type { Dispatch, SetStateAction } from "react";
import { useState } from "react";
import type { PaginationState, Table } from "@tanstack/react-table";

import { useBreakpoint } from "~/hooks";
import { AlertBox } from "~/shared/components/AlertBox";
import { ConfirmationModal } from "~/shared/components/ConfirmationModal";
import {
  Button,
  Heading,
  Pagination,
  Tabs,
  TabsContent,
  TabsList,
  TabsTrigger,
} from "~/ui";
import { Information } from "~/ui/icons";
import { useDocumentsTable } from "../../hooks/useDocumentsTable";
import type { AppDocument, AppDocumentType } from "../../models";
import { TABS } from "../../models";
import { DesktopDocumentsTable } from "./DesktopDocumentsTable";
import { MobileDocumentsTable } from "./MobileDocumentsTable";
import { UploadDocumentModal } from "./UploadDocumentModal";

interface UploadButtonProps {
  isLargeScreen: boolean;
  handleClick: () => void;
}

const UploadButton = ({ isLargeScreen, handleClick }: UploadButtonProps) => {
  return (
    <Button
      className={isLargeScreen ? "ml-auto w-fit" : "ml-auto h-10 rounded-xl"}
      onClick={handleClick}
    >
      {isLargeScreen ? "Upload document" : "Upload"}
    </Button>
  );
};

interface renderDocumentsTableProps {
  table: Table<AppDocument>;
  isLoading: boolean;
  isEmpty: boolean;
  pageIndex: number;
  totalPages: number;
  setPagination: Dispatch<SetStateAction<PaginationState>>;
}

const renderDocumentsTable = ({
  table,
  isLoading,
  isEmpty,
  pageIndex,
  totalPages,
  setPagination,
}: renderDocumentsTableProps) => (
  <div>
    <DesktopDocumentsTable
      table={table}
      isLoading={isLoading}
      isEmpty={isEmpty}
    />
    <MobileDocumentsTable
      table={table}
      isLoading={isLoading}
      isEmpty={isEmpty}
    />
    {!isEmpty ? (
      <Pagination
        pageIndex={pageIndex}
        totalPages={totalPages}
        onPageChange={(newPageIndex) =>
          setPagination((prev) => ({ ...prev, pageIndex: newPageIndex }))
        }
        canPreviousPage={table.getCanPreviousPage()}
        canNextPage={table.getCanNextPage()}
      />
    ) : null}
  </div>
);

export const DocumentsScreen = () => {
  const [activeTab, setActiveTab] = useState<AppDocumentType>(
    TABS.UPLOADED_BY_ELLA_DX,
  );
  const [deleteTargetId, setDeleteTargetId] = useState<string | null>(null);
  const [uploadOpen, setUploadOpen] = useState(false);
  const {
    table,
    isLoading,
    isEmpty,
    pageIndex,
    setPagination,
    totalPages,
    handleDelete,
    isDeleting,
  } = useDocumentsTable(activeTab, setDeleteTargetId);

  const isLgOrBiggerScreen = useBreakpoint("lg");

  return (
    <>
      <div className="flex w-full items-center justify-between">
        <Heading variant="s">Documents</Heading>
        <UploadButton
          isLargeScreen={isLgOrBiggerScreen}
          handleClick={() => setUploadOpen(true)}
        />
      </div>

      <ConfirmationModal
        open={Boolean(deleteTargetId)}
        onOpenChange={() => setDeleteTargetId(null)}
        onConfirm={() => deleteTargetId && handleDelete(deleteTargetId)}
        title="Are you sure you want to delete this document?"
        message="This action cannot be undone after confirmation."
        isLoading={isDeleting}
      />

      <UploadDocumentModal
        open={uploadOpen}
        onOpenChange={setUploadOpen}
        onUploaded={() => setActiveTab(TABS.UPLOADED)}
      />

      <AlertBox
        title="Your document history"
        icon={<Information className="mt-0.5 size-5 text-secondary-800" />}
        content={
          <p>
            You'll find all historical documents, including any you previously
            uploaded yourself, listed under the{" "}
            <span className="font-bold">'Uploaded by ella(dx)'</span> tab below.
            New documents you upload going forward will appear under 'Uploaded
            by me'.
          </p>
        }
        storageKey="documents-screen-alert-dismissed"
      />

      <Tabs
        defaultValue={TABS.UPLOADED_BY_ELLA_DX}
        className="flex flex-col gap-2"
        value={activeTab}
        onValueChange={(value) => {
          setActiveTab(value as AppDocumentType);
          setPagination((prev) => ({ ...prev, pageIndex: 0 }));
        }}
      >
        <div className="flex items-center justify-center lg:justify-start">
          <TabsList className="lg:w-5/12">
            <TabsTrigger className="pt-0" value={TABS.UPLOADED_BY_ELLA_DX}>
              Uploaded by ella(dx)
            </TabsTrigger>
            <TabsTrigger className="pt-0" value={TABS.UPLOADED}>
              Uploaded by me
            </TabsTrigger>
          </TabsList>
        </div>

        <TabsContent value={TABS.UPLOADED_BY_ELLA_DX}>
          {renderDocumentsTable({
            isEmpty,
            isLoading,
            table,
            pageIndex,
            setPagination,
            totalPages,
          })}
        </TabsContent>

        <TabsContent value={TABS.UPLOADED} className="flex flex-col gap-y-6">
          {renderDocumentsTable({
            isEmpty,
            isLoading,
            table,
            pageIndex,
            setPagination,
            totalPages,
          })}
        </TabsContent>
      </Tabs>
    </>
  );
};
