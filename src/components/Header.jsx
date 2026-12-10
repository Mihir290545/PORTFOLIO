import { useEffect, useRef } from 'react';
import { Menu, X } from 'lucide-react';
import { PROFILE } from '../data/portfolioData';
import { ThemeSwitcher } from './ThemeSwitcher';

export function Header({ navLinks, activeSection, theme, onToggleTheme, menuOpen, setMenuOpen }) {
  const triggerRef = useRef(null);

  useEffect(() => {
    if (!menuOpen) return undefined;

    const handleKeyDown = (event) => {
      if (event.key === 'Escape') {
        setMenuOpen(false);
        triggerRef.current?.focus();
      }
    };

    const handleResize = () => {
      if (window.innerWidth >= 960) {
        setMenuOpen(false);
      }
    };

    document.addEventListener('keydown', handleKeyDown);
    window.addEventListener('resize', handleResize);
    return () => {
      document.removeEventListener('keydown', handleKeyDown);
      window.removeEventListener('resize', handleResize);
    };
  }, [menuOpen, setMenuOpen]);

  const closeMenu = () => setMenuOpen(false);

  return (
    <>
      <header className="site-header">
        <div className="container header-bar">
          <a href="#home" className="brand-identity" onClick={closeMenu}>
            <span className="brand-monogram" aria-hidden="true">
              {PROFILE.initials}
            </span>
            <span className="brand-text">
              <span className="brand-name">{PROFILE.name}</span>
              <span className="brand-sub">{PROFILE.role}</span>
            </span>
          </a>

          <nav className="desktop-nav" aria-label="Primary navigation">
            {navLinks.map((item) => {
              const isActive = activeSection === item.id;
              return (
                <a
                  key={item.id}
                  href={`#${item.id}`}
                  className={`desktop-nav-link${isActive ? ' is-active' : ''}`}
                  aria-current={isActive ? 'page' : undefined}
                >
                  {item.label}
                </a>
              );
            })}
          </nav>

          <div className="header-controls">
            <ThemeSwitcher theme={theme} onToggle={onToggleTheme} />
            <button
              ref={triggerRef}
              type="button"
              className="icon-button mobile-menu-trigger"
              aria-label={menuOpen ? 'Close navigation menu' : 'Open navigation menu'}
              aria-expanded={menuOpen}
              aria-controls="mobile-nav-panel"
              onClick={() => setMenuOpen((prev) => !prev)}
            >
              {menuOpen ? <X size={20} aria-hidden="true" /> : <Menu size={20} aria-hidden="true" />}
            </button>
          </div>
        </div>
      </header>

      {menuOpen && (
        <>
          <div className="mobile-overlay" aria-hidden="true" onClick={closeMenu} />
          <nav id="mobile-nav-panel" className="mobile-menu-panel" aria-label="Mobile navigation">
            <ul className="mobile-menu-list">
              {navLinks.map((item) => {
                const isActive = activeSection === item.id;
                return (
                  <li key={item.id}>
                    <a
                      href={`#${item.id}`}
                      className={`mobile-menu-link${isActive ? ' is-active' : ''}`}
                      aria-current={isActive ? 'page' : undefined}
                      onClick={closeMenu}
                    >
                      <span>{item.label}</span>
                    </a>
                  </li>
                );
              })}
            </ul>
          </nav>
        </>
      )}
    </>
  );
}
