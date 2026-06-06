<?php

/**
 * DoctorModel – Manages the `doctors` Table
 * Joins with `users` and `specializations` for display data.
 */
class DoctorModel extends BaseModel
{
    // ─── findByUserId ────────────────────────────────────────────
    // JOIN with users and specializations — used by doctor dashboard
    public function findByUserId(int $userId): ?array
    {
        $result = $this->execute(
            'SELECT d.*, u.name, u.email, u.phone, u.avatar, u.is_active,
                    s.name AS specialization_name
             FROM doctors d
             JOIN users u          ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE d.user_id = ?
             LIMIT 1',
            'i', [$userId]
        );
        return $result->fetch_assoc() ?: null;
    }

    // ─── findById ────────────────────────────────────────────────
    public function findById(int $id): ?array
    {
        $result = $this->execute(
            'SELECT d.*, u.name, u.email, u.phone, u.avatar, u.is_active,
                    s.name AS specialization_name
             FROM doctors d
             JOIN users u          ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE d.id = ?
             LIMIT 1',
            'i', [$id]
        );
        return $result->fetch_assoc() ?: null;
    }

    // ─── getAll ──────────────────────────────────────────────────
    // For dropdown lists (book appointment form)
    public function getAll(): array
    {
        $result = $this->execute(
            'SELECT d.id, d.consultation_fee, d.available_days,
                    u.name, s.name AS specialization_name
             FROM doctors d
             JOIN users u          ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE u.is_active = 1
             ORDER BY u.name ASC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── getAllPaginated ──────────────────────────────────────────
    // For admin list — JOIN with users and specializations
    public function getAllPaginated(int $offset): array
    {
        $result = $this->execute(
            'SELECT d.*, u.name, u.email, u.is_active,
                    s.name AS specialization_name
             FROM doctors d
             JOIN users u          ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             ORDER BY u.name ASC
             LIMIT ? OFFSET ?',
            'ii', [ITEMS_PER_PAGE, $offset]
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── countAll ────────────────────────────────────────────────
    public function countAll(): int
    {
        $result = $this->execute('SELECT COUNT(*) AS total FROM doctors');
        return (int) $result->fetch_assoc()['total'];
    }

    // ─── create ──────────────────────────────────────────────────
    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO doctors
                (user_id, specialization_id, bio, consultation_fee, available_days)
             VALUES (?, ?, ?, ?, ?)',
            'iisds',
            [
                $data['user_id'],
                $data['specialization_id'],
                $data['bio']              ?? null,
                $data['consultation_fee'] ?? 0.00,
                $data['available_days']   ?? 'Sun,Mon,Tue,Wed,Thu',
            ]
        );
        return $this->lastInsertId();
    }

    // ─── update ──────────────────────────────────────────────────
    public function update(int $doctorId, array $data): bool
    {
        $result = $this->execute(
            'UPDATE doctors
             SET specialization_id = ?, bio = ?, consultation_fee = ?, available_days = ?
             WHERE id = ?',
            'isdsi',
            [
                $data['specialization_id'],
                $data['bio']              ?? null,
                $data['consultation_fee'] ?? 0.00,
                $data['available_days']   ?? 'Sun,Mon,Tue,Wed,Thu',
                $doctorId,
            ]
        );
        return (bool) $result;
    }

    // ─── getAvailableDays ────────────────────────────────────────
    // Returns array from comma-separated string e.g. ['Sun','Mon','Wed']
    public function getAvailableDays(int $doctorId): array
    {
        $result = $this->execute(
            'SELECT available_days FROM doctors WHERE id = ? LIMIT 1',
            'i', [$doctorId]
        );
        $row = $result->fetch_assoc();
        if (!$row) return [];
        return explode(',', $row['available_days']);
    }
}
