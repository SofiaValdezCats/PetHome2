<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
include 'conexion.php';

if (isset($_POST['nombre'], $_POST['apellido'], $_POST['correo'], $_POST['telefono'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];

    $stmt = $conexion->prepare("INSERT INTO datos_personales (nombre, apellido, correo, telefono)
    VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $apellido, $correo, $telefono);

    if ($stmt->execute()) {
        echo "Datos guardados exitosamente.";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);
} else {
    echo "Faltan datos del formulario.";
}
?>
<p><a href="datos.php">Volver</a></p>


