<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <h1 class="h4 mb-0">Welcome, <?= e(Auth::currentUser()['name']) ?></h1>
    </div>
    <section class="content px-3 pb-3">

        <!-- Stats -->
        <div class="row">
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-primary"><i class="fas fa-calendar-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Active Appointments</span>
                        <span class="info-box-number"><?= count($activeAppts) ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-success"><i class="fas fa-file-prescription"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">My Prescriptions</span>
                        <span class="info-box-number"><?= $prescCount ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-warning"><i class="fas fa-calendar-plus"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Next Appointment</span>
                        <span class="info-box-number small">
                            <?= $nextAppt ? formatDate($nextAppt['appt_date']) : 'None' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Next Appointment -->
        <?php if ($nextAppt): ?>
        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-bell mr-2"></i>Your Next Appointment</h3></div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <p class="mb-1">
                            <i class="fas fa-user-md text-primary mr-2"></i>
                            <strong>Dr. <?= e($nextAppt['doctor_name']) ?></strong>
                            <span class="badge badge-secondary ml-2"><?= e($nextAppt['specialization_name']) ?></span>
                        </p>
                        <p class="mb-0 text-muted">
                            <i class="fas fa-calendar mr-2"></i><?= formatDate($nextAppt['appt_date']) ?>
                            &nbsp;&nbsp;<i class="fas fa-clock mr-2"></i><?= formatTime($nextAppt['appt_time']) ?>
                        </p>
                    </div>
                    <div class="col-md-4 text-right">
                        <?= statusBadge($nextAppt['status']) ?>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-light border text-center py-4">
            <i class="fas fa-calendar-times fa-2x text-muted d-block mb-2"></i>
            <p class="mb-2 text-muted">No upcoming appointments.</p>
            <a href="<?= BASE_URL ?>/index.php?page=appointment&action=book" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i>Book Now
            </a>
        </div>
        <?php endif; ?>

    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
