<?php
include 'sesion.php';

// Si enviaron el formulario, actualizar la mascota
if (isset($_POST['id']) && isset($_POST['nombre']) && isset($_POST['especie'])) {
    $id = (int)$_POST['id'];
    $nombre = trim($_POST['nombre']);
    $especie = $_POST['especie'];

    $raza = "";
    if (isset($_POST['raza'])) {
        $raza = trim($_POST['raza']);
    }

    $sexo = "desconocido";
    if (isset($_POST['sexo']) && $_POST['sexo'] != "") {
        $sexo = $_POST['sexo'];
    }

    $fecha = null;
    if (isset($_POST['fecha_nacimiento']) && $_POST['fecha_nacimiento'] != "") {
        $fecha = $_POST['fecha_nacimiento'];
    }

    $microchip = null;
    if (isset($_POST['microchip']) && trim($_POST['microchip']) != "") {
        $microchip = trim($_POST['microchip']);
    }

    // Revisar si otro registro ya tiene ese microchip
    if ($microchip != null) {
        $revisar = $conexion->prepare("SELECT id FROM mascotas WHERE microchip = ? AND id != ?");
        $revisar->bind_param("si", $microchip, $id);
        $revisar->execute();
        if ($revisar->get_result()->num_rows > 0) {
            header("Location: mascotas.php?error=" . urlencode("No se pudo actualizar, el microchip ya existe."));
            exit();
        }
    }

    $stmt = $conexion->prepare("UPDATE mascotas SET nombre = ?, especie = ?, raza = ?, sexo = ?, fecha_nacimiento = ?, microchip = ? WHERE id = ? AND id_usuario = ?");
    $stmt->bind_param("ssssssii", $nombre, $especie, $raza, $sexo, $fecha, $microchip, $id, $id_usuario);

    if ($stmt->execute()) {
        header("Location: mascotas.php?ok=" . urlencode("Mascota actualizada."));
    } else {
        header("Location: mascotas.php?error=" . urlencode("No se pudo actualizar la mascota."));
    }
    exit();
}

// Cargar los datos actuales de la mascota
$id = 0;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}

$stmt = $conexion->prepare("SELECT * FROM mascotas WHERE id = ? AND id_usuario = ?");
$stmt->bind_param("ii", $id, $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$mascota = $resultado->fetch_assoc();

if (!$mascota) {
    header("Location: mascotas.php?error=" . urlencode("Mascota no encontrada."));
    exit();
}

$raza_actual = "";
if ($mascota['raza'] != null) {
    $raza_actual = $mascota['raza'];
}

$fecha_actual = "";
if ($mascota['fecha_nacimiento'] != null) {
    $fecha_actual = $mascota['fecha_nacimiento'];
}

$microchip_actual = "";
if ($mascota['microchip'] != null) {
    $microchip_actual = $mascota['microchip'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar mascota</title>
    <style>
        body { background-color: #fdf8ee; font-family: Arial, sans-serif; color: #222; margin: 0; padding: 40px 16px; }
        .formulario { margin: 0 auto; background-color: #fff; border-radius: 20px; padding: 36px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .formulario h2 { margin-top: 0; }
        .formulario label { display: block; font-weight: bold; margin: 12px 0 6px; }
        .formulario input, .formulario select { width: 100%; box-sizing: border-box; padding: 12px; border: 1px solid #ddd; border-radius: 10px; }
        .formulario button[type="submit"] { margin-top: 18px; width: 100%; padding: 12px; background-color: #f7c948; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; }
        .formulario a { color: #1a7f5a; font-weight: bold; text-decoration: none; }
    </style>
    <link rel="stylesheet" href="tablas.css">
</head>
<body>
    <div class="formulario">
        <h2>Editar mascota</h2>

        <form action="editar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $mascota['id']; ?>">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($mascota['nombre']); ?>" required>

            <label for="especie">Especie:</label>
            <select id="especie" name="especie">
                <option value="perro" <?php if ($mascota['especie'] == 'perro') echo 'selected'; ?>>Perro</option>
                <option value="gato" <?php if ($mascota['especie'] == 'gato') echo 'selected'; ?>>Gato</option>
                <option value="ave" <?php if ($mascota['especie'] == 'ave') echo 'selected'; ?>>Ave</option>
                <option value="conejo" <?php if ($mascota['especie'] == 'conejo') echo 'selected'; ?>>Conejo</option>
                <option value="otro" <?php if ($mascota['especie'] == 'otro') echo 'selected'; ?>>Otro</option>
            </select>

            <label for="raza">Raza:</label>
            <input type="text" id="raza" name="raza" value="<?php echo htmlspecialchars($raza_actual); ?>">

            <label for="sexo">Sexo:</label>
            <select id="sexo" name="sexo">
                <option value="macho" <?php if ($mascota['sexo'] == 'macho') echo 'selected'; ?>>Macho</option>
                <option value="hembra" <?php if ($mascota['sexo'] == 'hembra') echo 'selected'; ?>>Hembra</option>
                <option value="desconocido" <?php if ($mascota['sexo'] == 'desconocido') echo 'selected'; ?>>No sé</option>
            </select>

            <label for="fecha_nacimiento">Fecha de nacimiento:</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($fecha_actual); ?>">

            <label for="microchip">Microchip (opcional):</label>
            <input type="text" id="microchip" name="microchip" value="<?php echo htmlspecialchars($microchip_actual); ?>">

            <button type="submit">Guardar cambios</button>
        </form>

        <p><a href="mascotas.php">Cancelar</a></p>
    </div>
</body>
</html>
