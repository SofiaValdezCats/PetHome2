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
    <style>
        body { background-color: #fdf8ee; font-family: Arial, sans-serif; color: #222; margin: 0; padding: 40px 16px; }
        .formulario { max-width: 520px; margin: 0 auto; background-color: #fff; border-radius: 20px; padding: 36px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .formulario h2 { margin-top: 0; }
        .formulario label { display: block; font-weight: bold; margin: 12px 0 6px; }
        .formulario input, .formulario select { width: 100%; box-sizing: border-box; padding: 12px; border: 1px solid #ddd; border-radius: 10px; }
        .formulario button[type="submit"] { margin-top: 18px; width: 100%; padding: 12px; background-color: #f7c948; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; }
        .formulario a { color: #1a7f5a; font-weight: bold; text-decoration: none; }
        .error { background-color: #fdecea; color: #9f2720; padding: 10px 14px; border-radius: 10px; }
    </style>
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