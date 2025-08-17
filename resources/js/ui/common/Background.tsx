import type { SVGProps } from "~/shared.types";

export const Background = (props: SVGProps) => {
  return (
    <svg
      width="954"
      height="850"
      viewBox="0 0 954 850"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      {...props}
    >
      <path
        opacity="0.08"
        d="M947.875 507.934C932.727 594.815 843.149 648.578 780.306 706.486C676.289 802.335 566.191 871.776 404.026 843.503C143.886 798.149 -34.3958 574.375 5.82335 343.691C46.0425 113.006 289.532 -37.2328 549.672 8.12192C809.812 53.4766 988.094 277.25 947.875 507.934Z"
        fill="url(#paint0_linear_2643_12178)"
      />
      <defs>
        <linearGradient
          id="paint0_linear_2643_12178"
          x1="549.672"
          y1="8.12192"
          x2="241.318"
          y2="1119.96"
          gradientUnits="userSpaceOnUse"
        >
          <stop stopColor="#CB7052" />
          <stop offset="1" stopColor="#6D4B4C" />
        </linearGradient>
      </defs>
    </svg>
  );
};
