import { usePlan } from "../hooks/usePlan";
import { CardSection } from "./CardSection";
import { PlanCard } from "./PlanCard";

export const LatestPurchase = () => {
  const { usePatientPlanQuery } = usePlan();

  const { data: plan, isLoading } = usePatientPlanQuery();

  return (
    <CardSection
      className="rounded-t-2xl xl:flex-[65_1_0%] xl:gap-x-5"
      title="Latest purchase"
      titlePillText={plan?.program ? `${plan.program.name} ${plan.name}` : ""}
      isEmpty={!isLoading && !plan}
      isLoading={isLoading}
      emptyStateTitle={"No plans yet?"}
      emptyStateDescription={
        "You haven’t purchased any plans yet. Explore our health solutions to get started."
      }
      hasShopButton
    >
      {plan ? (
        <div className="xl:flex xl:flex-row xl:flex-wrap xl:gap-x-5">
          <PlanCard
            imageSrc={"/products/other-glp-1.png"}
            label={`${plan.program.medication.name}`}
          />
          <div className="flex flex-col gap-y-3 xl:w-[60%]">
            <div>
              <p className="text-sm font-medium text-gray-500">Drug</p>
              <p className="text-gray-800">{plan.program.medication.name}</p>
            </div>
            <div>
              <p className="text-sm font-medium text-gray-500">Dosage</p>
              <p className="text-gray-800">{plan.initialDosage}</p>
            </div>
            {plan.description ? (
              <div>
                <p className="text-sm font-medium text-gray-500">Description</p>
                <p className="text-gray-5800">{plan.description}</p>
              </div>
            ) : null}
          </div>
        </div>
      ) : null}
    </CardSection>
  );
};
