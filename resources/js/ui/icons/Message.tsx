import type { SVGProps } from "~/shared.types";

export const Message = (props: SVGProps) => {
  return (
    <svg
      width="24"
      height="25"
      viewBox="0 0 24 25"
      fill="currentColor"
      xmlns="http://www.w3.org/2000/svg"
      {...props}
    >
      <g clipPath="url(#clip0_3301_2183)">
        <path
          d="M4 4.81201H20V16.812H5.17L4 17.982V4.81201ZM4 2.81201C2.9 2.81201 2.01 3.71201 2.01 4.81201L2 22.812L6 18.812H20C21.1 18.812 22 17.912 22 16.812V4.81201C22 3.71201 21.1 2.81201 20 2.81201H4ZM6 12.812H14V14.812H6V12.812ZM6 9.81201H18V11.812H6V9.81201ZM6 6.81201H18V8.81201H6V6.81201Z"
          fill="currentColor"
        />
      </g>
      <defs>
        <clipPath id="clip0_3301_2183">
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
