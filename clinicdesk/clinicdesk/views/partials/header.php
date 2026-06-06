<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME) ?></title>

    <!-- AdminLTE 3 — loaded from local assets (no CDN — works offline) -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/adminlte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/adminlte/dist/css/adminlte.min.css">

    <style>
        .sidebar-dark-primary { background-color: #1a1f2e; }
        .brand-link            { background-color: #141824; border-bottom: 1px solid #2d3348; }
        .nav-sidebar .nav-link.active { background-color: #3b82f6 !important; }
        .content-wrapper       { background-color: #f4f6f9; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
