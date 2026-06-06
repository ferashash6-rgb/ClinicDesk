<?php

/**
 * PrescriptionController – Doctor: Add; Patient: View & Download
 *
 * File access is strictly controlled:
 * - prescriptions/ folder blocked via .htaccess
 * - Downloads go through ownership-checked PHP action only
 */
class PrescriptionController
{
    private PrescriptionModel $prescModel;
    private AppointmentModel  $apptModel;

    public function __construct()
    {
        $this->prescModel = new PrescriptionModel();
        $this->apptModel  = new AppointmentModel();
    }

    // ─── index – patient: my prescriptions ───────────────────────
    public function index(): void
    {
        Auth::requireRole('patient');

        $prescriptions = $this->prescModel->getByPatient(Auth::id());
        $pageTitle     = 'My Prescriptions – ' . APP_NAME;
        require_once __DIR__ . '/../views/prescriptions/index.php';
    }

    // ─── add – doctor: show form ──────────────────────────────────
    public function add(): void
    {
        Auth::requireRole('doctor');

        $apptId = (int) ($_GET['appt_id'] ?? 0);
        $appt   = $this->apptModel->findById($apptId);

        if (!$appt) {
            setFlash('danger', 'Appointment not found.');
            redirect('appointment', 'index');
        }

        // Must belong to this doctor
        $doctor = (new DoctorModel())->findByUserId(Auth::id());
        if (!$doctor || !$this->apptModel->belongsToDoctor($apptId, $doctor['id'])) {
            setFlash('danger', 'Unauthorized.');
            redirect('appointment', 'index');
        }

        // Must be completed
        if ($appt['status'] !== 'completed') {
            setFlash('warning', 'Prescriptions can only be added to completed appointments.');
            redirect('appointment', 'index');
        }

        // No prescription yet
        if ($this->prescModel->findByAppointmentId($apptId)) {
            setFlash('warning', 'A prescription already exists for this appointment.');
            redirect('appointment', 'view', ['id' => $apptId]);
        }

        $pageTitle = 'Add Prescription – ' . APP_NAME;
        require_once __DIR__ . '/../views/prescriptions/add.php';
    }

    // ─── store – doctor: save prescription ───────────────────────
    public function store(): void
    {
        Auth::requireRole('doctor');
        csrfCheck();

        $apptId      = (int) ($_POST['appt_id']    ?? 0);
        $diagnosis   = sanitize($_POST['diagnosis']   ?? '');
        $medications = sanitize($_POST['medications'] ?? '');
        $notes       = sanitize($_POST['notes']       ?? '');

        if (empty($diagnosis) || empty($medications)) {
            setFlash('danger', 'Diagnosis and medications are required.');
            redirect('prescription', 'add', ['appt_id' => $apptId]);
        }

        $appt   = $this->apptModel->findById($apptId);
        $doctor = (new DoctorModel())->findByUserId(Auth::id());

        if (!$appt || !$doctor || !$this->apptModel->belongsToDoctor($apptId, $doctor['id'])) {
            setFlash('danger', 'Unauthorized.');
            redirect('appointment', 'index');
        }

        // Handle optional PDF upload
        $filePath = null;
        if (!empty($_FILES['prescription_file']['name'])) {
            $filePath = $this->handlePdfUpload($_FILES['prescription_file'], $apptId);
            if ($filePath === false) {
                setFlash('danger', 'Invalid file. PDF only, max 3MB.');
                redirect('prescription', 'add', ['appt_id' => $apptId]);
            }
        }

        $this->prescModel->create([
            'appointment_id' => $apptId,
            'diagnosis'      => $diagnosis,
            'medications'    => $medications,
            'notes'          => $notes,
            'file_path'      => $filePath,
        ]);

        setFlash('success', 'Prescription added successfully.');
        redirect('appointment', 'view', ['id' => $apptId]);
    }

    // ─── download – secure file serving ──────────────────────────
    /**
     * Reads appointment ID from $_GET['id'].
     * Verifies ownership before streaming the file.
     * Never exposes the real file path in the URL.
     */
    public function download(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $id   = (int) ($_GET['id'] ?? 0);
        $presc = $this->prescModel->findById($id);

        if (!$presc) {
            setFlash('danger', 'Prescription not found.');
            redirect('prescription', 'index');
        }

        // Ownership check per role
        $role = Auth::role();
        if ($role === 'patient' && !$this->prescModel->isOwnedByPatient($id, Auth::id())) {
            http_response_code(403);
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }
        if ($role === 'doctor') {
            // Resolve doctors.id from session user_id — appointments use doctors.id, not users.id
            $doctor = (new DoctorModel())->findByUserId(Auth::id());
            if (!$doctor || !$this->prescModel->isOwnedByDoctor($id, (int) $doctor['id'])) {
                http_response_code(403);
                require_once __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }
        // Admin: always allowed

        if (empty($presc['file_path'])) {
            setFlash('warning', 'No file attached to this prescription.');
            redirect('prescription', 'index');
        }

        $fullPath = UPLOAD_PRESCRIPTIONS . $presc['file_path'];

        if (!file_exists($fullPath)) {
            setFlash('danger', 'File not found on server. Contact administrator.');
            redirect('prescription', 'index');
        }

        // Stream file — never a direct URL
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription_' . $id . '.pdf"');
        header('Content-Length: ' . filesize($fullPath));
        header('Cache-Control: private, no-cache');
        readfile($fullPath);
        exit;
    }

    // ─── handlePdfUpload ─────────────────────────────────────────
    /**
     * finfo_file() MIME check as required by PDF spec.
     * Extension check alone is not reliable — attacker can rename any file.
     */
    private function handlePdfUpload(array $file, int $apptId): string|false
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;
        if ($file['size'] > MAX_PDF_SIZE)     return false;

        // finfo_file() checks actual file content — not just the extension
        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if ($mimeType !== 'application/pdf') return false;

        // Safe filename: prescription_{apptId}_{timestamp}.pdf
        $fileName = 'prescription_' . $apptId . '_' . time() . '.pdf';
        $dest     = UPLOAD_PRESCRIPTIONS . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $dest)) return false;

        return $fileName;
    }
}
