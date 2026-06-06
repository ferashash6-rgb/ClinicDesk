<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header px-3 py-2">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <h1 class="h4 mb-0"><i class="fas fa-tachometer-alt mr-2 text-primary"></i>Admin Dashboard</h1>
    </div>
    <section class="content px-3 pb-3">

        <!-- Stats Row -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner"><h3><?= $userCounts['doctor'] ?></h3><p>Doctors</p></div>
                    <div class="icon"><i class="fas fa-user-md"></i></div>
                    <a href="<?= BASE_URL ?>/index.php?page=doctor&action=index" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner"><h3><?= $userCounts['patient'] ?></h3><p>Patients</p></div>
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <a href="<?= BASE_URL ?>/index.php?page=user&action=index&role=patient" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner"><h3><?= $todayCount ?></h3><p>Today's Appointments</p></div>
                    <div class="icon"><i class="fas fa-calendar-day"></i></div>
                    <a href="<?= BASE_URL ?>/index.php?page=appointment&action=index" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner"><h3><?= $weekByStatus['pending'] ?></h3><p>Pending This Week</p></div>
                    <div class="icon"><i class="fas fa-clock"></i></div>
                    <a href="<?= BASE_URL ?>/index.php?page=appointment&action=index&status=pending" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

       

    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
