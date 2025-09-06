<?php
require_once './koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | MLBB Dashboard' : 'MLBB Dashboard'; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet">

    <?php
    // Cek "saklar": jika $useDataTables bernilai true, maka muat CSS-nya
    if (isset($useDataTables) && $useDataTables) {
        echo '<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">';
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* ... CSS custom Anda tidak berubah ... */
        body { font-family: 'Nunito', sans-serif; background-color: #f8f9fc; }
        .bg-navy { background-color: #2a3042; }
        .navbar .nav-link { color: rgba(255, 255, 255, 0.8); transition: color 0.2s ease-in-out; }
        .navbar .nav-link:hover, .navbar .nav-link.active { color: #ffffff; }
        .navbar .dropdown-menu { border: none; box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15); }
        .content-area { padding: 1.5rem; }
        .border-left-primary { border-left: 0.25rem solid #4e73df !important; }
        .border-left-success { border-left: 0.25rem solid #1cc88a !important; }
        .border-left-info { border-left: 0.25rem solid #36b9cc !important; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-navy shadow">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-shield-halved"></i>
            MLBB Dashboard
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                        <i class="fas fa-fw fa-tachometer-alt me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'daftar_hero.php' ? 'active' : ''; ?>" href="daftar_hero.php">
                        <i class="fas fa-fw fa-users me-1"></i> Daftar Hero
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-fw fa-vest me-1"></i> Manajemen Skin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>