import { useEffect, useState } from 'react';
import DeleteUserDialog from './components/DeleteUserDialog';
import Pagination from './components/Pagination';
import StatCards from './components/StatCards';
import UserFormDialog from './components/UserFormDialog';
import UserTable from './components/UserTable';
import type { User } from './types';
import { useUsers } from './useUsers';

type Dialog = { type: 'create' } | { type: 'edit' | 'delete'; user: User } | null;

export default function App() {
  const [search, setSearch] = useState('');
  const [query, setQuery] = useState('');
  const [page, setPage] = useState(1);
  const [dialog, setDialog] = useState<Dialog>(null);
  const [notice, setNotice] = useState('');
  const { users, stats, loading, error, reload } = useUsers(query, page);

  useEffect(() => {
    const timer = setTimeout(() => {
      if (search.trim() === query) return;
      setQuery(search.trim());
      setPage(1);
    }, 300);
    return () => clearTimeout(timer);
  }, [search, query]);

  useEffect(() => {
    if (!notice) return;
    const timer = setTimeout(() => setNotice(''), 4000);
    return () => clearTimeout(timer);
  }, [notice]);

  function finish(message: string) {
    setDialog(null);
    setNotice(message);
    reload();
  }

  function handleCreated(user: User) {
    // The newest user is first on page 1 of the unfiltered list.
    setSearch('');
    setQuery('');
    setPage(1);
    finish(`${user.first_name} ${user.last_name} was added.`);
  }

  return (
    <>
      <header className="topbar">
        <h1>User Management</h1>
        <button className="button primary" onClick={() => setDialog({ type: 'create' })}>
          Add user
        </button>
      </header>

      <main>
        <StatCards stats={stats} />

        <section className="panel" aria-label="Users">
          <div className="toolbar">
            <input
              type="search"
              aria-label="Search users"
              placeholder="Search by name, email or telephone"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
            />
            {loading && <span role="status">Loading…</span>}
          </div>

          {error && (
            <div className="alert" role="alert">
              <span>{error}</span>
              <button className="button" onClick={reload}>
                Try again
              </button>
            </div>
          )}

          {users && (
            <>
              <UserTable
                users={users.data}
                busy={loading}
                emptyText={query ? `No users match "${query}".` : 'There are no users yet.'}
                onEdit={(user) => setDialog({ type: 'edit', user })}
                onDelete={(user) => setDialog({ type: 'delete', user })}
              />
              <Pagination meta={users.meta} onChange={setPage} />
            </>
          )}
        </section>
      </main>

      {dialog?.type === 'create' && <UserFormDialog onClose={() => setDialog(null)} onSaved={handleCreated} />}
      {dialog?.type === 'edit' && (
        <UserFormDialog
          user={dialog.user}
          onClose={() => setDialog(null)}
          onSaved={(user) => finish(`${user.first_name} ${user.last_name} was updated.`)}
        />
      )}
      {dialog?.type === 'delete' && (
        <DeleteUserDialog
          user={dialog.user}
          onClose={() => setDialog(null)}
          onDeleted={() => finish(`${dialog.user.first_name} ${dialog.user.last_name} was deleted.`)}
        />
      )}

      <div className="notice" role="status">
        {notice}
      </div>
    </>
  );
}
