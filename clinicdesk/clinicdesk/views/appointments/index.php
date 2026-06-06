<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
    </div>
    <section class="content px-3 pb-3">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-calendar-check mr-2"></i>Appointments</h3>
            <div class="card-tools">
                <?php if (Auth::role() === 'patient'): ?>
                <a href="<?= BASE_URL ?>/index.php?page=appointment&action=book" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i>Book New
                </a>
                <?php endif; ?>
                <?php if (Auth::role() === 'admin'): ?>
                <a href="<?= BASE_URL ?>/index.php?page=report&action=index" class="btn btn-success btn-sm">
                    <i class="fas fa-chart-bar mr-1"></i>Reports
                </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card-body border-bottom">
            <form method="GET" action="<?= BASE_URL ?>/index.php" class="form-inline flex-wrap">
                <input type="hidden" name="page"   value="appointment">
                <input type="hidden" name="action" value="index">

                <select name="status" class="form-control form-control-sm mr-2 mb-2">
                    <option value="">All Statuses</option>
                    <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                    <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>

                <?php if (Auth::role() === 'admin'): ?>
                <select name="doctor_id" class="form-control form-control-sm mr-2 mb-2">
                    <option value="">All Doctors</option>
                    <?php foreach ($doctors as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= (int)($filters['doctor_id'] ?? 0) === (int)$d['id'] ? 'selected' : '' ?>>
                        Dr. <?= e($d['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="patient_name" class="form-control form-control-sm mr-2 mb-2"
                       placeholder="Patient name…" value="<?= e($filters['patient_name'] ?? '') ?>">
                <?php endif; ?>

                <input type="date" name="start_date" class="form-control form-control-sm mr-2 mb-2"
                       value="<?= e($filters['start_date'] ?? '') ?>">
                <input type="date" name="end_date" class="form-control form-control-sm mr-2 mb-2"
                       value="<?= e($filters['end_date'] ?? '') ?>">

                <button type="submit" class="btn btn-sm btn-primary mb-2 mr-1"><i class="fas fa-filter mr-1"></i>Filter</button>
                <a href="<?= BASE_URL ?>/index.php?page=appointment&action=index" class="btn btn-sm btn-secondary mb-2">Clear</a>
            </form>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <?php if (Auth::role() !== 'patient'): ?><th>Patient</th><?php endif; ?>
                        <?php if (Auth::role() !== 'doctor'): ?><th>Doctor</th><?php endif; ?>
                        <th>Date</th><th>Time</th><th>Status</th><th>Reason</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($appts)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No appointments found.</td></tr>
                <?php else: ?>
                    <?php foreach ($appts as $a): ?>
                    <tr>
                        <?php if (Auth::role() !== 'patient'): ?>
                        <td><?= e($a['patient_name']) ?></td>
                        <?php endif; ?>
                        <?php if (Auth::role() !== 'doctor'): ?>
                        <td>Dr. <?= e($a['doctor_name']) ?></td>
                        <?php endif; ?>
                        <td><?= formatDate($a['appt_date']) ?></td>
                        <td><?= formatTime($a['appt_time']) ?></td>
                        <td><?= statusBadge($a['status']) ?></td>
                        <td class="text-muted small"><?= e($a['reason'] ?? '—') ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/index.php?page=appointment&action=view&id=<?= $a['id'] ?>"
                               class="btn btn-xs btn-outline-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <?php if (Auth::role() === 'patient' && $a['status'] === 'pending'): ?>
                            <form method="POST" action="<?= BASE_URL ?>/index.php?page=appointment&action=cancel"
                                  class="d-inline" onsubmit="return confirm('Cancel this appointment?')">
                                <?= CSRF::tokenField() ?>
                                <input type="hidden" name="appt_id" value="<?= $a['id'] ?>">
                                <button class="btn btn-xs btn-outline-danger"><i class="fas fa-times"></i> Cancel</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($paginator) && $paginator->hasPages()): ?>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <span class="text-muted small"><?= $paginator->info() ?></span>
            <?= $paginator->render() ?>
        </div>
        <?php endif; ?>
    </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
