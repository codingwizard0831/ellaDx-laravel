interface ChatReadOnlyBannerProps {
  message: string;
}
export const ChatReadOnlyBanner = ({ message }: ChatReadOnlyBannerProps) => {
  return (
    <div className="fixed bottom-0 flex min-h-[72px] w-full items-center justify-center border-none bg-primary-100 p-4 text-primary-900 md:absolute">
      {message}
    </div>
  );
};
