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
            <h3 class="card-title"><i class="fas fa-user-md mr-2"></i>Manage Doctors</h3>
            <div class="card-tools">
                <a href="<?= BASE_URL ?>/index.php?page=user&action=create" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i>Add Doctor
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>Name</th><th>Specialization</th><th>Fee</th><th>Available Days</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php if (empty($doctors)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No doctors found.</td></tr>
                <?php else: ?>
                    <?php foreach ($doctors as $d): ?>
                    <tr>
                        <td>
                           
                            Dr. <?= e($d['name']) ?>
                        </td>
                        <td><span class="badge badge-info"><?= e($d['specialization_name']) ?></span></td>
                        <td>$<?= number_format($d['consultation_fee'], 2) ?></td>
                        <td><small class="text-muted"><?= e($d['available_days']) ?></small></td>
                        <td>
                            <span class="badge badge-<?= $d['is_active'] ? 'success' : 'secondary' ?>">
                                <?= $d['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>/index.php?page=doctor&action=edit&id=<?= $d['id'] ?>"
                               class="btn btn-xs btn-outline-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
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
