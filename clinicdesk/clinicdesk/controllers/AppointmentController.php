<?php

/**
 * AppointmentController – All Roles: Book / View / Update Appointments
 *
 * Three roles interact differently:
 * Patient: book, view own, cancel (pending only)
 * Doctor:  view own, confirm/complete/cancel, add notes
 * Admin:   view all, update any status
 */
class AppointmentController
{
    private AppointmentModel $apptModel;
    private DoctorModel      $doctorModel;

    public function __construct()
    {
        $this->apptModel   = new AppointmentModel();
        $this->doctorModel = new DoctorModel();
    }

    // ─── index – role-aware list ─────────────────────────────────
    public function index(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $filters = [
            'status'       => sanitize($_GET['status']       ?? ''),
            'doctor_id'    => (int) ($_GET['doctor_id']      ?? 0),
            'start_date'   => sanitize($_GET['start_date']   ?? ''),
            'end_date'     => sanitize($_GET['end_date']      ?? ''),
            'patient_name' => sanitize($_GET['patient_name'] ?? ''),
        ];

        $page = max(1, (int) ($_GET['p'] ?? 1));
        $role = Auth::role();

        if ($role === 'admin') {
            $total     = $this->apptModel->countFiltered('all', 0, $filters);
            $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
            $appts     = $this->apptModel->getAll($paginator->offset(), $filters);
            $doctors   = $this->doctorModel->getAll(); // for filter dropdown
        } elseif ($role === 'doctor') {
            $doctor    = (new DoctorModel())->findByUserId(Auth::id());
            $total     = $this->apptModel->countFiltered('doctor', $doctor['id'], $filters);
            $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
            $appts     = $this->apptModel->getByDoctor($doctor['id'], $paginator->offset(), $filters);
            $doctors   = [];
        } else {
            $total     = $this->apptModel->countFiltered('patient', Auth::id(), $filters);
            $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
            $appts     = $this->apptModel->getByPatient(Auth::id(), $paginator->offset(), $filters);
            $doctors   = [];
        }

        $pageTitle = 'Appointments – ' . APP_NAME;
        require_once __DIR__ . '/../views/appointments/index.php';
    }

    // ─── book – patient: show booking form ───────────────────────
    public function book(): void
    {
        Auth::requireRole('patient');

        $doctors   = $this->doctorModel->getAll();
        $pageTitle = 'Book Appointment – ' . APP_NAME;
        require_once __DIR__ . '/../views/appointments/book.php';
    }

    // ─── store – patient: process booking ────────────────────────
    public function store(): void
    {
        Auth::requireRole('patient');
        csrfCheck();

        $doctorId = (int) ($_POST['doctor_id']  ?? 0);
        $date     = sanitize($_POST['appt_date'] ?? '');
        $time     = sanitize($_POST['appt_time'] ?? '');
        $reason   = sanitize($_POST['reason']    ?? '');

        // Date must not be in the past
        if (empty($date) || strtotime($date) < strtotime('today')) {
            setFlash('danger', 'Appointment date cannot be in the past.');
            redirect('appointment', 'book');
        }

        // Validate day-of-week against doctor's available_days
        $doctor = $this->doctorModel->findById($doctorId);
        if (!$doctor) {
            setFlash('danger', 'Invalid doctor selected.');
            redirect('appointment', 'book');
        }

        $dayName       = date('D', strtotime($date)); // e.g. "Mon"
        $availableDays = explode(',', $doctor['available_days']);
        if (!in_array($dayName, $availableDays, true)) {
            setFlash('danger', "Dr. {$doctor['name']} is not available on {$dayName}. Available days: {$doctor['available_days']}.");
            redirect('appointment', 'book');
        }

        // Conflict check — friendly message before hitting DB UNIQUE constraint
        if ($this->apptModel->hasConflict($doctorId, $date, $time)) {
            setFlash('warning', 'This slot is already booked. Please choose another time.');
            redirect('appointment', 'book');
        }

        $booked = $this->apptModel->book([
            'patient_id' => Auth::id(),
            'doctor_id'  => $doctorId,
            'appt_date'  => $date,
            'appt_time'  => $time,
            'reason'     => $reason,
        ]);

        if (!$booked) {
            setFlash('warning', 'This slot was just taken. Please choose another time.');
            redirect('appointment', 'book');
        }

        setFlash('success', 'Appointment booked successfully! Awaiting confirmation.');
        redirect('appointment', 'index');
    }

    // ─── view – detail page ──────────────────────────────────────
    public function view(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $id   = (int) ($_GET['id'] ?? 0);
        $appt = $this->apptModel->findById($id);

        if (!$appt) {
            setFlash('danger', 'Appointment not found.');
            redirect('appointment', 'index');
        }

        // Ownership check per role
        $this->assertAccess($appt);

        $prescriptionModel = new PrescriptionModel();
        $prescription      = $prescriptionModel->findByAppointmentId($id);

        $pageTitle = 'Appointment Details – ' . APP_NAME;
        require_once __DIR__ . '/../views/appointments/view.php';
    }

    // ─── updateStatus – doctor + admin ───────────────────────────
    public function updateStatus(): void
    {
        Auth::requireRole('admin', 'doctor');
        csrfCheck();

        $id     = (int) ($_POST['appt_id'] ?? 0);
        $status = sanitize($_POST['status'] ?? '');
        $notes  = sanitize($_POST['doctor_notes'] ?? '');

        $appt = $this->apptModel->findById($id);
        if (!$appt) {
            setFlash('danger', 'Appointment not found.');
            redirect('appointment', 'index');
        }

        // Doctor: verify ownership
        if (Auth::role() === 'doctor') {
            $doctor = (new DoctorModel())->findByUserId(Auth::id());
            if (!$this->apptModel->belongsToDoctor($id, $doctor['id'])) {
                setFlash('danger', 'Unauthorized.');
                redirect('appointment', 'index');
            }
        }

        $allowed = ['pending', 'confirmed', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            setFlash('danger', 'Invalid status.');
            redirect('appointment', 'index');
        }

        $this->apptModel->updateStatus($id, $status, $notes);
        setFlash('success', 'Appointment status updated.');
        redirect('appointment', 'view', ['id' => $id]);
    }

    // ─── cancel – patient cancels pending appointment ─────────────
    public function cancel(): void
    {
        Auth::requireRole('patient');
        csrfCheck();

        $id   = (int) ($_POST['appt_id'] ?? 0);
        $appt = $this->apptModel->findById($id);

        if (!$appt || !$this->apptModel->belongsToPatient($id, Auth::id())) {
            setFlash('danger', 'Unauthorized.');
            redirect('appointment', 'index');
        }

        // Patient can only cancel pending appointments
        if ($appt['status'] !== 'pending') {
            setFlash('warning', 'Only pending appointments can be cancelled.');
            redirect('appointment', 'index');
        }

        $this->apptModel->updateStatus($id, 'cancelled');
        setFlash('success', 'Appointment cancelled.');
        redirect('appointment', 'index');
    }

    // ─── assertAccess ────────────────────────────────────────────
    // Ownership check — ensures user can only see their own appointments
    private function assertAccess(array $appt): void
    {
        $role = Auth::role();

        if ($role === 'patient' && (int)$appt['patient_id'] !== Auth::id()) {
            http_response_code(403);
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }

        if ($role === 'doctor') {
            $doctor = (new DoctorModel())->findByUserId(Auth::id());
            if (!$doctor || (int)$appt['doctor_id'] !== (int)$doctor['id']) {
                http_response_code(403);
                require_once __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }
    }
}
