<?php
include 'sesion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    $stmt = $conexion->prepare("DELETE FROM mascotas WHERE id = ? AND id_usuario = ?");
    $stmt->bind_param("ii", $id, $id_usuario);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header("Location: mascotas.php?ok=" . urlencode("Mascota eliminada."));
    } else {
        header("Location: mascotas.php?error=" . urlencode("No se encontró la mascota."));
    }
    exit();
}

header("Location: mascotas.php");
exit();
?>
