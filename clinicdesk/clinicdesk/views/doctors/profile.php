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
        <div class="card-header"><h3 class="card-title"><i class="fas fa-id-card mr-2"></i>My Profile</h3></div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=doctor&action=updateProfile">
            <?= CSRF::tokenField() ?>
            <div class="card-body">

                <!-- Read-only info -->
                <div class="row mb-3">
                    <div class="col-md-2 text-center">
                        <?php if ($doctor['avatar']): ?>
                        <img src="<?= BASE_URL ?>/public/uploads/doctor_photos/<?= e($doctor['avatar']) ?>"
                             class="img-circle elevation-2" width="70" height="70">
                        <?php else: ?>
                        <div class="img-circle bg-primary d-flex align-items-center justify-content-center"
                             style="width:70px;height:70px;margin:auto;">
                            <i class="fas fa-user-md fa-2x text-white"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-10">
                        <h5 class="mb-0">Dr. <?= e($doctor['name']) ?></h5>
                        <span class="text-muted"><?= e($doctor['email']) ?></span><br>
                        <span class="badge badge-info mt-1"><?= e($doctor['specialization_name']) ?></span>
                        <span class="text-muted ml-2 small">Fee: $<?= number_format($doctor['consultation_fee'], 2) ?></span>
                    </div>
                </div>

                <hr>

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
                    <textarea name="bio" class="form-control" rows="4"><?= e($doctor['bio'] ?? '') ?></textarea>
                </div>

                <div class="callout callout-info mb-0">
                    <small><i class="fas fa-info-circle mr-1"></i>
                    To change your password go to
                    <a href="<?= BASE_URL ?>/index.php?page=auth&action=changePassword">Change Password</a>.</small>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-2"></i>Save Profile</button>
            </div>
        </form>
    </div>
    </div></div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
