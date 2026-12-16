import { useEffect, useState } from 'react';
import { getUserStats, listUsers } from './api';
import type { Sort, UserPage, UserStats } from './types';

/** Loads the list and the statistics. Aborting the previous request stops an old response from replacing a newer one. */
export function useUsers(query: string, sort: Sort, page: number) {
  const [users, setUsers] = useState<UserPage | null>(null);
  const [stats, setStats] = useState<UserStats | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [version, setVersion] = useState(0);

  useEffect(() => {
    const controller = new AbortController();
    setLoading(true);
    setError('');
    listUsers(query, sort, page, controller.signal)
      .then(setUsers)
      .catch((e: Error) => {
        if (!controller.signal.aborted) setError(e.message);
      })
      .finally(() => {
        if (!controller.signal.aborted) setLoading(false);
      });
    return () => controller.abort();
  }, [query, sort, page, version]);

  useEffect(() => {
    const controller = new AbortController();
    getUserStats(controller.signal)
      .then(({ data }) => setStats(data))
      // The cards show a dash without data, and the list already reports a failing server.
      .catch(() => {
        if (!controller.signal.aborted) setStats(null);
      });
    return () => controller.abort();
  }, [version]);

  return { users, stats, loading, error, reload: () => setVersion((v) => v + 1) };
}
