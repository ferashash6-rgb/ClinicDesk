<?php

/**
 * PrescriptionModel – Manages the `prescriptions` Table
 *
 * Prescriptions are One-to-One with appointments.
 * File access is controlled — never served directly.
 */
class PrescriptionModel extends BaseModel
{
    // ─── findByAppointmentId ─────────────────────────────────────
    public function findByAppointmentId(int $apptId): ?array
    {
        $result = $this->execute(
            'SELECT * FROM prescriptions WHERE appointment_id = ? LIMIT 1',
            'i', [$apptId]
        );
        return $result->fetch_assoc() ?: null;
    }

    // ─── findById ────────────────────────────────────────────────
    public function findById(int $id): ?array
    {
        $result = $this->execute(
            'SELECT p.*, a.patient_id, a.doctor_id, a.appt_date
             FROM prescriptions p
             JOIN appointments a ON a.id = p.appointment_id
             WHERE p.id = ?
             LIMIT 1',
            'i', [$id]
        );
        return $result->fetch_assoc() ?: null;
    }

    // ─── create ──────────────────────────────────────────────────
    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO prescriptions
                (appointment_id, diagnosis, medications, notes, file_path)
             VALUES (?, ?, ?, ?, ?)',
            'issss',
            [
                $data['appointment_id'],
                $data['diagnosis'],
                $data['medications'],
                $data['notes']      ?? null,
                $data['file_path']  ?? null,
            ]
        );
        return $this->lastInsertId();
    }

    // ─── update ──────────────────────────────────────────────────
    public function update(int $id, array $data): bool
    {
        $result = $this->execute(
            'UPDATE prescriptions
             SET diagnosis = ?, medications = ?, notes = ?, file_path = ?
             WHERE id = ?',
            'ssssi',
            [
                $data['diagnosis'],
                $data['medications'],
                $data['notes']     ?? null,
                $data['file_path'] ?? null,
                $id,
            ]
        );
        return (bool) $result;
    }

    // ─── getByPatient ────────────────────────────────────────────
    // JOIN appointments to verify ownership — patient sees only their own
    public function getByPatient(int $patientId): array
    {
        $result = $this->execute(
            'SELECT p.*, a.appt_date, a.appt_time,
                    du.name AS doctor_name,
                    s.name  AS specialization_name
             FROM prescriptions p
             JOIN appointments    a  ON a.id  = p.appointment_id
             JOIN doctors         d  ON d.id  = a.doctor_id
             JOIN users           du ON du.id = d.user_id
             JOIN specializations s  ON s.id  = d.specialization_id
             WHERE a.patient_id = ?
             ORDER BY p.created_at DESC',
            'i', [$patientId]
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ─── countByPatient ──────────────────────────────────────────
    public function countByPatient(int $patientId): int
    {
        $result = $this->execute(
            'SELECT COUNT(*) AS total
             FROM prescriptions p
             JOIN appointments a ON a.id = p.appointment_id
             WHERE a.patient_id = ?',
            'i', [$patientId]
        );
        return (int) $result->fetch_assoc()['total'];
    }

    // ─── isOwnedByPatient ────────────────────────────────────────
    // Ownership check before allowing download
    public function isOwnedByPatient(int $prescId, int $patientId): bool
    {
        $result = $this->execute(
            'SELECT p.id
             FROM prescriptions p
             JOIN appointments a ON a.id = p.appointment_id
             WHERE p.id = ? AND a.patient_id = ?
             LIMIT 1',
            'ii', [$prescId, $patientId]
        );
        return $result->num_rows > 0;
    }

    // ─── isOwnedByDoctor ─────────────────────────────────────────
    public function isOwnedByDoctor(int $prescId, int $doctorId): bool
    {
        $result = $this->execute(
            'SELECT p.id
             FROM prescriptions p
             JOIN appointments a ON a.id = p.appointment_id
             WHERE p.id = ? AND a.doctor_id = ?
             LIMIT 1',
            'ii', [$prescId, $doctorId]
        );
        return $result->num_rows > 0;
    }
}
