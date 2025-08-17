import { Link } from "react-router-dom";

import { tw } from "~/shared";
import { ELLA_DX_URL } from "~/shared/constants";
import { Button, Pill } from "~/ui";

interface SectionProps {
  title: string;
  titleLinkUrl?: string;
  className?: string;
  titlePillText?: string;
  isEmpty?: boolean;
  isLoading?: boolean;
  emptyStateTitle?: string;
  emptyStateDescription?: string;
  children: React.ReactNode;
  hasShopButton?: boolean;
}

const Header = ({
  title,
  titleLinkUrl,
  titlePillText,
}: Pick<SectionProps, "title" | "titleLinkUrl" | "titlePillText">) => (
  <div className="flex justify-between">
    <p className="text-lg font-semibold text-gray-800">{title}</p>

    {titleLinkUrl && (
      <Link
        to={titleLinkUrl}
        className="font-medium text-primary-600 underline"
      >
        View all
      </Link>
    )}

    {titlePillText && (
      <Pill text={titlePillText} size="sm" className="my-auto" />
    )}
  </div>
);

const EmptyState = ({
  emptyStateTitle,
  emptyStateDescription,
  hasShopButton,
}: Pick<
  SectionProps,
  "emptyStateTitle" | "emptyStateDescription" | "hasShopButton"
>) => (
  <div className="bg-primary-75 rounded-lg">
    <div
      className={tw(
        "m-auto flex flex-col items-center justify-center gap-y-3 px-4 py-8 text-center text-sm text-gray-800 xl:w-2/3",
        !hasShopButton && "py-16 xl:py-28",
      )}
    >
      {emptyStateTitle && <p className="font-semibold">{emptyStateTitle}</p>}
      {emptyStateDescription && <p>{emptyStateDescription}</p>}
      {hasShopButton && (
        <Button variant="transparent" asChild>
          <a href={ELLA_DX_URL} target="_blank" rel="noopener noreferrer">
            Shop now
          </a>
        </Button>
      )}
    </div>
  </div>
);

const LoadingSkeleton = () => (
  <div className="animate-pulse space-y-4">
    <div className="h-48 w-full rounded-lg bg-primary-200" />
  </div>
);

export const CardSection: React.FC<SectionProps> = ({
  title,
  titleLinkUrl,
  titlePillText,
  children,
  className,
  isEmpty = false,
  isLoading = false,
  emptyStateTitle,
  emptyStateDescription,
  hasShopButton,
}) => {
  return (
    <section
      className={tw(
        "flex w-full flex-col gap-y-5 bg-white p-6 md:rounded-2xl",
        className,
      )}
    >
      <Header
        title={title}
        titleLinkUrl={titleLinkUrl}
        titlePillText={titlePillText}
      />
      {isLoading && <LoadingSkeleton />}

      {!isLoading && isEmpty && (
        <EmptyState
          emptyStateTitle={emptyStateTitle}
          emptyStateDescription={emptyStateDescription}
          hasShopButton={hasShopButton}
        />
      )}

      {!isLoading && !isEmpty && children}
    </section>
  );
};
