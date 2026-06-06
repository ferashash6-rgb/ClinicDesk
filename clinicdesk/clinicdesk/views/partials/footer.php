    </div><!-- /.content-wrapper -->

    <footer class="main-footer">
        <strong><?= APP_NAME ?></strong> &copy; <?= date('Y') ?>
        <div class="float-right d-none d-sm-inline-block">
            <b>Role:</b> <?= e(Auth::role()) ?>
        </div>
    </footer>

</div><!-- ./wrapper -->

<!-- AdminLTE JS — all from local assets -->
<script src="<?= BASE_URL ?>/public/assets/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="<?= BASE_URL ?>/public/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/public/assets/adminlte/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="<?= BASE_URL ?>/public/assets/adminlte/dist/js/adminlte.min.js"></script>
</body>
</html>
