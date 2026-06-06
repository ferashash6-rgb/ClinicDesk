<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
    </div>
    <section class="content px-3 pb-3">
    <div class="card card-outline card-success">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file-prescription mr-2"></i>My Prescriptions</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Doctor</th>
                        <th>Specialization</th>
                        <th>Appointment Date</th>
                        <th>Diagnosis</th>
                        <th>Download</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($prescriptions)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fas fa-file-medical fa-2x d-block mb-2"></i>
                            No prescriptions yet.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($prescriptions as $i => $p): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td>Dr. <?= e($p['doctor_name']) ?></td>
                        <td><span class="badge badge-info"><?= e($p['specialization_name']) ?></span></td>
                        <td><?= formatDate($p['appt_date']) ?></td>
                        <td class="text-muted small">
                            <!-- Truncate long diagnosis text -->
                            <?= e(mb_strimwidth($p['diagnosis'], 0, 60, '…')) ?>
                        </td>
                        <td>
                            <?php if ($p['file_path']): ?>
                            <!-- Secure download — goes through PHP controller, not direct URL -->
                            <a href="<?= BASE_URL ?>/index.php?page=prescription&action=download&id=<?= $p['id'] ?>"
                               class="btn btn-xs btn-success">
                                <i class="fas fa-download mr-1"></i>PDF
                            </a>
                            <?php else: ?>
                            <span class="text-muted small">No file</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
