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
        <div class="card-header"><h3 class="card-title"><i class="fas fa-user-edit mr-2"></i>Edit User — <?= e($user['name']) ?></h3></div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=user&action=update" enctype="multipart/form-data">
            <?= CSRF::tokenField() ?>
            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">

            <div class="card-body">
                <!-- Current avatar -->
                <?php if ($user['avatar']): ?>
                <div class="text-center mb-3">
                    <img src="<?= BASE_URL ?>/public/uploads/avatars/<?= e($user['avatar']) ?>"
                         class="img-circle elevation-2" width="80" height="80" alt="Avatar">
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label>Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required
                           value="<?= e($user['name']) ?>">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= e($user['phone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Avatar <small class="text-muted">(JPEG/PNG, max 1MB)</small></label>
                    <div class="custom-file">
                        <input type="file" name="avatar" class="custom-file-input" id="avatarInput" accept=".jpg,.jpeg,.png">
                        <label class="custom-file-label" for="avatarInput">Choose image…</label>
                    </div>
                </div>

                <div class="callout callout-info">
                    <small><i class="fas fa-info-circle mr-1"></i>
                    Email and role cannot be changed here. Password is changed separately from <strong>Auth &gt; Change Password</strong>.</small>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-2"></i>Save Changes</button>
                <a href="<?= BASE_URL ?>/index.php?page=user&action=index" class="btn btn-secondary ml-2">Cancel</a>
            </div>
        </form>
    </div>
    </div></div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
<script>
document.getElementById('avatarInput').addEventListener('change', function() {
    this.nextElementSibling.textContent = this.files[0] ? this.files[0].name : 'Choose image…';
});
</script>
