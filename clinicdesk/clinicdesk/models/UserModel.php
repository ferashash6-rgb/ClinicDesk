<?php

/**
 * UserModel – Manages the `users` Table
 */
class UserModel extends BaseModel
{
    // ─── findById ────────────────────────────────────────────────
    public function findById(int $id): ?array
    {
        $result = $this->execute(
            'SELECT * FROM users WHERE id = ? LIMIT 1',
            'i', [$id]
        );
        return $result->fetch_assoc() ?: null;
    }

    // ─── findByEmail ─────────────────────────────────────────────
    // Used during login — returns full row including password hash
    public function findByEmail(string $email): ?array
    {
        $result = $this->execute(
            'SELECT * FROM users WHERE email = ? LIMIT 1',
            's', [$email]
        );
        return $result->fetch_assoc() ?: null;
    }

    // ─── create ──────────────────────────────────────────────────
    // Password must already be hashed before calling
    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO users (name, email, password, role, phone, is_active)
             VALUES (?, ?, ?, ?, ?, 1)',
            'sssss',
            [
                $data['name'],
                $data['email'],
                $data['password'],
                $data['role'],
                $data['phone'] ?? null,
            ]
        );
        return $this->lastInsertId();
    }

    // ─── update ──────────────────────────────────────────────────
    // Updates name, phone, avatar only
    public function update(int $id, array $data): bool
    {
        $result = $this->execute(
            'UPDATE users SET name = ?, phone = ?, avatar = ? WHERE id = ?',
            'sssi',
            [
                $data['name'],
                $data['phone'] ?? null,
                $data['avatar'] ?? null,
                $id,
            ]
        );
        return (bool) $result;
    }

    // ─── updatePassword ──────────────────────────────────────────
    public function updatePassword(int $id, string $newHash): bool
    {
        $result = $this->execute(
            'UPDATE users SET password = ? WHERE id = ?',
            'si', [$newHash, $id]
        );
        return (bool) $result;
    }

    // ─── getAllPaginated ──────────────────────────────────────────
    // Filter by role if provided — used by admin user list
    public function getAllPaginated(int $offset, string $role = ''): array
    {
        if ($role !== '') {
            $result = $this->execute(
                'SELECT * FROM users WHERE role = ?
                 ORDER BY created_at DESC LIMIT ? OFFSET ?',
                'sii', [$role, ITEMS_PER_PAGE, $offset]
            );
        } else {
            $result = $this->execute(
                'SELECT * FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?',
                'ii', [ITEMS_PER_PAGE, $offset]
            );
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── countAll ────────────────────────────────────────────────
    public function countAll(string $role = ''): int
    {
        if ($role !== '') {
            $result = $this->execute(
                'SELECT COUNT(*) AS total FROM users WHERE role = ?',
                's', [$role]
            );
        } else {
            $result = $this->execute('SELECT COUNT(*) AS total FROM users');
        }
        return (int) $result->fetch_assoc()['total'];
    }

    // ─── countByRole ─────────────────────────────────────────────
    // Returns ['admin' => n, 'doctor' => n, 'patient' => n]
    public function countByRole(): array
    {
        $result = $this->execute(
            'SELECT role, COUNT(*) AS total FROM users GROUP BY role'
        );
        $counts = ['admin' => 0, 'doctor' => 0, 'patient' => 0];
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
            $counts[$row['role']] = (int) $row['total'];
        }
        return $counts;
    }

    // ─── toggleActive ────────────────────────────────────────────
    // Flips is_active between 0 and 1
    public function toggleActive(int $id): bool
    {
        $result = $this->execute(
            'UPDATE users SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?',
            'i', [$id]
        );
        return (bool) $result;
    }

    // ─── emailExists ─────────────────────────────────────────────
    public function emailExists(string $email, int $excludeId = 0): bool
    {
        $result = $this->execute(
            'SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1',
            'si', [$email, $excludeId]
        );
        return $result->num_rows > 0;
    }

    // ─── search ──────────────────────────────────────────────────
    public function search(string $term, string $role = ''): array
    {
        $like = '%' . $term . '%';
        if ($role !== '') {
            $result = $this->execute(
                'SELECT * FROM users
                 WHERE role = ? AND (name LIKE ? OR email LIKE ?)
                 ORDER BY name ASC',
                'sss', [$role, $like, $like]
            );
        } else {
            $result = $this->execute(
                'SELECT * FROM users WHERE name LIKE ? OR email LIKE ?
                 ORDER BY name ASC',
                'ss', [$like, $like]
            );
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
