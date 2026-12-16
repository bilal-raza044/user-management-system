import type { UserPage } from '../types';

interface Props {
  meta: UserPage['meta'];
  onChange: (page: number) => void;
}

export default function Pagination({ meta, onChange }: Props) {
  if (meta.total === 0) return null;
  const first = (meta.page - 1) * meta.per_page + 1;
  const last = Math.min(meta.page * meta.per_page, meta.total);

  return (
    <nav className="pagination" aria-label="Pages">
      <span>
        {first}–{last} of {meta.total.toLocaleString('en')}
      </span>
      <div>
        <button className="button" disabled={meta.page === 1} onClick={() => onChange(meta.page - 1)}>
          Previous
        </button>
        <span>
          Page {meta.page} of {meta.last_page}
        </span>
        <button className="button" disabled={meta.page === meta.last_page} onClick={() => onChange(meta.page + 1)}>
          Next
        </button>
      </div>
    </nav>
  );
}
