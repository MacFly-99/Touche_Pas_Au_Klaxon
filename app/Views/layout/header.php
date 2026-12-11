<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Touche Pas Au Klaxon</title>
    <link rel="icon" type="image/jpeg" href="<?= BASE_URL ?>/assets/img/Logo.jpg">
    
    <!-- CSS ET ICÔNES EN LOCAL (Plus de blocage CSP) -->
    <link href="<?= BASE_URL ?>/assets/vendor/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/vendor/icons/bootstrap-icons.css">
    
    <style>
        :root {
            --bs-primary: #0074c7;
            --bs-secondary: #384050;
            --bs-success: #82b864;
            --bs-danger: #cd2c2e;
            --bs-light: #f1f8fc;
            --bs-dark: #00497c;
        }
        .btn-primary { background-color: #0074c7; border-color: #0074c7; }
        .btn-primary:hover { background-color: #00497c; border-color: #00497c; }
        .btn-danger { background-color: #cd2c2e; border-color: #cd2c2e; }
        .navbar-dark { background-color: #00497c !important; }
        .bg-primary { background-color: #0074c7 !important; }
        .bg-dark { background-color: #00497c !important; }
        .text-primary { color: #0074c7 !important; }

        body {
            background-color: #f1f8fc;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        body > .container { flex: 1; }

        .hover-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            cursor: pointer;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important;
        }

        .navbar-toggler:focus { box-shadow: none; }
        
        @media (max-width: 991.98px) {
            .navbar-nav { padding-top: 1rem; padding-bottom: 1rem; width: 100%; }
            .navbar-nav .nav-item { width: 100%; margin-bottom: 0.5rem; text-align: center; }
            .navbar-nav .nav-item:last-child { margin-bottom: 0; }
            .navbar-nav .nav-link { padding: 0.5rem 0; }
            .navbar-nav .btn { width: 100%; }
        }

        @media (min-width: 768px) {
            .w-md-auto { width: auto !important; }
            .display-md-5 { font-size: 3rem; font-weight: 300; line-height: 1.2; }
            .fs-md-5 { font-size: 1.25rem; }
        }

        @media (max-width: 767.98px) {
            .btn { min-height: 44px; }
            .btn-sm { min-height: 38px; }
            .navbar-toggler { min-height: 44px; min-width: 44px; }
            .form-control, .form-select { font-size: 16px; min-height: 44px; }
            body { font-size: 0.95rem; }
            h1 { font-size: 1.5rem; }
            h2, .h3 { font-size: 1.3rem; }
            h3 { font-size: 1.15rem; }
            h4 { font-size: 1rem; }
            .display-6 { font-size: 1.75rem; }
            .container { padding-left: 12px; padding-right: 12px; }
            .card-body.p-4 { padding: 1.25rem !important; }
            .card-header.py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
            .card-header .rounded-circle { width: 40px !important; height: 40px !important; }
            .card-header .fs-3 { font-size: 1.25rem !important; }
            .card.shadow-lg.rounded-4.mt-5 { margin-top: 1rem !important; }
            .card.shadow-lg.rounded-4.mt-4 { margin-top: 0.75rem !important; }
            .modal-dialog { margin: 0.5rem; }
            .modal-body { padding: 1rem; }

            .table-mobile-stack { border-collapse: separate; border-spacing: 0; width: 100%; margin-bottom: 0; }
            .table-mobile-stack thead { display: none; }
            .table-mobile-stack tbody, .table-mobile-stack tr { display: block; width: 100%; }
            .table-mobile-stack tr {
                border: 1px solid #dee2e6; border-radius: 0.5rem; padding: 0.5rem 0.75rem;
                margin-bottom: 0.75rem; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.05);
            }
            .table-mobile-stack td {
                display: flex; justify-content: space-between; align-items: center;
                padding: 0.5rem 0; border: none; border-bottom: 1px solid #f1f3f5;
                text-align: right; word-break: break-word;
            }
            .table-mobile-stack td:last-child { border-bottom: none; }
            .table-mobile-stack td::before {
                content: attr(data-label); font-weight: 600; color: #6c757d;
                text-align: left; margin-right: 1rem; flex-shrink: 0; font-size: 0.85rem;
            }
            .table-mobile-stack td.text-end { justify-content: flex-end; }
            .table-mobile-stack td.text-end::before { margin-right: auto; }
            .table-mobile-stack td .d-flex { justify-content: flex-end; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #00497c;">
    <div class="container-fluid">
        
        <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>/">
            <img src="<?= BASE_URL ?>/assets/img/Logo.jpg" alt="Logo" width="40" height="40" class="rounded-circle shadow-sm" style="object-fit: cover;">
            <span class="ms-2 d-none d-sm-inline fw-bold fs-5">Touche Pas Au Klaxon</span>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                <?php if (isset($_SESSION['user'])): ?>
                    
                    <?php if ($_SESSION['user']['is_admin'] == 1): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/admin/users"><i class="bi bi-people me-1"></i>Utilisateurs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/admin/agencies"><i class="bi bi-building me-1"></i>Agences</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/admin/trips"><i class="bi bi-signpost-split me-1"></i>Trajets</a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>/profile" class="btn btn-outline-light btn-sm rounded-pill px-3">
                                <i class="bi bi-shield-lock me-1"></i> Admin: <?= htmlspecialchars($_SESSION['user']['first_name']) ?>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>/profile" class="btn btn-outline-light btn-sm rounded-pill px-3">
                                <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['user']['first_name']) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-danger px-4">
                            <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
                        </a>
                    </li>

                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <?php if (isset($_SESSION['flash']['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['flash']['success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash']['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['flash']['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['flash']['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash']['error']); ?>
<?php endif; ?>