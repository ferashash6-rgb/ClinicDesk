<?php
// Reads $_SESSION['flash'] and renders as AdminLTE alert-* div, then unsets the key.
// Include this at the top of every content section.
$flash = getFlash();
if ($flash):
?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
    <?php
    $icons = [
        'success' => 'check-circle',
        'danger'  => 'exclamation-circle',
        'warning' => 'exclamation-triangle',
        'info'    => 'info-circle',
    ];
    $icon = $icons[$flash['type']] ?? 'bell';
    ?>
    <i class="fas fa-<?= $icon ?> mr-2"></i>
    <?= e($flash['message']) ?>
    <button type="button" class="close" data-dismiss="alert">
        <span>&times;</span>
    </button>
</div>
<?php endif; ?>
