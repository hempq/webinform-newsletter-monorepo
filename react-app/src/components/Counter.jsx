import { useEffect, useState, forwardRef, useImperativeHandle } from 'react';
import { getStats } from '../api/mockApi';

const Counter = forwardRef((props, ref) => {
  const [stats,setStats] = useState({count:0,last:null});
  const load = async ()=> setStats(await getStats());
  useImperativeHandle(ref, () => ({ reload: load }));
  useEffect(()=>{ load(); const t = setInterval(load, 5000); return ()=>clearInterval(t); },[]);
  return (
    <section style={{maxWidth:720, margin:'1rem auto'}}>
      <h2>Feliratkozók</h2>
      <div>Szám: {stats.count}</div>
      <div>Legutóbbi: {stats.last ? `${stats.last.name} <${stats.last.email}>` : '–'}</div>
    </section>
  );
});
export default Counter;
