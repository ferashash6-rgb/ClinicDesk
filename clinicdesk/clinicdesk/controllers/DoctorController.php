<?php

/**
 * DoctorController – Admin+Doctor: Manage Doctor Records
 *
 * Admin: list all, edit any doctor's record, upload photo.
 * Doctor: view and edit own profile only.
 */
class DoctorController
{
    private DoctorModel         $doctorModel;
    private SpecializationModel $specModel;
    private UserModel           $userModel;

    public function __construct()
    {
        $this->doctorModel = new DoctorModel();
        $this->specModel   = new SpecializationModel();
        $this->userModel   = new UserModel();
    }

    // ─── index – admin list ──────────────────────────────────────
    public function index(): void
    {
        Auth::requireRole('admin');

        $page      = max(1, (int) ($_GET['p'] ?? 1));
        $total     = $this->doctorModel->countAll();
        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
        $doctors   = $this->doctorModel->getAllPaginated($paginator->offset());

        $pageTitle = 'Manage Doctors – ' . APP_NAME;
        require_once __DIR__ . '/../views/doctors/index.php';
    }

    // ─── edit – admin edits doctor record ────────────────────────
    public function edit(): void
    {
        Auth::requireRole('admin');

        $id     = (int) ($_GET['id'] ?? 0);
        $doctor = $this->doctorModel->findById($id);

        if (!$doctor) {
            setFlash('danger', 'Doctor not found.');
            redirect('doctor', 'index');
        }

        $specializations = $this->specModel->getAll();
        $pageTitle       = 'Edit Doctor – ' . APP_NAME;
        require_once __DIR__ . '/../views/doctors/edit.php';
    }

    // ─── update – admin saves doctor record ──────────────────────
    public function update(): void
    {
        Auth::requireRole('admin');
        csrfCheck();

        $id  = (int) ($_POST['doctor_id'] ?? 0);
        $doc = $this->doctorModel->findById($id);

        if (!$doc) {
            setFlash('danger', 'Doctor not found.');
            redirect('doctor', 'index');
        }

        // available_days: checkboxes array → implode to comma-separated string
        $days = isset($_POST['available_days']) && is_array($_POST['available_days'])
            ? implode(',', array_map('sanitize', $_POST['available_days']))
            : '';

        // Handle doctor photo upload (JPEG/PNG, max 1MB)
        $photoName = $doc['avatar'];
        if (!empty($_FILES['doctor_photo']['name'])) {
            $uploaded = $this->handlePhotoUpload($_FILES['doctor_photo'], $id);
            if (!$uploaded) {
                setFlash('danger', 'Invalid photo. JPEG/PNG only, max 1MB.');
                redirect('doctor', 'edit', ['id' => $id]);
            }
            $photoName = $uploaded;
            // Also update avatar in users table
            $this->userModel->update($doc['user_id'], [
                'name'   => $doc['name'],
                'phone'  => $doc['phone'],
                'avatar' => $photoName,
            ]);
        }

        $this->doctorModel->update($id, [
            'specialization_id' => (int) ($_POST['specialization_id'] ?? 0),
            'bio'               => sanitize($_POST['bio'] ?? ''),
            'consultation_fee'  => (float) ($_POST['consultation_fee'] ?? 0),
            'available_days'    => $days,
        ]);

        setFlash('success', 'Doctor profile updated.');
        redirect('doctor', 'index');
    }

    // ─── profile – doctor views own record ───────────────────────
    public function profile(): void
    {
        Auth::requireRole('doctor');

        $doctor          = $this->doctorModel->findByUserId(Auth::id());
        $specializations = $this->specModel->getAll();
        $pageTitle       = 'My Profile – ' . APP_NAME;
        require_once __DIR__ . '/../views/doctors/profile.php';
    }

    // ─── updateProfile – doctor saves own record ─────────────────
    public function updateProfile(): void
    {
        Auth::requireRole('doctor');
        csrfCheck();

        $doctor = $this->doctorModel->findByUserId(Auth::id());

        $days = isset($_POST['available_days']) && is_array($_POST['available_days'])
            ? implode(',', array_map('sanitize', $_POST['available_days']))
            : '';

        $this->doctorModel->update($doctor['id'], [
            'specialization_id' => (int) ($_POST['specialization_id'] ?? 0),
            'bio'               => sanitize($_POST['bio'] ?? ''),
            'consultation_fee'  => (float) ($_POST['consultation_fee'] ?? 0),
            'available_days'    => $days,
        ]);

        setFlash('success', 'Profile updated.');
        redirect('doctor', 'profile');
    }

    // ─── handlePhotoUpload ───────────────────────────────────────
    private function handlePhotoUpload(array $file, int $doctorId): string|false
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;
        if ($file['size'] > MAX_AVATAR_SIZE)  return false;

        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) return false;

        if (!in_array($imageInfo[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) return false;

        $ext      = $imageInfo[2] === IMAGETYPE_JPEG ? 'jpg' : 'png';
        $fileName = 'doctor_' . $doctorId . '_' . time() . '.' . $ext;
        $dest     = UPLOAD_DOCTOR_PHOTOS . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $dest)) return false;

        return $fileName;
    }
}
