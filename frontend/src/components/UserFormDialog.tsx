import { useState, type FormEvent, type InputHTMLAttributes } from 'react';
import { ApiError, createUser, updateUser } from '../api';
import { GENDERS, type FieldErrors, type User, type UserFormValues } from '../types';
import { toUserInput, validateUser } from '../validation';
import Modal from './Modal';

interface Props {
  user?: User;
  onClose: () => void;
  onSaved: (user: User) => void;
}

export default function UserFormDialog({ user, onClose, onSaved }: Props) {
  const [values, setValues] = useState<UserFormValues>({
    first_name: user?.first_name ?? '',
    last_name: user?.last_name ?? '',
    email: user?.email ?? '',
    gender: user?.gender ?? '',
    telephone: user?.telephone ?? '',
    age: user ? String(user.age) : '',
  });
  const [errors, setErrors] = useState<FieldErrors>({});
  const [formError, setFormError] = useState('');
  const [saving, setSaving] = useState(false);

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const form = event.currentTarget;

    const invalid = validateUser(values);
    setErrors(invalid);
    setFormError('');
    const firstInvalid = Object.keys(invalid)[0];
    if (firstInvalid) {
      (form.elements.namedItem(firstInvalid) as HTMLElement).focus();
      return;
    }

    setSaving(true);
    try {
      const input = toUserInput(values);
      const { data } = user ? await updateUser(user.id, input) : await createUser(input);
      onSaved(data);
    } catch (error) {
      setErrors(error instanceof ApiError ? error.fieldErrors : {});
      setFormError((error as Error).message);
      setSaving(false);
    }
  }

  function bind(name: keyof UserFormValues) {
    return {
      id: name,
      name,
      value: values[name],
      onChange: (e: { target: { value: string } }) => setValues({ ...values, [name]: e.target.value }),
      'aria-invalid': !!errors[name],
      'aria-describedby': errors[name] ? `${name}-error` : undefined,
    };
  }

  function input(name: keyof UserFormValues, label: string, props: InputHTMLAttributes<HTMLInputElement> = {}) {
    return (
      <div className="field">
        <label htmlFor={name}>{label}</label>
        <input {...bind(name)} {...props} />
        <FieldError name={name} errors={errors} />
      </div>
    );
  }

  return (
    <Modal title={user ? 'Edit user' : 'Add user'} busy={saving} onClose={onClose}>
      <form onSubmit={handleSubmit} noValidate>
        {formError && (
          <div className="alert" role="alert">
            {formError}
          </div>
        )}
        <div className="fields">
          {input('first_name', 'First name', { maxLength: 100, autoFocus: true })}
          {input('last_name', 'Last name', { maxLength: 100 })}
          {input('email', 'Email', { type: 'email', maxLength: 254 })}
          {input('telephone', 'Telephone (optional)', { type: 'tel', maxLength: 20 })}
          <div className="field">
            <label htmlFor="gender">Gender</label>
            <select {...bind('gender')}>
              <option value="" disabled>
                Select…
              </option>
              {GENDERS.map((gender) => (
                <option key={gender} value={gender}>
                  {gender[0].toUpperCase() + gender.slice(1)}
                </option>
              ))}
            </select>
            <FieldError name="gender" errors={errors} />
          </div>
          {input('age', 'Age', { type: 'number', min: 1, max: 120 })}
        </div>
        <div className="actions">
          <button type="button" className="button" onClick={onClose} disabled={saving}>
            Cancel
          </button>
          <button className="button primary" disabled={saving}>
            {saving ? 'Saving…' : user ? 'Save changes' : 'Add user'}
          </button>
        </div>
      </form>
    </Modal>
  );
}

function FieldError({ name, errors }: { name: keyof UserFormValues; errors: FieldErrors }) {
  if (!errors[name]) return null;
  return (
    <p className="field-error" id={`${name}-error`}>
      {errors[name]}
    </p>
  );
}
