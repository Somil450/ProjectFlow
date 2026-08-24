-- ============================================================
-- ProjectFlow Database Schema
-- MySQL 8.0+ / InnoDB / utf8mb4
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ── Settings ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `settings` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key`        VARCHAR(100) NOT NULL UNIQUE,
    `value`      TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Users ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`              VARCHAR(100) NOT NULL,
    `email`             VARCHAR(180) NOT NULL UNIQUE,
    `password`          VARCHAR(255) NOT NULL,
    `role`              ENUM('super_admin','workspace_owner','project_manager','member') NOT NULL DEFAULT 'member',
    `avatar`            VARCHAR(255) DEFAULT NULL,
    `bio`               TEXT DEFAULT NULL,
    `job_title`         VARCHAR(100) DEFAULT NULL,
    `timezone`          VARCHAR(60) DEFAULT 'UTC',
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `is_active`         TINYINT(1) NOT NULL DEFAULT 1,
    `remember_token`    VARCHAR(100) DEFAULT NULL,
    `last_login_at`     TIMESTAMP NULL DEFAULT NULL,
    `created_at`        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (`email`),
    INDEX idx_role  (`role`),
    INDEX idx_active(`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Password Resets ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `password_resets` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email`      VARCHAR(180) NOT NULL,
    `token`      VARCHAR(64) NOT NULL UNIQUE,
    `expires_at` TIMESTAMP NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (`email`),
    INDEX idx_token (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Email Verifications ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS `email_verifications` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT UNSIGNED NOT NULL,
    `token`      VARCHAR(64) NOT NULL UNIQUE,
    `expires_at` TIMESTAMP NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX idx_token (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Login Attempts (Rate Limiting) ───────────────────────────
CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email`      VARCHAR(180) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `attempted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email_ip (`email`, `ip_address`),
    INDEX idx_attempted_at (`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Workspaces ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `workspaces` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100) NOT NULL,
    `slug`        VARCHAR(120) NOT NULL UNIQUE,
    `description` TEXT DEFAULT NULL,
    `owner_id`    INT UNSIGNED NOT NULL,
    `logo`        VARCHAR(255) DEFAULT NULL,
    `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`owner_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX idx_owner (`owner_id`),
    INDEX idx_slug  (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Workspace Members ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `workspace_members` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `workspace_id` INT UNSIGNED NOT NULL,
    `user_id`      INT UNSIGNED NOT NULL,
    `role`         ENUM('owner','admin','member') NOT NULL DEFAULT 'member',
    `joined_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_workspace_user (`workspace_id`, `user_id`),
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`)      REFERENCES `users`(`id`)      ON DELETE CASCADE,
    INDEX idx_user (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Projects ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `projects` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `workspace_id` INT UNSIGNED NOT NULL,
    `name`         VARCHAR(150) NOT NULL,
    `key`          VARCHAR(10)  NOT NULL,
    `description`  TEXT DEFAULT NULL,
    `status`       ENUM('planning','active','on_hold','completed','archived') NOT NULL DEFAULT 'planning',
    `priority`     ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium',
    `start_date`   DATE DEFAULT NULL,
    `due_date`     DATE DEFAULT NULL,
    `owner_id`     INT UNSIGNED NOT NULL,
    `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_workspace_key (`workspace_id`, `key`),
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`owner_id`)     REFERENCES `users`(`id`)      ON DELETE RESTRICT,
    INDEX idx_workspace (`workspace_id`),
    INDEX idx_status    (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Project Members ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `project_members` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `project_id` INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `role`       ENUM('manager','member') NOT NULL DEFAULT 'member',
    `joined_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_project_user (`project_id`, `user_id`),
    FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`)    REFERENCES `users`(`id`)    ON DELETE CASCADE,
    INDEX idx_user (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Task Statuses ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `task_statuses` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `project_id` INT UNSIGNED NOT NULL,
    `name`       VARCHAR(50) NOT NULL,
    `color`      VARCHAR(7)  NOT NULL DEFAULT '#6366f1',
    `position`   INT NOT NULL DEFAULT 0,
    FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
    INDEX idx_project (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Milestones ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `milestones` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `project_id`  INT UNSIGNED NOT NULL,
    `name`        VARCHAR(150) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `start_date`  DATE DEFAULT NULL,
    `due_date`    DATE DEFAULT NULL,
    `status`      ENUM('open','in_progress','completed') NOT NULL DEFAULT 'open',
    `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
    INDEX idx_project (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Tasks ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `tasks` (
    `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `project_id`       INT UNSIGNED NOT NULL,
    `milestone_id`     INT UNSIGNED DEFAULT NULL,
    `parent_task_id`   INT UNSIGNED DEFAULT NULL,
    `title`            VARCHAR(255) NOT NULL,
    `description`      TEXT DEFAULT NULL,
    `status`           VARCHAR(50) NOT NULL DEFAULT 'backlog',
    `priority`         ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium',
    `assigned_to`      INT UNSIGNED DEFAULT NULL,
    `created_by`       INT UNSIGNED NOT NULL,
    `start_date`       DATE DEFAULT NULL,
    `due_date`         DATE DEFAULT NULL,
    `estimated_hours`  DECIMAL(6,2) DEFAULT NULL,
    `actual_hours`     DECIMAL(6,2) DEFAULT NULL,
    `position`         INT NOT NULL DEFAULT 0,
    `created_at`       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`project_id`)     REFERENCES `projects`(`id`)   ON DELETE CASCADE,
    FOREIGN KEY (`milestone_id`)   REFERENCES `milestones`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`parent_task_id`) REFERENCES `tasks`(`id`)      ON DELETE SET NULL,
    FOREIGN KEY (`assigned_to`)    REFERENCES `users`(`id`)      ON DELETE SET NULL,
    FOREIGN KEY (`created_by`)     REFERENCES `users`(`id`)      ON DELETE RESTRICT,
    INDEX idx_project     (`project_id`),
    INDEX idx_assigned    (`assigned_to`),
    INDEX idx_status      (`status`),
    INDEX idx_milestone   (`milestone_id`),
    INDEX idx_parent      (`parent_task_id`),
    INDEX idx_due_date    (`due_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Task Dependencies ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `task_dependencies` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `task_id`         INT UNSIGNED NOT NULL,
    `depends_on_id`   INT UNSIGNED NOT NULL,
    `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_dep (`task_id`, `depends_on_id`),
    FOREIGN KEY (`task_id`)       REFERENCES `tasks`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`depends_on_id`) REFERENCES `tasks`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Labels ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `labels` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `project_id` INT UNSIGNED NOT NULL,
    `name`       VARCHAR(60) NOT NULL,
    `color`      VARCHAR(7)  NOT NULL DEFAULT '#6366f1',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
    INDEX idx_project (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Task Labels (pivot) ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS `task_labels` (
    `task_id`  INT UNSIGNED NOT NULL,
    `label_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`task_id`, `label_id`),
    FOREIGN KEY (`task_id`)  REFERENCES `tasks`(`id`)  ON DELETE CASCADE,
    FOREIGN KEY (`label_id`) REFERENCES `labels`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Comments ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `comments` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `task_id`    INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `content`    TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`)  ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)  ON DELETE CASCADE,
    INDEX idx_task (`task_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Attachments ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `attachments` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `task_id`      INT UNSIGNED NOT NULL,
    `user_id`      INT UNSIGNED NOT NULL,
    `filename`     VARCHAR(255) NOT NULL,
    `original_name`VARCHAR(255) NOT NULL,
    `file_size`    INT UNSIGNED NOT NULL,
    `mime_type`    VARCHAR(100) NOT NULL,
    `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`)  ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)  ON DELETE CASCADE,
    INDEX idx_task (`task_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Notifications ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `notifications` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT UNSIGNED NOT NULL,
    `type`       VARCHAR(60) NOT NULL,
    `title`      VARCHAR(255) NOT NULL,
    `message`    TEXT NOT NULL,
    `link`       VARCHAR(500) DEFAULT NULL,
    `is_read`    TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX idx_user    (`user_id`),
    INDEX idx_is_read (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Activities ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `activities` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`      INT UNSIGNED NOT NULL,
    `type`         VARCHAR(60) NOT NULL,
    `description`  TEXT NOT NULL,
    `workspace_id` INT UNSIGNED DEFAULT NULL,
    `project_id`   INT UNSIGNED DEFAULT NULL,
    `task_id`      INT UNSIGNED DEFAULT NULL,
    `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`)      REFERENCES `users`(`id`)      ON DELETE CASCADE,
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`project_id`)   REFERENCES `projects`(`id`)   ON DELETE CASCADE,
    FOREIGN KEY (`task_id`)      REFERENCES `tasks`(`id`)      ON DELETE CASCADE,
    INDEX idx_user      (`user_id`),
    INDEX idx_workspace (`workspace_id`),
    INDEX idx_project   (`project_id`),
    INDEX idx_task      (`task_id`),
    INDEX idx_created   (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Workspace Invitations ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS `workspace_invitations` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `workspace_id` INT UNSIGNED NOT NULL,
    `email`        VARCHAR(180) NOT NULL,
    `token`        VARCHAR(64) NOT NULL UNIQUE,
    `role`         ENUM('admin','member') NOT NULL DEFAULT 'member',
    `invited_by`   INT UNSIGNED NOT NULL,
    `expires_at`   TIMESTAMP NOT NULL,
    `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`workspace_id`) REFERENCES `workspaces`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`invited_by`)   REFERENCES `users`(`id`)      ON DELETE CASCADE,
    INDEX idx_token (`token`),
    INDEX idx_email (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
