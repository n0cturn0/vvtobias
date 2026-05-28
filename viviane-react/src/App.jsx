import { useState, useEffect } from 'react';
import VivianeTobiasPage from './VivianeTobiasPage';
import LoadingScreen from './components/LoadingScreen';

const API_URL = import.meta.env.VITE_API_URL ?? 'http://localhost:8000';

export default function App() {
  const [config, setConfig] = useState(null);
  const [error, setError] = useState(null);

  useEffect(() => {
    fetch(`${API_URL}/api/site-config`)
      .then((r) => {
        if (!r.ok) throw new Error(`HTTP ${r.status}`);
        return r.json();
      })
      .then(setConfig)
      .catch((e) => setError(e.message));
  }, []);

  if (error) return <LoadingScreen message={`Erro ao carregar: ${error}`} />;
  if (!config) return <LoadingScreen />;

  return <VivianeTobiasPage config={config} />;
}
