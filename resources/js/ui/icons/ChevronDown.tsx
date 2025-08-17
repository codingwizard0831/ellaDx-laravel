import type { SVGProps } from "~/shared.types";

export const ChevronDown = (props: SVGProps) => {
  return (
    <svg
      width="24"
      height="24"
      viewBox="0 0 24 24"
      xmlns="http://www.w3.org/2000/svg"
      {...props}
    >
      <path
        d="M6.4519 9.41879L12.0072 14.974L17.5624 9.41879C18.1208 8.8604 19.0228 8.8604 19.5812 9.41879C20.1396 9.97718 20.1396 10.8792 19.5812 11.4376L13.0094 18.0094C12.451 18.5678 11.549 18.5678 10.9906 18.0094L4.41879 11.4376C3.8604 10.8792 3.8604 9.97718 4.41879 9.41879C4.97718 8.87472 5.89351 8.8604 6.4519 9.41879Z"
        fill="currentColor"
      />
    </svg>
  );
};
