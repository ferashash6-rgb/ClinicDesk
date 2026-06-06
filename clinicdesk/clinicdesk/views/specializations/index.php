<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
    </div>
    <section class="content px-3 pb-3">
    <div class="row">

        <!-- Add Form -->
        <div class="col-md-4">
            <div class="card card-outline card-primary">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-plus-circle mr-2"></i>Add Specialization</h3></div>
                <form method="POST" action="<?= BASE_URL ?>/index.php?page=specialization&action=store">
                    <?= CSRF::tokenField() ?>
                    <div class="card-body">
                        <div class="form-group mb-0">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   placeholder="e.g. Cardiology" maxlength="100" required>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save mr-2"></i>Save
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- List -->
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-stethoscope mr-2"></i>All Specializations</h3>
                    <span class="badge badge-primary ml-2"><?= count($specializations) ?></span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr><th>#</th><th>Name</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        <?php if (empty($specializations)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-4">No specializations yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($specializations as $i => $s): ?>
                            <tr>
                                <td class="text-muted"><?= $i + 1 ?></td>
                                <td><i class="fas fa-circle text-primary mr-2" style="font-size:.5rem;vertical-align:middle"></i><?= e($s['name']) ?></td>
                                <td>
                                    <form method="POST"
                                          action="<?= BASE_URL ?>/index.php?page=specialization&action=delete"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete \'<?= e($s['name']) ?>\'? This will fail if doctors are assigned to it.')">
                                        <?= CSRF::tokenField() ?>
                                        <input type="hidden" name="spec_id" value="<?= $s['id'] ?>">
                                        <button class="btn btn-xs btn-outline-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
