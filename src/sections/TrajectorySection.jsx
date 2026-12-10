import { Briefcase, GraduationCap } from 'lucide-react';
import { SectionHeading } from '../components/SectionHeading';
import { EDUCATION_ITEMS, EXPERIENCE_ITEMS } from '../data/portfolioData';
import { useScrollReveal } from '../hooks/useScrollReveal';

export function TrajectorySection() {
  const { elementRef, visible } = useScrollReveal();

  return (
    <section id="experience" className="page-section" aria-labelledby="experience-heading">
      <div className="container">
        <SectionHeading
          id="experience-heading"
          kicker="Background"
          title="Internship experience and education."
        />

        <div ref={elementRef} className={`trajectory-grid reveal-block${visible ? ' is-visible' : ''}`}>
          <div>
            <h3 className="trajectory-col-title">
              <Briefcase size={19} color="var(--accent)" aria-hidden="true" />
              <span>Experience</span>
            </h3>

            <div className="trajectory-stack">
              {EXPERIENCE_ITEMS.map((item) => (
                <article key={item.id} className="surface-card trajectory-card">
                  <div className="trajectory-head">
                    <h4 className="trajectory-role">{item.role}</h4>
                    <span className="tech-badge tech-badge--accent">{item.badge}</span>
                  </div>
                  <div className="trajectory-org">{item.organization}</div>
                  <p className="skill-group-note">{item.summary}</p>
                  <ul className="case-features">
                    {item.highlights.map((point) => (
                      <li key={point}>{point}</li>
                    ))}
                  </ul>
                </article>
              ))}
            </div>
          </div>

          <div>
            <h3 className="trajectory-col-title">
              <GraduationCap size={20} color="var(--accent)" aria-hidden="true" />
              <span>Education</span>
            </h3>

            <div className="trajectory-stack">
              {EDUCATION_ITEMS.map((edu) => (
                <article key={edu.id} className="surface-card trajectory-card">
                  <h4 className="trajectory-role">{edu.degree}</h4>
                  <div className="trajectory-org">{edu.institution}</div>
                  <div className="trajectory-meta">
                    {edu.timeline} · {edu.metric}
                  </div>

                  {edu.coursework.length > 0 && (
                    <div style={{ marginTop: '0.25rem' }}>
                      <div className="drawer-label" style={{ marginBottom: '0.45rem' }}>
                        Relevant Coursework
                      </div>
                      <ul className="badge-group">
                        {edu.coursework.map((course) => (
                          <li key={course} className="tech-badge">
                            {course}
                          </li>
                        ))}
                      </ul>
                    </div>
                  )}
                </article>
              ))}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
