<?php
include 'sesion.php';

$id_mascota = (int)($_POST['id_mascota'] ?? $_GET['id'] ?? 0);

// Verificar que la mascota sea del usuario que inició sesión
$stmt = $conexion->prepare("SELECT id, nombre, especie FROM mascotas WHERE id = ? AND id_usuario = ?");
$stmt->bind_param("ii", $id_mascota, $id_usuario);
$stmt->execute();
$mascota = $stmt->get_result()->fetch_assoc();

if (!$mascota) {
    header("Location: mascotas.php?error=" . urlencode("Mascota no encontrada."));
    exit();
}

$mensaje = "";

// Eliminar vacuna
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    $id_vacuna = (int)($_POST['id_vacuna'] ?? 0);
    $stmt = $conexion->prepare("DELETE FROM vacunas WHERE id = ? AND id_mascota = ?");
    $stmt->bind_param("ii", $id_vacuna, $id_mascota);
    $stmt->execute();
    header("Location: vacunas.php?id=" . $id_mascota . "&ok=" . urlencode("Vacuna eliminada."));
    exit();
}

// Guardar nueva vacuna o editar una existente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'], $_POST['fecha_aplicacion'])) {
    $nombre = trim($_POST['nombre']);
    $fecha_aplicacion = $_POST['fecha_aplicacion'];
    $lote = trim($_POST['lote'] ?? '') !== '' ? trim($_POST['lote']) : null;
    $veterinaria = trim($_POST['veterinaria'] ?? '') !== '' ? trim($_POST['veterinaria']) : null;
    $id_vacuna = (int)($_POST['id_vacuna'] ?? 0);

    if ($nombre === "" || $fecha_aplicacion === "") {
        $mensaje = "❌ El nombre de la vacuna y la fecha son obligatorios.";
    } elseif ($id_vacuna > 0) {
        $stmt = $conexion->prepare("UPDATE vacunas SET nombre=?, fecha_aplicacion=?, lote=?, veterinaria=? WHERE id=? AND id_mascota=?");
        $stmt->bind_param("ssssii", $nombre, $fecha_aplicacion, $lote, $veterinaria, $id_vacuna, $id_mascota);
        $stmt->execute();
        header("Location: vacunas.php?id=" . $id_mascota . "&ok=" . urlencode("Vacuna actualizada."));
        exit();
    } else {
        $stmt = $conexion->prepare("INSERT INTO vacunas (id_mascota, nombre, fecha_aplicacion, lote, veterinaria) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $id_mascota, $nombre, $fecha_aplicacion, $lote, $veterinaria);
        $stmt->execute();
        header("Location: vacunas.php?id=" . $id_mascota . "&ok=" . urlencode("Vacuna registrada."));
        exit();
    }
}

// Si dio clic en Editar, cargar esa vacuna en el formulario
$editar_vacuna = null;
if (isset($_GET['editar'])) {
    $id_editar = (int)$_GET['editar'];
    $stmt = $conexion->prepare("SELECT * FROM vacunas WHERE id = ? AND id_mascota = ?");
    $stmt->bind_param("ii", $id_editar, $id_mascota);
    $stmt->execute();
    $editar_vacuna = $stmt->get_result()->fetch_assoc();
}

// Traer las vacunas de esta mascota
$stmt = $conexion->prepare("SELECT id, nombre, fecha_aplicacion, lote, veterinaria FROM vacunas WHERE id_mascota = ? ORDER BY fecha_aplicacion DESC");
$stmt->bind_param("i", $id_mascota);
$stmt->execute();
$vacunas = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vacunas de <?= htmlspecialchars($mascota['nombre']) ?></title>
    <link rel="stylesheet" href="estilo.css">
    <link rel="stylesheet" href="tablas.css">
</head>
<body>
    <div class="formulario">
        <h2>💉 Vacunas de <?= htmlspecialchars($mascota['nombre']) ?></h2>

        <?php if (isset($_GET['ok'])): ?><p class="ok">✅ <?= htmlspecialchars($_GET['ok']) ?></p><?php endif; ?>
        <?php if ($mensaje): ?><p class="error"><?= htmlspecialchars($mensaje) ?></p><?php endif; ?>

        <?php if ($vacunas->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Vacuna</th><th>Aplicación</th><th>Lote</th><th>Veterinaria</th><th>Acciones</th>
                </tr>
                <?php while ($v = $vacunas->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($v['nombre']) ?></td>
                    <td><?= htmlspecialchars($v['fecha_aplicacion']) ?></td>
                    <td><?= htmlspecialchars($v['lote'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($v['veterinaria'] ?? '-') ?></td>
                    <td>
                        <a class="btn" href="vacunas.php?id=<?= $id_mascota ?>&editar=<?= $v['id'] ?>">✏️ Editar</a>
                        <form class="en-linea" action="vacunas.php?id=<?= $id_mascota ?>" method="POST"
                              onsubmit="return confirm('¿Eliminar esta vacuna?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id_mascota" value="<?= $id_mascota ?>">
                            <input type="hidden" name="id_vacuna" value="<?= $v['id'] ?>">
                            <button type="submit" class="btn btn-rojo">🗑️ Eliminar</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>Aún no hay vacunas registradas para esta mascota.</p>
        <?php endif; ?>

        <hr>
        <h3><?= $editar_vacuna ? '✏️ Editar vacuna' : 'Agregar vacuna' ?></h3>
        <form action="vacunas.php?id=<?= $id_mascota ?>" method="POST">
            <input type="hidden" name="id_mascota" value="<?= $id_mascota ?>">
            <?php if ($editar_vacuna): ?>
                <input type="hidden" name="id_vacuna" value="<?= $editar_vacuna['id'] ?>">
            <?php endif; ?>

            <label for="nombre">Vacuna:</label>
            <input type="text" name="nombre" maxlength="100" value="<?= htmlspecialchars($editar_vacuna['nombre'] ?? '') ?>" required>

            <label for="fecha_aplicacion">Fecha de aplicación:</label>
            <input type="date" name="fecha_aplicacion" value="<?= htmlspecialchars($editar_vacuna['fecha_aplicacion'] ?? '') ?>" required>

            <label for="lote">Lote (opcional):</label>
            <input type="text" name="lote" maxlength="100" value="<?= htmlspecialchars($editar_vacuna['lote'] ?? '') ?>">

            <label for="veterinaria">Veterinaria (opcional):</label>
            <input type="text" name="veterinaria" maxlength="100" value="<?= htmlspecialchars($editar_vacuna['veterinaria'] ?? '') ?>">

            <button type="submit"><?= $editar_vacuna ? 'Guardar cambios' : 'Guardar vacuna' ?></button>
            <?php if ($editar_vacuna): ?>
                <p><a href="vacunas.php?id=<?= $id_mascota ?>">Cancelar edición</a></p>
            <?php endif; ?>
        </form>

        <p><a href="dashboard.php">🏠 Dashboard</a> | <a href="mascotas.php">Volver a mascotas</a> | <a href="reporte.php">📊 Reporte general</a></p>
    </div>
</body>
</html>
