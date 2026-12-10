import { ArrowLeft } from 'lucide-react';

export function NotFoundPage({ onReturnHome }) {
  return (
    <main id="main-content" className="not-found-view">
      <div className="container" style={{ display: 'flex', justifyContent: 'center' }}>
        <section className="surface-card not-found-card" aria-labelledby="not-found-heading">
          <span className="section-kicker">404</span>
          <h1 id="not-found-heading" className="section-title">
            Page not found
          </h1>
          <p className="section-subtitle">
            The requested route does not exist on this portfolio. Return to the main page to browse projects, skills, and contact details.
          </p>
          <a
            href="/"
            className="btn btn--primary"
            onClick={(event) => {
              event.preventDefault();
              onReturnHome();
            }}
          >
            <ArrowLeft size={16} aria-hidden="true" />
            <span>Back to Portfolio</span>
          </a>
        </section>
      </div>
    </main>
  );
}
