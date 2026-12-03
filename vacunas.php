<?php
include 'sesion.php';

// Obtener el id de la mascota (puede venir por POST o por GET)
$id_mascota = 0;
if (isset($_POST['id_mascota'])) {
    $id_mascota = (int)$_POST['id_mascota'];
} elseif (isset($_GET['id'])) {
    $id_mascota = (int)$_GET['id'];
}

// Comprobar que la mascota exista y pertenezca al usuario
$stmt = $conexion->prepare("SELECT id, nombre, especie FROM mascotas WHERE id = ? AND id_usuario = ?");
$stmt->bind_param("ii", $id_mascota, $id_usuario);
$stmt->execute();
$mascota = $stmt->get_result()->fetch_assoc();

if (!$mascota) {
    header("Location: mascotas.php?error=" . urlencode("Mascota no encontrada."));
    exit();
}

$mensaje = "";

// Eliminar una vacuna
if (isset($_POST['accion']) && $_POST['accion'] == 'eliminar') {
    $id_vacuna = 0;
    if (isset($_POST['id_vacuna'])) {
        $id_vacuna = (int)$_POST['id_vacuna'];
    }

    $stmt = $conexion->prepare("DELETE FROM vacunas WHERE id = ? AND id_mascota = ?");
    $stmt->bind_param("ii", $id_vacuna, $id_mascota);
    $stmt->execute();

    header("Location: vacunas.php?id=" . $id_mascota . "&ok=" . urlencode("Vacuna eliminada."));
    exit();
}

