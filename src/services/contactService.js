export function validateContactFields(values) {
  const errors = {};

  const name = String(values.name || '').trim();
  const email = String(values.email || '').trim();
  const subject = String(values.subject || '').trim();
  const message = String(values.message || '').trim();

  if (name.length < 2) {
    errors.name = 'Please enter your name (at least 2 characters).';
  } else if (name.length > 100) {
    errors.name = 'Name must be 100 characters or fewer.';
  }

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  if (!email) {
    errors.email = 'Please enter your email address.';
  } else if (!emailRegex.test(email) || email.length > 160) {
    errors.email = 'Please enter a valid email address.';
  }

  if (subject.length < 3) {
    errors.subject = 'Please enter a subject (at least 3 characters).';
  } else if (subject.length > 150) {
    errors.subject = 'Subject must be 150 characters or fewer.';
  }

  if (message.length < 10) {
    errors.message = 'Please write a message (at least 10 characters).';
  } else if (message.length > 3000) {
    errors.message = 'Message must be 3000 characters or fewer.';
  }

  return errors;
}

const API_BASE = (import.meta.env?.VITE_API_BASE || '/api').replace(/\/$/, '');

export async function requestCsrfToken() {
  const response = await fetch(`${API_BASE}/csrf-token.php`, {
    method: 'GET',
    credentials: 'same-origin',
    headers: { Accept: 'application/json' },
  });

  if (!response.ok) {
    throw new Error('Contact backend is unreachable. Please use the direct email option.');
  }

  let data;
  try {
    data = await response.json();
  } catch {
    throw new Error('PHP contact API is not active in this hosting environment. Please email directly.');
  }

  if (!data || !data.csrfToken) {
    throw new Error('Unable to initialize form security token.');
  }

  return data.csrfToken;
}

export async function sendContactForm(payload, csrfToken) {
  const response = await fetch(`${API_BASE}/contact.php`, {
    method: 'POST',
    credentials: 'same-origin',
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      'X-CSRF-Token': csrfToken,
    },
    body: JSON.stringify(payload),
  });

  let data = null;
  try {
    data = await response.json();
  } catch {
    data = null;
  }

  if (!response.ok) {
    const err = new Error(
      (data && data.message) ||
        'Could not deliver your message through the API. Please reach out via direct email.'
    );
    err.fieldErrors = (data && data.errors) || {};
    err.status = response.status;
    throw err;
  }

  return data;
}
