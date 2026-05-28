import { useState, useEffect, useRef } from 'react';

const WhatsAppIcon = () => (
  <svg viewBox="0 0 24 24" fill="currentColor">
    <path d="M17.5 14.4c-.3-.1-1.7-.8-1.9-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.4-2.3-1.4-.8-.7-1.4-1.7-1.6-1.9-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.7-1.8c-.2-.5-.4-.4-.5-.4h-.5c-.2 0-.4 0-.7.3-.3.3-.9.9-.9 2.1 0 1.2.9 2.4 1 2.6.1.2 1.7 2.7 4.2 3.8.6.3 1 .4 1.4.5.6.2 1.1.2 1.5.1.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1zM12 2C6.5 2 2 6.5 2 12c0 1.7.5 3.4 1.4 4.9L2 22l5.2-1.4c1.4.8 3 1.2 4.7 1.2 5.5 0 10-4.5 10-10S17.5 2 12 2z" />
  </svg>
);

const ArrowIcon = () => (
  <svg width="10" height="10" viewBox="0 0 10 10" fill="none">
    <path
      d="M1 5h7m0 0L5 2m3 3L5 8"
      stroke="currentColor"
      strokeWidth="1.8"
      strokeLinecap="round"
      strokeLinejoin="round"
    />
  </svg>
);

function QrCode() {
  const dotsRef = useRef(null);

  useEffect(() => {
    const el = dotsRef.current;
    if (!el) return;
    const seed = 'vivianetobias-grupo-2026';
    let h = 0;
    for (const c of seed) h = (h * 31 + c.charCodeAt(0)) & 0xffffffff;
    const rnd = () => {
      h = (h * 1664525 + 1013904223) & 0xffffffff;
      return (h >>> 0) / 0xffffffff;
    };
    let html = '';
    for (let y = 0; y < 22; y++) {
      for (let x = 0; x < 22; x++) {
        const cx = x * 4 + 6;
        const cy = y * 4 + 6;
        const inCorner = (x < 6 && y < 6) || (x > 15 && y < 6) || (x < 6 && y > 15);
        if (inCorner) continue;
        if (rnd() > 0.52) html += `<rect x="${cx}" y="${cy}" width="3" height="3"/>`;
      }
    }
    el.innerHTML = html;
  }, []);

  return (
    <svg viewBox="0 0 100 100">
      <rect width="100" height="100" fill="#fff" />
      <g fill="#0c0d10">
        <rect x="6" y="6" width="22" height="22" />
        <rect x="11" y="11" width="12" height="12" fill="#fff" />
        <rect x="14" y="14" width="6" height="6" />
        <rect x="72" y="6" width="22" height="22" />
        <rect x="77" y="11" width="12" height="12" fill="#fff" />
        <rect x="80" y="14" width="6" height="6" />
        <rect x="6" y="72" width="22" height="22" />
        <rect x="11" y="77" width="12" height="12" fill="#fff" />
        <rect x="14" y="80" width="6" height="6" />
        <g ref={dotsRef} id="dots" />
      </g>
    </svg>
  );
}

export default function Contact({ config }) {
  const { contact } = config;
  const { sectionLabel, title, whatsapp } = contact;
  const [status, setStatus] = useState({ text: '', isError: false });

  function handleSubmit(e) {
    e.preventDefault();
    const data = new FormData(e.target);
    if (!data.get('nome') || !data.get('email') || !data.get('msg')) {
      setStatus({ text: 'Por favor preencha todos os campos.', isError: true });
      return;
    }
    setStatus({ text: 'Mensagem enviada! Retornarei o quanto antes. ✓', isError: false });
    e.target.reset();
  }

  return (
    <section className="section contact" id="contato">
      <div className="section-head">
        <div className="section-label reveal">{sectionLabel}</div>
        <h2 className="section-title reveal d1">
          {title.before} <em>{title.em}</em> {title.after}
        </h2>
      </div>

      <div className="contact-body">
        <form className="form" onSubmit={handleSubmit} noValidate>
          <div className="form-row">
            <div className="field">
              <label htmlFor="nome">Nome</label>
              <input id="nome" name="nome" type="text" required placeholder="Seu nome completo" />
            </div>
            <div className="field">
              <label htmlFor="email">E-mail</label>
              <input id="email" name="email" type="email" required placeholder="voce@email.com" />
            </div>
          </div>
          <div className="field">
            <label htmlFor="msg">Mensagem</label>
            <textarea id="msg" name="msg" required placeholder="Como posso ajudar?" />
          </div>
          <button type="submit" className="btn btn-primary">
            Enviar mensagem
            <span className="arrow">
              <ArrowIcon />
            </span>
          </button>
          <div
            className="form-status"
            aria-live="polite"
            style={{ color: status.isError ? 'var(--amarelo)' : 'var(--verde)' }}
          >
            {status.text}
          </div>
        </form>

        <aside className="wa-card reveal d1">
          <div className="wa-eyebrow">
            <WhatsAppIcon />
            {whatsapp.eyebrow}
          </div>
          <h3>{whatsapp.title}</h3>

          <div className="qr-box" aria-hidden="true">
            <QrCode />
            <div className="qr-overlay">
              <WhatsAppIcon />
            </div>
          </div>

          <a
            href={whatsapp.groupUrl}
            className="btn"
            target="_blank"
            rel="noopener noreferrer"
          >
            {whatsapp.cta}
            <span className="arrow">
              <ArrowIcon />
            </span>
          </a>
          <p className="helper">{whatsapp.helper}</p>
        </aside>
      </div>
    </section>
  );
}
