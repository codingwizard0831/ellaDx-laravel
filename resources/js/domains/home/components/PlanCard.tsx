interface PlanCardProps {
  imageSrc: string;
  label: string;
}

export const PlanCard: React.FC<PlanCardProps> = ({ imageSrc, label }) => {
  return (
    <div className="relative w-full rounded-2xl bg-primary-100 py-6 lg:w-1/3">
      <img className="m-auto h-32 w-14" src={imageSrc} alt={label} />
      <div className="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-primary-500 px-4 py-1">
        <p className="text-nowrap font-semibold text-white">{label}</p>
      </div>
    </div>
  );
};
