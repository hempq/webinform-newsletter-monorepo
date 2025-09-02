let subscribers = [];
export function getStats(){
  return new Promise(res => setTimeout(() => {
    const last = subscribers[subscribers.length-1] || null;
    res({ count: subscribers.length, last });
  }, 150));
}
export function subscribe({name, email}){
  return new Promise((res, rej) => setTimeout(() => {
    const errors = {};
    if (name.trim().length < 5 || name.trim().length > 40) errors.name = 'A név 5–40 karakter.';
    const emailOk = /.+@.+\..+/.test(email);
    if (!emailOk) errors.email = 'Érvénytelen email.';
    if (subscribers.some(s => s.email.toLowerCase() === email.toLowerCase())) errors.email = 'Már feliratkozott.';
    if (Object.keys(errors).length) return rej({errors});
    subscribers.push({ name: name.trim(), email: email.trim(), created_at: new Date().toISOString() });
    res({ ok: true });
  }, 200));
}
