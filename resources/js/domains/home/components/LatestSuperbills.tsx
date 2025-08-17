import { Icon } from "@iconify/react";
import { format } from "date-fns";
import { Link } from "react-router-dom";

import { useSuperbillsQuery } from "~/domains/superbills/hooks";
import { CardSection } from "./CardSection";
import { SuperbillCard } from "./SuperbillCard";

export const LatestSuperbills = () => {
  const { data: superbillsResponse, isLoading } = useSuperbillsQuery({
    pageIndex: 0,
    pageSize: 4,
  });

  const latestSuperbill = superbillsResponse?.data[0];

  return (
    <CardSection
      title="Latest Superbill"
      className="xl:flex-[1_1_0%]"
      isEmpty={!isLoading && !latestSuperbill}
      isLoading={isLoading}
      emptyStateTitle={"No superbills yet"}
      emptyStateDescription={
        "Generated superbills related to your services will be available here."
      }
    >
      {latestSuperbill ? (
        <>
          <SuperbillCard
            monthYear={format(latestSuperbill.updatedAt, "LLLL yyyy")}
            amount={latestSuperbill.amountInCents}
            status={latestSuperbill.status}
            superbillId={latestSuperbill.id}
          />
          <div className="flex justify-between">
            <p className="text-lg font-semibold text-gray-800">
              {"Previous Superbills"}
            </p>

            <Link
              to={"/superbills"}
              className="font-medium text-primary-600 underline"
            >
              View all
            </Link>
          </div>
          <ul className="flex flex-col gap-y-4">
            {superbillsResponse.data.slice(1).map((superbill) => {
              return (
                <li className="flex justify-between" key={superbill.id}>
                  <p className="text-gray-800">
                    {format(superbill.updatedAt, "LLLL yyyy")}
                  </p>
                  <div className="flex items-center gap-x-1">
                    <p className="font-bold">{`$ ${superbill.amountInCents / 100}`}</p>
                    <Icon
                      icon="mdi:check-circle"
                      className="size-5 text-success-400"
                    />
                  </div>
                </li>
              );
            })}
          </ul>
        </>
      ) : null}
    </CardSection>
  );
};
