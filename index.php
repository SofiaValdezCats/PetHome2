<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UFT-8">
        <title>Login</title>
        <link rel="stylesheet" href="estilo.css">

    </head>

    <body>
        <div class="formulario">
            <h2>Iniciar Sesión</h2>

            <?php if (isset($_GET['error'])): ?>
                <p class="error"> ❌ Usuario o contraseña incorrectos.</p>
                <?php endif; ?>
                <?php if (isset($_GET['registrado'])): ?>
                    <p class="ok">✅ Usuario creado. Ya puedes iniciar sesión.
                <?php endif; ?>

                <form action="validar.php" method="POST">
                    <!-- Campo para el usuario -->
                     <label for="usuario">Usuario:</label>
                     <input type="text" name="usuario" required>
                    <!-- campo para la contraseña -->
                     <label for="contraseña">Contraseña:</label>
                     <input type="password" name="contraseña" required>
                     <!-- Boton para enviar -->
                      <button type="submit">Ingresar</button>
                </form>
                <p><a href="registro.php">Crear usuario</a></p>
        </div>
    </body>
</html>