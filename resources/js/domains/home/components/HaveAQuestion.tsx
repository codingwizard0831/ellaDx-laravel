import { Icon } from "@iconify/react";
import { useNavigate } from "react-router-dom";

import { ROUTES } from "~/router";
import { Button } from "~/ui";
import { CardSection } from "./CardSection";

export const HaveAQuestion = () => {
  const navigate = useNavigate();
  return (
    <CardSection title="Have a question?" className="xl:w-fit">
      <ul className="flex flex-col gap-y-3">
        <li className="flex items-center gap-x-1">
          <Icon
            icon="mdi:check-circle-outline"
            className="size-5 text-primary-200"
          />
          <p className="text-gray-500">Pay for your plan</p>
        </li>
        <li className="flex items-center gap-x-1">
          <Icon
            icon="mdi:check-circle-outline"
            className="size-5 text-primary-200"
          />
          <p className="text-gray-500">Message your providers</p>
        </li>
        <li className="flex items-center gap-x-1">
          <Icon
            icon="mdi:check-circle-outline"
            className="size-5 text-primary-200"
          />
          <p className="text-gray-500">Get personalized support</p>
        </li>
      </ul>
      <Button variant="outlined" onClick={() => navigate(ROUTES.messages)}>
        Message Customer Support
      </Button>
    </CardSection>
  );
};