// Guardar vacuna nueva o actualizar una existente
if (isset($_POST['nombre']) && isset($_POST['fecha_aplicacion'])) {
    $nombre = trim($_POST['nombre']);
    $fecha_aplicacion = $_POST['fecha_aplicacion'];

    $lote = null;
    if (isset($_POST['lote']) && trim($_POST['lote']) != "") {
        $lote = trim($_POST['lote']);
    }

    $veterinaria = null;
    if (isset($_POST['veterinaria']) && trim($_POST['veterinaria']) != "") {
        $veterinaria = trim($_POST['veterinaria']);
    }

    $id_vacuna = 0;
    if (isset($_POST['id_vacuna'])) {
        $id_vacuna = (int)$_POST['id_vacuna'];
    }

    if ($nombre == "" || $fecha_aplicacion == "") {
        $mensaje = "El nombre de la vacuna y la fecha son obligatorios.";
    } elseif ($id_vacuna > 0) {
        $stmt = $conexion->prepare("UPDATE vacunas SET nombre = ?, fecha_aplicacion = ?, lote = ?, veterinaria = ? WHERE id = ? AND id_mascota = ?");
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

// Si el usuario eligió editar, buscar los datos de esa vacuna
$modo_editar = false;
$vac_id = 0;
$vac_nombre = "";
$vac_fecha = "";
$vac_lote = "";
$vac_veterinaria = "";

if (isset($_GET['editar'])) {
    $id_editar = (int)$_GET['editar'];
    $stmt = $conexion->prepare("SELECT * FROM vacunas WHERE id = ? AND id_mascota = ?");
    $stmt->bind_param("ii", $id_editar, $id_mascota);
    $stmt->execute();
    $fila_editar = $stmt->get_result()->fetch_assoc();

    if ($fila_editar) {
        $modo_editar = true;
        $vac_id = $fila_editar['id'];
        $vac_nombre = $fila_editar['nombre'];
        $vac_fecha = $fila_editar['fecha_aplicacion'];
        if ($fila_editar['lote'] != null) {
            $vac_lote = $fila_editar['lote'];
        }
        if ($fila_editar['veterinaria'] != null) {
            $vac_veterinaria = $fila_editar['veterinaria'];
        }
    }
}

// Consultar todas las vacunas de la mascota
$stmt = $conexion->prepare("SELECT id, nombre, fecha_aplicacion, lote, veterinaria FROM vacunas WHERE id_mascota = ? ORDER BY fecha_aplicacion DESC");
$stmt->bind_param("i", $id_mascota);
$stmt->execute();
$vacunas = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vacunas de <?php echo htmlspecialchars($mascota['nombre']); ?></title>
    <style>
        body { background-color: #fdf8ee; font-family: Arial, sans-serif; color: #222; margin: 0; padding: 40px 16px; }
        .formulario { margin: 0 auto; background-color: #fff; border-radius: 20px; padding: 36px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .formulario h2, .formulario h3 { margin-top: 0; }
        .formulario label { display: block; font-weight: bold; margin: 12px 0 6px; }
        .formulario input { width: 100%; box-sizing: border-box; padding: 12px; border: 1px solid #ddd; border-radius: 10px; }
        .formulario button[type="submit"] { margin-top: 18px; width: 100%; padding: 12px; background-color: #f7c948; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; }
        .formulario a { color: #1a7f5a; font-weight: bold; text-decoration: none; }
        .error { background-color: #fdecea; color: #9f2720; padding: 10px 14px; border-radius: 10px; }
        .ok { background-color: #e8f7f0; color: #1a7f5a; padding: 10px 14px; border-radius: 10px; }
    </style>
    <link rel="stylesheet" href="tablas.css">
</head>
<body>
    <div class="formulario">
        <h2>Vacunas de <?php echo htmlspecialchars($mascota['nombre']); ?></h2>

        <?php if (isset($_GET['ok'])) { ?>
            <p class="ok"><?php echo htmlspecialchars($_GET['ok']); ?></p>
        <?php } ?>

        <?php if ($mensaje != "") { ?>
            <p class="error"><?php echo htmlspecialchars($mensaje); ?></p>
        <?php } ?>

        <?php if ($vacunas->num_rows > 0) { ?>
            <table>
                <tr>
                    <th>Vacuna</th>
                    <th>Aplicación</th>
                    <th>Lote</th>
                    <th>Veterinaria</th>
                    <th>Acciones</th>
                </tr>
                <?php while ($v = $vacunas->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($v['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($v['fecha_aplicacion']); ?></td>
                    <td><?php if ($v['lote'] != null && $v['lote'] != "") { echo htmlspecialchars($v['lote']); } else { echo "-"; } ?></td>
                    <td><?php if ($v['veterinaria'] != null && $v['veterinaria'] != "") { echo htmlspecialchars($v['veterinaria']); } else { echo "-"; } ?></td>
                    <td>
                        <a class="btn" href="vacunas.php?id=<?php echo $id_mascota; ?>&editar=<?php echo $v['id']; ?>">Editar</a>
                        <form class="en-linea" action="vacunas.php?id=<?php echo $id_mascota; ?>" method="POST" onsubmit="return confirm('¿Eliminar esta vacuna?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id_mascota" value="<?php echo $id_mascota; ?>">
                            <input type="hidden" name="id_vacuna" value="<?php echo $v['id']; ?>">
                            <button type="submit" class="btn btn-rojo">Eliminar</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p>Aún no hay vacunas registradas para esta mascota.</p>
        <?php } ?>

        <hr>

        <h3><?php if ($modo_editar) { echo "Editar vacuna"; } else { echo "Agregar vacuna"; } ?></h3>

        <form action="vacunas.php?id=<?php echo $id_mascota; ?>" method="POST">
            <input type="hidden" name="id_mascota" value="<?php echo $id_mascota; ?>">
            <?php if ($modo_editar) { ?>
                <input type="hidden" name="id_vacuna" value="<?php echo $vac_id; ?>">
            <?php } ?>

            <label for="nombre">Vacuna:</label>
            <input type="text" id="nombre" name="nombre" maxlength="100" value="<?php echo htmlspecialchars($vac_nombre); ?>" required>

            <label for="fecha_aplicacion">Fecha de aplicación:</label>
            <input type="date" id="fecha_aplicacion" name="fecha_aplicacion" value="<?php echo htmlspecialchars($vac_fecha); ?>" required>

            <label for="lote">Lote (opcional):</label>
            <input type="text" id="lote" name="lote" maxlength="100" value="<?php echo htmlspecialchars($vac_lote); ?>">

            <label for="veterinaria">Veterinaria (opcional):</label>
            <input type="text" id="veterinaria" name="veterinaria" maxlength="100" value="<?php echo htmlspecialchars($vac_veterinaria); ?>">

            <button type="submit"><?php if ($modo_editar) { echo "Guardar cambios"; } else { echo "Guardar vacuna"; } ?></button>

            <?php if ($modo_editar) { ?>
                <p><a href="vacunas.php?id=<?php echo $id_mascota; ?>">Cancelar edición</a></p>
            <?php } ?>
        </form>

        <p>
            <a href="dashboard.php">Dashboard</a> |
            <a href="mascotas.php">Volver a mascotas</a> |
            <a href="reporte.php">Reporte general</a>
        </p>
    </div>
</body>
</html>
