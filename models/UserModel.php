<?php

class UserModel extends BaseModel
{
    public function findByEmail(string $email): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM users WHERE email = ? LIMIT 1',
            [$email]
        );
    }

    public function findByPhone(string $phone): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM users WHERE phone = ? LIMIT 1',
            [$phone]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM users WHERE id = ? LIMIT 1',
            [$id]
        );
    }

    public function create(array $data): int
    {
        $this->query(
            'INSERT INTO users (full_name, email, phone, password, university, major, company, job_title)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['full_name'],
                $data['email'],
                $data['phone'] ?? null,
                password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]),
                $data['university'] ?? null,
                $data['major'] ?? null,
                $data['company'] ?? null,
                $data['job_title'] ?? null,
            ]
        );
        return (int) $this->lastId();
    }

    public function updateProfile(int $userId, array $data): void
    {
        $this->query(
            'UPDATE users SET full_name = ?, phone = ?, university = ?, major = ?, company = ?, job_title = ?, updated_at = NOW()
             WHERE id = ?',
            [
                $data['full_name'],
                $data['phone'] ?? null,
                $data['university'] ?? null,
                $data['major'] ?? null,
                $data['company'] ?? null,
                $data['job_title'] ?? null,
                $userId,
            ]
        );
    }

    public function updatePassword(int $userId, string $newPassword): void
    {
        $this->query(
            'UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?',
            [password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]), $userId]
        );
    }

    public function verifyPassword(string $plain, string $hashed): bool
    {
        return password_verify($plain, $hashed);
    }
}
