import assert from 'node:assert/strict';
import test from 'node:test';
import { toUserInput, validateUser } from './validation.ts';

const valid = {
  first_name: ' Ada ',
  last_name: 'Lovelace',
  email: 'ada@example.com',
  gender: 'female',
  telephone: '',
  age: '36',
};

test('accepts a valid user without a telephone', () => {
  assert.deepEqual(validateUser(valid), {});
  assert.deepEqual(toUserInput(valid), { ...valid, first_name: 'Ada', telephone: null, age: 36 });
});

test('reports every missing required field', () => {
  const empty = { first_name: ' ', last_name: '', email: '', gender: '', telephone: '', age: '' };
  assert.deepEqual(Object.keys(validateUser(empty)), ['first_name', 'last_name', 'email', 'gender', 'age']);
});

for (const [field, value] of [
  ['email', 'ada@example'],
  ['telephone', 'call me'],
  ['age', '0'],
  ['age', '121'],
  ['age', '3.5'],
]) {
  test(`rejects ${field} "${value}"`, () => {
    assert.deepEqual(Object.keys(validateUser({ ...valid, [field]: value })), [field]);
  });
}
