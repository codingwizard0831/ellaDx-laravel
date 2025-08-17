export type EnumWithLabelAndDescription = Record<
  string,
  {
    label: string;
    description?: string;
  }
>;

export const mapEnumToReactNode = (object: EnumWithLabelAndDescription) =>
  Object.fromEntries(
    Object.entries(object).map(([key, value]) => {
      const { label, description } = value;

      return [
        key,
        <div className="flex flex-col justify-center gap-2">
          <span>{label}</span>
          {description && (
            <span className="text-sm text-gray-600">{description}</span>
          )}
        </div>,
      ];
    }),
  );
