<?php

/**
 * AppointmentModel – Manages the `appointments` Table
 *
 * Key design: dynamic WHERE clause built with $conditions[] array.
 * This avoids if/else query switching and keeps SQL clean.
 */
class AppointmentModel extends BaseModel
{
    // ─── book ────────────────────────────────────────────────────
    // Returns false if UNIQUE constraint fails (double-booking)
    public function book(array $data): bool
    {
        try {
            $result = $this->execute(
                'INSERT INTO appointments
                    (patient_id, doctor_id, appt_date, appt_time, reason)
                 VALUES (?, ?, ?, ?, ?)',
                'iisss',
                [
                    $data['patient_id'],
                    $data['doctor_id'],
                    $data['appt_date'],
                    $data['appt_time'],
                    $data['reason'] ?? null,
                ]
            );
            return (bool) $result;
        } catch (RuntimeException) {
            // UNIQUE constraint violation — slot already taken
            return false;
        }
    }

    // ─── hasConflict ─────────────────────────────────────────────
    // SELECT before booking to show a friendly error message
    public function hasConflict(int $doctorId, string $date, string $time): bool
    {
        $result = $this->execute(
            'SELECT id FROM appointments
             WHERE doctor_id = ? AND appt_date = ? AND appt_time = ?
               AND status != "cancelled"
             LIMIT 1',
            'iss', [$doctorId, $date, $time]
        );
        return $result->num_rows > 0;
    }

    // ─── findById ────────────────────────────────────────────────
    // Includes patient and doctor info via JOIN
    public function findById(int $id): ?array
    {
        $result = $this->execute(
            'SELECT a.*,
                    p.name  AS patient_name,  p.email AS patient_email,
                    p.phone AS patient_phone,
                    du.name AS doctor_name,
                    s.name  AS specialization_name,
                    d.consultation_fee
             FROM appointments a
             JOIN users       p  ON p.id  = a.patient_id
             JOIN doctors     d  ON d.id  = a.doctor_id
             JOIN users       du ON du.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE a.id = ?
             LIMIT 1',
            'i', [$id]
        );
        return $result->fetch_assoc() ?: null;
    }

