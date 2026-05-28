import { useEffect, useRef } from 'react';

const ArrowIcon = () => (
  <svg width="10" height="10" viewBox="0 0 10 10" fill="none">
    <path
      d="M1 5h7m0 0L5 2m3 3L5 8"
      stroke="currentColor"
      strokeWidth="1.6"
      strokeLinecap="round"
      strokeLinejoin="round"
    />
  </svg>
);

export default function Hero({ config }) {
  const { hero, brand } = config;
  const { eyebrow, role, headline, ctas, portrait, ticker, stats } = hero;
  const dotsRef = useRef(null);

  useEffect(() => {
    const dots = dotsRef.current;
    if (!dots) return;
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
        if (rnd() > 0.52) {
          html += `<rect x="${cx}" y="${cy}" width="3" height="3"/>`;
        }
      }
    }
    dots.innerHTML = html;
  }, []);

  const tickerItems = [...ticker, ...ticker];

  return (
    <header className="hero" id="top">
      <div className="hero-left">
        <div className="eyebrow reveal in">
          <span className="dot" />
          {eyebrow}
        </div>

        <h1 className="display reveal in d1" aria-label={`${brand.name}`}>
          {/* VIVIANE — bandeira do Brasil como preenchimento */}
          <svg
            className="word-svg"
            viewBox="0 0 1200 260"
            preserveAspectRatio="xMidYMid meet"
            aria-hidden="true"
          >
            <defs>
              <clipPath id="clipViviane">
                <text
                  x="600"
                  y="218"
                  textAnchor="middle"
                  textLength="1160"
                  lengthAdjust="spacingAndGlyphs"
                  fontFamily="Archivo, sans-serif"
                  fontWeight="900"
                  fontSize="260"
                  letterSpacing="-12"
                >
                  VIVIANE
                </text>
              </clipPath>
            </defs>
            <g clipPath="url(#clipViviane)">
              <rect width="1200" height="260" fill="#009C3B" />
              <polygon points="600,18 1170,130 600,242 30,130" fill="#FFDF00" />
              <circle cx="600" cy="130" r="96" fill="#002776" />
              <path d="M 510 118 Q 600 96 690 118" stroke="#ffffff" strokeWidth="14" fill="none" />
              <g fill="#ffffff">
                <circle cx="552" cy="148" r="2.4" />
                <circle cx="570" cy="165" r="2" />
                <circle cx="588" cy="152" r="2.6" />
                <circle cx="600" cy="175" r="3" />
                <circle cx="614" cy="152" r="2.2" />
                <circle cx="628" cy="168" r="2" />
                <circle cx="648" cy="150" r="2.4" />
                <circle cx="576" cy="185" r="2" />
                <circle cx="612" cy="190" r="2.4" />
                <circle cx="640" cy="180" r="1.8" />
                <circle cx="560" cy="195" r="1.6" />
                <circle cx="595" cy="205" r="2" />
              </g>
              <text
                x="600"
                y="117"
                textAnchor="middle"
                fontFamily="Archivo, sans-serif"
                fontWeight="700"
                fontSize="8"
                fill="#009C3B"
                letterSpacing="0.4"
              >
                ORDEM E PROGRESSO
              </text>
            </g>
            <text
              x="600"
              y="218"
              textAnchor="middle"
              textLength="1160"
              lengthAdjust="spacingAndGlyphs"
              fontFamily="Archivo, sans-serif"
              fontWeight="900"
              fontSize="260"
              letterSpacing="-12"
              fill="none"
              stroke="rgba(0,0,0,.18)"
              strokeWidth=".8"
            >
              VIVIANE
            </text>
          </svg>

          {/* TOBIAS — bandeira de Mato Grosso do Sul */}
          <svg
            className="word-svg"
            viewBox="0 0 1100 260"
            preserveAspectRatio="xMidYMid meet"
            aria-hidden="true"
          >
            <defs>
              <clipPath id="clipTobias">
                <text
                  x="550"
                  y="218"
                  textAnchor="middle"
                  textLength="1060"
                  lengthAdjust="spacingAndGlyphs"
                  fontFamily="Archivo, sans-serif"
                  fontWeight="900"
                  fontSize="260"
                  letterSpacing="-12"
                >
                  TOBIAS
                </text>
              </clipPath>
            </defs>
            <g clipPath="url(#clipTobias)">
              <rect width="1100" height="260" fill="#ffffff" />
              <polygon points="0,0 720,0 0,260" fill="#009C3B" />
              <polygon points="1100,0 1100,260 380,260" fill="#0066B3" />
              <g transform="translate(550,130)">
                <polygon
                  points="0,-44 12,-13 44,-13 19,7 28,38 0,19 -28,38 -19,7 -44,-13 -12,-13"
                  fill="#FFDF00"
                />
              </g>
            </g>
            <text
              x="550"
              y="218"
              textAnchor="middle"
              textLength="1060"
              lengthAdjust="spacingAndGlyphs"
              fontFamily="Archivo, sans-serif"
              fontWeight="900"
              fontSize="260"
              letterSpacing="-12"
              fill="none"
              stroke="rgba(0,0,0,.18)"
              strokeWidth=".8"
            >
              TOBIAS
            </text>
          </svg>
        </h1>

        <div className="role reveal in d2">
          <span className="bar" />
          {role}
        </div>

        <p className="headline reveal in d3">{headline}</p>

        <div className="cta-row reveal in d4">
          {ctas.map((cta) => (
            <a key={cta.href + cta.label} href={cta.href} className={`btn btn-${cta.variant}`}>
              {cta.label}
              <span className="arrow">
                <ArrowIcon />
              </span>
            </a>
          ))}
        </div>
      </div>

      <div className="hero-right">
        <div className="portrait-wrap reveal in d2">
          <div className="portrait-bg" />
          <div className="portrait-stripe" />
          <div
            className="portrait-img"
            role="img"
            aria-label={portrait.alt}
            style={{ backgroundImage: `url("${portrait.src}")` }}
          />
          <div className="portrait-tag">
            <span className="num">{portrait.yearsValue}</span>
            <small>{portrait.yearsLabel}</small>
          </div>
        </div>
      </div>

      <div className="stats">
        {stats.map((stat, i) => (
          <div key={i} className={`stat reveal${i > 0 ? ` d${i}` : ''}`}>
            <div className="n">
              {stat.value}
              {stat.accent && <span className="accent">{stat.accent}</span>}
            </div>
            <div className="l">{stat.label}</div>
          </div>
        ))}
      </div>
    </header>
  );
}
