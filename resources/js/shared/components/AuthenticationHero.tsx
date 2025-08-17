export const AuthenticationHero = () => {
  return (
    <div className="relative hidden items-center justify-center bg-gradient-to-b from-primary-300 via-primary-500 via-30% to-secondary-800 sm:flex sm:w-1/2">
      <div className="absolute inset-0 h-full bg-[url('/wave.svg')] opacity-10" />
      <div className="flex max-w-96 flex-col gap-5 text-center">
        <h1 className="font-poppins text-5xl font-semibold text-white">
          Ready for a New You?
        </h1>
        <p className="text-gray-50">
          We aim to make GLP-1 medications accessible for everyone with
          transparent prices, no memberships, and no monthly fees!
        </p>
      </div>
    </div>
  );
};
