<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

class PasswordReset extends Model
{
    protected string $table = 'password_resets';

    public function create(string $email, string $token): int
    {
        // Invalidate old tokens
        $this->db->execute("DELETE FROM password_resets WHERE email = ?", [$email]);
        return $this->db->insert(
            "INSERT INTO password_resets (email, token, expires_at) VALUES (?,?,?)",
            [$email, $token, date('Y-m-d H:i:s', strtotime('+1 hour'))]
        );
    }

    public function findValid(string $token): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW() LIMIT 1",
            [$token]
        );
    }

    public function delete(string $token): void
    {
        $this->db->execute("DELETE FROM password_resets WHERE token = ?", [$token]);
    }
}
