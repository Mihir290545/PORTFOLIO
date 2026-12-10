import { ExternalLink } from 'lucide-react';
import { SectionHeading } from '../components/SectionHeading';
import { ABOUT_INFO, PROFILE } from '../data/portfolioData';
import { useScrollReveal } from '../hooks/useScrollReveal';

export function AboutSection() {
  const { elementRef, visible } = useScrollReveal();

  return (
    <section id="about" className="page-section" aria-labelledby="about-heading">
      <div className="container">
        <SectionHeading
          id="about-heading"
          kicker="About"
          title="Computer engineering fundamentals paired with hands-on full-stack practice."
        />

        <div ref={elementRef} className={`about-layout reveal-block${visible ? ' is-visible' : ''}`}>
          <div className="about-copy">
            {ABOUT_INFO.paragraphs.map((paragraph) => (
              <p key={paragraph}>{paragraph}</p>
            ))}

            <div style={{ paddingTop: '0.5rem' }}>
              <a
                href={PROFILE.resumeUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="btn btn--secondary btn--sm"
              >
                <span>Inspect Full Resume (PDF)</span>
                <ExternalLink size={15} aria-hidden="true" />
              </a>
            </div>
          </div>

          <aside className="surface-card profile-spec-card" aria-label="Developer profile summary">
            <h3 className="spec-card-heading">Engineering Profile</h3>
            <dl className="spec-list">
              {ABOUT_INFO.specs.map((item) => (
                <div key={item.label} className="spec-row">
                  <dt className="spec-label">{item.label}</dt>
                  <dd className="spec-value">{item.value}</dd>
                </div>
              ))}
            </dl>
          </aside>
        </div>
      </div>
    </section>
  );
}
