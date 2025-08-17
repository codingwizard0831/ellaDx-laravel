import { PersonIcon } from "~/ui/icons/PersonIcon.tsx";

interface ChatCircleProps {
  name?: string;
}

export const ChatCircle = ({ name }: ChatCircleProps) => {
  const firstTwoLetters = name
    ? name
        .match(/\b\w/g)
        ?.slice(0, 2)
        .map((letter) => letter.toUpperCase())
        .join("")
    : null;

  return (
    <div className="flex h-10 min-h-10 w-10 min-w-10 flex-row items-center justify-center rounded-full bg-gray-300">
      <span className="text-text-base font-medium text-white">
        {firstTwoLetters ?? <PersonIcon />}
      </span>
    </div>
  );
};
