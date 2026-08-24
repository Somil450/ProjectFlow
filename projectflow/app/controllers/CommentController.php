<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\Comment;
use App\Models\Task;
use App\Models\Project;
use App\Models\Notification;

class CommentController extends Controller
{
    public function create(array $params): void
    {
        $this->validateCsrf();
        $user    = $this->requireAuth();
        $taskId  = (int)$params['id'];
        $model   = new Task();
        $task    = $model->findWithDetails($taskId);

        if (!$task) { $this->json(['error'=>'Task not found'],404); return; }

        $projModel = new Project();
        if (!$projModel->canAccess($task['project_id'], $user['id'])) {
            $this->json(['error'=>'Access denied'],403); return;
        }

        $content = trim($this->input('content',''));
        if (strlen($content) < 1) {
            $this->json(['error'=>'Comment cannot be empty'],422); return;
        }
        if (strlen($content) > 5000) {
            $this->json(['error'=>'Comment is too long'],422); return;
        }

        $commentModel = new Comment();
        $commentId = $commentModel->create([
            'task_id' => $taskId,
            'user_id' => $user['id'],
            'content' => $content,
        ]);

        // Notify task creator if different
        if ($task['created_by'] != $user['id']) {
            createNotification(
                $task['created_by'], 'comment',
                'New Comment',
                "{$user['name']} commented on \"{$task['title']}\"",
                "/tasks/{$taskId}"
            );
        }

        logActivity($user['id'], 'comment_added',
            "{$user['name']} commented on \"{$task['title']}\"",
            $task['workspace_id'], $task['project_id'], $taskId
        );

        $comment = $commentModel->find($commentId);
        $comment['user_name']   = $user['name'];
        $comment['user_avatar'] = $user['avatar'] ?? null;

        $isAjax = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
               || isset($_SERVER['HTTP_X_REQUESTED_WITH']);
        if ($isAjax) {
            $this->json(['success'=>true,'comment'=>$comment]);
        } else {
            flash('success','Comment added.');
            $this->redirect("/tasks/{$taskId}");
        }
    }

    public function edit(array $params): void
    {
        $this->validateCsrf();
        $user    = $this->requireAuth();
        $model   = new Comment();
        $comment = $model->find((int)$params['id']);

        if (!$comment) { $this->json(['error'=>'Not found'],404); return; }
        if ($comment['user_id'] != $user['id'] && $user['role'] !== 'super_admin') {
            $this->json(['error'=>'Permission denied'],403); return;
        }

        $content = trim($this->input('content',''));
        if (strlen($content) < 1) { $this->json(['error'=>'Comment empty'],422); return; }

        $model->update($comment['id'], $content);
        $this->json(['success'=>true]);
    }

    public function delete(array $params): void
    {
        $this->validateCsrf();
        $user    = $this->requireAuth();
        $model   = new Comment();
        $comment = $model->find((int)$params['id']);

        if (!$comment) { $this->json(['error'=>'Not found'],404); return; }
        if ($comment['user_id'] != $user['id'] && $user['role'] !== 'super_admin') {
            $this->json(['error'=>'Permission denied'],403); return;
        }

        $model->delete($comment['id']);
        $this->json(['success'=>true]);
    }
}
