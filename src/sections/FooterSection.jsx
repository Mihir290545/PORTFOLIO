import { ArrowUp, Github, Linkedin, Mail } from 'lucide-react';
import { PROFILE } from '../data/portfolioData';

export function FooterSection() {
  const year = new Date().getFullYear();

  const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  return (
    <footer className="site-footer">
      <div className="container footer-row">
        <div>
          <strong style={{ fontFamily: 'var(--font-display)' }}>{PROFILE.name}</strong>
          <p className="trajectory-meta" style={{ marginTop: '0.25rem' }}>
            &copy; {year} {PROFILE.name}. Full Stack Developer Portfolio.
          </p>
        </div>

        <div className="footer-actions">
          <a
            href={PROFILE.github}
            target="_blank"
            rel="noopener noreferrer"
            className="meta-link"
            aria-label="GitHub profile"
          >
            <Github size={16} aria-hidden="true" />
            <span>GitHub</span>
          </a>

          <a
            href={PROFILE.linkedin}
            target="_blank"
            rel="noopener noreferrer"
            className="meta-link"
            aria-label="LinkedIn profile"
          >
            <Linkedin size={16} aria-hidden="true" />
            <span>LinkedIn</span>
          </a>

          <a
            href={`mailto:${PROFILE.email}`}
            className="meta-link"
            aria-label="Email Mihir Raval"
          >
            <Mail size={16} aria-hidden="true" />
            <span>Email</span>
          </a>

          <button
            type="button"
            className="btn btn--ghost btn--sm"
            onClick={scrollToTop}
            aria-label="Back to top"
          >
            <ArrowUp size={15} aria-hidden="true" />
            <span>Back to top</span>
          </button>
        </div>
      </div>
    </footer>
  );
}
