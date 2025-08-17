import Skeleton from "react-loading-skeleton";

import { tw } from "~/utils";

export const ChatListItemSkeleton = ({ count = 1 }: { count: number }) => {
  const skeletons = Array.from({ length: count }, (_, index) => (
    <article
      key={index}
      className={tw(
        "flex min-h-22 w-full flex-row items-center gap-3 border-b border-b-gray-100 p-4 hover:bg-secondary-50 lg:max-w-chat-list-item xl:max-w-full",
      )}
    >
      <Skeleton circle={true} width={40} height={40} />
      <div className="flex w-full flex-col">
        <div className="flex w-full flex-col">
          <div className="flex flex-row items-center justify-between gap-1">
            <p className="text-left">
              <Skeleton width={100} height={20} />
            </p>
            <div>
              <Skeleton
                width={69}
                height={29}
                className="!rounded-full px-1 py-1.5 text-primary-500"
              />
            </div>
          </div>
          <p className="w-full truncate text-left">
            <Skeleton />
          </p>
        </div>
      </div>
    </article>
  ));

  return <>{skeletons.map((Skeleton) => Skeleton)}</>;
};
