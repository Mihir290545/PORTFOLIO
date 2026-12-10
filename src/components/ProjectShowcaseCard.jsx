import { ArrowUpRight, FileCode2, Github } from 'lucide-react';

export function ProjectShowcaseCard({ project, onOpenCaseStudy }) {
  return (
    <article className="surface-card case-card">
      <div className="case-media">
        <img
          src={project.image}
          alt={project.imageAlt}
          className="case-media-img"
          loading="lazy"
        />
      </div>

      <div className="case-content">
        <div className="case-top-meta">
          <span className="case-number">PROJECT {project.number}</span>
          <span className="case-category">{project.categoryLabel}</span>
        </div>

        <div>
          <h3 className="case-title">{project.name}</h3>
          <p className="case-summary">{project.shortDescription}</p>
        </div>

        <p className="case-problem">
          <strong>Problem solved:</strong> {project.problemSolved}
        </p>

        <div className="badge-group" aria-label={`${project.name} stack`}>
          {project.technologies.map((tech) => (
            <span key={tech} className="tech-badge">
              {tech}
            </span>
          ))}
        </div>

        <ul className="case-features">
          {project.keyFeatures.slice(0, 3).map((feature) => (
            <li key={feature}>{feature}</li>
          ))}
        </ul>

        <p className="case-contribution">
          <strong>Contribution:</strong> {project.contribution}
        </p>

        <div className="case-actions">
          {project.liveUrl && (
            <a
              href={project.liveUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="btn btn--primary btn--sm"
            >
              <span>Live Demo</span>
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
            <span>GitHub Repo</span>
          </a>

          <button
            type="button"
            className="btn btn--ghost btn--sm"
            onClick={() => onOpenCaseStudy(project)}
          >
            <FileCode2 size={16} aria-hidden="true" />
            <span>Case Study</span>
          </button>
        </div>

        {!project.liveUrl && (
          <p className="case-hosting-note">{project.hostingStatus}</p>
        )}
      </div>
    </article>
  );
}
