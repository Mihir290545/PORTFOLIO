import { useState } from 'react';
import { Github } from 'lucide-react';
import { CaseStudyDrawer } from '../components/CaseStudyDrawer';
import { ProjectShowcaseCard } from '../components/ProjectShowcaseCard';
import { SectionHeading } from '../components/SectionHeading';
import {
  FEATURED_PROJECTS,
  OTHER_REPOSITORIES,
  PROJECT_FILTERS,
} from '../data/projectsData';

export function ProjectsSection() {
  const [activeFilter, setActiveFilter] = useState('all');
  const [selectedProject, setSelectedProject] = useState(null);

  const visibleProjects =
    activeFilter === 'all'
      ? FEATURED_PROJECTS
      : FEATURED_PROJECTS.filter((project) => project.category === activeFilter);

  return (
    <section id="projects" className="page-section" aria-labelledby="projects-heading">
      <div className="container">
        <SectionHeading
          id="projects-heading"
          kicker="Featured Work"
          title="Engineering case studies from my GitHub."
          subtitle="Verified project details drawn directly from repository codebases and documentation. Live links are shown only where deployments are verified active."
        />

        <div className="projects-toolbar">
          <div className="filter-tabs" role="group" aria-label="Filter projects by stack">
            {PROJECT_FILTERS.map((filter) => {
              const isSelected = activeFilter === filter.id;
              return (
                <button
                  key={filter.id}
                  type="button"
                  className={`filter-tab${isSelected ? ' is-active' : ''}`}
                  aria-pressed={isSelected}
                  onClick={() => setActiveFilter(filter.id)}
                >
                  {filter.label}
                </button>
              );
            })}
          </div>
        </div>

        <div className="projects-list">
          {visibleProjects.map((project) => (
            <ProjectShowcaseCard
              key={project.id}
              project={project}
              onOpenCaseStudy={setSelectedProject}
            />
          ))}
        </div>

        <div className="extra-repos">
          <h3 className="extra-repos-heading">Academic &amp; Coursework Repositories</h3>
          <div className="extra-repos-grid">
            {OTHER_REPOSITORIES.map((repo) => (
              <article key={repo.id} className="surface-card repo-mini-card">
                <div className="case-top-meta">
                  <h4 className="trajectory-role">{repo.name}</h4>
                  <span className="tech-badge">{repo.language}</span>
                </div>
                <p className="skill-group-note">{repo.description}</p>
                <div style={{ marginTop: 'auto', paddingTop: '0.25rem' }}>
                  <a
                    href={repo.githubUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="btn btn--secondary btn--sm"
                  >
                    <Github size={15} aria-hidden="true" />
                    <span>Open Repository</span>
                  </a>
                </div>
              </article>
            ))}
          </div>
        </div>
      </div>

      <CaseStudyDrawer
        project={selectedProject}
        onClose={() => setSelectedProject(null)}
      />
    </section>
  );
}
