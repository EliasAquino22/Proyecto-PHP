<?php
require_once '../db.php';
$id = $_GET['id'] ?? null;

if ($id && is_numeric($id)) {
    try {
        $pdo = conectar();
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
        die("Error al eliminar el usuario.");
    }
}

header("Location: index.php");
exit;
?>