import { ref } from 'vue';

export const loggedIn = ref(false);
export const salesperson = ref(false);
export const dealership = ref<string | null>(null);

export async function api(action: string, body: object = {}) {
  try {
    const res = await fetch('/api/auth', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action, ...body }) });
    return await res.json();
  } catch {
    return { error: 'Unable to connect to the server' };
  }
}

export async function getSession() {
  const data = await api('getSession');
  loggedIn.value = data.loggedIn ?? false;
  salesperson.value = data.salesperson ?? false;
  dealership.value = data.dealership ?? null;
}

export function checkName(name: string, label: string) {
  name = name.trim();
  if(name === '') return `${label} is required`;
  if(name.length > 50) return `${label} must be 50 characters or less`;
  return '';
}

export function checkEmail(email: string) {
  email = email.trim();
  if(email === '') return 'Email is required';
  if(email.length > 100) return 'Email must be 100 characters or less';
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return 'Please enter a valid email';
  return '';
}

export function checkPassword(password: string) {
  if(password === '') return 'Password is required';
  if(password.length < 8) return 'Password must be at least 8 characters';
  return '';
}

export function checkConfirmPassword(password: string, confirmPassword: string) {
  if(confirmPassword === '') return 'Please confirm your password';
  if(confirmPassword !== password) return 'Passwords do not match';
  return '';
}
