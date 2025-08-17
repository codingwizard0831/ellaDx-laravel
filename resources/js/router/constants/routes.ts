export const ROUTES = {
  auth: {
    signIn: "/sign-in",
    resetPasswordRequest: "/reset-password-request",
    resetPassword: "/reset-password",
    setUpPassword: "/setup-password",
  },
  intakeForm: "/",
  home: "/home",
  messages: "/messages",
  myAccount: "/my-account",
  superbills: "/superbills",
  chatMessages: "/chat/:chatId/messages",
  documents: "/documents",
} as const;
