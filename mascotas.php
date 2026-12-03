<?php
include 'sesion.php';


$stmt = $conexion->prepare("SELECT id, nombre, especie, raza, sexo, fecha_nacimiento FROM mascotas WHERE id_usuario = ? ORDER BY nombre");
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
    <link rel="stylesheet" href="tablas.css">
</head>
<body>
    <div class="formulario">
        <h2>🐾 Mis Mascotas</h2>

        <?php if (isset($_GET['ok'])): ?><p class="ok">✅ <?= htmlspecialchars($_GET['ok'] == 1 ? 'Mascota guardada.' : $_GET['ok']) ?></p><?php endif; ?>
        <?php if (isset($_GET['error'])): ?><p class="error">❌ <?= htmlspecialchars($_GET['error']) ?></p><?php endif; ?>

        <!-- Lista de mascotas con las acciones del CRUD -->
        <?php if ($lista->num_rows > 0): ?>
        <table>
            <tr>
                <th>Nombre</th><th>Especie</th><th>Raza</th><th>Sexo</th><th>Nacimiento</th><th>Acciones</th>
            </tr>
            <?php while ($m = $lista->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($m['nombre']) ?></td>
                <td><?= htmlspecialchars($m['especie']) ?></td>
                <td><?= htmlspecialchars($m['raza'] ?? '') ?></td>
                <td><?= htmlspecialchars($m['sexo']) ?></td>
                <td><?= htmlspecialchars($m['fecha_nacimiento'] ?? '') ?></td>
                <td>
                    <a class="btn" href="vacunas.php?id=<?= $m['id'] ?>">💉 Vacunas</a>
                    <a class="btn" href="editar.php?id=<?= $m['id'] ?>">✏️ Editar</a>
                    <form class="en-linea" action="eliminar.php" method="POST"
                          onsubmit="return confirm('¿Eliminar a <?= htmlspecialchars($m['nombre'], ENT_QUOTES) ?> y todas sus vacunas?');">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <button type="submit" class="btn btn-rojo">🗑️ Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
            <p>Aún no has registrado mascotas.</p>
        <?php endif; ?>

        <hr>
        <h3>Agregar mascota</h3>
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
        <p>
            <a href="dashboard.php">🏠 Dashboard</a> |
            <a href="reporte.php">📊 Reporte de vacunas</a> |
            <a href="datos.php">Volver</a> |
            <a href="logout.php">Cerrar sesión</a>
        </p>
    </div>
</body>
</html>