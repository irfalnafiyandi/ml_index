<?php
require_once '../koneksi.php';
header('Content-Type: application/json');

$heroId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($heroId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM heroes WHERE heroId = ?");
    $stmt->execute([$heroId]);
    $hero = $stmt->fetch();

    if ($hero) {
        echo json_encode(['status' => 'success', 'hero' => $hero]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Hero tidak ditemukan.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'ID Hero tidak valid.']);
}
?>