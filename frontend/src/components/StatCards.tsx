import { GENDERS, type UserStats } from '../types';

export default function StatCards({ stats }: { stats: UserStats | null }) {
  const figures = [
    ['Total users', stats?.total.toLocaleString('en')],
    ['New this month', stats?.new_this_month.toLocaleString('en')],
    ['Average age', stats?.average_age],
  ];

  return (
    <dl className="stats">
      {figures.map(([label, value]) => (
        <div key={label}>
          <dt>{label}</dt>
          <dd className="figure">{value ?? '–'}</dd>
        </div>
      ))}
      <div className="genders">
        <dt>Gender</dt>
        <dd>
          <div className="gender-bar" aria-hidden="true">
            {GENDERS.map((gender) => (
              <span key={gender} className={gender} style={{ flexGrow: stats?.by_gender[gender] ?? 0 }} />
            ))}
          </div>
          <ul>
            {GENDERS.map((gender) => (
              <li key={gender} className={gender}>
                <span className="capitalize">{gender}</span> {stats ? (stats.by_gender[gender] ?? 0) : '–'}
              </li>
            ))}
          </ul>
        </dd>
      </div>
    </dl>
  );
}
