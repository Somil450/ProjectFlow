<?php

declare(strict_types=1);

use App\Controllers\ApiController;
use App\Middleware\AuthMiddleware;

// All API routes return JSON and require authentication

// ── Projects API ──────────────────────────────────────────────
$router->get('/api/projects',                  [ApiController::class, 'listProjects'],    null, [AuthMiddleware::class]);
$router->post('/api/projects',                 [ApiController::class, 'createProject'],   null, [AuthMiddleware::class]);
$router->get('/api/projects/{id}',             [ApiController::class, 'getProject'],      null, [AuthMiddleware::class]);
$router->put('/api/projects/{id}',             [ApiController::class, 'updateProject'],   null, [AuthMiddleware::class]);
$router->delete('/api/projects/{id}',          [ApiController::class, 'deleteProject'],   null, [AuthMiddleware::class]);

// ── Tasks API ─────────────────────────────────────────────────
$router->get('/api/tasks',                     [ApiController::class, 'listTasks'],       null, [AuthMiddleware::class]);
$router->post('/api/tasks',                    [ApiController::class, 'createTask'],      null, [AuthMiddleware::class]);
$router->get('/api/tasks/{id}',                [ApiController::class, 'getTask'],         null, [AuthMiddleware::class]);
$router->put('/api/tasks/{id}',                [ApiController::class, 'updateTask'],      null, [AuthMiddleware::class]);
$router->delete('/api/tasks/{id}',             [ApiController::class, 'deleteTask'],      null, [AuthMiddleware::class]);
$router->post('/api/tasks/{id}/status',        [ApiController::class, 'updateTaskStatus'],null, [AuthMiddleware::class]);
$router->post('/api/tasks/{id}/move',          [ApiController::class, 'moveTask'],        null, [AuthMiddleware::class]);

// ── Comments API ─────────────────────────────────────────────
$router->post('/api/tasks/{id}/comments',      [ApiController::class, 'addComment'],      null, [AuthMiddleware::class]);
$router->put('/api/comments/{id}',             [ApiController::class, 'updateComment'],   null, [AuthMiddleware::class]);
$router->delete('/api/comments/{id}',          [ApiController::class, 'deleteComment'],   null, [AuthMiddleware::class]);

// ── Attachments API ───────────────────────────────────────────
$router->post('/api/tasks/{id}/attachments',   [ApiController::class, 'uploadAttachment'],null, [AuthMiddleware::class]);
$router->delete('/api/attachments/{id}',       [ApiController::class, 'deleteAttachment'],null, [AuthMiddleware::class]);

// ── Notifications API ─────────────────────────────────────────
$router->get('/api/notifications',             [ApiController::class, 'listNotifications'],null,[AuthMiddleware::class]);
$router->post('/api/notifications/{id}/read',  [ApiController::class, 'markNotificationRead'],null,[AuthMiddleware::class]);
$router->post('/api/notifications/read-all',   [ApiController::class, 'markAllRead'],     null, [AuthMiddleware::class]);

// ── Kanban API ───────────────────────────────────────────────
$router->get('/api/projects/{id}/board',       [ApiController::class, 'getBoardData'],    null, [AuthMiddleware::class]);

// ── Search API ───────────────────────────────────────────────
$router->get('/api/search',                    [ApiController::class, 'search'],          null, [AuthMiddleware::class]);

// ── Dashboard API ────────────────────────────────────────────
$router->get('/api/dashboard/stats',           [ApiController::class, 'dashboardStats'],  null, [AuthMiddleware::class]);
