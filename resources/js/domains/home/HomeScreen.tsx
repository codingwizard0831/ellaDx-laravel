import { AlertBox } from "~/shared/components/AlertBox";
import { useUserStore } from "~/stores/useUserStore";
import { Information } from "~/ui/icons";
import { HaveAQuestion } from "./components/HaveAQuestion";
import { LatestDocuments } from "./components/LatestDocuments";
import { LatestPurchase } from "./components/LatestPurchase";
import { LatestSuperbills } from "./components/LatestSuperbills";

export const HomeScreen = () => {
  const { user } = useUserStore();

  return (
    <>
      <div className="flex flex-col gap-y-6 px-6">
        <div className="flex flex-col gap-y-2">
          <p className="font-medium text-primary-950 xl:text-xl xl:font-semibold xl:text-primary-700">
            {user?.firstName
              ? `Welcome back, ${user.firstName}.`
              : "Welcome back!"}
          </p>
          <p className="text-2xl font-semibold text-secondary-50 xl:text-3xl xl:font-semibold xl:text-primary-950">
            Manage your health journey with ella(dx).
          </p>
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
            storageKey="home-screen-alert-dismissed"
            navigateTo={"/my-account"}
          />
        )}
      </div>
      <div className="flex flex-col gap-y-2 rounded-t-2xl bg-primary-100 xl:hidden">
        <LatestPurchase />
        <HaveAQuestion />
        <LatestDocuments />
        <LatestSuperbills />
      </div>
      <div className="hidden xl:flex xl:flex-col xl:gap-5 xl:bg-primary-50">
        <div className="flex flex-row gap-x-5">
          <LatestPurchase />
          <HaveAQuestion />
        </div>
        <div className="flex flex-row gap-x-5">
          <LatestDocuments />
          <LatestSuperbills />
        </div>
      </div>
    </>
  );
};
