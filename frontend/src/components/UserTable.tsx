import type { User } from '../types';

interface Props {
  users: User[];
  busy: boolean;
  emptyText: string;
  onEdit: (user: User) => void;
  onDelete: (user: User) => void;
}

export default function UserTable({ users, busy, emptyText, onEdit, onDelete }: Props) {
  if (users.length === 0) return <p className="empty">{emptyText}</p>;

  return (
    <table aria-busy={busy}>
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Telephone</th>
          <th>Gender</th>
          <th className="number">Age</th>
          <th>
            <span className="visually-hidden">Actions</span>
          </th>
        </tr>
      </thead>
      <tbody>
        {users.map((user) => {
          const name = `${user.first_name} ${user.last_name}`;
          return (
            <tr key={user.id}>
              <td className="name">{name}</td>
              <td data-label="Email">{user.email}</td>
              <td data-label="Telephone">{user.telephone ?? '–'}</td>
              <td data-label="Gender" className="capitalize">
                {user.gender}
              </td>
              <td data-label="Age" className="number">
                {user.age}
              </td>
              <td className="row-actions">
                <button className="button" aria-label={`Edit ${name}`} onClick={() => onEdit(user)}>
                  Edit
                </button>
                <button className="button danger-text" aria-label={`Delete ${name}`} onClick={() => onDelete(user)}>
                  Delete
                </button>
              </td>
            </tr>
          );
        })}
      </tbody>
    </table>
  );
}