    // ─── getByPatient ────────────────────────────────────────────
    public function getByPatient(int $patientId, int $offset, array $filters = []): array
    {
        [$where, $types, $params] = $this->buildFilters($filters);

        // Always filter by this patient
        $where[]  = 'a.patient_id = ?';
        $types   .= 'i';
        $params[] = $patientId;

        $sql = $this->buildSelectSQL($where);
        $sql .= ' LIMIT ? OFFSET ?';
        $types   .= 'ii';
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        $result = $this->execute($sql, $types, $params);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── getByDoctor ─────────────────────────────────────────────
    public function getByDoctor(int $doctorId, int $offset, array $filters = []): array
    {
        [$where, $types, $params] = $this->buildFilters($filters);

        $where[]  = 'a.doctor_id = ?';
        $types   .= 'i';
        $params[] = $doctorId;

        $sql = $this->buildSelectSQL($where);
        $sql .= ' LIMIT ? OFFSET ?';
        $types   .= 'ii';
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        $result = $this->execute($sql, $types, $params);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── getAll ──────────────────────────────────────────────────
    // Admin only — all appointments with filters, paginated
    public function getAll(int $offset, array $filters = []): array
    {
        [$where, $types, $params] = $this->buildFilters($filters);

        $sql = $this->buildSelectSQL($where);
        $sql .= ' LIMIT ? OFFSET ?';
        $types   .= 'ii';
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        $result = $this->execute($sql, $types, $params);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── getAllUnpaginated ────────────────────────────────────────
    /**
     * Returns ALL matching appointments without a LIMIT — for CSV export only.
     * Never call this for listing pages; use getAll() with pagination instead.
     */
    public function getAllUnpaginated(array $filters = []): array
    {
        [$where, $types, $params] = $this->buildFilters($filters);

        $sql    = $this->buildSelectSQL($where);
        $result = $this->execute($sql, $types, $params);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── countFiltered ───────────────────────────────────────────
    // Used by Paginator — scope: 'patient', 'doctor', 'all'
    public function countFiltered(string $scope, int $scopeId, array $filters = []): int
    {
        [$where, $types, $params] = $this->buildFilters($filters);

        if ($scope === 'patient') {
            $where[]  = 'a.patient_id = ?';
            $types   .= 'i';
            $params[] = $scopeId;
        } elseif ($scope === 'doctor') {
            $where[]  = 'a.doctor_id = ?';
            $types   .= 'i';
            $params[] = $scopeId;
        }

        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $sql = 'SELECT COUNT(*) AS total
                FROM appointments a
                JOIN users       p  ON p.id  = a.patient_id
                JOIN doctors     d  ON d.id  = a.doctor_id
                JOIN users       du ON du.id = d.user_id
                JOIN specializations s ON s.id = d.specialization_id
                ' . $whereClause;

        $result = $this->execute($sql, $types, $params);
        return (int) $result->fetch_assoc()['total'];
    }

    // ─── updateStatus ────────────────────────────────────────────
    public function updateStatus(int $id, string $status, string $notes = ''): bool
    {
        $result = $this->execute(
            'UPDATE appointments SET status = ?, doctor_notes = ? WHERE id = ?',
            'ssi', [$status, $notes, $id]
        );
        return (bool) $result;
    }

    // ─── getTodayByDoctor ────────────────────────────────────────
    public function getTodayByDoctor(int $doctorId): array
    {
        $result = $this->execute(
            'SELECT a.*, p.name AS patient_name, p.phone AS patient_phone
             FROM appointments a
             JOIN users p ON p.id = a.patient_id
             WHERE a.doctor_id = ? AND a.appt_date = CURDATE()
             ORDER BY a.appt_time ASC',
            'i', [$doctorId]
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── getUpcomingByDoctor ─────────────────────────────────────
    public function getUpcomingByDoctor(int $doctorId, int $limit = 5): array
    {
        $result = $this->execute(
            'SELECT a.*, p.name AS patient_name
             FROM appointments a
             JOIN users p ON p.id = a.patient_id
             WHERE a.doctor_id = ?
               AND a.appt_date >= CURDATE()
               AND a.status IN ("pending","confirmed")
             ORDER BY a.appt_date ASC, a.appt_time ASC
             LIMIT ?',
            'ii', [$doctorId, $limit]
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── getActiveByPatient ──────────────────────────────────────
    public function getActiveByPatient(int $patientId): array
    {
        $result = $this->execute(
            'SELECT a.*, du.name AS doctor_name, s.name AS specialization_name
             FROM appointments a
             JOIN doctors d       ON d.id  = a.doctor_id
             JOIN users   du      ON du.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE a.patient_id = ?
               AND a.status IN ("pending","confirmed")
             ORDER BY a.appt_date ASC',
            'i', [$patientId]
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── getNextByPatient ────────────────────────────────────────
    public function getNextByPatient(int $patientId): ?array
    {
        $result = $this->execute(
            'SELECT a.*, du.name AS doctor_name, s.name AS specialization_name
             FROM appointments a
             JOIN doctors d       ON d.id  = a.doctor_id
             JOIN users   du      ON du.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE a.patient_id = ?
               AND a.appt_date >= CURDATE()
               AND a.status IN ("pending","confirmed")
             ORDER BY a.appt_date ASC, a.appt_time ASC
             LIMIT 1',
            'i', [$patientId]
        );
        return $result->fetch_assoc() ?: null;
    }

    // ─── countToday ──────────────────────────────────────────────
    public function countToday(): int
    {
        $result = $this->execute(
            'SELECT COUNT(*) AS total FROM appointments WHERE appt_date = CURDATE()'
        );
        return (int) $result->fetch_assoc()['total'];
    }

    // ─── countThisWeekByStatus ───────────────────────────────────
    // SELECT status, COUNT(*) — admin dashboard weekly stats
    public function countThisWeekByStatus(): array
    {
        $result = $this->execute(
            'SELECT status, COUNT(*) AS total
             FROM appointments
             WHERE WEEK(appt_date) = WEEK(NOW())
             GROUP BY status'
        );
        $counts = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }
        return $counts;
    }

    // ─── countThisMonthByDoctor ──────────────────────────────────
    public function countThisMonthByDoctor(int $doctorId): int
    {
        $result = $this->execute(
            'SELECT COUNT(*) AS total FROM appointments
             WHERE doctor_id = ? AND MONTH(appt_date) = MONTH(NOW())',
            'i', [$doctorId]
        );
        return (int) $result->fetch_assoc()['total'];
    }

    // ─── getRecentForAdmin ───────────────────────────────────────
    // Last 5 appointments for admin dashboard table
    public function getRecentForAdmin(int $limit = 5): array
    {
        $result = $this->execute(
            'SELECT a.*, p.name AS patient_name, du.name AS doctor_name
             FROM appointments a
             JOIN users   p  ON p.id  = a.patient_id
             JOIN doctors d  ON d.id  = a.doctor_id
             JOIN users   du ON du.id = d.user_id
             ORDER BY a.created_at DESC
             LIMIT ?',
            'i', [$limit]
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── belongsToPatient ────────────────────────────────────────
    public function belongsToPatient(int $apptId, int $patientId): bool
    {
        $result = $this->execute(
            'SELECT id FROM appointments WHERE id = ? AND patient_id = ? LIMIT 1',
            'ii', [$apptId, $patientId]
        );
        return $result->num_rows > 0;
    }

    // ─── belongsToDoctor ─────────────────────────────────────────
    public function belongsToDoctor(int $apptId, int $doctorId): bool
    {
        $result = $this->execute(
            'SELECT id FROM appointments WHERE id = ? AND doctor_id = ? LIMIT 1',
            'ii', [$apptId, $doctorId]
        );
        return $result->num_rows > 0;
    }

    // ═══════════════════════════════════════════════════════════════
    // PRIVATE HELPERS
    // ═══════════════════════════════════════════════════════════════

    // ─── buildFilters ────────────────────────────────────────────
    /**
     * Builds WHERE conditions from filter array.
     * Pattern from PDF: push conditions and params to arrays, join at end.
     * Supports: status, doctor_id, start_date, end_date, patient_name
     */
    private function buildFilters(array $filters): array
    {
        $conditions = [];
        $types      = '';
        $params     = [];

        if (!empty($filters['status'])) {
            $conditions[] = 'a.status = ?';
            $types       .= 's';
            $params[]     = $filters['status'];
        }

        if (!empty($filters['doctor_id'])) {
            $conditions[] = 'a.doctor_id = ?';
            $types       .= 'i';
            $params[]     = (int) $filters['doctor_id'];
        }

        if (!empty($filters['start_date'])) {
            $conditions[] = 'a.appt_date >= ?';
            $types       .= 's';
            $params[]     = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $conditions[] = 'a.appt_date <= ?';
            $types       .= 's';
            $params[]     = $filters['end_date'];
        }

        if (!empty($filters['patient_name'])) {
            $conditions[] = 'p.name LIKE ?';
            $types       .= 's';
            $params[]     = '%' . $filters['patient_name'] . '%';
        }

        return [$conditions, $types, $params];
    }

    // ─── buildSelectSQL ──────────────────────────────────────────
    private function buildSelectSQL(array $conditions): string
    {
        $whereClause = $conditions
            ? 'WHERE ' . implode(' AND ', $conditions)
            : '';

        return 'SELECT a.*,
                       p.name  AS patient_name,
                       du.name AS doctor_name,
                       s.name  AS specialization_name,
                       d.consultation_fee
                FROM appointments a
                JOIN users       p  ON p.id  = a.patient_id
                JOIN doctors     d  ON d.id  = a.doctor_id
                JOIN users       du ON du.id = d.user_id
                JOIN specializations s ON s.id = d.specialization_id
                ' . $whereClause . '
                ORDER BY a.appt_date DESC, a.appt_time DESC';
    }
}
