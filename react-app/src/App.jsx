import React, { useRef } from 'react';
import SubscribeForm from './components/SubscribeForm';
import Counter from './components/Counter';

export default function App(){
  const counterRef = useRef();
  return (
    <main style={{maxWidth:720, margin:'2rem auto', fontFamily:'system-ui'}}>
      <h1>Hírlevél (React)</h1>
      <SubscribeForm onSuccess={()=>counterRef.current?.reload()} />
      <Counter ref={counterRef} />
    </main>
  );
}
