import { useState } from "react";

import { useBreakpoint } from "~/shared";
import { AlertBox } from "~/shared/components/AlertBox";
import { useUserStore } from "~/stores/useUserStore";
import { Button, Heading } from "~/ui";
import { Information } from "~/ui/icons";
import { AccountInformationForm } from "./AccountInformationForm";

export const MyAccountScreen = () => {
  const [isEditing, setIsEditing] = useState(false);
  const { user } = useUserStore();

  const isSmOrBiggerScreen = useBreakpoint("sm");

  return (
    <>
      <div className="flex items-center justify-between">
        <Heading variant="s">My account</Heading>
        {!isEditing && (
          <Button
            variant="outlined"
            onClick={() => setIsEditing((prev) => !prev)}
          >
            {isSmOrBiggerScreen ? "Edit account" : "Edit"}
          </Button>
        )}
      </div>

      {user?.isFromMigration && (
        <AlertBox
          className="bg-primary-50"
          title="Check your account details."
          icon={<Information className="mt-0.5 size-5 text-secondary-800" />}
          content={
            <p>
              Please make sure your personal information and shipping address
              are correct.
            </p>
          }
          storageKey="my-account-screen-alert-dismissed"
        />
      )}
      <AccountInformationForm
        isEditing={isEditing}
        setIsEditing={setIsEditing}
      />
    </>
  );
};
