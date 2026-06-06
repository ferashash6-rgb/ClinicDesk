<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <h1 class="h4 mb-0">Welcome, Dr. <?= e($doctor['name']) ?> <span class="badge badge-info ml-2"><?= e($doctor['specialization_name']) ?></span></h1>
    </div>
    <section class="content px-3 pb-3">

        <!-- Stats -->
        <div class="row">
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-primary"><i class="fas fa-calendar-day"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Today's Appointments</span>
                        <span class="info-box-number"><?= count($todayAppts) ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-success"><i class="fas fa-calendar-alt"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">This Month</span>
                        <span class="info-box-number"><?= $monthlyCount ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Upcoming</span>
                        <span class="info-box-number"><?= count($upcoming) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Schedule -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list-alt mr-2"></i>Today's Schedule <span class="badge badge-primary ml-2"><?= date('D, M d') ?></span></h3>
                <div class="card-tools">
                    <a href="<?= BASE_URL ?>/index.php?page=appointment&action=index" class="btn btn-sm btn-outline-primary">All Appointments</a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr><th>Time</th><th>Patient</th><th>Reason</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($todayAppts)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4"><i class="fas fa-coffee mr-2"></i>No appointments today.</td></tr>
                    <?php else: ?>
                        <?php foreach ($todayAppts as $a): ?>
                        <tr>
                            <td><strong><?= formatTime($a['appt_time']) ?></strong></td>
                            <td><?= e($a['patient_name']) ?></td>
                            <td class="text-muted small"><?= e($a['reason'] ?? '—') ?></td>
                            <td><?= statusBadge($a['status']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/index.php?page=appointment&action=view&id=<?= $a['id'] ?>"
                                   class="btn btn-xs btn-outline-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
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
