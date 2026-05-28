function ProjectCard({ item, delay }) {
  const revealClass = `card ${item.size} reveal${delay ? ` d${delay}` : ''}`;

  return (
    <article className={revealClass}>
      <div className="ph">
        <img src={item.src} alt={item.alt} loading="lazy" />
      </div>
      <span className="tag">{item.tag}</span>
      <span className="year">{item.year}</span>
      <div className="meta">
        <h3>{item.title}</h3>
        <p>{item.description}</p>
      </div>
    </article>
  );
}

export default function Projects({ config }) {
  const { projects } = config;
  const { sectionLabel, title, items } = projects;

  return (
    <section className="section projects" id="projetos">
      <div className="section-head">
        <div className="section-label reveal">{sectionLabel}</div>
        <h2 className="section-title reveal d1">
          {title.before} <em>{title.em}</em> {title.after}
        </h2>
      </div>

      <div className="proj-grid">
        {items.map((item, i) => (
          <ProjectCard key={item.id} item={item} delay={i % 2 === 1 ? 1 : null} />
        ))}
      </div>
    </section>
  );
}
