import { tw } from "~/utils";

export const Skeleton = ({
  className,
  ...props
}: React.HTMLAttributes<HTMLDivElement>) => {
  return (
    <div
      className={tw("animate-pulse rounded-md bg-primary-200", className)}
      {...props}
    />
  );
};
