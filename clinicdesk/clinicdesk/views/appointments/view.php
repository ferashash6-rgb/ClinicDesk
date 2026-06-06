<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=appointment&action=index">Appointments</a></li>
            <li class="breadcrumb-item active">Detail #<?= $appt['id'] ?></li>
        </ol>
    </div>
    <section class="content px-3 pb-3">
    <div class="row">

        <!-- Appointment Info -->
        <div class="col-md-7">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calendar-check mr-2"></i>Appointment Details</h3>
                    <div class="card-tools"><?= statusBadge($appt['status']) ?></div>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Patient</dt>
                        <dd class="col-sm-8"><?= e($appt['patient_name']) ?></dd>

                        <dt class="col-sm-4 text-muted">Doctor</dt>
                        <dd class="col-sm-8">Dr. <?= e($appt['doctor_name']) ?> <span class="badge badge-info ml-1"><?= e($appt['specialization_name']) ?></span></dd>

                        <dt class="col-sm-4 text-muted">Date</dt>
                        <dd class="col-sm-8"><?= formatDate($appt['appt_date']) ?></dd>

                        <dt class="col-sm-4 text-muted">Time</dt>
                        <dd class="col-sm-8"><?= formatTime($appt['appt_time']) ?></dd>

                        <dt class="col-sm-4 text-muted">Reason</dt>
                        <dd class="col-sm-8"><?= e($appt['reason'] ?? '—') ?></dd>

                        <dt class="col-sm-4 text-muted">Doctor Notes</dt>
                        <dd class="col-sm-8"><?= e($appt['doctor_notes'] ?? '—') ?></dd>

                        <dt class="col-sm-4 text-muted">Booked On</dt>
                        <dd class="col-sm-8 text-muted small"><?= formatDate($appt['created_at']) ?></dd>
                    </dl>
                </div>

                <!-- Patient: cancel if pending -->
                <?php if (Auth::role() === 'patient' && $appt['status'] === 'pending'): ?>
                <div class="card-footer">
                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=appointment&action=cancel"
                          onsubmit="return confirm('Cancel this appointment?')">
                        <?= CSRF::tokenField() ?>
                        <input type="hidden" name="appt_id" value="<?= $appt['id'] ?>">
                        <button class="btn btn-danger"><i class="fas fa-times mr-2"></i>Cancel Appointment</button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Doctor/Admin: Update Status + Prescription -->
        <div class="col-md-5">

            <?php if (Auth::role() === 'doctor' || Auth::role() === 'admin'): ?>
            <div class="card card-outline card-warning">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-edit mr-2"></i>Update Status</h3></div>
                <form method="POST" action="<?= BASE_URL ?>/index.php?page=appointment&action=updateStatus">
                    <?= CSRF::tokenField() ?>
                    <input type="hidden" name="appt_id" value="<?= $appt['id'] ?>">
                    <div class="card-body">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                                <option value="<?= $s ?>" <?= $appt['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group mb-0">
                            <label>Doctor Notes</label>
                            <textarea name="doctor_notes" class="form-control" rows="3"
                                      placeholder="Optional notes…"><?= e($appt['doctor_notes'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning btn-block">
                            <i class="fas fa-save mr-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <!-- Prescription Card -->
            <div class="card card-outline card-success">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-file-medical mr-2"></i>Prescription</h3></div>
                <div class="card-body">
                    <?php if ($prescription): ?>
                        <p class="mb-1"><strong>Diagnosis:</strong> <?= e($prescription['diagnosis']) ?></p>
                        <p class="mb-1"><strong>Medications:</strong> <?= e($prescription['medications']) ?></p>
                        <?php if ($prescription['notes']): ?>
                        <p class="mb-1"><strong>Notes:</strong> <?= e($prescription['notes']) ?></p>
                        <?php endif; ?>
                        <?php if ($prescription['file_path']): ?>
                        <a href="<?= BASE_URL ?>/index.php?page=prescription&action=download&id=<?= $prescription['id'] ?>"
                           class="btn btn-success btn-sm mt-2">
                            <i class="fas fa-download mr-1"></i>Download PDF
                        </a>
                        <?php endif; ?>
                    <?php elseif (Auth::role() === 'doctor' && $appt['status'] === 'completed'): ?>
                        <p class="text-muted mb-2">No prescription added yet.</p>
                        <a href="<?= BASE_URL ?>/index.php?page=prescription&action=add&appt_id=<?= $appt['id'] ?>"
                           class="btn btn-success btn-sm">
                            <i class="fas fa-plus mr-1"></i>Add Prescription
                        </a>
                    <?php else: ?>
                        <p class="text-muted mb-0">
                            <?= $appt['status'] === 'completed' ? 'No prescription added.' : 'Available after appointment is completed.' ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
