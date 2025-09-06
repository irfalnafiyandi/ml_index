<?php
require_once '../koneksi.php';
header('Content-Type: application/json');

try {
    $sql = "UPDATE heroes SET 
                heroNama = ?, 
                heroRole = ?, 
                heroSpecialty = ?, 
                heroHp = ?, 
                heroPhysicalAttack = ?, 
                heroPhysicalDefense = ?, 
                heroMovementSpeed = ?
            WHERE heroId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['heroNama'],
        $_POST['heroRole'],
        $_POST['heroSpecialty'],
        $_POST['heroHp'],
        $_POST['heroPhysicalAttack'],
        $_POST['heroPhysicalDefense'],
        $_POST['heroMovementSpeed'],
        $_POST['heroId']
    ]);

    echo json_encode(['status' => 'success', 'message' => 'Data hero berhasil diperbarui!']);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>