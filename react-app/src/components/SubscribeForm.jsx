import { useState } from 'react';
import { subscribe } from '../api/mockApi';

export default function SubscribeForm({ onSuccess }){
  const [name,setName] = useState('');
  const [email,setEmail] = useState('');
  const [errors,setErrors] = useState({});
  const [msg,setMsg] = useState('');

  const onSubmit = async (e)=>{
    e.preventDefault(); setErrors({}); setMsg('');
    try{ await subscribe({name,email}); setMsg('Sikeres feliratkozás!'); setName(''); setEmail(''); onSuccess?.(); }
    catch(e){ setErrors(e.errors || {}); setMsg('Hiba történt.'); }
  };

  return (
    <form onSubmit={onSubmit} className="container">
      <label>Név
        <input value={name} onChange={e=>setName(e.target.value)} maxLength={40} required />
        <small className="error">{errors.name}</small>
      </label>
      <label>Email
        <input value={email} onChange={e=>setEmail(e.target.value)} type="email" required />
        <small className="error">{errors.email}</small>
      </label>
      <button type="submit">Feliratkozom</button>
      <p>{msg}</p>
    </form>
  );
}
