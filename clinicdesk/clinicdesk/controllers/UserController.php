<?php

/**
 * UserController – Admin: Full User CRUD
 * All actions require admin role.
 */
class UserController
{
    private UserModel           $userModel;
    private DoctorModel         $doctorModel;
    private SpecializationModel $specModel;

    public function __construct()
    {
        $this->userModel  = new UserModel();
        $this->doctorModel = new DoctorModel();
        $this->specModel  = new SpecializationModel();
    }

    // ─── index – paginated list ──────────────────────────────────
    public function index(): void
    {
        Auth::requireRole('admin');

        $role      = sanitize($_GET['role']   ?? '');
        $search    = sanitize($_GET['search'] ?? '');
        $page      = max(1, (int) ($_GET['p'] ?? 1));

        if ($search !== '') {
            $users     = $this->userModel->search($search, $role);
            $paginator = new Paginator(count($users), ITEMS_PER_PAGE, $page);
            $users     = array_slice($users, $paginator->offset(), ITEMS_PER_PAGE);
        } else {
            $total     = $this->userModel->countAll($role);
            $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
            $users     = $this->userModel->getAllPaginated($paginator->offset(), $role);
        }

        $pageTitle = 'Manage Users – ' . APP_NAME;
        require_once __DIR__ . '/../views/users/index.php';
    }

    // ─── create – show form ──────────────────────────────────────
    public function create(): void
    {
        Auth::requireRole('admin');

        $specializations = $this->specModel->getAll();
        $pageTitle       = 'Create User – ' . APP_NAME;
        require_once __DIR__ . '/../views/users/create.php';
    }

    // ─── store – handle POST ─────────────────────────────────────
    public function store(): void
    {
        Auth::requireRole('admin');
        csrfCheck();

        $name  = sanitize($_POST['name']  ?? '');
        $email = filter_var(sanitize($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $role  = sanitize($_POST['role']  ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $pass  = $_POST['password'] ?? '';

        // Validation
        if (empty($name) || empty($email) || empty($pass) ||
            !in_array($role, ['admin', 'doctor', 'patient'], true)) {
            setFlash('danger', 'All fields are required.');
            redirect('user', 'create');
        }

        if ($this->userModel->emailExists($email)) {
            setFlash('danger', 'This email is already in use.');
            redirect('user', 'create');
        }

        if (strlen($pass) < 8) {
            setFlash('danger', 'Password must be at least 8 characters.');
            redirect('user', 'create');
        }

        // Create user
        $userId = $this->userModel->create([
            'name'     => $name,
            'email'    => $email,
            'password' => password_hash($pass, PASSWORD_BCRYPT),
            'role'     => $role,
            'phone'    => $phone,
        ]);

        // If doctor — also create doctors record in same form submission
        if ($role === 'doctor') {
            $days = isset($_POST['available_days']) && is_array($_POST['available_days'])
                ? implode(',', array_map('sanitize', $_POST['available_days']))
                : 'Sun,Mon,Tue,Wed,Thu';

            $this->doctorModel->create([
                'user_id'           => $userId,
                'specialization_id' => (int) ($_POST['specialization_id'] ?? 0),
                'bio'               => sanitize($_POST['bio'] ?? ''),
                'consultation_fee'  => (float) ($_POST['consultation_fee'] ?? 0),
                'available_days'    => $days,
            ]);
        }

        setFlash('success', "User \"{$name}\" created successfully.");
        redirect('user', 'index');
    }

    // ─── edit – show form ────────────────────────────────────────
    public function edit(): void
    {
        Auth::requireRole('admin');

        $id   = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->findById($id);

        if (!$user) {
            setFlash('danger', 'User not found.');
            redirect('user', 'index');
        }

        $pageTitle = 'Edit User – ' . APP_NAME;
        require_once __DIR__ . '/../views/users/edit.php';
    }

    // ─── update – handle POST ────────────────────────────────────
    public function update(): void
    {
        Auth::requireRole('admin');
        csrfCheck();

        $id    = (int) ($_POST['user_id'] ?? 0);
        $name  = sanitize($_POST['name']  ?? '');
        $phone = sanitize($_POST['phone'] ?? '');

        $user = $this->userModel->findById($id);
        if (!$user) {
            setFlash('danger', 'User not found.');
            redirect('user', 'index');
        }

        // Handle avatar upload
        $avatarName = $user['avatar'];
        if (!empty($_FILES['avatar']['name'])) {
            $avatarName = $this->handleAvatarUpload($_FILES['avatar'], $id);
            if (!$avatarName) {
                setFlash('danger', 'Invalid image. JPEG/PNG only, max 1MB.');
                redirect('user', 'edit', ['id' => $id]);
            }
        }

        $this->userModel->update($id, [
            'name'   => $name,
            'phone'  => $phone,
            'avatar' => $avatarName,
        ]);

        setFlash('success', 'User updated successfully.');
        redirect('user', 'index');
    }

    // ─── toggleActive ────────────────────────────────────────────
    public function toggleActive(): void
    {
        Auth::requireRole('admin');
        csrfCheck();

        $id = (int) ($_POST['user_id'] ?? 0);

        // Cannot deactivate own account
        if ($id === Auth::id()) {
            setFlash('warning', 'You cannot deactivate your own account.');
            redirect('user', 'index');
        }

        $this->userModel->toggleActive($id);
        setFlash('success', 'Account status updated.');
        redirect('user', 'index');
    }

    // ─── handleAvatarUpload ──────────────────────────────────────
    // getimagesize() validation as specified in PDF
    private function handleAvatarUpload(array $file, int $userId): string|false
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;
        if ($file['size'] > MAX_AVATAR_SIZE)  return false;

        // getimagesize() must return a valid image — not just extension check
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) return false;

        $allowedTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG];
        if (!in_array($imageInfo[2], $allowedTypes, true)) return false;

        $ext      = $imageInfo[2] === IMAGETYPE_JPEG ? 'jpg' : 'png';
        $fileName = 'avatar_' . $userId . '_' . time() . '.' . $ext;
        $dest     = UPLOAD_AVATARS . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $dest)) return false;

        return $fileName;
    }
}
