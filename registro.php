<?php
include 'conexion.php';

$mensaje = "";
if (isset($_POST['usuario']) && isset($_POST['contraseña'])) {
    $usuario = trim($_POST['usuario']);
    $contrasena = $_POST['contraseña'];
    $rol = $_POST['rol'] ?? 'propietario';

    $roles_validos = ['propietario', 'veterinario', 'fundacion', 'adoptante'];
    if (!in_array($rol, $roles_validos)) {
        $mensaje = "❌ Rol no válido.";
    } elseif ($usuario === "" || strlen($contrasena) < 4) {
        $mensaje = "❌ Escribe un usuario y una contraseña de mínimo 4 caracteres.";
    } else {
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $stmt = $conexion->prepare("INSERT INTO usuarios (usuario, contraseña, rol) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $usuario, $hash, $rol);
        try {
            $stmt->execute();
            header("Location: index.php?registrado=1");
            exit();
        } catch (mysqli_sql_exception $e) {
            $mensaje = "❌ Ese usuario ya existe.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear usuario</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="formulario">
        <h2>Crear usuario</h2>
        <?php if ($mensaje): ?><p class="error"><?= htmlspecialchars($mensaje) ?></p><?php endif; ?>
        <form action="registro.php" method="POST">
            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" required>
            <label for="contraseña">Contraseña:</label>
            <input type="password" name="contraseña" required>
            <label for="rol">Soy:</label>
            <select name="rol">
                <option value="propietario">Propietario</option>
                <option value="veterinario">Veterinario</option>
                <option value="fundacion">Fundación</option>
                <option value="adoptante">Adoptante</option>
            </select>
            <button type="submit">Crear</button>
        </form>
        <p><a href="index.php">Volver al login</a></p>
    </div>
</body>
</html>