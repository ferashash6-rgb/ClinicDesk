<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=appointment&action=index">Appointments</a></li>
            <li class="breadcrumb-item">
                <a href="<?= BASE_URL ?>/index.php?page=appointment&action=view&id=<?= $appt['id'] ?>">
                    #<?= $appt['id'] ?>
                </a>
            </li>
            <li class="breadcrumb-item active">Add Prescription</li>
        </ol>
    </div>
    <section class="content px-3 pb-3">

        <!-- Appointment Summary -->
        <div class="callout callout-info">
            <h6 class="font-weight-bold mb-1">Appointment Summary</h6>
            <p class="mb-0 small text-muted">
                Patient: <strong class="text-dark"><?= e($appt['patient_name']) ?></strong>
                &nbsp;|&nbsp;
                Date: <strong class="text-dark"><?= formatDate($appt['appt_date']) ?></strong>
                &nbsp;|&nbsp;
                Time: <strong class="text-dark"><?= formatTime($appt['appt_time']) ?></strong>
            </p>
        </div>

    <div class="row justify-content-center"><div class="col-md-8">
    <div class="card card-outline card-success">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-file-medical mr-2"></i>Add Prescription</h3></div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=prescription&action=store"
              enctype="multipart/form-data">
            <?= CSRF::tokenField() ?>
            <input type="hidden" name="appt_id" value="<?= $appt['id'] ?>">

            <div class="card-body">
                <div class="form-group">
                    <label>Diagnosis <span class="text-danger">*</span></label>
                    <textarea name="diagnosis" class="form-control" rows="3"
                              placeholder="Patient diagnosis…" required></textarea>
                </div>

                <div class="form-group">
                    <label>Medications <span class="text-danger">*</span></label>
                    <textarea name="medications" class="form-control" rows="4"
                              placeholder="List medications, dosage, and frequency…" required></textarea>
                </div>

                <div class="form-group">
                    <label>Additional Notes</label>
                    <textarea name="notes" class="form-control" rows="3"
                              placeholder="Follow-up instructions, warnings, etc. (optional)"></textarea>
                </div>

                <div class="form-group mb-0">
                    <label>Scanned Prescription PDF <small class="text-muted">(optional, max 3MB)</small></label>
                    <div class="custom-file">
                        <input type="file" name="prescription_file" class="custom-file-input"
                               id="pdfInput" accept=".pdf">
                        <label class="custom-file-label" for="pdfInput">Choose PDF file…</label>
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-lock mr-1"></i>
                        PDF files are stored securely and accessible only by the patient.
                    </small>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-2"></i>Save Prescription
                </button>
                <a href="<?= BASE_URL ?>/index.php?page=appointment&action=view&id=<?= $appt['id'] ?>"
                   class="btn btn-secondary ml-2">Cancel</a>
            </div>
        </form>
    </div>
    </div></div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
<script>
document.getElementById('pdfInput').addEventListener('change', function() {
    this.nextElementSibling.textContent = this.files[0] ? this.files[0].name : 'Choose PDF file…';
});
</script>
