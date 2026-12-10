import { useEffect, useState } from 'react';
import {
  AlertCircle,
  Check,
  CheckCircle2,
  Copy,
  Github,
  Linkedin,
  Mail,
  MapPin,
  Send,
} from 'lucide-react';
import { SectionHeading } from '../components/SectionHeading';
import { PROFILE } from '../data/portfolioData';
import {
  requestCsrfToken,
  sendContactForm,
  validateContactFields,
} from '../services/contactService';

const EMPTY_FORM = {
  name: '',
  email: '',
  subject: '',
  message: '',
  website: '', // Honeypot trap — must remain empty
};

export function ContactSection() {
  const [formState, setFormState] = useState(EMPTY_FORM);
  const [errors, setErrors] = useState({});
  const [csrfToken, setCsrfToken] = useState('');
  const [submitStatus, setSubmitStatus] = useState({ state: 'idle', message: '' });
  const [submitting, setSubmitting] = useState(false);
  const [copied, setCopied] = useState(false);

  useEffect(() => {
    let mounted = true;
    requestCsrfToken()
      .then((token) => {
        if (mounted) setCsrfToken(token);
      })
      .catch(() => {
        // Defer error display until form submission
      });
    return () => {
      mounted = false;
    };
  }, []);

  const handleFieldChange = (event) => {
    const { name, value } = event.target;
    setFormState((prev) => ({ ...prev, [name]: value }));
    if (errors[name]) {
      setErrors((prev) => ({ ...prev, [name]: undefined }));
    }
    if (submitStatus.state !== 'idle') {
      setSubmitStatus({ state: 'idle', message: '' });
    }
  };

  const handleCopyEmail = async () => {
    try {
      await navigator.clipboard.writeText(PROFILE.email);
      setCopied(true);
      window.setTimeout(() => setCopied(false), 2000);
    } catch {
      // Clipboard API unavailable in restricted contexts
    }
  };

  const handleFormSubmit = async (event) => {
    event.preventDefault();

    const validationErrors = validateContactFields(formState);
    if (Object.keys(validationErrors).length > 0) {
      setErrors(validationErrors);
      setSubmitStatus({
        state: 'error',
        message: 'Please review the highlighted fields before sending.',
      });
      return;
    }

    setSubmitting(true);
    setSubmitStatus({ state: 'idle', message: '' });

    try {
      let token = csrfToken;
      if (!token) {
        token = await requestCsrfToken();
        setCsrfToken(token);
      }

      const response = await sendContactForm(formState, token);
      setFormState(EMPTY_FORM);
      setErrors({});
      setSubmitStatus({
        state: 'success',
        message:
          (response && response.message) ||
          'Thank you for reaching out. Your message has been saved.',
      });

      requestCsrfToken()
        .then((freshToken) => setCsrfToken(freshToken))
        .catch(() => {});
    } catch (err) {
      if (err.fieldErrors && Object.keys(err.fieldErrors).length > 0) {
        setErrors(err.fieldErrors);
      }
      setSubmitStatus({
        state: 'error',
        message:
          err.message ||
          'Unable to submit the form right now. Please use the direct email link instead.',
      });
    } finally {
      setSubmitting(false);
    }
  };

  const mailtoFallbackHref = `mailto:${PROFILE.email}?subject=${encodeURIComponent(
    formState.subject || 'Portfolio Inquiry'
  )}&body=${encodeURIComponent(formState.message || '')}`;

  return (
    <section id="contact" className="page-section" aria-labelledby="contact-heading">
      <div className="container">
        <SectionHeading
          id="contact-heading"
          kicker="Contact"
          title="Let's connect."
          subtitle="Available for entry-level Full Stack Developer, Software Developer, and Junior Software Engineer opportunities. Send a message or reach out directly."
        />

        <div className="contact-layout">
          <aside className="surface-card contact-panel" aria-label="Direct contact methods">
            <div>
              <h3 className="trajectory-role">Direct Contact</h3>
              <p className="skill-group-note" style={{ marginTop: '0.35rem' }}>
                All links connect directly to my verified email and developer profiles.
              </p>
            </div>

            <div className="contact-channels">
              <div className="channel-row">
                <span className="channel-icon" aria-hidden="true">
                  <Mail size={17} />
                </span>
                <div style={{ flex: 1 }}>
                  <div className="channel-label">Email</div>
                  <a href={`mailto:${PROFILE.email}`} className="channel-value">
                    {PROFILE.email}
                  </a>
                  <div style={{ marginTop: '0.45rem' }}>
                    <button
                      type="button"
                      className="btn btn--ghost btn--sm"
                      onClick={handleCopyEmail}
                      aria-label="Copy email address"
                    >
                      {copied ? (
                        <>
                          <Check size={14} aria-hidden="true" />
                          <span>Copied</span>
                        </>
                      ) : (
                        <>
                          <Copy size={14} aria-hidden="true" />
                          <span>Copy address</span>
                        </>
                      )}
                    </button>
                  </div>
                </div>
              </div>

              <div className="channel-row">
                <span className="channel-icon" aria-hidden="true">
                  <Linkedin size={17} />
                </span>
                <div>
                  <div className="channel-label">LinkedIn</div>
                  <a
                    href={PROFILE.linkedin}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="channel-value"
                  >
                    linkedin.com/in/mihir-raval-2aa82b377
                  </a>
                </div>
              </div>

              <div className="channel-row">
                <span className="channel-icon" aria-hidden="true">
                  <Github size={17} />
                </span>
                <div>
                  <div className="channel-label">GitHub</div>
                  <a
                    href={PROFILE.github}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="channel-value"
                  >
                    github.com/Mihir290545
                  </a>
                </div>
              </div>

              <div className="channel-row">
                <span className="channel-icon" aria-hidden="true">
                  <MapPin size={17} />
                </span>
                <div>
                  <div className="channel-label">Location</div>
                  <span className="channel-value">{PROFILE.location}</span>
                </div>
              </div>
            </div>
          </aside>

          <div className="surface-card contact-form-panel">
            <form className="contact-form" onSubmit={handleFormSubmit} noValidate>
              {submitStatus.state === 'success' && (
                <div className="status-banner status-banner--success" role="status" aria-live="polite">
                  <CheckCircle2 size={18} style={{ flexShrink: 0, marginTop: '2px' }} aria-hidden="true" />
                  <span>{submitStatus.message}</span>
                </div>
              )}

              {submitStatus.state === 'error' && (
                <div className="status-banner status-banner--error" role="alert">
                  <AlertCircle size={18} style={{ flexShrink: 0, marginTop: '2px' }} aria-hidden="true" />
                  <div style={{ display: 'flex', flexDirection: 'column', gap: '0.35rem' }}>
                    <span>{submitStatus.message}</span>
                    {Object.keys(errors).length === 0 && (
                      <a
                        href={mailtoFallbackHref}
                        className="meta-link"
                        style={{ color: 'inherit', textDecoration: 'underline' }}
                      >
                        Send via your email client instead
                      </a>
                    )}
                  </div>
                </div>
              )}

              {/* Honeypot field for automated bot filtering */}
              <div className="honeypot-trap" aria-hidden="true">
                <label htmlFor="field-website">Website</label>
                <input
                  id="field-website"
                  name="website"
                  type="text"
                  tabIndex={-1}
                  autoComplete="off"
                  value={formState.website}
                  onChange={handleFieldChange}
                />
              </div>

              <div className="form-grid-2">
                <div className="field-group">
                  <label htmlFor="field-name" className="field-label">
                    Name
                  </label>
                  <input
                    id="field-name"
                    name="name"
                    type="text"
                    className="field-input"
                    placeholder="Your full name"
                    autoComplete="name"
                    required
                    value={formState.name}
                    onChange={handleFieldChange}
                    aria-invalid={Boolean(errors.name)}
                    aria-describedby={errors.name ? 'field-name-error' : undefined}
                  />
                  {errors.name && (
                    <span id="field-name-error" className="field-error-text">
                      {errors.name}
                    </span>
                  )}
                </div>

                <div className="field-group">
                  <label htmlFor="field-email" className="field-label">
                    Email
                  </label>
                  <input
                    id="field-email"
                    name="email"
                    type="email"
                    className="field-input"
                    placeholder="you@company.com"
                    autoComplete="email"
                    required
                    value={formState.email}
                    onChange={handleFieldChange}
                    aria-invalid={Boolean(errors.email)}
                    aria-describedby={errors.email ? 'field-email-error' : undefined}
                  />
                  {errors.email && (
                    <span id="field-email-error" className="field-error-text">
                      {errors.email}
                    </span>
                  )}
                </div>
              </div>

              <div className="field-group">
                <label htmlFor="field-subject" className="field-label">
                  Subject
                </label>
                <input
                  id="field-subject"
                  name="subject"
                  type="text"
                  className="field-input"
                  placeholder="Role inquiry, collaboration, or question"
                  required
                  value={formState.subject}
                  onChange={handleFieldChange}
                  aria-invalid={Boolean(errors.subject)}
                  aria-describedby={errors.subject ? 'field-subject-error' : undefined}
                />
                {errors.subject && (
                  <span id="field-subject-error" className="field-error-text">
                    {errors.subject}
                  </span>
                )}
              </div>

              <div className="field-group">
                <label htmlFor="field-message" className="field-label">
                  Message
                </label>
                <textarea
                  id="field-message"
                  name="message"
                  className="field-textarea"
                  placeholder="Write your message..."
                  required
                  value={formState.message}
                  onChange={handleFieldChange}
                  aria-invalid={Boolean(errors.message)}
                  aria-describedby={errors.message ? 'field-message-error' : undefined}
                />
                {errors.message && (
                  <span id="field-message-error" className="field-error-text">
                    {errors.message}
                  </span>
                )}
              </div>

              <div>
                <button type="submit" className="btn btn--primary" disabled={submitting}>
                  <Send size={16} aria-hidden="true" />
                  <span>{submitting ? 'Sending...' : 'Send Message'}</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>
  );
}
