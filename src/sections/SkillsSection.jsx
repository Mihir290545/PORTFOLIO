import { Code2, Database, Layers, Server, Wrench } from 'lucide-react';
import { SectionHeading } from '../components/SectionHeading';
import { SKILL_GROUPS } from '../data/portfolioData';
import { useScrollReveal } from '../hooks/useScrollReveal';

const CATEGORY_ICONS = {
  frontend: Layers,
  backend: Server,
  database: Database,
  programming: Code2,
  tools: Wrench,
};

export function SkillsSection() {
  const { elementRef, visible } = useScrollReveal();

  return (
    <section id="skills" className="page-section" aria-labelledby="skills-heading">
      <div className="container">
        <SectionHeading
          id="skills-heading"
          kicker="Skills"
          title="Technologies and tools across my stack."
          subtitle="Organized by functional layer across coursework, internship experience, and personal projects—without arbitrary proficiency percentages."
        />

        <div ref={elementRef} className={`skills-matrix reveal-block${visible ? ' is-visible' : ''}`}>
          {SKILL_GROUPS.map((group) => {
            const IconComponent = CATEGORY_ICONS[group.id] || Code2;
            return (
              <article key={group.id} className="surface-card skill-group-card">
                <div className="skill-group-head">
                  <span className="skill-icon-wrap" aria-hidden="true">
                    <IconComponent size={18} />
                  </span>
                  <h3 className="skill-group-title">{group.title}</h3>
                </div>

                <p className="skill-group-note">{group.note}</p>

                <ul className="badge-group" aria-label={`${group.title} technologies`}>
                  {group.items.map((skill) => (
                    <li key={skill} className="tech-badge">
                      {skill}
                    </li>
                  ))}
                </ul>
              </article>
            );
          })}
        </div>
      </div>
    </section>
  );
}
