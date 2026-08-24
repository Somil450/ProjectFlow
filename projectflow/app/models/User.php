<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM users WHERE email = ? LIMIT 1",
            [strtolower($email)]
        );
    }

    public function create(array $data): int
    {
        $data['email'] = strtolower($data['email']);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $columns      = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        return $this->db->insert(
            "INSERT INTO users ({$columns}) VALUES ({$placeholders})",
            array_values($data)
        );
    }

    public function update(int $id, array $data): int
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $sets = implode(', ', array_map(fn($c) => "{$c} = ?", array_keys($data)));
        return $this->db->execute(
            "UPDATE users SET {$sets} WHERE id = ?",
            [...array_values($data), $id]
        );
    }

    public function getAll(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;
        return $this->db->fetchAll(
            "SELECT id, name, email, role, avatar, job_title, is_active, last_login_at, created_at
             FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );
    }

    public function getTotalCount(): int
    {
        return $this->count();
    }

    public function getActiveCount(): int
    {
        return $this->count('is_active = 1');
    }

    public function getNewThisMonth(): int
    {
        return $this->count(
            'created_at >= ?',
            [date('Y-m-01 00:00:00')]
        );
    }

    public function logLogin(int $id): void
    {
        $this->db->execute(
            "UPDATE users SET last_login_at = NOW() WHERE id = ?",
            [$id]
        );
    }

    public function updateRememberToken(int $id, ?string $token): void
    {
        $hashed = $token ? hash('sha256', $token) : null;
        $this->db->execute(
            "UPDATE users SET remember_token = ? WHERE id = ?",
            [$hashed, $id]
        );
    }

    public function findByRememberToken(string $token): ?array
    {
        $hashed = hash('sha256', $token);
        return $this->db->fetchOne(
            "SELECT * FROM users WHERE remember_token = ? AND is_active = 1 LIMIT 1",
            [$hashed]
        );
    }

    public function safeData(array $user): array
    {
        unset($user['password'], $user['remember_token']);
        return $user;
    }

    public function searchUsers(string $query, int $limit = 10): array
    {
        $q = '%' . $query . '%';
        return $this->db->fetchAll(
            "SELECT id, name, email, avatar, job_title FROM users
             WHERE (name LIKE ? OR email LIKE ?) AND is_active = 1
             LIMIT ?",
            [$q, $q, $limit]
        );
    }
}
