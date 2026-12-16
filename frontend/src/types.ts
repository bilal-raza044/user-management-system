export const GENDERS = ['male', 'female', 'other'] as const;
export type Gender = (typeof GENDERS)[number];

export interface UserInput {
  first_name: string;
  last_name: string;
  email: string;
  gender: Gender;
  telephone: string | null;
  age: number;
}

export interface User extends UserInput {
  id: number;
  created_at: string;
  updated_at: string;
}

export interface UserPage {
  data: User[];
  meta: { page: number; per_page: number; total: number; last_page: number };
}

export const SORTS = {
  '': 'Newest first',
  last_name: 'Last name, A to Z',
  '-last_name': 'Last name, Z to A',
  age: 'Youngest first',
  '-age': 'Oldest first',
};
export type Sort = keyof typeof SORTS;

export interface UserStats {
  total: number;
  new_this_month: number;
  average_age: number;
  by_gender: Partial<Record<Gender, number>>;
}

/** What the form inputs hold: always text, converted by toUserInput(). */
export type UserFormValues = Record<keyof UserInput, string>;
export type FieldErrors = Partial<Record<keyof UserInput, string>>;
