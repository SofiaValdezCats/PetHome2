<?php
session_start();
include 'conexion.php';

if (isset($_POST['usuario']) && isset($_POST['contraseña'])) {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contraseña'];

    $stmt = $conexion->prepare("SELECT contraseña, rol FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $fila = $resultado->fetch_assoc();
        if (password_verify($contrasena, $fila['contraseña'])) {
            $_SESSION['usuario'] = $usuario;
            $_SESSION['rol'] = $fila['rol'];
            header("Location: dashboard.php");
            exit();
        } 
    }
    header("Location: index.php?error=1");
    exit();
} else {
    echo "❌ No se recibieron los datos del formulario.";
}
?>