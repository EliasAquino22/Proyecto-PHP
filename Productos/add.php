<?php
require_once '../db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $precio = $_POST['precio'];
    $cantidad = $_POST['cantidad'];

    // Validaciones básicas
    if (empty($nombre)) {
        $error = 'El nombre del producto es obligatorio.';
    } elseif (!is_numeric($precio) || $precio < 0) {
        $error = 'El precio debe ser un número positivo.';
    } elseif (!is_numeric($cantidad) || $cantidad < 0 || floor($cantidad) != $cantidad) {
        $error = 'La cantidad debe ser un número entero positivo.';
    } else {
        try {
            $pdo = conectar();
            $sql = "INSERT INTO productos (nombre, precio, cantidad) VALUES (:nombre, :precio, :cantidad)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['nombre' => $nombre, 'precio' => $precio, 'cantidad' => $cantidad]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "Error al guardar el producto: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Agregar Nuevo Producto</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" class="form-control" id="precio" name="precio" min="0" required>
        </div>
        <div class="mb-3">
            <label for="cantidad" class="form-label">Cantidad</label>
            <input type="number" class="form-control" id="cantidad" name="cantidad" min="0" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>