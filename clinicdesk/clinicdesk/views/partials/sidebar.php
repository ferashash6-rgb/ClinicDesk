<?php
// Active link detection
$currentPage   = $_GET['page']   ?? '';
$currentAction = $_GET['action'] ?? '';

// Helper: returns 'active' if current page+action matches
function isActive(string $page, string $action = ''): string {
    global $currentPage, $currentAction;
    if ($action === '') return $currentPage === $page ? 'active' : '';
    return ($currentPage === $page && $currentAction === $action) ? 'active' : '';
}
?>

<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= BASE_URL ?>/index.php?page=dashboard&action=index" class="brand-link px-3 py-3">
        <i class="fas fa-clinic-medical text-primary mr-2"></i>
        <span class="brand-text font-weight-bold"><?= APP_NAME ?></span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-compact" data-widget="treeview">

                <!-- Dashboard — all roles -->
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=dashboard&action=index"
                       class="nav-link <?= isActive('dashboard') ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <?php if (Auth::role() === 'admin'): ?>
                <!-- ── ADMIN LINKS ──────────────────────────── -->
                <li class="nav-header text-uppercase">Management</li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=user&action=index"
                       class="nav-link <?= isActive('user') ?>">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Users</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=doctor&action=index"
                       class="nav-link <?= isActive('doctor') ?>">
                        <i class="nav-icon fas fa-user-md"></i>
                        <p>Doctors</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=specialization&action=index"
                       class="nav-link <?= isActive('specialization') ?>">
                        <i class="nav-icon fas fa-stethoscope"></i>
                        <p>Specializations</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=appointment&action=index"
                       class="nav-link <?= isActive('appointment') ?>">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>Appointments</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=report&action=index"
                       class="nav-link <?= isActive('report') ?>">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Reports</p>
                    </a>
                </li>

                <?php elseif (Auth::role() === 'doctor'): ?>
                <!-- ── DOCTOR LINKS ─────────────────────────── -->
                <li class="nav-header text-uppercase">My Clinic</li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=appointment&action=index"
                       class="nav-link <?= isActive('appointment') ?>">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>My Appointments</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=doctor&action=profile"
                       class="nav-link <?= isActive('doctor', 'profile') ?>">
                        <i class="nav-icon fas fa-id-card"></i>
                        <p>My Profile</p>
                    </a>
                </li>

                <?php elseif (Auth::role() === 'patient'): ?>
                <!-- ── PATIENT LINKS ────────────────────────── -->
                <li class="nav-header text-uppercase">My Health</li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=appointment&action=book"
                       class="nav-link <?= isActive('appointment', 'book') ?>">
                        <i class="nav-icon fas fa-calendar-plus"></i>
                        <p>Book Appointment</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=appointment&action=index"
                       class="nav-link <?= isActive('appointment', 'index') ?>">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>My Appointments</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=prescription&action=index"
                       class="nav-link <?= isActive('prescription') ?>">
                        <i class="nav-icon fas fa-file-prescription"></i>
                        <p>My Prescriptions</p>
                    </a>
                </li>
                <?php endif; ?>

            </ul>
        </nav>
    </div>
</aside>
