<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
    </div>
    <section class="content px-3 pb-3">
    <div class="row justify-content-center"><div class="col-md-8">
    <div class="card card-outline card-primary">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-user-md mr-2"></i>Edit Doctor — Dr. <?= e($doctor['name']) ?></h3></div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=doctor&action=update" enctype="multipart/form-data">
            <?= CSRF::tokenField() ?>
            <input type="hidden" name="doctor_id" value="<?= $doctor['id'] ?>">

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Specialization</label>
                            <select name="specialization_id" class="form-control">
                                <?php foreach ($specializations as $s): ?>
                                <option value="<?= $s['id'] ?>" <?= $s['id'] == $doctor['specialization_id'] ? 'selected' : '' ?>>
                                    <?= e($s['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Consultation Fee ($)</label>
                            <input type="number" name="consultation_fee" class="form-control"
                                   step="0.01" value="<?= e($doctor['consultation_fee']) ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Available Days</label><br>
                    <?php
                    $activeDays = explode(',', $doctor['available_days']);
                    foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day):
                    ?>
                    <div class="custom-control custom-checkbox custom-control-inline">
                        <input type="checkbox" class="custom-control-input" id="day_<?= $day ?>"
                               name="available_days[]" value="<?= $day ?>"
                               <?= in_array($day, $activeDays) ? 'checked' : '' ?>>
                        <label class="custom-control-label" for="day_<?= $day ?>"><?= $day ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="form-group">
                    <label>Bio</label>
                    <textarea name="bio" class="form-control" rows="3"><?= e($doctor['bio'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Profile Photo <small class="text-muted">(JPEG/PNG, max 1MB)</small></label>
                    <?php if ($doctor['avatar']): ?>
                    <div class="mb-2">
                        <img src="<?= BASE_URL ?>/public/uploads/doctor_photos/<?= e($doctor['avatar']) ?>"
                             class="img-circle" width="60" height="60">
                    </div>
                    <?php endif; ?>
                    <div class="custom-file">
                        <input type="file" name="doctor_photo" class="custom-file-input" id="photoInput" accept=".jpg,.jpeg,.png">
                        <label class="custom-file-label" for="photoInput">Choose photo…</label>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-2"></i>Save Changes</button>
                <a href="<?= BASE_URL ?>/index.php?page=doctor&action=index" class="btn btn-secondary ml-2">Cancel</a>
            </div>
        </form>
    </div>
    </div></div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
<script>
document.getElementById('photoInput').addEventListener('change', function() {
    this.nextElementSibling.textContent = this.files[0] ? this.files[0].name : 'Choose photo…';
});
</script>
