<?php
require_once '../koneksi.php';
header('Content-Type: application/json');

try {
    $heroId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if ($heroId > 0) {
        $stmt = $pdo->prepare("DELETE FROM heroes WHERE heroId = ?");
        $stmt->execute([$heroId]);
        echo json_encode(['status' => 'success', 'message' => 'Hero berhasil dihapus.']);
    } else {
        throw new Exception("ID Hero tidak valid.");
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>