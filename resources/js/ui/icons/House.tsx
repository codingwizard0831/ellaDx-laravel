import type { SVGProps } from "~/shared.types";

export const House = (props: SVGProps) => {
  return (
    <svg
      width="24"
      height="25"
      viewBox="0 0 24 25"
      fill="currentColor"
      xmlns="http://www.w3.org/2000/svg"
      {...props}
    >
      <g clipPath="url(#clip0_3317_171)">
        <path
          d="M12 6.50201L17 11.002V18.812H15V12.812H9V18.812H7V11.002L12 6.50201ZM12 3.81201L2 12.812H5V20.812H11V14.812H13V20.812H19V12.812H22L12 3.81201Z"
          fill="currentColor"
        />
      </g>
      <defs>
        <clipPath id="clip0_3317_171">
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
