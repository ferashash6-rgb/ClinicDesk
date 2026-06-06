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
            <h3 class="card-title"><i class="fas fa-chart-bar mr-2"></i>Appointment Reports</h3>
            <?php if (!empty($appointments)): ?>
            <div class="card-tools">
                <a href="<?= BASE_URL ?>/index.php?page=report&action=export&<?= http_build_query($filters) ?>"
                   class="btn btn-success btn-sm">
                    <i class="fas fa-file-csv mr-1"></i>Export CSV
                </a>
            </div>
            <?php endif; ?>
        </div>

        <!-- Filter Form — start_date and end_date are required per PDF -->
        <div class="card-body border-bottom">
            <form method="GET" action="<?= BASE_URL ?>/index.php" class="form-inline flex-wrap">
                <input type="hidden" name="page"   value="report">
                <input type="hidden" name="action" value="index">

                <div class="form-group mr-3 mb-2">
                    <label class="mr-2 small text-muted">From <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control form-control-sm"
                           value="<?= e($filters['start_date'] ?? '') ?>" required>
                </div>
                <div class="form-group mr-3 mb-2">
                    <label class="mr-2 small text-muted">To <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control form-control-sm"
                           value="<?= e($filters['end_date'] ?? '') ?>" required>
                </div>
                <div class="form-group mr-3 mb-2">
                    <select name="doctor_id" class="form-control form-control-sm">
                        <option value="">All Doctors</option>
                        <?php foreach ($doctors as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= (int)($filters['doctor_id'] ?? 0) === (int)$d['id'] ? 'selected' : '' ?>>
                            Dr. <?= e($d['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mr-3 mb-2">
                    <select name="status" class="form-control form-control-sm">
                        <option value="">All Statuses</option>
                        <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm mb-2 mr-2">
                    <i class="fas fa-search mr-1"></i>Generate Report
                </button>
                <a href="<?= BASE_URL ?>/index.php?page=report&action=index" class="btn btn-secondary btn-sm mb-2">Clear</a>
            </form>
        </div>

        <?php if (!empty($appointments)): ?>

        <!-- Summary Bar -->
        <div class="card-body border-bottom py-2 d-flex flex-wrap">
            <span class="text-muted small mr-4">
                <strong><?= count($appointments) ?></strong> records found
            </span>
            <?php
            $statusColors = ['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'danger'];
            foreach ($statusSummary as $s => $n):
                if ($n > 0):
            ?>
            <span class="badge badge-<?= $statusColors[$s] ?> mr-2"><?= ucfirst($s) ?>: <?= $n ?></span>
            <?php endif; endforeach; ?>
        </div>

        <div class="card-body p-0">
            <table class="table table-sm table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Specialization</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($appointments as $i => $a): ?>
                <tr>
                    <td class="text-muted"><?= $i + 1 ?></td>
                    <td><?= e($a['patient_name']) ?></td>
                    <td>Dr. <?= e($a['doctor_name']) ?></td>
                    <td class="text-muted small"><?= e($a['specialization_name']) ?></td>
                    <td><?= formatDate($a['appt_date']) ?></td>
                    <td><?= formatTime($a['appt_time']) ?></td>
                    <td><?= statusBadge($a['status']) ?></td>
                    <td class="text-muted small"><?= e($a['reason'] ?? '—') ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <!-- Summary row at bottom -->
                <tfoot class="thead-light">
                    <tr>
                        <td colspan="6" class="text-right font-weight-bold">Total Records:</td>
                        <td colspan="2"><strong><?= count($appointments) ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <?php else: ?>
        <div class="card-body text-center text-muted py-5">
            <i class="fas fa-search fa-2x d-block mb-2"></i>
            Select a date range and click <strong>Generate Report</strong>.
        </div>
        <?php endif; ?>

    </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
