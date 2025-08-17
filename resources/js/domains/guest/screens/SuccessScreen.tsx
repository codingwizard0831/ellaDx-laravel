import { useNavigate } from "react-router-dom";

import { PageHeader } from "~/shared/layouts/PageHeader";
import { Button } from "~/ui";
import { Success } from "~/ui/icons/Success";

interface SuccessScreenProps {
  title: string;
  subtitle?: string;
  buttonText: string;
  navigateTo: string;
}

export const SuccessScreen = ({
  title,
  subtitle,
  navigateTo,
  buttonText,
}: SuccessScreenProps) => {
  const navigate = useNavigate();
  return (
    <div className="flex h-full flex-col items-center">
      <div className="flex max-w-[400px] flex-grow flex-col items-center gap-6 py-6 sm:flex-grow-0">
        <div className="flex justify-center">
          <Success className="text-green" />
        </div>

        <PageHeader className="gap-6" title={title} subtitle={subtitle} />
      </div>

      <div className="flex w-full sm:max-w-[400px]">
        <Button className="w-full" onClick={() => navigate(navigateTo)}>
          {buttonText}
        </Button>
      </div>
    </div>
  );
};
