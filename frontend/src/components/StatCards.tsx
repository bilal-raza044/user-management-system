import { GENDERS, type UserStats } from '../types';

export default function StatCards({ stats }: { stats: UserStats | null }) {
  const cards = [
    ['Total users', stats?.total.toLocaleString('en')],
    ['New this month', stats?.new_this_month.toLocaleString('en')],
    ['Average age', stats?.average_age],
    ['Male / Female / Other', stats && GENDERS.map((gender) => stats.by_gender[gender] ?? 0).join(' / ')],
  ];

  return (
    <dl className="stats">
      {cards.map(([label, value]) => (
        <div className="panel" key={label}>
          <dt>{label}</dt>
          <dd>{value ?? '–'}</dd>
        </div>
      ))}
    </dl>
  );
}
