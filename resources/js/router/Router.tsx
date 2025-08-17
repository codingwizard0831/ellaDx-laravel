import { BrowserRouter, Navigate, Route, Routes } from "react-router-dom";
import { ToastContainer } from "react-toastify";

import { DocumentsScreen } from "~/domains/documents/screens/documentsScreen";
import {
  ResetPasswordRequestScreen,
  ResetPasswordScreen,
  SetUpPasswordScreen,
  SignInScreen,
} from "~/domains/guest";
import { HomeScreen } from "~/domains/home/HomeScreen";
import { ConversationScreen } from "~/domains/messages/ConversationScreen.tsx";
import { MessagesScreen } from "~/domains/messages/MessagesScreen";
import { MyAccountScreen } from "~/domains/myAccount";
import { SuperbillsScreen } from "~/domains/superbills/screens/superbillsScreen";
import { NotFound } from "~/sections";
import { ScrollToTop } from "~/shared/components";
import { AuthenticationLayout, MainLayout } from "~/shared/layouts";
import { useUserStore } from "~/stores/useUserStore";
import { alertVariants, toastIcons } from "~/ui/common/Alert";
import { tw } from "~/utils";
import { ROUTES } from "./constants";

export const Router = () => {
  const isLogged = useUserStore((state) => Boolean(state.token));

  return (
    <BrowserRouter>
      <ScrollToTop />
      <Routes>
        <>
          <Route element={<AuthenticationLayout />}>
            <Route element={<SignInScreen />} path={ROUTES.auth.signIn} />
            <Route
              element={<ResetPasswordRequestScreen />}
              path={ROUTES.auth.resetPasswordRequest}
            />
            <Route
              element={<SetUpPasswordScreen />}
              path={ROUTES.auth.setUpPassword}
            />
            <Route
              element={<ResetPasswordScreen />}
              path={ROUTES.auth.resetPassword}
            />
          </Route>
          <Route element={<Navigate to={ROUTES.auth.signIn} />} path="*" />
        </>

        {isLogged && (
          <Route element={<MainLayout />}>
            <Route element={<HomeScreen />} path={ROUTES.home} />
            <Route element={<MessagesScreen />} path={ROUTES.messages} />
            <Route element={<MyAccountScreen />} path={ROUTES.myAccount} />
            <Route element={<SuperbillsScreen />} path={ROUTES.superbills} />
            <Route
              element={<ConversationScreen />}
              path={ROUTES.chatMessages}
            />
            <Route element={<DocumentsScreen />} path={ROUTES.documents} />
          </Route>
        )}
        <Route path="*" element={<NotFound />} />
      </Routes>

      <ToastContainer
        position="top-right"
        autoClose={5000}
        closeOnClick={true}
        pauseOnHover
        theme="light"
        className="gap-1 px-2 pt-1"
        toastClassName={(props) =>
          tw(
            "w-full flex gap-2",
            alertVariants({
              variant: props?.type ?? "info",
            }),
          )
        }
        icon={(props) => toastIcons[props?.type]}
        closeButton={false}
      />
    </BrowserRouter>
  );
};
