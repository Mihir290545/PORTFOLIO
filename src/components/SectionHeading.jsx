export function SectionHeading({ id, kicker, title, subtitle }) {
  return (
    <header className="section-head">
      <span className="section-kicker">{kicker}</span>
      <h2 id={id} className="section-title">
        {title}
      </h2>
      {subtitle && <p className="section-subtitle">{subtitle}</p>}
    </header>
  );
}
