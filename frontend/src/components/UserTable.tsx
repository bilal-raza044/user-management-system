import type { User } from '../types';
import Highlight from './Highlight';

interface Props {
  users: User[];
  query: string;
  busy: boolean;
  onEdit: (user: User) => void;
  onDelete: (user: User) => void;
}

export default function UserTable({ users, query, busy, onEdit, onDelete }: Props) {
  if (users.length === 0) {
    return (
      <p className="empty">
        {query ? 'Check the spelling, or search for part of the name, email or telephone.' : 'Add the first user to start the list.'}
      </p>
    );
  }

  return (
    <table aria-busy={busy}>
      <thead>
        <tr>
          <th>Name and email</th>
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
              <td>
                <div className="person">
                  <span className="initials" aria-hidden="true">
                    {user.first_name[0]}
                    {user.last_name[0]}
                  </span>
                  <div>
                    <div className="name">
                      <Highlight text={name} query={query} />
                    </div>
                    <div className="email">
                      <Highlight text={user.email} query={query} />
                    </div>
                  </div>
                </div>
              </td>
              <td data-label="Telephone">
                <span>{user.telephone ? <Highlight text={user.telephone} query={query} /> : '–'}</span>
              </td>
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
