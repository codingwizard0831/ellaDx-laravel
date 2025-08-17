export interface AppDocument {
  id: string;
  name: string;
  updatedAt: Date;
}

export const TABS = {
  UPLOADED_BY_ELLA_DX: "uploaded_by_ella_dx",
  UPLOADED: "user_uploads",
} as const;
export type AppDocumentType = (typeof TABS)[keyof typeof TABS];
