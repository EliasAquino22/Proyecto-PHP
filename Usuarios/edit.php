<?php
require_once '../db.php';
$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    header('Location: index.php');
    exit;
}

$pdo = conectar();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $nombre = trim($_POST['nombre']);
    $password = $_POST['password'];

    if (empty($username) || empty($nombre)) {
        $error = 'El username y el nombre son obligatorios.';
    } else {
        try {
            // Actualizar contraseña solo si se proporciona una nueva
            if (!empty($password)) {
                $sql = "UPDATE usuarios SET username = :username, nombre = :nombre, password = :password WHERE id = :id";
                $params = ['username' => $username, 'nombre' => $nombre, 'password' => $password, 'id' => $id];
            } else {
                $sql = "UPDATE usuarios SET username = :username, nombre = :nombre WHERE id = :id";
                $params = ['username' => $username, 'nombre' => $nombre, 'id' => $id];
            }
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "El username '$username' ya está en uso.";
            } else {
                $error = "Error al actualizar: " . $e->getMessage();
            }
        }
    }
}

$stmt = $pdo->prepare('SELECT id, username, nombre FROM usuarios WHERE id = :id');
$stmt->execute(['id' => $id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    die("Usuario no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Editar Usuario</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($usuario['username']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre Completo</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Nueva Contraseña</label>
            <input type="password" class="form-control" id="password" name="password">
            <small class="form-text text-muted">Dejar en blanco para no cambiar la contraseña.</small>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>