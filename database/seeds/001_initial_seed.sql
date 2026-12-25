-- MIHIR PORTFOLIO - Initial Seed Data
-- Idempotent seed script for initial portfolio content

SET NAMES utf8mb4;

INSERT INTO `profile_settings` (
    `id`, `site_name`, `full_name`, `professional_title`, `headline`,
    `short_intro`, `about_summary`, `location`, `email`, `phone`,
    `profile_image_path`, `meta_description`, `canonical_base_url`
) VALUES (
    1,
    'MIHIR PORTFOLIO',
    'Mihir Raval',
    'PHP Developer | Backend Developer | Full Stack Developer',
    'Building Reliable Web Applications with PHP, MySQL & Modern Web Technologies.',
    'I enjoy solving programming problems and building practical web applications. I''m interested in backend engineering, database management and developing reliable web solutions. I''m continuously developing my skills across frontend and backend technologies.',
    'I enjoy solving programming problems and building practical web applications. I''m interested in backend engineering, database management and developing reliable web solutions. I''m continuously developing my skills across frontend and backend technologies.',
    'Palanpur, Gujarat, India',
    'mihiryogurajubhai@gmail.com',
    '+91 9586507812',
    '/assets/images/mihir-raval.jpg',
    'Portfolio of Mihir Raval — PHP Developer, Backend Developer & Full Stack Developer from Palanpur, Gujarat, India.',
    ''
) ON DUPLICATE KEY UPDATE
    `site_name` = VALUES(`site_name`),
    `full_name` = VALUES(`full_name`),
    `professional_title` = VALUES(`professional_title`);

INSERT INTO `social_links` (`id`, `platform`, `label`, `url`, `icon_key`, `display_order`, `is_active`) VALUES
    (1, 'GitHub', 'GitHub', 'https://github.com/Mihir290545', 'github', 1, 1),
    (2, 'LinkedIn', 'LinkedIn', 'https://www.linkedin.com/in/mihir-raval-2aa82b377', 'linkedin', 2, 1),
    (3, 'WhatsApp', 'WhatsApp', 'https://wa.me/919586507812', 'whatsapp', 3, 1)
ON DUPLICATE KEY UPDATE
    `url` = VALUES(`url`),
    `is_active` = VALUES(`is_active`);

INSERT INTO `skill_categories` (`id`, `name`, `slug`, `description`, `display_order`, `is_active`) VALUES
    (1, 'Backend', 'backend', 'Server-side application architecture, request handling, and business logic.', 1, 1),
    (2, 'Database', 'database', 'Relational schema design, SQL querying, and data integrity.', 2, 1),
    (3, 'Frontend', 'frontend', 'Semantic markup, responsive layouts, and interactive browser interfaces.', 3, 1),
    (4, 'Web', 'web', 'Web protocols, API integration, validation, and browser state.', 4, 1),
    (5, 'Programming', 'programming', 'Core programming languages used across backend and web projects.', 5, 1),
    (6, 'Tools', 'tools', 'Version control, development environments, and API testing tools.', 6, 1),
    (7, 'Core', 'core', 'Engineering fundamentals and problem-solving practices.', 7, 1)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `display_order` = VALUES(`display_order`);

