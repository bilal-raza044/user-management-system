import assert from 'node:assert/strict';
import test from 'node:test';
import { splitMatches } from './splitMatches.ts';

test('marks every searched word, ignoring case', () => {
  assert.deepEqual(splitMatches('Grace Hopper', 'hop grace'), ['', 'Grace', ' ', 'Hop', 'per']);
});

test('returns the text untouched without a search', () => {
  assert.deepEqual(splitMatches('Grace', ' '), ['Grace']);
});

test('treats special characters as plain text', () => {
  assert.deepEqual(splitMatches('+1 (555) 010', '+1 (555'), ['', '+1', ' ', '(555', ') 010']);
});
