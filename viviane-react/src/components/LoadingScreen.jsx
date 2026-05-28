export default function LoadingScreen({ message }) {
  return (
    <div style={{
      minHeight: '100vh',
      display: 'flex',
      flexDirection: 'column',
      alignItems: 'center',
      justifyContent: 'center',
      background: '#edeae3',
      gap: '16px',
    }}>
      <div style={{
        width: 56,
        height: 56,
        background: '#009C3B',
        borderRadius: 10,
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center',
        animation: 'vt-pulse 1.4s ease-in-out infinite',
      }}>
        <svg width="28" height="28" viewBox="0 0 60 54" fill="none">
          <polygon points="30,5 54,27 30,49 6,27" fill="#FFDF00" />
          <circle cx="30" cy="27" r="12" fill="#002776" />
          <text x="30" y="31" textAnchor="middle" fontSize="10" fontWeight="700"
            fontFamily="Archivo,sans-serif" fill="#fff" letterSpacing="0.5">VT</text>
        </svg>
      </div>
      {message && (
        <p style={{ color: '#666', fontSize: 14, fontFamily: 'system-ui' }}>{message}</p>
      )}
      <style>{`
        @keyframes vt-pulse {
          0%, 100% { transform: scale(1); opacity: 1; }
          50% { transform: scale(0.88); opacity: 0.7; }
        }
      `}</style>
    </div>
  );
}
