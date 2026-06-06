<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto pr-2">
        <!-- User Info -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-toggle="dropdown">
                <?php $avatar = Auth::currentUser()['avatar'] ?? null; ?>
                <?php if ($avatar): ?>
                    <img src="<?= BASE_URL ?>/public/uploads/avatars/<?= e($avatar) ?>"
                         class="img-circle elevation-1 mr-2" width="28" height="28" alt="avatar">
                <?php else: ?>
                    <i class="far fa-user-circle fa-lg mr-2"></i>
                <?php endif; ?>
                <span><?= e(Auth::currentUser()['name'] ?? '') ?></span>
                <span class="badge badge-secondary ml-2"><?= e(Auth::role()) ?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <?php if (Auth::role() === 'doctor'): ?>
                    <a class="dropdown-item" href="<?= BASE_URL ?>/index.php?page=doctor&action=profile">
                        <i class="fas fa-user-md mr-2"></i>My Profile
                    </a>
                    <div class="dropdown-divider"></div>
                <?php endif; ?>

               
                <div class="dropdown-divider"></div>

                <!-- Logout must be POST with CSRF — not a GET link -->
                <form method="POST" action="<?= BASE_URL ?>/index.php?page=auth&action=logout">
                    <?= CSRF::tokenField() ?>
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </div>
        </li>
    </ul>
</nav>
