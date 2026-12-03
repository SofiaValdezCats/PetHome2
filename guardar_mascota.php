<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
include 'conexion.php';

if (isset($_POST['nombre'], $_POST['especie'])) {
    $nombre = trim($_POST['nombre']);
    $especie = $_POST['especie'];
    $raza = trim($_POST['raza'] ?? '');
    $sexo = $_POST['sexo'] ?? 'desconocido';
    // Los campos opcionales vacíos se guardan como NULL
    $fecha = ($_POST['fecha_nacimiento'] ?? '') !== '' ? $_POST['fecha_nacimiento'] : null;
    $microchip = trim($_POST['microchip'] ?? '') !== '' ? trim($_POST['microchip']) : null;

    // Buscar el id del dueño (el usuario que inició sesión)
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $_SESSION['usuario']);
    $stmt->execute();
    $id_usuario = $stmt->get_result()->fetch_assoc()['id'];

    // Insertar la mascota
    $stmt = $conexion->prepare("INSERT INTO mascotas (id_usuario, nombre, especie, raza, sexo, fecha_nacimiento, microchip)
    VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $id_usuario, $nombre, $especie, $raza, $sexo, $fecha, $microchip);

    try {
        $stmt->execute();
        header("Location: mascotas.php?ok=1");
    } catch (mysqli_sql_exception $e) {
        header("Location: mascotas.php?error=" . urlencode("No se pudo guardar (¿microchip repetido?)"));
    }
    exit();
} else {
    echo "Faltan datos del formulario.";
}
?>
<p><a href="mascotas.php">Volver</a></p>