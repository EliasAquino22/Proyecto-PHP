<?php
require_once '../db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $nombre = trim($_POST['nombre']);
    $password = $_POST['password']; // Contraseña en texto plano

    if (empty($username) || empty($nombre) || empty($password)) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        /*
         * NOTA IMPORTANTE SOBRE CONTRASEÑAS:
         * Para esta práctica, guardamos la contraseña como texto plano.
         * En un sistema real, NUNCA hagas esto. Deberías usar hashing:
         * $hashed_password = password_hash($password, PASSWORD_DEFAULT);
         * Y guardar $hashed_password en la base de datos.
        */
        try {
            $pdo = conectar();
            $sql = "INSERT INTO usuarios (username, nombre, password) VALUES (:username, :nombre, :password)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['username' => $username, 'nombre' => $nombre, 'password' => $password]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            // Código 23000 es para violación de integridad (ej. username duplicado)
            if ($e->getCode() == 23000) {
                $error = "El nombre de usuario '$username' ya existe.";
            } else {
                $error = "Error al agregar el usuario: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Agregar Nuevo Usuario</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre Completo</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>