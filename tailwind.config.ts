import forms from "@tailwindcss/forms";
import typography from "@tailwindcss/typography";
import type { Config } from "tailwindcss";
import animate from "tailwindcss-animate";

export default {
  content: ["./resources/**/*.{js,ts,jsx,tsx}"],
  theme: {
    colors: {
      primary: {
        50: "#F1F8FF",
        100: "#E6F0FF",
        200: "#D1E5FF",
        300: "#ACCEFF",
        400: "#7DACFD",
        500: "#749EFB",
        600: "#5F85D9",
        700: "#5872BE",
        800: "#4A5F9E",
        900: "#38497A",
        950: "#273355",
      },
      secondary: {
        50: "#E8EFF5",
        100: "#CBD4E3",
        200: "#B1BED1",
        300: "#93A3BB",
        400: "#7D8FA9",
        500: "#677C98",
        600: "#576E8C",
        700: "#465D7B",
        800: "#374A63",
        900: "#2C3B4F",
        950: "#212C3B",
      },
      gray: {
        50: "#F6F6F6",
        100: "#E7E7E7",
        200: "#D1D1D1",
        300: "#B0B0B0", // text-tertiary
        400: "#888888",
        500: "#6D6D6D", // text-secondary
        600: "#5D5D5D",
        700: "#4F4F4F",
        800: "#454545", // text-primary
        900: "#3D3D3D",
        950: "#212121",
      },
      white: "#ffffff",
      error: { 50: "#FEE2E2", DEFAULT: "#B91C1C" },
      success: {
        50: "#f0fdf4",
        100: "#CFF7D3",
        300: "#6EE7BF",
        400: "#34D39E",
        800: "#065F42",
        DEFAULT: "#065F42",
      },
      green: "#10B981",
      notification: "#D90016",
    },
    screens: {
      // These are the default media queries.
      // We're declaring them to make it easier to import and use in react for js checks
      sm: "640px",
      md: "768px",
      lg: "1024px",
      xl: "1280px",
      "2xl": "1536px",
    },
    extend: {
      keyframes: {
        "accordion-down": {
          from: { height: "0" },
          to: { height: "var(--radix-accordion-content-height)" },
        },
        "accordion-up": {
          from: { height: "var(--radix-accordion-content-height)" },
          to: { height: "0" },
        },
      },
      animation: {
        "accordion-down": "accordion-down 0.2s ease-out",
        "accordion-up": "accordion-up 0.2s ease-out",
      },
      fontFamily: {
        sans: ["Montserrat", "sans-serif"],
        poppins: ["Poppins", "sans-serif"],
      },
      fontSize: {
        badge: ["0.9rem", "1.3rem"],
        "text-base": ["1rem", "1.25rem"],
        "3xl": ["1.75rem", "2rem"],
        "5xl": ["3rem", "4.5rem"],
      },
      spacing: {
        "chat-list-item": "360px",
        "h-navbar": "84px",
        "22": "5.5rem",
        "upload-modal-desktop": "400px",
        "chat-header": "72px",
        "chat-input": "72px",
      },
    },
  },
  plugins: [typography, forms, animate],
} satisfies Config;
