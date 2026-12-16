import { useState } from 'react';
import { deleteUser } from '../api';
import type { User } from '../types';
import Modal from './Modal';

interface Props {
  user: User;
  onClose: () => void;
  onDeleted: () => void;
}

export default function DeleteUserDialog({ user, onClose, onDeleted }: Props) {
  const [deleting, setDeleting] = useState(false);
  const [error, setError] = useState('');

  async function handleDelete() {
    setDeleting(true);
    setError('');
    try {
      await deleteUser(user.id);
      onDeleted();
    } catch (e) {
      setError((e as Error).message);
      setDeleting(false);
    }
  }

  return (
    <Modal title="Delete user?" busy={deleting} onClose={onClose}>
      {error && (
        <div className="alert" role="alert">
          {error}
        </div>
      )}
      <p>
        <strong>
          {user.first_name} {user.last_name}
        </strong>{' '}
        ({user.email}) will be permanently deleted.
      </p>
      <div className="actions">
        <button className="button" onClick={onClose} disabled={deleting}>
          Cancel
        </button>
        <button className="button danger" onClick={handleDelete} disabled={deleting}>
          {deleting ? 'Deleting…' : 'Delete user'}
        </button>
      </div>
    </Modal>
  );
}
