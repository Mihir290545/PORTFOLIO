import { useEffect, useState } from 'react';
import { Header } from './components/Header';
import { NotFoundPage } from './components/NotFoundPage';
import { AboutSection } from './sections/AboutSection';
import { ContactSection } from './sections/ContactSection';
import { FooterSection } from './sections/FooterSection';
import { HeroSection } from './sections/HeroSection';
import { ProjectsSection } from './sections/ProjectsSection';
import { ResumeSection } from './sections/ResumeSection';
import { SkillsSection } from './sections/SkillsSection';
import { TrajectorySection } from './sections/TrajectorySection';
import { useActiveSection } from './hooks/useActiveSection';
import { useThemePreference } from './hooks/useThemePreference';

const NAV_LINKS = [
  { id: 'home', label: 'Home' },
  { id: 'about', label: 'About' },
  { id: 'skills', label: 'Skills' },
  { id: 'projects', label: 'Projects' },
  { id: 'experience', label: 'Experience' },
  { id: 'resume', label: 'Resume' },
  { id: 'contact', label: 'Contact' },
];

const SECTION_IDS = NAV_LINKS.map((link) => link.id);

function isValidHomePath(pathname) {
  return pathname === '/' || pathname === '' || pathname === '/index.html';
}

export default function App() {
  const { theme, toggleTheme } = useThemePreference();
  const activeSection = useActiveSection(SECTION_IDS);
  const [menuOpen, setMenuOpen] = useState(false);
  const [currentPath, setCurrentPath] = useState(() =>
    typeof window !== 'undefined' ? window.location.pathname : '/'
  );

  useEffect(() => {
    const handlePopState = () => setCurrentPath(window.location.pathname);
    window.addEventListener('popstate', handlePopState);
    return () => window.removeEventListener('popstate', handlePopState);
  }, []);

  const returnHome = () => {
    window.history.pushState({}, '', '/');
    setCurrentPath('/');
  };

  return (
    <>
      <a href="#main-content" className="skip-to-content">
        Skip to main content
      </a>

      <Header
        navLinks={NAV_LINKS}
        activeSection={activeSection}
        theme={theme}
        onToggleTheme={toggleTheme}
        menuOpen={menuOpen}
        setMenuOpen={setMenuOpen}
      />

      {isValidHomePath(currentPath) ? (
        <main id="main-content">
          <HeroSection />
          <AboutSection />
          <SkillsSection />
          <ProjectsSection />
          <TrajectorySection />
          <ResumeSection />
          <ContactSection />
        </main>
      ) : (
        <NotFoundPage onReturnHome={returnHome} />
      )}

      <FooterSection />
    </>
  );
}
