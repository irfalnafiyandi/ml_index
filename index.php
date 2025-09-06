<?php
// Memanggil file header.php (yang sudah otomatis terhubung ke database)
require_once 'layout/header.php';

// -- LOGIKA PENGAMBILAN DATA STATISTIK --

// 1. Menghitung Total Hero
// Menyiapkan dan menjalankan query untuk menghitung semua baris di tabel 'heroes'
$stmtHero = $pdo->query("SELECT COUNT(*) FROM heroes");
// Mengambil hasilnya sebagai satu nilai (kolom pertama)
$totalHero = $stmtHero->fetchColumn();

// 2. Menghitung Total Skin
$stmtSkin = $pdo->query("SELECT COUNT(*) FROM skins");
$totalSkin = $stmtSkin->fetchColumn();

// 3. Menghitung Total Skill
$stmtSkill = $pdo->query("SELECT COUNT(*) FROM skills");
$totalSkill = $stmtSkill->fetchColumn();

?>

<main class="content-area">
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard Statistik</h1>
        </div>

        <div class="row">
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Hero</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalHero; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Skin</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalSkin; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-vest fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Total Skill</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalSkill; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-magic-wand-sparkles fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center mt-5">
            <div class="col-lg-10 col-xl-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Fitur Lainnya</h6>
                    </div>
                    <div class="card-body text-center p-5">
                        <i class="fas fa-cogs fa-4x text-gray-300 mb-4"></i>
                        <h4 class="text-gray-800">Fitur Lainnya Segera Hadir!</h4>
                        <p class="text-gray-600">Halaman untuk menambah dan melihat daftar hero sedang dalam pengembangan.</p>

                        <div class="mt-4">
                            <a href="#" class="btn btn-primary m-2"><i class="fas