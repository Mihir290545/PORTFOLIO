import { useEffect, useRef } from 'react';
import { ArrowUpRight, Github, X } from 'lucide-react';

export function CaseStudyDrawer({ project, onClose }) {
  const closeButtonRef = useRef(null);

  useEffect(() => {
    if (!project) return undefined;

    const previouslyFocused = document.activeElement;
    closeButtonRef.current?.focus();

    const handleKeyDown = (event) => {
      if (event.key === 'Escape') {
        onClose();
      }
    };

    document.body.style.overflow = 'hidden';
    document.addEventListener('keydown', handleKeyDown);

    return () => {
      document.body.style.overflow = '';
      document.removeEventListener('keydown', handleKeyDown);
      if (previouslyFocused && typeof previouslyFocused.focus === 'function') {
        previouslyFocused.focus();
      }
    };
  }, [project, onClose]);

  if (!project) return null;

  return (
    <div
      className="drawer-backdrop"
      role="presentation"
      onClick={(event) => {
        if (event.target === event.currentTarget) {
          onClose();
        }
      }}
    >
      <div
        className="drawer-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="case-study-dialog-title"
      >
        <div className="drawer-header">
          <div>
            <span className="case-number">
              CASE STUDY {project.number} · {project.categoryLabel}
            </span>
            <h3 id="case-study-dialog-title" className="case-title" style={{ marginTop: '0.25rem' }}>
              {project.name} — {project.subtitle}
            </h3>
          </div>

          <button
            ref={closeButtonRef}
            type="button"
            className="icon-button"
            onClick={onClose}
            aria-label="Close case study"
          >
            <X size={18} aria-hidden="true" />
          </button>
        </div>

        <div className="drawer-body">
          <div className="drawer-preview">
            <img src={project.image} alt={project.imageAlt} />
          </div>

          <div>
            <h4 className="drawer-label">Problem Statement</h4>
            <p className="case-contribution">{project.problemSolved}</p>
          </div>

          <div>
            <h4 className="drawer-label">Implemented Features</h4>
            <ul className="case-features">
              {project.keyFeatures.map((feature) => (
                <li key={feature}>{feature}</li>
              ))}
            </ul>
          </div>

          <div>
            <h4 className="drawer-label">My Contribution</h4>
            <p className="case-contribution">{project.contribution}</p>
          </div>

          <div>
            <h4 className="drawer-label">Architecture</h4>
            <p className="case-contribution">{project.architectureSummary}</p>
          </div>

          <div>
            <h4 className="drawer-label">Technology Stack</h4>
            <div className="badge-group">
              {project.technologies.map((tech) => (
                <span key={tech} className="tech-badge tech-badge--accent">
                  {tech}
                </span>
              ))}
            </div>
          </div>

          <div className="case-actions">
            {project.liveUrl && (
              <a
                href={project.liveUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="btn btn--primary btn--sm"
              >
                <span>Open Live Demo</span>
                <ArrowUpRight size={16} aria-hidden="true" />
              </a>
            )}
            <a
              href={project.githubUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="btn btn--secondary btn--sm"
            >
              <Github size={16} aria-hidden="true" />
              <span>View Repository</span>
            </a>
          </div>

          {!project.liveUrl && (
            <p className="case-hosting-note">{project.hostingStatus}</p>
          )}
        </div>
      </div>
    </div>
  );
}
