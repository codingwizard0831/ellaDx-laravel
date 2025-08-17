import { useNavigate } from "react-router-dom";

import { Button } from "~/ui/common";

export const NotFound = () => {
  const navigate = useNavigate();
  return (
    <main className="flex h-screen flex-col items-center justify-center">
      <p className="mb-10 text-2xl">
        Looks like the page you are trying to access does not exist.
      </p>

      <Button
        onClick={() => {
          navigate(-1);
        }}
      >
        Go Back
      </Button>
    </main>
  );
};
