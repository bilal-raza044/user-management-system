/** Splits text around the searched words. Odd positions in the result are the matches. */
export function splitMatches(text: string, query: string): string[] {
  const words = query.split(/\s+/).filter(Boolean);
  if (words.length === 0) return [text];

  const patterns = words
    .sort((a, b) => b.length - a.length)
    .map((word) => word.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'));
  return text.split(new RegExp(`(${patterns.join('|')})`, 'gi'));
}
