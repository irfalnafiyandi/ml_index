<?php
require_once '../koneksi.php';

header('Content-Type: application/json');

try {
    // Menambahkan hero baru dengan nama default dan gambar default
    $stmt = $pdo->prepare("INSERT INTO heroes (heroNama, heroImageFile) VALUES (?, ?)");
    $stmt->execute(['Hero Baru', 'default_hero.png']);

    // Mendapatkan ID dari hero yang baru saja dibuat
    $newHeroId = $pdo->lastInsertId();

    // Mengambil data hero yang baru dibuat untuk dikembalikan
    $stmtFetch = $pdo->prepare("SELECT * FROM heroes WHERE heroId = ?");
    $stmtFetch->execute([$newHeroId]);
    $newHero = $stmtFetch->fetch();

    echo json_encode(['status' => 'success', 'hero' => $newHero]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>