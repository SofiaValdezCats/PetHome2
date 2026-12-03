<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
include 'conexion.php';

// Buscar el id del usuario que inició sesión
$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $_SESSION['usuario']);
$stmt->execute();
$id_usuario = $stmt->get_result()->fetch_assoc()['id'];

// Traer SUS mascotas
$stmt = $conexion->prepare("SELECT nombre, especie, raza, sexo, fecha_nacimiento FROM mascotas WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$lista = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Mascotas</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="formulario">
        <h2>🐾 Mis Mascotas</h2>

        <?php if (isset($_GET['ok'])): ?>
            <p class="ok">✅ Mascota guardada.</p>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <p class="error">❌ <?= htmlspecialchars($_GET['error']) ?></p>
        <?php endif; ?>

        <!-- Lista de mascotas ya registradas -->
        <?php if ($lista->num_rows > 0): ?>
            <ul>
            <?php while ($m = $lista->fetch_assoc()): ?>
                <li>
                    <b><?= htmlspecialchars($m['nombre']) ?></b> -
                    <?= htmlspecialchars($m['especie']) ?>
                    <?= $m['raza'] ? '(' . htmlspecialchars($m['raza']) . ')' : '' ?>,
                    <?= htmlspecialchars($m['sexo']) ?>
                </li>
            <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>Aún no has registrado mascotas.</p>
        <?php endif; ?>

        <hr>
        <h3>Agregar mascota</h3>
        <!-- Formulario que envía los datos a guardar_mascota.php -->
        <form action="guardar_mascota.php" method="POST">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" required>

            <label for="especie">Especie:</label>
            <select name="especie" required>
                <option value="perro">Perro</option>
                <option value="gato">Gato</option>
                <option value="ave">Ave</option>
                <option value="conejo">Conejo</option>
                <option value="otro">Otro</option>
            </select>

            <label for="raza">Raza:</label>
            <input type="text" name="raza">

            <label for="sexo">Sexo:</label>
            <select name="sexo">
                <option value="macho">Macho</option>
                <option value="hembra">Hembra</option>
                <option value="desconocido">No sé</option>
            </select>

            <label for="fecha_nacimiento">Fecha de nacimiento:</label>
            <input type="date" name="fecha_nacimiento">

            <label for="microchip">Microchip (opcional):</label>
            <input type="text" name="microchip">

            <button type="submit">Guardar mascota</button>
        </form>
        <p><a href="dashboard.php">🏠 Dashboard</a> | <a href="datos.php">Datos personales</a> | <a href="logout.php">Cerrar sesión</a></p>
    </div>
</body>
</html>