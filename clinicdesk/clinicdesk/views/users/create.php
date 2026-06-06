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
        <div class="card-header"><h3 class="card-title"><i class="fas fa-user-plus mr-2"></i>Create New User</h3></div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=user&action=store" enctype="multipart/form-data">
            <?= CSRF::tokenField() ?>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Temp Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" minlength="8" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Role <span class="text-danger">*</span></label>
                            <select name="role" id="roleSelect" class="form-control" required>
                                <option value="">-- Select --</option>
                                <option value="patient">Patient</option>
                                <option value="doctor">Doctor</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Doctor fields — shown only when role = doctor -->
                <div id="doctorFields" style="display:none;">
                    <hr><h6 class="text-uppercase text-muted small font-weight-bold mb-3">Doctor Profile</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Specialization</label>
                                <select name="specialization_id" class="form-control">
                                    <option value="">-- Select --</option>
                                    <?php foreach ($specializations as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Consultation Fee ($)</label>
                                <input type="number" name="consultation_fee" class="form-control" step="0.01" value="0">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Available Days</label><br>
                        <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day): ?>
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="day_<?= $day ?>"
                                   name="available_days[]" value="<?= $day ?>"
                                   <?= in_array($day, ['Sun','Mon','Tue','Wed','Thu']) ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="day_<?= $day ?>"><?= $day ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="form-group">
                        <label>Bio</label>
                        <textarea name="bio" class="form-control" rows="3"></textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-2"></i>Create User</button>
                <a href="<?= BASE_URL ?>/index.php?page=user&action=index" class="btn btn-secondary ml-2">Cancel</a>
            </div>
        </form>
    </div>
    </div></div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
<script>
document.getElementById('roleSelect').addEventListener('change', function() {
    document.getElementById('doctorFields').style.display = this.value === 'doctor' ? 'block' : 'none';
});
</script>
