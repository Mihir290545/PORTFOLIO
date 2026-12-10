import { ArrowDownRight, Download, Github, GraduationCap, Linkedin, Mail, MapPin } from 'lucide-react';
import { PROFILE } from '../data/portfolioData';

export function HeroSection() {
  return (
    <section id="home" className="page-section page-section--hero" aria-labelledby="hero-title">
      <div className="container hero-layout">
        <div>
          <div className="availability-pill">
            <span className="availability-dot" aria-hidden="true" />
            <span>{PROFILE.availability}</span>
          </div>

          <h1 id="hero-title" className="hero-headline">
            {PROFILE.headline}
          </h1>

          <p className="hero-byline">
            {PROFILE.name} — <span className="hero-byline-accent">{PROFILE.role}</span>
          </p>

          <p className="hero-intro">
            {PROFILE.intro} {PROFILE.careerObjective}
          </p>

          <div className="hero-cta-row">
            <a href="#projects" className="btn btn--primary">
              <span>View Projects</span>
              <ArrowDownRight size={18} aria-hidden="true" />
            </a>

            <a
              href={PROFILE.resumeUrl}
              download={PROFILE.resumeFileName}
              className="btn btn--secondary"
            >
              <Download size={17} aria-hidden="true" />
              <span>Download Resume</span>
            </a>
          </div>

          <div className="hero-social-row" aria-label="Developer links">
            <a
              href={PROFILE.github}
              target="_blank"
              rel="noopener noreferrer"
              className="meta-link"
            >
              <Github size={17} aria-hidden="true" />
              <span>GitHub</span>
            </a>

            <a
              href={PROFILE.linkedin}
              target="_blank"
              rel="noopener noreferrer"
              className="meta-link"
            >
              <Linkedin size={17} aria-hidden="true" />
              <span>LinkedIn</span>
            </a>

            <a href={`mailto:${PROFILE.email}`} className="meta-link">
              <Mail size={17} aria-hidden="true" />
              <span>{PROFILE.email}</span>
            </a>
          </div>
        </div>

        <aside className="surface-card hero-card" aria-label="Mihir Raval profile card">
          <div className="hero-portrait-frame">
            <img
              src={PROFILE.photoUrl}
              alt={`${PROFILE.name}, Full Stack Developer`}
              className="hero-portrait-img"
              width="400"
              height="400"
            />
          </div>

          <div className="hero-card-meta">
            <div className="hero-card-title">{PROFILE.name}</div>

            <div className="hero-card-detail">
              <MapPin size={15} color="var(--accent)" aria-hidden="true" />
              <span>{PROFILE.location}</span>
            </div>

            <div className="hero-card-detail">
              <GraduationCap size={15} color="var(--accent)" aria-hidden="true" />
              <span>B.E. Computer Engineering · 2027</span>
            </div>

            <div className="badge-group" aria-label="Primary technologies">
              <span className="tech-badge tech-badge--accent">PHP</span>
              <span className="tech-badge tech-badge--accent">MySQL</span>
              <span className="tech-badge tech-badge--accent">React</span>
              <span className="tech-badge">JavaScript</span>
              <span className="tech-badge">Node.js</span>
            </div>
          </div>
        </aside>
      </div>
    </section>
  );
}
