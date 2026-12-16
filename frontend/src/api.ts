import type { FieldErrors, Sort, User, UserInput, UserPage, UserStats } from './types';

const BASE_URL = import.meta.env.VITE_API_BASE_URL;

export class ApiError extends Error {
  fieldErrors: FieldErrors;

  constructor(message: string, fieldErrors: FieldErrors = {}) {
    super(message);
    this.fieldErrors = fieldErrors;
  }
}

async function request<T>(path: string, init: RequestInit = {}): Promise<T> {
  let response: Response;
  try {
    response = await fetch(BASE_URL + path, {
      ...init,
      headers: init.body ? { 'Content-Type': 'application/json' } : undefined,
    });
  } catch (error) {
    if (init.signal?.aborted) throw error;
    throw new ApiError('Cannot reach the server. Check your connection and try again.');
  }

  if (response.status === 204) return undefined as T;

  const body = await response.json().catch(() => null);
  if (response.ok && body) return body;

  if (response.status === 422) {
    throw new ApiError('Please correct the highlighted fields.', body?.messages);
  }
  throw new ApiError(body?.messages?.error ?? `The server returned an error (${response.status}).`);
}

export function listUsers(query: string, sort: Sort, page: number, signal: AbortSignal) {
  const params = new URLSearchParams({ q: query, sort, page: String(page) });
  return request<UserPage>(`/users?${params}`, { signal });
}

export function getUserStats(signal: AbortSignal) {
  return request<{ data: UserStats }>('/dashboard/users', { signal });
}

export function createUser(user: UserInput) {
  return request<{ data: User }>('/users', { method: 'POST', body: JSON.stringify(user) });
}

export function updateUser(id: number, user: UserInput) {
  return request<{ data: User }>(`/users/${id}`, { method: 'PUT', body: JSON.stringify(user) });
}

export function deleteUser(id: number) {
  return request<void>(`/users/${id}`, { method: 'DELETE' });
}
