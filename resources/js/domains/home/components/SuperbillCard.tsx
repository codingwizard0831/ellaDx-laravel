import { downloadSuperbill } from "~/domains/superbills/api/superbills";
import { Button } from "~/ui";

interface SuperbillCardProps {
  monthYear: string;
  amount: number;
  status: string;
  superbillId: string;
}

export const SuperbillCard: React.FC<SuperbillCardProps> = ({
  monthYear,
  amount,
  status,
  superbillId,
}) => {
  return (
    <article className="rounded-xl">
      <div className="bg-primary-550 relative flex justify-between overflow-hidden rounded-t-xl p-5">
        <img
          src="/logo-icon.png"
          alt="ella(dx) company logo"
          className="absolute right-4 top-4 size-7 opacity-50"
        />

        <div className="absolute -right-24 -top-20 z-10 size-80 rounded-full bg-white opacity-5" />
        <div className="z-20 flex flex-col gap-y-1 text-white">
          <p className="text-sm font-medium text-white/60">{monthYear}</p>
          <div className="flex items-center gap-2">
            <p className="text-3xl font-semibold">${amount / 100}</p>
            <div className="z-20 rounded-lg bg-success-300 px-2 py-1 text-xs text-success-800">
              {status}
            </div>
          </div>
          <div className="flex flex-row items-baseline gap-1">
            <p className="text-sm font-medium text-white/60">Bill date</p>
            <p className="text-xs font-medium text-white">{monthYear}</p>
          </div>
        </div>
      </div>
      <Button
        variant="outlined"
        className="relative z-20 w-full rounded-none rounded-b-xl border-none text-base drop-shadow-2xl"
        onClick={() => downloadSuperbill(superbillId)}
      >
        Download invoice
      </Button>
    </article>
  );
};
