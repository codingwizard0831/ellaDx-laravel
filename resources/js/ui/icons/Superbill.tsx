import type { SVGProps } from "~/shared.types";

export const Superbill = (props: SVGProps) => {
  return (
    <svg
      width="24"
      height="25"
      viewBox="0 0 24 25"
      fill="currentColor"
      xmlns="http://www.w3.org/2000/svg"
      {...props}
    >
      <g clipPath="url(#clip0_3301_2189)">
        <path
          d="M19.5 4.31201L18 2.81201L16.5 4.31201L15 2.81201L13.5 4.31201L12 2.81201L10.5 4.31201L9 2.81201L7.5 4.31201L6 2.81201V16.812H3V19.812C3 21.472 4.34 22.812 6 22.812H18C19.66 22.812 21 21.472 21 19.812V2.81201L19.5 4.31201ZM15 20.812H6C5.45 20.812 5 20.362 5 19.812V18.812H15V20.812ZM19 19.812C19 20.362 18.55 20.812 18 20.812C17.45 20.812 17 20.362 17 19.812V16.812H8V5.81201H19V19.812Z"
          fill="currentColor"
        />
        <path d="M15 7.81201H9V9.81201H15V7.81201Z" fill="currentColor" />
        <path d="M18 7.81201H16V9.81201H18V7.81201Z" fill="currentColor" />
        <path d="M15 10.812H9V12.812H15V10.812Z" fill="currentColor" />
        <path d="M18 10.812H16V12.812H18V10.812Z" fill="currentColor" />
      </g>
      <defs>
        <clipPath id="clip0_3301_2189">
          <rect
            width="24"
            height="24"
            fill="currentColor"
            transform="translate(0 0.812012)"
          />
        </clipPath>
      </defs>
    </svg>
  );
};
