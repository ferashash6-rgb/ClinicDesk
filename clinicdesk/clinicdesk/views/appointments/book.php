<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
    </div>
    <section class="content px-3 pb-3">
    <div class="row justify-content-center"><div class="col-md-7">
    <div class="card card-outline card-primary">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-calendar-plus mr-2"></i>Book an Appointment</h3></div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=appointment&action=store">
            <?= CSRF::tokenField() ?>
            <div class="card-body">

                <div class="form-group">
                    <label>Select Doctor <span class="text-danger">*</span></label>
                    <select name="doctor_id" id="doctorSelect" class="form-control" required>
                        <option value="">-- Choose a Doctor --</option>
                        <?php foreach ($doctors as $d): ?>
                        <option value="<?= $d['id'] ?>"
                                data-days="<?= e($d['available_days']) ?>"
                                data-fee="<?= e($d['consultation_fee']) ?>">
                            Dr. <?= e($d['name']) ?> — <?= e($d['specialization_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <!-- Shows available days after doctor is selected -->
                    <small id="availDays" class="text-muted mt-1 d-block"></small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date <span class="text-danger">*</span></label>
                            <input type="date" name="appt_date" class="form-control"
                                   min="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Time Slot <span class="text-danger">*</span></label>
                            <select name="appt_time" class="form-control" required>
                                <option value="">-- Select Time --</option>
                                <?php
                                // Fixed slots: 09:00 to 16:00, every 30 minutes
                                $start = strtotime('09:00');
                                $end   = strtotime('16:00');
                                for ($t = $start; $t <= $end; $t += 1800):
                                    $val   = date('H:i:s', $t);
                                    $label = date('h:i A', $t);
                                ?>
                                <option value="<?= $val ?>"><?= $label ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Reason for Visit</label>
                    <input type="text" name="reason" class="form-control"
                           placeholder="Brief description (optional)" maxlength="255">
                </div>

                <div class="callout callout-info mb-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    <small>If your chosen slot is already taken, you will be notified to choose another time.</small>
                </div>

            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check mr-2"></i>Confirm Booking
                </button>
                <a href="<?= BASE_URL ?>/index.php?page=appointment&action=index" class="btn btn-secondary ml-2">Cancel</a>
            </div>
        </form>
    </div>
    </div></div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
<script>
// Show available days when doctor is selected
document.getElementById('doctorSelect').addEventListener('change', function() {
    const opt  = this.options[this.selectedIndex];
    const days = opt.dataset.days || '';
    const fee  = opt.dataset.fee  || '';
    const el   = document.getElementById('availDays');
    if (days) {
        el.innerHTML = '<i class="fas fa-calendar-alt mr-1"></i>Available: <strong>' + days + '</strong>'
                     + (fee > 0 ? ' &nbsp;|&nbsp; <i class="fas fa-dollar-sign mr-1"></i>Fee: <strong>$' + parseFloat(fee).toFixed(2) + '</strong>' : '');
    } else {
        el.textContent = '';
    }
});
</script>
