import { splitMatches } from '../splitMatches';

export default function Highlight({ text, query }: { text: string; query: string }) {
  return splitMatches(text, query).map((part, i) => (i % 2 ? <mark key={i}>{part}</mark> : part));
}
