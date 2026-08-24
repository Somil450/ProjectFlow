<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\WorkspaceController;
use App\Controllers\ProjectController;
use App\Controllers\TaskController;
use App\Controllers\KanbanController;
use App\Controllers\MilestoneController;
use App\Controllers\LabelController;
use App\Controllers\CommentController;
use App\Controllers\AttachmentController;
use App\Controllers\NotificationController;
use App\Controllers\SearchController;
use App\Controllers\ProfileController;
use App\Controllers\SettingsController;
use App\Controllers\AdminController;
use App\Middleware\AuthMiddleware;
use App\Middleware\AdminMiddleware;

// ── Auth Routes ───────────────────────────────────────────────
$router->get('/login',          [AuthController::class, 'loginForm'],   'login');
$router->post('/login',         [AuthController::class, 'login']);
$router->get('/register',       [AuthController::class, 'registerForm'], 'register');
$router->post('/register',      [AuthController::class, 'register']);
$router->get('/logout',         [AuthController::class, 'logout'],       'logout');
$router->get('/forgot-password',[AuthController::class, 'forgotForm'],   'forgot');
$router->post('/forgot-password',[AuthController::class, 'forgot']);
$router->get('/reset-password/{token}', [AuthController::class, 'resetForm'], 'reset');
$router->post('/reset-password/{token}',[AuthController::class, 'reset']);

// ── Dashboard ────────────────────────────────────────────────
$router->get('/',          [DashboardController::class, 'index'], 'home',      [AuthMiddleware::class]);
$router->get('/dashboard', [DashboardController::class, 'index'], 'dashboard', [AuthMiddleware::class]);

// ── Workspaces ───────────────────────────────────────────────
$router->get('/workspaces',                      [WorkspaceController::class, 'index'],          'workspaces',           [AuthMiddleware::class]);
$router->get('/workspaces/create',               [WorkspaceController::class, 'createForm'],     'workspaces.create',    [AuthMiddleware::class]);
$router->post('/workspaces/create',              [WorkspaceController::class, 'create'],                                 [AuthMiddleware::class]);
$router->get('/workspaces/{id}',                 [WorkspaceController::class, 'show'],           'workspaces.show',      [AuthMiddleware::class]);
$router->get('/workspaces/{id}/edit',            [WorkspaceController::class, 'editForm'],       'workspaces.edit',      [AuthMiddleware::class]);
$router->post('/workspaces/{id}/edit',           [WorkspaceController::class, 'edit'],                                   [AuthMiddleware::class]);
$router->post('/workspaces/{id}/delete',         [WorkspaceController::class, 'delete'],         'workspaces.delete',    [AuthMiddleware::class]);
$router->get('/workspaces/{id}/members',         [WorkspaceController::class, 'members'],        'workspaces.members',   [AuthMiddleware::class]);
$router->post('/workspaces/{id}/members/invite', [WorkspaceController::class, 'invite'],                                 [AuthMiddleware::class]);
$router->post('/workspaces/{id}/members/remove', [WorkspaceController::class, 'removeMember'],                           [AuthMiddleware::class]);
$router->get('/workspaces/{id}/settings',        [WorkspaceController::class, 'settings'],       'workspaces.settings',  [AuthMiddleware::class]);

// ── Projects ─────────────────────────────────────────────────
$router->get('/projects',                        [ProjectController::class, 'index'],           'projects',              [AuthMiddleware::class]);
$router->get('/projects/create',                 [ProjectController::class, 'createForm'],      'projects.create',       [AuthMiddleware::class]);
$router->post('/projects/create',                [ProjectController::class, 'create'],                                   [AuthMiddleware::class]);
$router->get('/projects/{id}',                   [ProjectController::class, 'show'],            'projects.show',         [AuthMiddleware::class]);
$router->get('/projects/{id}/edit',              [ProjectController::class, 'editForm'],        'projects.edit',         [AuthMiddleware::class]);
$router->post('/projects/{id}/edit',             [ProjectController::class, 'edit'],                                     [AuthMiddleware::class]);
$router->post('/projects/{id}/delete',           [ProjectController::class, 'delete'],          'projects.delete',       [AuthMiddleware::class]);
$router->get('/projects/{id}/board',             [KanbanController::class, 'board'],            'projects.board',        [AuthMiddleware::class]);
$router->get('/projects/{id}/tasks',             [ProjectController::class, 'tasks'],           'projects.tasks',        [AuthMiddleware::class]);
$router->get('/projects/{id}/calendar',          [ProjectController::class, 'calendar'],        'projects.calendar',     [AuthMiddleware::class]);
$router->get('/projects/{id}/analytics',         [ProjectController::class, 'analytics'],       'projects.analytics',    [AuthMiddleware::class]);
$router->get('/projects/{id}/members',           [ProjectController::class, 'members'],         'projects.members',      [AuthMiddleware::class]);
$router->post('/projects/{id}/members/add',      [ProjectController::class, 'addMember'],                                [AuthMiddleware::class]);
$router->post('/projects/{id}/members/remove',   [ProjectController::class, 'removeMember'],                             [AuthMiddleware::class]);

