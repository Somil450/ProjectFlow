<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\Attachment;
use App\Models\Task;
use App\Models\Project;

class AttachmentController extends Controller
{
    private const ALLOWED_MIME = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'image/png','image/jpeg','image/gif','image/webp',
        'application/zip','application/x-zip-compressed',
        'text/plain','text/csv',
    ];
    private const MAX_SIZE = 10 * 1024 * 1024; // 10MB

    public function upload(array $params): void
    {
        $user   = $this->requireAuth();
        $taskId = (int)$params['id'];

        $taskModel = new Task();
        $task      = $taskModel->findWithDetails($taskId);
        if (!$task) { $this->json(['error'=>'Task not found'],404); return; }

        $projModel = new Project();
        if (!$projModel->canAccess($task['project_id'], $user['id'])) {
            $this->json(['error'=>'Access denied'],403); return;
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $this->json(['error'=>'File upload failed. Check file size.'],422); return;
        }

        $file = $_FILES['file'];
        if ($file['size'] > self::MAX_SIZE) {
            $this->json(['error'=>'File size exceeds 10MB limit.'],422); return;
        }

        // Validate mime type using finfo (not the client-provided type)
        $finfo    = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($mimeType, self::ALLOWED_MIME)) {
            $this->json(['error'=>'File type not allowed.'],422); return;
        }

        // Generate safe filename
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $safeName = bin2hex(random_bytes(16)) . '.' . $ext;
        $dir      = BASE_PATH . '/storage/uploads/attachments/';

        if (!move_uploaded_file($file['tmp_name'], $dir . $safeName)) {
            $this->json(['error'=>'Failed to save file.'],500); return;
        }

        $model = new Attachment();
        $id    = $model->create([
            'task_id'       => $taskId,
            'user_id'       => $user['id'],
            'filename'      => $safeName,
            'original_name' => htmlspecialchars($file['name']),
            'file_size'     => $file['size'],
            'mime_type'     => $mimeType,
        ]);

        logActivity($user['id'], 'attachment_added',
            "{$user['name']} attached \"{$file['name']}\" to \"{$task['title']}\"",
            $task['workspace_id'], $task['project_id'], $taskId
        );

        $this->json(['success'=>true, 'attachment' => $model->find($id)]);
    }

    public function download(array $params): void
    {
        $user  = $this->requireAuth();
        $model = new Attachment();
        $att   = $model->find((int)$params['id']);
        if (!$att) { http_response_code(404); echo 'Not found'; exit; }

        $taskModel = new Task();
        $task      = $taskModel->findWithDetails($att['task_id']);
        $projModel = new Project();
        if (!$projModel->canAccess($task['project_id'], $user['id'])) {
            http_response_code(403); echo 'Forbidden'; exit;
        }

        $filePath = BASE_PATH . '/storage/uploads/attachments/' . $att['filename'];
        if (!file_exists($filePath)) {
            http_response_code(404); echo 'File not found'; exit;
        }

        header('Content-Type: ' . $att['mime_type']);
        header('Content-Disposition: attachment; filename="' . $att['original_name'] . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }

    public function delete(array $params): void
    {
        $this->validateCsrf();
        $user  = $this->requireAuth();
        $model = new Attachment();
        $att   = $model->find((int)$params['id']);

        if (!$att) { $this->json(['error'=>'Not found'],404); return; }

        $taskModel = new Task();
        $task      = $taskModel->findWithDetails($att['task_id']);
        $projModel = new Project();

        if ($att['user_id'] != $user['id'] &&
            $projModel->getMemberRole($task['project_id'], $user['id']) !== 'manager' &&
            $user['role'] !== 'super_admin') {
            $this->json(['error'=>'Permission denied'],403); return;
        }

        // Delete physical file
        $filePath = BASE_PATH . '/storage/uploads/attachments/' . $att['filename'];
        if (file_exists($filePath)) @unlink($filePath);

        $model->delete($att['id']);
        $this->json(['success'=>true]);
    }
}
