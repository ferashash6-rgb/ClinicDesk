<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
    </div>
    <section class="content px-3 pb-3">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-users mr-2"></i>Manage Users</h3>
            <div class="card-tools">
                <a href="<?= BASE_URL ?>/index.php?page=user&action=create" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i>New User
                </a>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card-body border-bottom">
            <form method="GET" action="<?= BASE_URL ?>/index.php" class="form-inline flex-wrap">
                <input type="hidden" name="page"   value="user">
                <input type="hidden" name="action" value="index">
                <select name="role" class="form-control form-control-sm mr-2 mb-2">
                    <option value="">All Roles</option>
                    <?php foreach (['admin','doctor','patient'] as $r): ?>
                    <option value="<?= $r ?>" <?= ($role ?? '') === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="search" class="form-control form-control-sm mr-2 mb-2"
                       placeholder="Search name or email…" value="<?= e($search ?? '') ?>">
                <button type="submit" class="btn btn-sm btn-primary mb-2 mr-1"><i class="fas fa-search mr-1"></i>Search</button>
                <a href="<?= BASE_URL ?>/index.php?page=user&action=index" class="btn btn-sm btn-secondary mb-2">Clear</a>
            </form>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No users found.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $u):
                        $roleBadge = ['admin'=>'danger','doctor'=>'primary','patient'=>'success'][$u['role']] ?? 'secondary';
                    ?>
                    <tr>
                        <td class="text-muted"><?= $u['id'] ?></td>
                        <td>
                            <?php if ($u['avatar']): ?>
                                <img src="<?= BASE_URL ?>/public/uploads/avatars/<?= e($u['avatar']) ?>"
                                     class="img-circle mr-2" width="28" height="28">
                            <?php endif; ?>
                            <?= e($u['name']) ?>
                        </td>
                        <td><?= e($u['email']) ?></td>
                        <td><span class="badge badge-<?= $roleBadge ?>"><?= e($u['role']) ?></span></td>
                        <td>
                            <span class="badge badge-<?= $u['is_active'] ? 'success' : 'secondary' ?>">
                                <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td class="text-muted small"><?= formatDate($u['created_at']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/index.php?page=user&action=edit&id=<?= $u['id'] ?>"
                               class="btn btn-xs btn-outline-primary mr-1"><i class="fas fa-edit"></i></a>
                            <?php if ((int)$u['id'] !== Auth::id()): ?>
                            <form method="POST" action="<?= BASE_URL ?>/index.php?page=user&action=toggleActive"
                                  class="d-inline" onsubmit="return confirm('Toggle account status?')">
                                <?= CSRF::tokenField() ?>
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <button class="btn btn-xs btn-<?= $u['is_active'] ? 'warning' : 'success' ?>">
                                    <?= $u['is_active'] ? 'Deactivate' : 'Activate' ?>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($paginator) && $paginator->hasPages()): ?>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <span class="text-muted small"><?= $paginator->info() ?></span>
            <?= $paginator->render() ?>
        </div>
        <?php endif; ?>
    </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