// ── Tasks ─────────────────────────────────────────────────────
$router->get('/tasks',              [TaskController::class, 'myTasks'],     'tasks.my',     [AuthMiddleware::class]);
$router->post('/tasks/create',      [TaskController::class, 'create'],      'tasks.create', [AuthMiddleware::class]);
$router->get('/tasks/{id}',         [TaskController::class, 'show'],        'tasks.show',   [AuthMiddleware::class]);
$router->post('/tasks/{id}/edit',   [TaskController::class, 'edit'],        'tasks.edit',   [AuthMiddleware::class]);
$router->post('/tasks/{id}/delete', [TaskController::class, 'delete'],      'tasks.delete', [AuthMiddleware::class]);
$router->post('/tasks/{id}/status', [TaskController::class, 'updateStatus'],'tasks.status', [AuthMiddleware::class]);
$router->post('/tasks/{id}/move',   [TaskController::class, 'move'],        'tasks.move',   [AuthMiddleware::class]);

// ── Milestones ───────────────────────────────────────────────
$router->get('/projects/{id}/milestones',        [MilestoneController::class, 'index'],      'milestones',         [AuthMiddleware::class]);
$router->post('/projects/{id}/milestones/create',[MilestoneController::class, 'create'],     'milestones.create',  [AuthMiddleware::class]);
$router->post('/milestones/{id}/edit',           [MilestoneController::class, 'edit'],       'milestones.edit',    [AuthMiddleware::class]);
$router->post('/milestones/{id}/delete',         [MilestoneController::class, 'delete'],     'milestones.delete',  [AuthMiddleware::class]);

// ── Labels ───────────────────────────────────────────────────
$router->get('/projects/{id}/labels',            [LabelController::class, 'index'],          'labels',             [AuthMiddleware::class]);
$router->post('/projects/{id}/labels/create',    [LabelController::class, 'create'],         'labels.create',      [AuthMiddleware::class]);
$router->post('/labels/{id}/edit',               [LabelController::class, 'edit'],           'labels.edit',        [AuthMiddleware::class]);
$router->post('/labels/{id}/delete',             [LabelController::class, 'delete'],         'labels.delete',      [AuthMiddleware::class]);

// ── Comments ─────────────────────────────────────────────────
$router->post('/tasks/{id}/comments',        [CommentController::class, 'create'],    'comments.create', [AuthMiddleware::class]);
$router->post('/comments/{id}/edit',         [CommentController::class, 'edit'],      'comments.edit',   [AuthMiddleware::class]);
$router->post('/comments/{id}/delete',       [CommentController::class, 'delete'],    'comments.delete', [AuthMiddleware::class]);

// ── Attachments ──────────────────────────────────────────────
$router->post('/tasks/{id}/attachments',     [AttachmentController::class, 'upload'],   'attachments.upload', [AuthMiddleware::class]);
$router->get('/attachments/{id}/download',   [AttachmentController::class, 'download'], 'attachments.download',[AuthMiddleware::class]);
$router->post('/attachments/{id}/delete',    [AttachmentController::class, 'delete'],   'attachments.delete', [AuthMiddleware::class]);

// ── Notifications ─────────────────────────────────────────────
$router->get('/notifications',               [NotificationController::class, 'index'],   'notifications',      [AuthMiddleware::class]);
$router->post('/notifications/{id}/read',    [NotificationController::class, 'markRead'],'notifications.read', [AuthMiddleware::class]);
$router->post('/notifications/read-all',     [NotificationController::class, 'readAll'], 'notifications.readAll',[AuthMiddleware::class]);

// ── Search ────────────────────────────────────────────────────
$router->get('/search',                      [SearchController::class, 'results'],       'search',            [AuthMiddleware::class]);

// ── Profile ───────────────────────────────────────────────────
$router->get('/profile',                     [ProfileController::class, 'show'],         'profile',           [AuthMiddleware::class]);
$router->get('/profile/edit',                [ProfileController::class, 'editForm'],     'profile.edit',      [AuthMiddleware::class]);
$router->post('/profile/edit',               [ProfileController::class, 'edit'],                              [AuthMiddleware::class]);
$router->post('/profile/change-password',    [ProfileController::class, 'changePassword'],'profile.password', [AuthMiddleware::class]);
$router->post('/profile/avatar',             [ProfileController::class, 'uploadAvatar'],  'profile.avatar',   [AuthMiddleware::class]);

// ── Settings ──────────────────────────────────────────────────
$router->get('/settings',                    [SettingsController::class, 'index'],        'settings',         [AuthMiddleware::class]);
$router->post('/settings',                   [SettingsController::class, 'update'],                           [AuthMiddleware::class]);

// ── Admin ─────────────────────────────────────────────────────
$router->get('/admin',                       [AdminController::class, 'dashboard'],       'admin',             [AdminMiddleware::class]);
$router->get('/admin/users',                 [AdminController::class, 'users'],           'admin.users',       [AdminMiddleware::class]);
$router->post('/admin/users/{id}/toggle',    [AdminController::class, 'toggleUser'],      'admin.users.toggle',[AdminMiddleware::class]);
$router->post('/admin/users/{id}/role',      [AdminController::class, 'changeRole'],      'admin.users.role',  [AdminMiddleware::class]);
$router->get('/admin/workspaces',            [AdminController::class, 'workspaces'],      'admin.workspaces',  [AdminMiddleware::class]);
$router->get('/admin/projects',              [AdminController::class, 'projects'],        'admin.projects',    [AdminMiddleware::class]);
$router->get('/admin/settings',              [AdminController::class, 'settings'],        'admin.settings',    [AdminMiddleware::class]);
$router->post('/admin/settings',             [AdminController::class, 'updateSettings'],                       [AdminMiddleware::class]);
