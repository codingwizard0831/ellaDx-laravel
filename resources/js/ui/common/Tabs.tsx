import * as React from "react";
import * as TabsPrimitive from "@radix-ui/react-tabs";

import { tw } from "~/utils";

const Tabs = TabsPrimitive.Root;

const TabsList = ({
  className,
  ...props
}: React.ComponentPropsWithoutRef<typeof TabsPrimitive.List>) => (
  <TabsPrimitive.List
    className={tw("inline-flex w-full items-center justify-center", className)}
    {...props}
  />
);
TabsList.displayName = TabsPrimitive.List.displayName;

const TabsTrigger = ({
  className,
  ...props
}: React.ComponentPropsWithoutRef<typeof TabsPrimitive.Trigger>) => (
  <TabsPrimitive.Trigger
    className={tw(
      "w-full items-center justify-center border-b-2 border-gray-200 font-semibold text-gray-500",
      "py-4",
      "transition-all",
      "data-[state=active]:border-b-4 data-[state=active]:border-b-primary-500 data-[state=active]:text-primary-500",
      className,
    )}
    {...props}
  />
);
TabsTrigger.displayName = TabsPrimitive.Trigger.displayName;

const TabsContent = ({
  className,
  ...props
}: React.ComponentPropsWithoutRef<typeof TabsPrimitive.Content>) => (
  <TabsPrimitive.Content
    className={tw(
      "focus-visible:ring-ring w-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2",
      "ring-offset-background",
      className,
    )}
    {...props}
  />
);
TabsContent.displayName = TabsPrimitive.Content.displayName;

export { Tabs, TabsList, TabsTrigger, TabsContent };
