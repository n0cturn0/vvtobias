export default function Footer({ config }) {
  const { brand, footer, contact } = config;
  const waUrl = contact.whatsapp.groupUrl;

  const socialHref = (item) => (item.isWhatsApp ? waUrl : item.href);

  return (
    <footer className="footer">
      <div className="footer-top">
        <div className="brand-col">
          <a href="#top" className="brand">
            <div className="mark"><span>{brand.initials}</span></div>
            <div className="name">
              {brand.name}
              <small>{brand.tagline}</small>
            </div>
          </a>
          <p className="footer-desc">{footer.description}</p>
        </div>

        <div>
          <h5>Navegação</h5>
          <ul>
            {footer.nav.map((link) => (
              <li key={link.href}>
                <a href={link.href}>{link.label}</a>
              </li>
            ))}
          </ul>
        </div>

        <div>
          <h5>Conecte-se</h5>
          <ul>
            {footer.social.map((item) => (
              <li key={item.label}>
                <a
                  href={socialHref(item)}
                  {...(item.isWhatsApp ? { target: '_blank', rel: 'noopener noreferrer' } : {})}
                >
                  {item.label}
                </a>
              </li>
            ))}
          </ul>
        </div>
      </div>

      <div className="footer-bottom">
        <div>{footer.copyright}</div>
        <div>{footer.location}</div>
        <div className="flag-strip" aria-hidden="true">
          <span /><span /><span />
        </div>
      </div>
    </footer>
  );
}
