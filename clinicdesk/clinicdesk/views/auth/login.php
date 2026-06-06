<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/adminlte/dist/css/adminlte.min.css">

</head>
<body class="hold-transition d-flex align-items-center justify-content-center min-vh-100">

<div class="login-box">
    <div class="card">

        <div class="card-header">
                    <h2 class="text-black text-center  font-weight-bold">ClinicDesk Login</h2>

        </div>

        <div class="card-body p-4">
            <?php include __DIR__ . '/../partials/alerts.php'; ?>

            <!-- No "Register" link anywhere — admin creates all accounts -->
            <form method="POST" action="<?= BASE_URL ?>/index.php?page=auth&action=authenticate">
                <?= CSRF::tokenField() ?>

                <div class="form-group">
                    <label class="text-muted small text-uppercase font-weight-bold">Email Address</label>
                    <div class="input-group">
                        <input type="email" name="email" class="form-control"
                               placeholder="you@clinic.local" required autofocus
                               value="<?= e($_POST['email'] ?? '') ?>">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="text-muted small text-uppercase font-weight-bold">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control"
                               placeholder="••••••••" required>
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block mt-4 py-2">
                    <i class="fas fa-sign-in-alt mr-2"></i>Loge In
                </button>
            </form>
        </div>
    </div>

    
</div>

<script src="<?= BASE_URL ?>/public/assets/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="<?= BASE_URL ?>/public/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
