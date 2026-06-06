<?php

/**
 * SpecializationController – Admin: Manage Specializations
 *
 * Simple CRUD — no pagination needed (small dataset).
 * Before deleting, checks if any doctors use this specialization.
 */
class SpecializationController
{
    private SpecializationModel $specModel;

    public function __construct()
    {
        $this->specModel = new SpecializationModel();
    }

    // ─── index ───────────────────────────────────────────────────
    public function index(): void
    {
        Auth::requireRole('admin');

        $specializations = $this->specModel->getAll();
        $pageTitle       = 'Specializations – ' . APP_NAME;
        require_once __DIR__ . '/../views/specializations/index.php';
    }

    // ─── store ───────────────────────────────────────────────────
    public function store(): void
    {
        Auth::requireRole('admin');
        csrfCheck();

        $name = sanitize($_POST['name'] ?? '');

        if (empty($name)) {
            setFlash('danger', 'Specialization name is required.');
            redirect('specialization', 'index');
        }

        if ($this->specModel->nameExists($name)) {
            setFlash('warning', "'{$name}' already exists.");
            redirect('specialization', 'index');
        }

        $this->specModel->create($name);
        setFlash('success', "Specialization '{$name}' added.");
        redirect('specialization', 'index');
    }

    // ─── delete ──────────────────────────────────────────────────
    public function delete(): void
    {
        Auth::requireRole('admin');
        csrfCheck();

        $id = (int) ($_POST['spec_id'] ?? 0);

        // Block deletion if doctors are using this specialization
        if (!$this->specModel->isSafeToDelete($id)) {
            setFlash('danger', 'Cannot delete — one or more doctors are assigned to this specialization.');
            redirect('specialization', 'index');
        }

        $this->specModel->delete($id);
        setFlash('success', 'Specialization deleted.');
        redirect('specialization', 'index');
    }
}
