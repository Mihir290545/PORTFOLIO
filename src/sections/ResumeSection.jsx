import { useState } from 'react';
import { Download, ExternalLink, Eye, FileText } from 'lucide-react';
import { SectionHeading } from '../components/SectionHeading';
import { PROFILE } from '../data/portfolioData';
import { useScrollReveal } from '../hooks/useScrollReveal';

function prefersSummaryDefault() {
  if (typeof window === 'undefined') return false;
  return window.innerWidth < 768;
}

export function ResumeSection() {
  const { elementRef, visible } = useScrollReveal();
  const [viewMode, setViewMode] = useState(() =>
    prefersSummaryDefault() ? 'summary' : 'pdf'
  );

  return (
    <section id="resume" className="page-section" aria-labelledby="resume-heading">
      <div className="container">
        <SectionHeading
          id="resume-heading"
          kicker="Resume"
          title="Curriculum Vitae."
          subtitle="Preview the resume document directly, switch to a mobile-friendly structured summary, or download the PDF."
        />

        <div
          ref={elementRef}
          className={`surface-card resume-card reveal-block${visible ? ' is-visible' : ''}`}
        >
          <div className="resume-toolbar">
            <div className="resume-file-info">
              <span className="skill-icon-wrap" aria-hidden="true">
                <FileText size={18} />
              </span>
              <div style={{ minWidth: 0 }}>
                <div className="trajectory-role" style={{ overflowWrap: 'anywhere' }}>
                  {PROFILE.resumeFileName}
                </div>
                <div className="trajectory-meta">
                  {PROFILE.name} · B.E. Computer Engineering (2027)
                </div>
              </div>
            </div>

            <div className="resume-controls">
              <div className="resume-mode-group" role="group" aria-label="Resume display mode">
                <button
                  type="button"
                  className={`btn btn--sm ${viewMode === 'pdf' ? 'btn--primary' : 'btn--ghost'}`}
                  aria-pressed={viewMode === 'pdf'}
                  onClick={() => setViewMode('pdf')}
                >
                  <Eye size={15} aria-hidden="true" />
                  <span>PDF Preview</span>
                </button>
                <button
                  type="button"
                  className={`btn btn--sm ${viewMode === 'summary' ? 'btn--primary' : 'btn--ghost'}`}
                  aria-pressed={viewMode === 'summary'}
                  onClick={() => setViewMode('summary')}
                >
                  <FileText size={15} aria-hidden="true" />
                  <span>Summary</span>
                </button>
              </div>

              <div className="resume-action-links">
                <a
                  href={PROFILE.resumeUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn btn--secondary btn--sm"
                >
                  <ExternalLink size={15} aria-hidden="true" />
                  <span>Open PDF</span>
                </a>

                <a
                  href={PROFILE.resumeUrl}
                  download={PROFILE.resumeFileName}
                  className="btn btn--primary btn--sm"
                >
                  <Download size={15} aria-hidden="true" />
                  <span>Download</span>
                </a>
              </div>
            </div>
          </div>

          {viewMode === 'pdf' ? (
            <div className="resume-embed-wrap">
              <object
                data={`${PROFILE.resumeUrl}#view=FitH`}
                type="application/pdf"
                className="resume-embed-frame"
                aria-label="Mihir Raval Resume PDF Preview"
              >
                <div className="resume-embed-fallback">
                  <p>
                    Inline PDF preview is not supported by this browser. Use Open PDF or Download above, or switch to Summary view.
                  </p>
                </div>
              </object>
            </div>
          ) : (
            <div className="resume-summary-body">
              <div className="resume-summary-banner">
                <div>
                  <h3 className="trajectory-role">{PROFILE.name}</h3>
                  <p className="skill-group-note">
                    {PROFILE.role} · {PROFILE.location} · {PROFILE.email}
                  </p>
                </div>
              </div>

              <div className="resume-summary-grid">
                <div className="resume-summary-block">
                  <h4 className="drawer-label">Education</h4>
                  <p className="case-contribution">
                    <strong>Government Engineering College, Palanpur</strong> — B.E. Computer Engineering (Expected Graduation: 2027 · CGPA: 7.50)
                  </p>
                </div>

                <div className="resume-summary-block">
                  <h4 className="drawer-label">Internship Experience</h4>
                  <p className="case-contribution">
                    <strong>Junior MERN Stack Developer Intern</strong> — Depple Sorf Pvt. Ltd. (HTML, CSS, JavaScript, React.js, CRUD &amp; REST API integration)
                  </p>
                </div>

                <div className="resume-summary-block">
                  <h4 className="drawer-label">Key Projects</h4>
                  <p className="case-contribution">
                    TaskSphere (PHP/MySQL MVC) · DevDock (PHP API Studio) · FinanceFlow (React 19 SPA)
                  </p>
                </div>

                <div className="resume-summary-block">
                  <h4 className="drawer-label">Relevant Coursework</h4>
                  <p className="case-contribution">
                    DBMS · OOP · Data Structures &amp; Algorithms · Operating Systems · Computer Networks · Web Development
                  </p>
                </div>
              </div>
            </div>
          )}
        </div>
      </div>
    </section>
  );
}
