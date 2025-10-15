<?php
require_once '../db.php';
$id = $_GET['id'] ?? null;

if ($id && is_numeric($id)) {
    try {
        $pdo = conectar();
        $sql = "DELETE FROM productos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
        // Manejar el error si es necesario
        die("Error al eliminar el producto.");
    }
}

header("Location: index.php");
exit;
?>