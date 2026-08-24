-- ============================================================
-- ProjectFlow Demo Seed Data
-- Password for all accounts: Demo@1234
-- Hash: password_hash('Demo@1234', PASSWORD_BCRYPT)
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ── Settings ─────────────────────────────────────────────────
INSERT IGNORE INTO `settings` (`key`, `value`) VALUES
('app_name',       'ProjectFlow'),
('app_tagline',    'Modern Project Management for Teams'),
('registration_enabled', '1'),
('max_workspaces_per_user', '5');

-- ── Users ────────────────────────────────────────────────────
-- Password: Demo@1234
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `bio`, `job_title`, `email_verified_at`, `is_active`, `created_at`) VALUES
(1, 'Admin User',    'admin@example.com',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin',     'Platform administrator with full system access.',     'Super Administrator', NOW(), 1, NOW()),
(2, 'Sarah Johnson', 'owner@example.com',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'workspace_owner', 'Passionate about building great products and teams.',  'Product Lead',        NOW(), 1, NOW()),
(3, 'Mike Chen',     'manager@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'project_manager', 'Experienced PM with a focus on agile methodologies.', 'Senior Project Manager', NOW(), 1, NOW()),
(4, 'Emily Davis',   'member@example.com',  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member',          'Full-stack developer who loves clean code.',          'Software Engineer',   NOW(), 1, NOW()),
(5, 'James Wilson',  'james@example.com',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member',          'UI/UX designer with an eye for detail.',              'UI/UX Designer',      NOW(), 1, NOW());

-- ── Workspaces ───────────────────────────────────────────────
INSERT INTO `workspaces` (`id`, `name`, `slug`, `description`, `owner_id`, `created_at`) VALUES
(1, 'Acme Corporation',  'acme-corporation',  'Main workspace for Acme Corp product development.',   2, NOW()),
(2, 'Personal Projects', 'personal-projects', 'Personal side projects and experimental ideas.',      2, NOW());

-- ── Workspace Members ─────────────────────────────────────────
INSERT INTO `workspace_members` (`workspace_id`, `user_id`, `role`) VALUES
(1, 2, 'owner'),
(1, 3, 'admin'),
(1, 4, 'member'),
(1, 5, 'member'),
(2, 2, 'owner'),
(2, 3, 'member');

-- ── Projects ──────────────────────────────────────────────────
INSERT INTO `projects` (`id`, `workspace_id`, `name`, `key`, `description`, `status`, `priority`, `start_date`, `due_date`, `owner_id`, `created_at`) VALUES
(1, 1, 'ProjectFlow SaaS App',    'PFS',  'Build the core SaaS platform including auth, workspaces, and billing.', 'active',    'high',     '2024-01-01', '2024-06-30', 3, NOW()),
(2, 1, 'Mobile App v2',           'MAV2', 'Redesign and rebuild the mobile application from scratch.',              'planning',  'critical', '2024-03-01', '2024-09-30', 3, NOW()),
(3, 1, 'Marketing Website',       'MKT',  'Redesign the company marketing website with new brand identity.',        'active',    'medium',   '2024-01-15', '2024-04-30', 3, NOW()),
(4, 2, 'Personal Portfolio',      'PORT', 'Build a personal portfolio website to showcase projects.',               'completed', 'low',      '2023-10-01', '2024-01-31', 2, NOW());

-- ── Project Members ───────────────────────────────────────────
INSERT INTO `project_members` (`project_id`, `user_id`, `role`) VALUES
(1, 3, 'manager'),
(1, 4, 'member'),
(1, 5, 'member'),
(2, 3, 'manager'),
(2, 4, 'member'),
(3, 3, 'manager'),
(3, 5, 'member'),
(4, 2, 'manager');

-- ── Task Statuses (per project) ───────────────────────────────
INSERT INTO `task_statuses` (`project_id`, `name`, `color`, `position`) VALUES
(1, 'Backlog',     '#94a3b8', 0),
(1, 'To Do',       '#f59e0b', 1),
(1, 'In Progress', '#6366f1', 2),
(1, 'In Review',   '#0ea5e9', 3),
(1, 'Done',        '#10b981', 4),
(2, 'Backlog',     '#94a3b8', 0),
(2, 'To Do',       '#f59e0b', 1),
(2, 'In Progress', '#6366f1', 2),
(2, 'In Review',   '#0ea5e9', 3),
(2, 'Done',        '#10b981', 4),
(3, 'Backlog',     '#94a3b8', 0),
(3, 'To Do',       '#f59e0b', 1),
(3, 'In Progress', '#6366f1', 2),
(3, 'In Review',   '#0ea5e9', 3),
(3, 'Done',        '#10b981', 4),
(4, 'Backlog',     '#94a3b8', 0),
(4, 'To Do',       '#f59e0b', 1),
(4, 'In Progress', '#6366f1', 2),
(4, 'Done',        '#10b981', 3);

-- ── Milestones ────────────────────────────────────────────────
INSERT INTO `milestones` (`id`, `project_id`, `name`, `description`, `start_date`, `due_date`, `status`, `created_at`) VALUES
(1, 1, 'Alpha Release',  'First internal alpha build with core features.',         '2024-01-01', '2024-02-28', 'completed',   NOW()),
(2, 1, 'Beta Release',   'Public beta with full feature set.',                     '2024-03-01', '2024-04-30', 'in_progress', NOW()),
(3, 1, 'v1.0 Launch',    'Production-ready version 1.0 launch.',                   '2024-05-01', '2024-06-30', 'open',        NOW()),
(4, 2, 'Design Sprint',  'Complete all UI/UX designs and prototypes.',             '2024-03-01', '2024-04-15', 'in_progress', NOW()),
(5, 3, 'Content Ready',  'All copy, images, and assets finalized.',                '2024-01-15', '2024-02-28', 'completed',   NOW()),
(6, 3, 'Site Launch',    'Website live on production servers.',                    '2024-03-01', '2024-04-30', 'in_progress', NOW());

-- ── Labels ────────────────────────────────────────────────────
INSERT INTO `labels` (`id`, `project_id`, `name`, `color`) VALUES
(1,  1, 'Bug',           '#ef4444'),
(2,  1, 'Feature',       '#6366f1'),
(3,  1, 'Frontend',      '#f59e0b'),
(4,  1, 'Backend',       '#0ea5e9'),
(5,  1, 'Urgent',        '#dc2626'),
(6,  1, 'Documentation', '#10b981'),
(7,  1, 'Testing',       '#8b5cf6'),
(8,  2, 'Design',        '#ec4899'),
(9,  2, 'Development',   '#6366f1'),
(10, 3, 'Content',       '#10b981'),
(11, 3, 'Design',        '#ec4899'),
(12, 3, 'SEO',           '#f59e0b');

-- ── Tasks ─────────────────────────────────────────────────────
INSERT INTO `tasks` (`id`, `project_id`, `milestone_id`, `parent_task_id`, `title`, `description`, `status`, `priority`, `assigned_to`, `created_by`, `start_date`, `due_date`, `estimated_hours`, `actual_hours`, `position`, `created_at`) VALUES
-- Project 1 tasks
(1,  1, 1, NULL, 'Set up project infrastructure',    'Configure CI/CD pipeline, Docker, and deployment scripts.',                  'done',        'high',     4, 3, '2024-01-01', '2024-01-07', 8.00,  9.50,  0, NOW()),
(2,  1, 1, NULL, 'Implement authentication system',  'Build login, registration, password reset, and session management.',        'done',        'critical', 4, 3, '2024-01-08', '2024-01-20', 24.00, 28.00, 1, NOW()),
(3,  1, 1, NULL, 'Design database schema',           'Create normalized MySQL schema with all required tables.',                   'done',        'high',     3, 3, '2024-01-05', '2024-01-12', 12.00, 10.00, 2, NOW()),
(4,  1, 2, NULL, 'Build workspace management',       'CRUD operations for workspaces, members, invitations.',                     'in_progress', 'high',     4, 3, '2024-03-01', '2024-03-15', 20.00, 12.00, 0, NOW()),
(5,  1, 2, NULL, 'Create Kanban board',              'Drag-and-drop Kanban board with column management.',                        'in_progress', 'high',     5, 3, '2024-03-10', '2024-03-25', 32.00, 16.00, 1, NOW()),
(6,  1, 2, NULL, 'Task management system',           'Full CRUD for tasks with assignees, priorities, and labels.',               'todo',        'critical', 4, 3, '2024-03-15', '2024-03-31', 40.00, NULL,  2, NOW()),
(7,  1, 2, NULL, 'Notification system',              'In-app notifications for task assignments and status changes.',              'todo',        'medium',   4, 3, '2024-03-20', '2024-04-05', 16.00, NULL,  3, NOW()),
(8,  1, 3, NULL, 'Dashboard and analytics',          'Build charts and KPI dashboard using Chart.js.',                            'backlog',     'medium',   5, 3, '2024-05-01', '2024-05-20', 24.00, NULL,  0, NOW()),
(9,  1, 3, NULL, 'Admin panel',                      'Super admin panel for user and workspace management.',                      'backlog',     'low',      3, 3, '2024-05-15', '2024-06-01', 20.00, NULL,  1, NOW()),
(10, 1, 2, NULL, 'Fix login page styling',           'The login form is misaligned on mobile devices. Button overlaps input.',   'in_review',   'high',     5, 4, '2024-03-05', '2024-03-08', 2.00,  2.50,  4, NOW()),
(11, 1, 1, NULL, 'Write API documentation',          'Document all REST API endpoints with request/response examples.',           'done',        'low',      3, 3, '2024-02-01', '2024-02-15', 8.00,  6.00,  5, NOW()),
(12, 1, 2, NULL, 'Implement file attachments',       'Allow users to upload files to tasks (PDF, images, docs).',                 'todo',        'medium',   4, 3, '2024-04-01', '2024-04-15', 12.00, NULL,  6, NOW()),
-- Project 2 tasks
(13, 2, 4, NULL, 'Create wireframes',                'Low-fidelity wireframes for all main app screens.',                         'done',        'high',     5, 3, '2024-03-01', '2024-03-10', 16.00, 14.00, 0, NOW()),
(14, 2, 4, NULL, 'Design system creation',           'Build the mobile design system: typography, colors, components.',           'in_progress', 'high',     5, 3, '2024-03-11', '2024-03-25', 24.00, 8.00,  1, NOW()),
(15, 2, 4, NULL, 'User research and interviews',     'Conduct user interviews to validate feature assumptions.',                  'done',        'critical', 3, 3, '2024-03-01', '2024-03-15', 20.00, 18.00, 2, NOW()),
(16, 2, NULL, NULL,'Set up React Native project',    'Initialize React Native project with navigation and state management.',      'todo',        'high',     4, 3, '2024-04-15', '2024-04-22', 8.00,  NULL,  3, NOW()),
-- Project 3 tasks
(17, 3, 5, NULL, 'Write homepage copy',              'Craft compelling headlines, CTAs, and feature descriptions.',               'done',        'high',     5, 3, '2024-01-15', '2024-02-01', 8.00,  7.00,  0, NOW()),
(18, 3, 5, NULL, 'Create hero illustrations',        'Design custom hero section illustrations for homepage.',                    'done',        'medium',   5, 3, '2024-01-20', '2024-02-10', 16.00, 18.00, 1, NOW()),
(19, 3, 6, NULL, 'Implement responsive layout',      'Make website fully responsive across mobile, tablet, desktop.',             'in_progress', 'high',     4, 3, '2024-03-01', '2024-03-20', 20.00, 8.00,  0, NOW()),
(20, 3, 6, NULL, 'SEO optimization',                 'Optimize meta tags, page speed, and structured data for search engines.',   'todo',        'medium',   3, 3, '2024-03-15', '2024-04-01', 12.00, NULL,  1, NOW()),
(21, 3, 6, NULL, 'Contact form integration',         'Integrate contact form with email notifications and spam protection.',      'todo',        'low',      4, 3, '2024-03-20', '2024-04-10', 6.00,  NULL,  2, NOW()),
-- Project 4 tasks (completed project)
(22, 4, NULL, NULL,'Design portfolio layout',        'Create modern portfolio layout with dark theme.',                           'done',        'medium',   2, 2, '2023-10-01', '2023-10-20', 12.00, 14.00, 0, NOW()),
(23, 4, NULL, NULL,'Build project showcase pages',   'Individual pages for each project with case study details.',                'done',        'medium',   2, 2, '2023-10-21', '2023-11-10', 16.00, 15.00, 1, NOW()),
(24, 4, NULL, NULL,'Deploy to production',           'Set up hosting, SSL, and deploy final portfolio.',                         'done',        'low',      2, 2, '2023-11-11', '2023-11-20', 4.00,  3.00,  2, NOW());

-- ── Task Labels ───────────────────────────────────────────────
INSERT INTO `task_labels` (`task_id`, `label_id`) VALUES
(1,  4), -- Backend
(2,  4), (2,  2), -- Backend, Feature
(3,  4), -- Backend
(4,  4), (4,  2), -- Backend, Feature
(5,  3), (5,  2), -- Frontend, Feature
(6,  3), (6,  4), (6,  2), -- Frontend, Backend, Feature
(7,  4), (7,  2), -- Backend, Feature
(10, 1), (10, 3), -- Bug, Frontend
(12, 2), (12, 4), -- Feature, Backend
(13, 8), -- Design
(14, 8), -- Design
(17, 10), -- Content
(18, 11), -- Design
(20, 12), -- SEO
(21, 2);  -- Feature

-- ── Comments ──────────────────────────────────────────────────
INSERT INTO `comments` (`id`, `task_id`, `user_id`, `content`, `created_at`) VALUES
(1,  1,  3, 'Great work on the infrastructure setup! The pipeline is working smoothly.', DATE_SUB(NOW(), INTERVAL 25 DAY)),
(2,  1,  4, 'Thanks! I also added auto-deployment on push to main branch.',               DATE_SUB(NOW(), INTERVAL 24 DAY)),
(3,  2,  3, 'Please make sure to implement remember-me tokens securely.',                  DATE_SUB(NOW(), INTERVAL 18 DAY)),
(4,  2,  4, 'Done - using cryptographically secure tokens stored hashed in the DB.',       DATE_SUB(NOW(), INTERVAL 17 DAY)),
(5,  5,  5, 'I have the Kanban UI mockups ready. Should we use a library or go native?',  DATE_SUB(NOW(), INTERVAL 10 DAY)),
(6,  5,  3, 'Go native with HTML5 drag and drop - keeps dependencies minimal.',            DATE_SUB(NOW(), INTERVAL 10 DAY)),
(7,  10, 4, 'Found the issue - the button has incorrect z-index on mobile. Fix incoming.',  DATE_SUB(NOW(), INTERVAL 5 DAY)),
(8,  10, 3, 'Confirmed fixed in staging. Moving to done after final review.',               DATE_SUB(NOW(), INTERVAL 4 DAY)),
(9,  6,  4, 'Starting work on this today. Will have a draft ready by end of week.',         DATE_SUB(NOW(), INTERVAL 2 DAY)),
(10, 13, 5, 'Wireframes attached. Please review and provide feedback by Friday.',           DATE_SUB(NOW(), INTERVAL 12 DAY));

-- ── Notifications ─────────────────────────────────────────────
INSERT INTO `notifications` (`user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(4, 'task_assigned',   'Task Assigned',            'You have been assigned to "Build workspace management"',          '/tasks/4',  0, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(4, 'comment',         'New Comment',              'Mike Chen commented on "Fix login page styling"',                  '/tasks/10', 0, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(3, 'task_assigned',   'New Task Created',         'Emily Davis updated task "Implement file attachments"',           '/tasks/12', 0, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(5, 'project_added',   'Added to Project',         'You have been added to "Mobile App v2"',                          '/projects/2', 0, DATE_SUB(NOW(), INTERVAL 8 DAY)),
(4, 'status_changed',  'Task Status Updated',      'Task "Set up project infrastructure" was moved to Done',          '/tasks/1',  1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(3, 'comment',         'New Comment',              'Emily Davis commented on "Create Kanban board"',                  '/tasks/5',  1, DATE_SUB(NOW(), INTERVAL 9 DAY)),
(2, 'workspace',       'Welcome to ProjectFlow!',  'Your workspace "Acme Corporation" is ready. Start creating projects!', '/workspaces/1', 1, DATE_SUB(NOW(), INTERVAL 30 DAY));

-- ── Activities ────────────────────────────────────────────────
INSERT INTO `activities` (`user_id`, `type`, `description`, `workspace_id`, `project_id`, `task_id`, `created_at`) VALUES
(3, 'project_created',  'Mike Chen created project "ProjectFlow SaaS App"',                             1, 1, NULL,  DATE_SUB(NOW(), INTERVAL 30 DAY)),
(3, 'task_created',     'Mike Chen created task "Set up project infrastructure"',                       1, 1, 1,     DATE_SUB(NOW(), INTERVAL 29 DAY)),
(3, 'task_assigned',    'Mike Chen assigned "Set up project infrastructure" to Emily Davis',            1, 1, 1,     DATE_SUB(NOW(), INTERVAL 28 DAY)),
(4, 'task_status',      'Emily Davis changed status of "Set up project infrastructure" to Done',       1, 1, 1,     DATE_SUB(NOW(), INTERVAL 22 DAY)),
(3, 'task_created',     'Mike Chen created task "Implement authentication system"',                     1, 1, 2,     DATE_SUB(NOW(), INTERVAL 22 DAY)),
(4, 'comment_added',    'Emily Davis commented on "Set up project infrastructure"',                    1, 1, 1,     DATE_SUB(NOW(), INTERVAL 24 DAY)),
(3, 'milestone_created','Mike Chen created milestone "Alpha Release"',                                  1, 1, NULL,  DATE_SUB(NOW(), INTERVAL 30 DAY)),
(5, 'task_created',     'James Wilson created task "Fix login page styling"',                           1, 1, 10,    DATE_SUB(NOW(), INTERVAL 7 DAY)),
(5, 'task_status',      'James Wilson changed status of "Create Kanban board" to In Progress',         1, 1, 5,     DATE_SUB(NOW(), INTERVAL 6 DAY)),
(3, 'project_created',  'Mike Chen created project "Marketing Website"',                                1, 3, NULL,  DATE_SUB(NOW(), INTERVAL 28 DAY)),
(5, 'task_status',      'James Wilson changed status of "Write homepage copy" to Done',                1, 3, 17,    DATE_SUB(NOW(), INTERVAL 15 DAY)),
(4, 'task_status',      'Emily Davis moved "Implement responsive layout" to In Progress',              1, 3, 19,    DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2, 'workspace_created','Sarah Johnson created workspace "Acme Corporation"',                           1, NULL, NULL, DATE_SUB(NOW(), INTERVAL 32 DAY));

SET FOREIGN_KEY_CHECKS = 1;
