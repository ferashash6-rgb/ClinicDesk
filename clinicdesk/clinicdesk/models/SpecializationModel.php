<?php

/**
 * SpecializationModel – Manages the `specializations` Table
 */
class SpecializationModel extends BaseModel
{
    // ─── getAll ──────────────────────────────────────────────────
    public function getAll(): array
    {
        $result = $this->execute(
            'SELECT * FROM specializations ORDER BY name ASC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── findById ────────────────────────────────────────────────
    public function findById(int $id): ?array
    {
        $result = $this->execute(
            'SELECT * FROM specializations WHERE id = ? LIMIT 1',
            'i', [$id]
        );
        return $result->fetch_assoc() ?: null;
    }

    // ─── create ──────────────────────────────────────────────────
    public function create(string $name): int
    {
        $this->execute(
            'INSERT INTO specializations (name) VALUES (?)',
            's', [trim($name)]
        );
        return $this->lastInsertId();
    }

    // ─── update ──────────────────────────────────────────────────
    public function update(int $id, string $name): bool
    {
        $result = $this->execute(
            'UPDATE specializations SET name = ? WHERE id = ?',
            'si', [trim($name), $id]
        );
        return (bool) $result;
    }

    // ─── delete ──────────────────────────────────────────────────
    public function delete(int $id): bool
    {
        $result = $this->execute(
            'DELETE FROM specializations WHERE id = ?',
            'i', [$id]
        );
        return (bool) $result;
    }

    // ─── isSafeToDelete ──────────────────────────────────────────
    // Returns false if any doctor uses this specialization
    public function isSafeToDelete(int $id): bool
    {
        $result = $this->execute(
            'SELECT COUNT(*) AS total FROM doctors WHERE specialization_id = ?',
            'i', [$id]
        );
        return (int) $result->fetch_assoc()['total'] === 0;
    }

    // ─── nameExists ──────────────────────────────────────────────
    public function nameExists(string $name, int $excludeId = 0): bool
    {
        $result = $this->execute(
            'SELECT id FROM specializations WHERE name = ? AND id != ? LIMIT 1',
            'si', [$name, $excludeId]
        );
        return $result->num_rows > 0;
    }
}
