// kf-sdk-derived-from: sdk/java@58c4b1f77fdc322c3f40a27346578661cf2d6ab8 v4.1.3
// Derived by /kf-sdk-derive from ro/kf/sdk/FieldType.java. Do not edit by hand: fix Java, then re-derive.

/** Extension field types (mirror KF's AasFieldType). Stored as text / numeric / date / boolean / jsonb columns. */
export type FieldType = 'STRING' | 'NUMBER' | 'DATE' | 'BOOLEAN' | 'LIST';

export const FieldType = {
  STRING: 'STRING' as FieldType,
  NUMBER: 'NUMBER' as FieldType,
  DATE: 'DATE' as FieldType,
  BOOLEAN: 'BOOLEAN' as FieldType,
  LIST: 'LIST' as FieldType,
  values(): readonly FieldType[] {
    return ['STRING', 'NUMBER', 'DATE', 'BOOLEAN', 'LIST'];
  },
} as const;