INSERT INTO `skills` (`id`, `category_id`, `name`, `display_order`, `is_active`) VALUES
    (1, 1, 'PHP', 1, 1),
    (2, 1, 'Server-side scripting', 2, 1),
    (3, 1, 'Form handling', 3, 1),
    (4, 1, 'CRUD operations', 4, 1),

    (5, 2, 'SQL', 1, 1),
    (6, 2, 'MySQL', 2, 1),
    (7, 2, 'Database design', 3, 1),
    (8, 2, 'Queries', 4, 1),

    (9, 3, 'HTML5', 1, 1),
    (10, 3, 'CSS3', 2, 1),
    (11, 3, 'JavaScript ES6+', 3, 1),
    (12, 3, 'Responsive Web Design', 4, 1),
    (13, 3, 'Flexbox', 5, 1),
    (14, 3, 'CSS Grid', 6, 1),
    (15, 3, 'DOM Manipulation', 7, 1),

    (16, 4, 'HTTP request/response', 1, 1),
    (17, 4, 'Form validation', 2, 1),
    (18, 4, 'JSON', 3, 1),
    (19, 4, 'REST APIs', 4, 1),
    (20, 4, 'Browser storage', 5, 1),

    (21, 5, 'C', 1, 1),
    (22, 5, 'PHP', 2, 1),
    (23, 5, 'JavaScript', 3, 1),
    (24, 5, 'Python', 4, 1),

    (25, 6, 'Git', 1, 1),
    (26, 6, 'GitHub', 2, 1),
    (27, 6, 'VS Code', 3, 1),
    (28, 6, 'npm', 4, 1),
    (29, 6, 'Postman', 5, 1),

    (30, 7, 'Debugging', 1, 1),
    (31, 7, 'Problem Solving', 2, 1),
    (32, 7, 'Data Structures', 3, 1),
    (33, 7, 'OOP', 4, 1)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`);

INSERT INTO `projects` (
    `id`, `title`, `slug`, `category`, `tech_stack`, `summary`, `description`,
    `features_json`, `challenges`, `implementation_details`,
    `live_url`, `github_url`, `is_featured`, `is_published`, `display_order`
) VALUES
    (
        1,
        'TaskSphere',
        'tasksphere',
        'Team Task Management System',
        'PHP, MySQL, HTML5, CSS3, JavaScript',
        'A PHP and MySQL web application for team task management with user authentication, task creation and updates, status tracking and team-oriented task views.',
        'A PHP and MySQL web application for team task management with user authentication, task creation and updates, status tracking and team-oriented task views. Built with server-side form validation to keep user and task records consistent and responsive HTML/CSS layouts tested against common user workflows.',
        '["User authentication","Task creation","Task updates","Status tracking","Team-oriented task views","CRUD operations","Server-side form validation","Responsive interface"]',
        'Maintaining consistent user and task records across concurrent team updates and invalid form submissions.',
        'Implemented server-side form validation, structured MySQL relational tables, and responsive HTML/CSS layouts tested against common user workflows and input errors.',
        'http://tasksphere.wuaze.com',
        NULL,
        1, 1, 1
    ),
    (
        2,
        'DevDock',
        'devdock',
        'API Development & Testing Platform',
        'HTML5, CSS3, JavaScript, REST APIs',
        'A developer-focused web platform for API documentation, development and testing of REST endpoints.',
        'A developer-focused web platform for API documentation, development and testing of REST endpoints. Handles HTTP requests and JSON responses on the client side with clear error and empty-result states inside a clean, responsive interface.',
        '["HTTP requests","JSON responses","Error handling","Empty-result states","Responsive interface"]',
        'Providing clear feedback for malformed requests, failed HTTP calls, and empty-result states in a fast client-side workflow.',
        'Built structured client-side HTTP request execution and JSON response rendering with explicit error handling and responsive layout.',
        'https://devdock.freedev.app',
        NULL,
        1, 1, 2
    ),
    (
        3,
        'FinanceFlow',
        'financeflow',
        'Personal Finance Dashboard',
        'HTML5, CSS3, JavaScript, LocalStorage',
        'A personal finance dashboard to track income and expenses, organize transactions by category and monitor cash flow.',
        'A personal finance dashboard to track income and expenses, organize transactions by category and monitor cash flow. Persists user data in browser LocalStorage with add, edit, and delete operations, input validation, and responsive screens for category-wise distribution and totals.',
        '["Income tracking","Expense tracking","Category management","Add transactions","Edit transactions","Delete transactions","LocalStorage persistence","Input validation","Responsive screens"]',
        'Keeping client-side transaction totals and category distributions synchronized across edits and deletions without a backend.',
        'Used browser LocalStorage persistence paired with strict client-side input validation and responsive views for category-wise totals.',
        'https://financeflow-indol.vercel.app',
        NULL,
        1, 1, 3
    )
ON DUPLICATE KEY UPDATE
    `title` = VALUES(`title`),
    `live_url` = VALUES(`live_url`);

INSERT INTO `experiences` (
    `id`, `position`, `company`, `location`, `employment_type`, `summary`, `responsibilities_json`, `display_order`, `is_published`
) VALUES (
    1,
    'Junior MERN Stack Developer Intern',
    'Depple Sorf Pvt. Ltd.',
    NULL,
    'Internship',
    'Worked on frontend development and application workflows, building responsive pages, forms, interactive interfaces, CRUD functionality, and API-based features.',
    '["Frontend development","Application workflows","HTML, CSS and JavaScript","React.js","Responsive pages","Forms and interactive interfaces","CRUD functionality","API-based features","Debugging","Functional testing","Git/GitHub","VS Code","npm","Postman"]',
    1,
    1
) ON DUPLICATE KEY UPDATE
    `position` = VALUES(`position`),
    `company` = VALUES(`company`);

INSERT INTO `project_images` (`id`, `project_id`, `image_path`, `alt_text`, `caption`, `is_primary`, `display_order`) VALUES
    (1, 1, '/assets/uploads/projects/tasksphere-main.png', 'TaskSphere login interface screenshot', 'TaskSphere - Sign In interface', 1, 1),
    (2, 2, '/assets/uploads/projects/devdock-main.png', 'DevDock API Studio interface screenshot', 'DevDock - API Studio & request builder', 1, 1),
    (3, 3, '/assets/uploads/projects/financeflow-dashboard.png', 'FinanceFlow financial overview dashboard screenshot', 'FinanceFlow - Financial Overview dashboard', 1, 1),
    (4, 3, '/assets/uploads/projects/financeflow-transactions.png', 'FinanceFlow transaction ledger screenshot', 'FinanceFlow - Complete Transaction Ledger', 0, 2)
ON DUPLICATE KEY UPDATE
    `image_path` = VALUES(`image_path`),
    `alt_text` = VALUES(`alt_text`);
