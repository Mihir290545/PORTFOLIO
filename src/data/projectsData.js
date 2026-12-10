export const PROJECT_FILTERS = [
  { id: 'all', label: 'All Projects' },
  { id: 'php', label: 'PHP & MySQL' },
  { id: 'frontend', label: 'React / Frontend' },
];

export const FEATURED_PROJECTS = [
  {
    id: 'tasksphere',
    number: '01',
    category: 'php',
    categoryLabel: 'Full-Stack PHP / MVC',
    name: 'TaskSphere',
    subtitle: 'Team Task & Project Management Platform',
    shortDescription:
      'A modular team collaboration platform built from scratch using Core PHP 8.2+, MySQL (PDO), and a custom MVC architecture.',
    problemSolved:
      'Small engineering teams need structured role boundaries, clear task status workflows, and verifiable activity logs without relying on heavy third-party SaaS platforms.',
    technologies: ['PHP 8.2+', 'MySQL', 'PDO', 'MVC', 'HTML5', 'CSS3', 'JavaScript'],
    keyFeatures: [
      'Role-Based Access Control (Administrator, Team Leader, Team Member) enforced through route middleware.',
      'Interactive Kanban workflow (To Do, In Progress, Review, Completed, Blocked) synced via Fetch API and CSRF tokens.',
      'Automatic project progress calculation from real task completion states, threaded comments, notifications, and audit logs.',
      'Security controls including PDO prepared statements, HTML output escaping, HttpOnly sessions, and login rate limiting.',
    ],
    contribution:
      'Designed and built the custom MVC structure (Controllers, Models, Core, Middlewares), normalized MySQL schema, Kanban status updates, and responsive views.',
    architectureSummary:
      'Separates routing, database abstraction, and session handling in Core/ while isolating authorization checks in dedicated Middleware classes and data persistence in PDO Models. (Note: the repository UI header displays the working app title "TaskFlow".)',
    githubUrl: 'https://github.com/Mihir290545/TaskSphere',
    liveUrl: null,
    hostingStatus: 'Self-hosted PHP & MySQL (setup guide in GitHub README)',
    image: '/images/projects/tasksphere-preview.png',
    imageAlt: 'TaskSphere login and team task management interface preview',
  },
  {
    id: 'devdock',
    number: '02',
    category: 'php',
    categoryLabel: 'Full-Stack PHP / API Tooling',
    name: 'DevDock',
    subtitle: 'Web-Based API Development & Testing Platform',
    shortDescription:
      'A browser-based REST API workspace built with native PHP 8.x, cURL, MySQL (PDO), and vanilla ES6+ JavaScript.',
    problemSolved:
      'Eliminates context switching between desktop HTTP clients and separate environment notes by unifying endpoint testing, collections, and assertions in a lightweight web workspace.',
    technologies: ['PHP 8.x', 'MySQL', 'PDO', 'cURL', 'JavaScript', 'HTML5', 'CSS3'],
    keyFeatures: [
      'HTTP request composer supporting GET, POST, PUT, PATCH, DELETE, HEAD, and OPTIONS with dynamic query/header tables and cURL export.',
      'Response analyzer reporting status codes, latency (ms), payload size (bytes), formatted JSON, and searchable response headers.',
      'User-isolated request collections with JSON import/export, multi-profile {{variable}} environments, and request execution history.',
      'Automated API assertion runner and security layer including CSRF tokens, password hashing, PDO queries, and SSRF IP validation.',
    ],
    contribution:
      'Engineered the PHP service layer (HttpClientService, CollectionService, EnvironmentService, HistoryService, TestRunnerService), client-side studio interface, and MySQL DDL.',
    architectureSummary:
      'Uses a custom PSR-4 style autoloader and service-oriented PHP backend that executes outbound HTTP requests via cURL while protecting internal/private networks with SSRF checks.',
    githubUrl: 'https://github.com/Mihir290545/API-Tool',
    liveUrl: null,
    hostingStatus: 'Self-hosted PHP & MySQL (setup guide in GitHub README)',
    image: '/images/projects/devdock-preview.svg',
    imageAlt: 'DevDock API workspace request composer and JSON response analyzer preview',
  },
  {
    id: 'financeflow',
    number: '03',
    category: 'frontend',
    categoryLabel: 'React / Frontend SPA',
    name: 'FinanceFlow',
    subtitle: 'Personal Finance & Cash-Flow Dashboard',
    shortDescription:
      'A responsive single-page personal finance tracker built with React 19, Vite, pure CSS3, and browser LocalStorage persistence.',
    problemSolved:
      'Offers an instant, zero-backend personal ledger for logging income and expenses, tracking category distribution, and reviewing monthly spending patterns.',
    technologies: ['React 19', 'Vite', 'JavaScript (ES6+)', 'CSS3', 'LocalStorage'],
    keyFeatures: [
      'Income and expense CRUD workflow with input validation, in-place editing, and inline delete confirmation.',
      'Real-time summary metrics for Net Balance, Total Income, Total Expenses, and Monthly Spending.',
      'Category-wise spending breakdown, monthly outflow overview, instant search, compound filters, and sorting.',
      'Automatic browser LocalStorage synchronization with error recovery and one-click sample seed data reset.',
    ],
    contribution:
      'Designed and implemented the modular React component architecture, pure calculation helpers (calculations.js), storage persistence service, and responsive CSS Grid layouts.',
    architectureSummary:
      'Built without external UI or CSS frameworks; isolates pure financial aggregation and filtering utilities from presentational React components.',
    githubUrl: 'https://github.com/Mihir290545/financeflow',
    liveUrl: 'https://financeflow-indol.vercel.app/',
    hostingStatus: 'Live on Vercel',
    image: '/images/projects/financeflow-preview.png',
    imageAlt: 'FinanceFlow dashboard showing net balance cards, cash flow bars, and expense categories',
  },
];

export const OTHER_REPOSITORIES = [
  {
    id: 'ai-sem-7',
    name: 'AI-SEM_7',
    description: 'University coursework repository for Semester 7 Artificial Intelligence practicals in Python.',
    language: 'Python',
    githubUrl: 'https://github.com/Mihir290545/AI-SEM_7',
  },
  {
    id: 'ml-sem-7',
    name: 'ML-SEM-7',
    description: 'University coursework repository for Semester 7 Machine Learning practicals in Python.',
    language: 'Python',
    githubUrl: 'https://github.com/Mihir290545/ML-SEM-7',
  },
];
