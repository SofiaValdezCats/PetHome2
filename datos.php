<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Datos Personales</title>
        <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="formulario">
        <h2>Formulario de Datos</h2>
        <p>Bienvenido, <b><?= htmlspecialchars($_SESSION['usuario']) ?></b>
        (rol: <b><?= htmlspecialchars($_SESSION['rol']) ?></b>)</p>

        <!-- Mensaje distinto según el rol -->
        <?php if ($_SESSION['rol'] === 'veterinario'): ?>
            <p>🩺 Panel veterinario: aquí irá el historial clínico.</p>
        <?php elseif ($_SESSION['rol'] === 'fundacion'): ?>
            <p>🏠 Panel fundación: aquí irán las adopciones.</p>
        <?php elseif ($_SESSION['rol'] === 'adoptante'): ?>
            <p>❤️ Panel adoptante: aquí irán las postulaciones.</p>
        <?php elseif ($_SESSION['rol'] === 'administrador'): ?>
            <p>⚙️ Panel administrador: aquí irán roles y permisos.</p>
        <?php else: ?>
            <p>🐶 Panel propietario: aquí irán tus mascotas.</p>
        <?php endif; ?>

        <!-- Formulario que envia los datos a guardar_datos.php -->
         <form action="guardar_datos.php" method="POST">
            <!-- Campo para el nombre -->
             <label for="nombre">Nombre:</label>
             <input type="text" name="nombre" required>

             <!-- Campo para el apellido -->
                <label for="apellido">Apellido:</label>
                <input type="text" name="apellido" required>
    
                <!-- Campo para el correo electronico-->
                <label for="correo">Correo Electronico:</label>
                <input type="email" name="correo" required>
    
                <!-- Campo para numero de telefono -->
                 <label for="telefono">Telefono:</label>
                 <input type="text" name="telefono" required>
    
                 <!-- Boton para enviar -->
                    <button type="submit">Guardar</button>

         </form>
         <p><a href="dashboard.php">🏠 Dashboard</a> | <a href="mascotas.php">🐾 Mis mascotas</a></p>
         <P><a href="logout.php">Cerrar Sesión</a></P>
    </div>
</body>
</html>