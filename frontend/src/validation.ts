import type { FieldErrors, Gender, UserFormValues, UserInput } from './types';

/** Mirrors the rules in app/Models/UserModel.php. The server stays the authority. */
export function validateUser(values: UserFormValues): FieldErrors {
  const errors: FieldErrors = {};
  const email = values.email.trim();
  const telephone = values.telephone.trim();
  const age = Number(values.age);

  if (!values.first_name.trim()) errors.first_name = 'First name is required.';
  if (!values.last_name.trim()) errors.last_name = 'Last name is required.';

  if (!email) errors.email = 'Email is required.';
  else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.email = 'Please provide a valid email address.';

  if (telephone && !/^\+?[0-9 ()-]{7,20}$/.test(telephone)) {
    errors.telephone = 'Use 7 to 20 digits, spaces, dashes or parentheses.';
  }

  if (!values.gender) errors.gender = 'Gender is required.';

  if (!values.age.trim()) errors.age = 'Age is required.';
  else if (!Number.isInteger(age) || age < 1 || age > 120) errors.age = 'Age must be a whole number from 1 to 120.';

  return errors;
}

export function toUserInput(values: UserFormValues): UserInput {
  return {
    first_name: values.first_name.trim(),
    last_name: values.last_name.trim(),
    email: values.email.trim(),
    gender: values.gender as Gender,
    telephone: values.telephone.trim() || null,
    age: Number(values.age),
  };
}
