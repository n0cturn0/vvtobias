import { useState, useEffect, useRef } from 'react';

export default function Nav({ config }) {
  const { brand, nav } = config;
  const [scrolled, setScrolled] = useState(false);
  const [menuOpen, setMenuOpen] = useState(false);
  const linksRef = useRef(null);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 30);
    document.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    return () => document.removeEventListener('scroll', onScroll);
  }, []);

  const mobileMenuStyle = menuOpen
    ? {
        display: 'flex',
        flexDirection: 'column',
        position: 'absolute',
        top: '70px',
        right: '18px',
        background: 'var(--bone)',
        padding: '20px 24px',
        border: '1px solid var(--linha)',
        borderRadius: '12px',
        gap: '16px',
      }
    : undefined;

  return (
    <>
      {/* SVG defs oculto — coração BR definido uma única vez no DOM */}
      <svg
        style={{ position: 'absolute', width: 0, height: 0, overflow: 'hidden' }}
        aria-hidden="true"
      >
        <defs>
          <clipPath id="nav-heart-clip">
            <path d="M30 50C12 36 0 26 0 16 0 7 7 0 16 0c6 0 11 3 14 7 3-4 8-7 14-7 9 0 16 7 16 16 0 10-12 20-30 34z" />
          </clipPath>
          <symbol id="heart-br" viewBox="0 0 60 54">
            <rect width="60" height="54" fill="#009C3B" clipPath="url(#nav-heart-clip)" />
            <polygon points="30,5 54,27 30,49 6,27" fill="#FFDF00" clipPath="url(#nav-heart-clip)" />
            <circle cx="30" cy="27" r="13" fill="#002776" clipPath="url(#nav-heart-clip)" />
          </symbol>
        </defs>
      </svg>

      <nav className={`nav${scrolled ? ' scrolled' : ''}`} id="nav">
        <a href="#top" className="brand">
          <div className="mark"><span>{brand.initials}</span></div>
          <div className="name">
            {brand.name}
            <small>{brand.tagline}</small>
          </div>
        </a>

        <div className="nav-links" ref={linksRef} style={mobileMenuStyle}>
          {nav.links.map((link) => (
            <a key={link.href} href={link.href} onClick={() => setMenuOpen(false)}>
              <span className="heart-wrap" aria-hidden="true">
                <svg className="heart" viewBox="0 0 60 54">
                  <use href="#heart-br" />
                </svg>
              </span>
              <span className="nav-text">{link.label}</span>
            </a>
          ))}
        </div>

        <a href={nav.cta.href} className="nav-cta">{nav.cta.label}</a>

        <button
          className="menu-toggle"
          aria-label="Menu"
          onClick={() => setMenuOpen((o) => !o)}
        >
          <svg width="18" height="12" viewBox="0 0 18 12" fill="none">
            <path d="M0 1h18M0 6h18M0 11h18" stroke="currentColor" strokeWidth="1.5" />
          </svg>
        </button>
      </nav>
    </>
  );
}
