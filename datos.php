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
        <style>
            body { background-color: #fdf8ee; font-family: Arial, sans-serif; color: #222; margin: 0; padding: 40px 16px; }
            .formulario { max-width: 520px; margin: 0 auto; background-color: #fff; border-radius: 20px; padding: 36px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
            .formulario h2 { margin-top: 0; }
            .formulario label { display: block; font-weight: bold; margin: 12px 0 6px; }
            .formulario input { width: 100%; box-sizing: border-box; padding: 12px; border: 1px solid #ddd; border-radius: 10px; }
            .formulario button[type="submit"] { margin-top: 18px; width: 100%; padding: 12px; background-color: #f7c948; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; }
            .formulario a { color: #1a7f5a; font-weight: bold; text-decoration: none; }
        </style>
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