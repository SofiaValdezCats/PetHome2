<?php
include 'sesion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['nombre'], $_POST['especie'])) {
    $id = (int)$_POST['id'];
    $nombre = trim($_POST['nombre']);
    $especie = $_POST['especie'];
    $raza = trim($_POST['raza'] ?? '');
    $sexo = $_POST['sexo'] ?? 'desconocido';
    $fecha = ($_POST['fecha_nacimiento'] ?? '') !== '' ? $_POST['fecha_nacimiento'] : null;
    $microchip = trim($_POST['microchip'] ?? '') !== '' ? trim($_POST['microchip']) : null;

    $stmt = $conexion->prepare("UPDATE mascotas SET nombre=?, especie=?, raza=?, sexo=?, fecha_nacimiento=?, microchip=?
                                WHERE id=? AND id_usuario=?");
    $stmt->bind_param("ssssssii", $nombre, $especie, $raza, $sexo, $fecha, $microchip, $id, $id_usuario);
    try {
        $stmt->execute();
        header("Location: mascotas.php?ok=" . urlencode("Mascota actualizada."));
    } catch (mysqli_sql_exception $e) {
        header("Location: mascotas.php?error=" . urlencode("No se pudo actualizar (¿microchip repetido?)"));
    }
    exit();
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $conexion->prepare("SELECT * FROM mascotas WHERE id = ? AND id_usuario = ?");
$stmt->bind_param("ii", $id, $id_usuario);
$stmt->execute();
$m = $stmt->get_result()->fetch_assoc();
if (!$m) {
    header("Location: mascotas.php?error=" . urlencode("Mascota no encontrada."));
    exit();
}
function sel($valor, $actual) { return $valor === $actual ? 'selected' : ''; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar mascota</title>
    <link rel="stylesheet" href="estilo.css">
    <link rel="stylesheet" href="tablas.css">
</head>
<body>
    <div class="formulario">
        <h2>✏️ Editar mascota</h2>
        <form action="editar.php" method="POST">
            <input type="hidden" name="id" value="<?= $m['id'] ?>">

            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($m['nombre']) ?>" required>

            <label for="especie">Especie:</label>
            <select name="especie">
                <?php foreach (['perro'=>'Perro','gato'=>'Gato','ave'=>'Ave','conejo'=>'Conejo','otro'=>'Otro'] as $v => $t): ?>
                    <option value="<?= $v ?>" <?= sel($v, $m['especie']) ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>

            <label for="raza">Raza:</label>
            <input type="text" name="raza" value="<?= htmlspecialchars($m['raza'] ?? '') ?>">

            <label for="sexo">Sexo:</label>
            <select name="sexo">
                <?php foreach (['macho'=>'Macho','hembra'=>'Hembra','desconocido'=>'No sé'] as $v => $t): ?>
                    <option value="<?= $v ?>" <?= sel($v, $m['sexo']) ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>

            <label for="fecha_nacimiento">Fecha de nacimiento:</label>
            <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($m['fecha_nacimiento'] ?? '') ?>">

            <label for="microchip">Microchip (opcional):</label>
            <input type="text" name="microchip" value="<?= htmlspecialchars($m['microchip'] ?? '') ?>">

            <button type="submit">Guardar cambios</button>
        </form>
        <p><a href="mascotas.php">Cancelar</a></p>
    </div>
</body>
</html>