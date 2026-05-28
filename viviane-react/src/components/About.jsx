export default function About({ config }) {
  const { about } = config;
  const { sectionLabel, title, lede, paragraphs, signature, visual, quote } = about;

  return (
    <section className="section about" id="sobre">
      <div className="section-head">
        <div className="section-label reveal">{sectionLabel}</div>
        <h2 className="section-title reveal d1">
          {title.before} <em>{title.em}</em> {title.after}
        </h2>
      </div>

      <div className="about-body">
        <div className="about-text">
          <p className="lede reveal">{lede}</p>
          {paragraphs.map((p, i) => (
            <p key={i} className={`reveal d${i + 1}`}>
              {p}
            </p>
          ))}
          <div className="signature reveal d3">{signature}</div>
        </div>

        <div className="about-visual reveal d1">
          <div className="about-frame" />
          <div
            className="about-img"
            role="img"
            aria-label={visual.alt}
            style={{ backgroundImage: `url("${visual.src}")` }}
          />
          <div className="about-quote">
            <div className="q">{quote.text}</div>
            <div className="src">{quote.source}</div>
          </div>
        </div>
      </div>
    </section>
  );
}
