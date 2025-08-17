import type { HTMLAttributes, ReactNode } from "react";
import { NavLink } from "react-router-dom";

import { tw } from "~/utils";

interface NavLinkProps extends HTMLAttributes<HTMLAnchorElement> {
  to: string;
  label: string;
  icon: ReactNode;
}

const ActiveItemIndicator = () => {
  return (
    <span className="absolute left-0 h-full w-[6px] rounded-e-lg bg-secondary-600" />
  );
};

export const NavbarItem = ({ to, label, icon, onClick }: NavLinkProps) => {
  return (
    <NavLink
      onClick={onClick}
      key={label}
      to={to}
      className={({ isActive }) =>
        tw(
          "relative flex w-full items-center gap-3 px-6 py-4 transition-colors duration-150 hover:bg-secondary-50",
          isActive && "font-semibold text-secondary-600",
        )
      }
    >
      {({ isActive }) => (
        <>
          {isActive && <ActiveItemIndicator />}
          {icon}
          {label}
        </>
      )}
    </NavLink>
  );
};
