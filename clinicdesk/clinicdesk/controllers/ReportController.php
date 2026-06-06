<?php

/**
 * ReportController – Admin: Generate & Export Appointment Reports
 *
 * Filter by date range (required), doctor, status.
 * Export to CSV using fputcsv() to php://output.
 */
class ReportController
{
    private AppointmentModel $apptModel;
    private DoctorModel      $doctorModel;

    public function __construct()
    {
        $this->apptModel   = new AppointmentModel();
        $this->doctorModel = new DoctorModel();
    }

    // ─── index – show report with filters ────────────────────────
    public function index(): void
    {
        Auth::requireRole('admin');

        $filters    = $this->getFilters();
        $errors     = $this->validateFilters($filters);
        $results    = [];
        $summary    = [];

        if (empty($errors) && !empty($filters['start_date'])) {
            // Use unpaginated query for display — report pages show all results
            $results = $this->apptModel->getAllUnpaginated($filters);
            $summary = $this->buildSummary($results);
        }

        // CSV export — when ?export=csv is in URL
        if (($_GET['export'] ?? '') === 'csv' && empty($errors)) {
            $this->exportCsv($results);
        }

        $doctors       = $this->doctorModel->getAll();
        $appointments  = $results;
        $statusSummary = $summary;
        $pageTitle     = 'Reports – ' . APP_NAME;
        require_once __DIR__ . '/../views/reports/index.php';
    }

    // ─── export – public action for CSV download ──────────────────
    public function export(): void
    {
        Auth::requireRole('admin');

        $filters = $this->getFilters();
        $errors  = $this->validateFilters($filters);

        if (!empty($errors) || empty($filters['start_date'])) {
            setFlash('danger', 'Please select a valid date range.');
            redirect('report', 'index');
        }

        // getAllUnpaginated — no LIMIT so the CSV contains every matching row
        $results = $this->apptModel->getAllUnpaginated($filters);
        $this->exportCsv($results);
    }

    // ─── exportCsv ───────────────────────────────────────────────
    /**
     * Sets Content-Type and Content-Disposition headers,
     * writes header row then data rows with fputcsv() to php://output.
     * Calls exit() after — as specified in PDF.
     */
    private function exportCsv(array $results): void
    {
        $filename = 'appointments_report_' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // BOM for Excel Arabic support
        echo "\xEF\xBB\xBF";

        $output = fopen('php://output', 'w');

        // Header row
        fputcsv($output, [
            'ID', 'Patient Name', 'Doctor Name', 'Specialization',
            'Date', 'Time', 'Status', 'Reason', 'Doctor Notes',
        ]);

        // Data rows
        foreach ($results as $row) {
            fputcsv($output, [
                $row['id'],
                $row['patient_name'],
                $row['doctor_name'],
                $row['specialization_name'],
                $row['appt_date'],
                $row['appt_time'],
                $row['status'],
                $row['reason']       ?? '',
                $row['doctor_notes'] ?? '',
            ]);
        }

        fclose($output);
        exit;
    }

    // ─── getFilters ──────────────────────────────────────────────
    private function getFilters(): array
    {
        return [
            'start_date' => sanitize($_GET['start_date'] ?? ''),
            'end_date'   => sanitize($_GET['end_date']   ?? ''),
            'doctor_id'  => (int) ($_GET['doctor_id']    ?? 0),
            'status'     => sanitize($_GET['status']     ?? ''),
        ];
    }

    // ─── validateFilters ─────────────────────────────────────────
    // start_date and end_date are required; start must be <= end
    private function validateFilters(array $filters): array
    {
        $errors = [];

        if (empty($filters['start_date']) || empty($filters['end_date'])) {
            // No error shown on first load — only when form is submitted
            return $errors;
        }

        if (strtotime($filters['start_date']) > strtotime($filters['end_date'])) {
            $errors[] = 'Start date must be before or equal to end date.';
        }

        return $errors;
    }

    // ─── buildSummary ────────────────────────────────────────────
    private function buildSummary(array $results): array
    {
        $summary = [
            'total'     => count($results),
            'pending'   => 0,
            'confirmed' => 0,
            'completed' => 0,
            'cancelled' => 0,
        ];

        foreach ($results as $row) {
            if (isset($summary[$row['status']])) {
                $summary[$row['status']]++;
            }
        }

        return $summary;
    }
}
