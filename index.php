<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetHome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <style>
        /* estilos generales de PetHome */
        body {
            background-color: #fdf8ee;
            font-family: Arial, sans-serif;
            color: #222;
            margin: 0;
        }

        .seccion {
            min-height: 100vh;
            padding-top: 40px;
            padding-bottom: 40px;
        }

        .logo {
            font-weight: bold;
            font-size: 50px;
            color: #222;
        }

        .huella {
            color: #f7c948;
        }

        .frase {
            color: #555;
            font-size: 18px;
        }

        /* caja del logo */
        .espacio-imagen {
            height: 380px;
            background-color: white;
            border-radius: 20px;
            margin-top: 30px;
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .espacio-imagen img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 14px;
        }

        /* tarjeta y formulario */
        .tarjeta,
        .formulario {
            background-color: #ffffff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .formulario {
            max-width: 520px;
            margin: 40px auto;
        }

        .tarjeta input[type="text"],
        .tarjeta input[type="password"],
        .formulario input,
        .formulario select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .boton-amarillo,
        .formulario button[type="submit"] {
            background-color: #f7c948;
            border: none;
            border-radius: 10px;
            width: 100%;
            padding: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .boton-amarillo:hover,
        .formulario button[type="submit"]:hover {
            background-color: #f2bb1f;
        }

        .link-verde,
        .formulario a {
            color: #1a7f5a;
            font-weight: bold;
            text-decoration: none;
        }

        .error {
            background-color: #fdecea;
            color: #9f2720;
            padding: 10px 14px;
            border-radius: 10px;
        }

        .ok {
            background-color: #e8f7f0;
            color: #1a7f5a;
            padding: 10px 14px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <section class="seccion">
        <div class="container-xl">
            <div class="row align-items-center">
                <!-- columna del logo -->
                <div class="col-md-6">
                    <h1 class="logo"><span class="huella">🐾</span> PetHome</h1>
                    <p class="frase">Más cuidado, más protección, más hogares.</p>

                    <div class="espacio-imagen">
                        <img src="PetHome Logo.jpeg" alt="Logo de PetHome">
                    </div>
                </div>

                <!-- columna del login -->
                <div class="col-md-6">
                    <div class="tarjeta">
                        <h2 class="fs-1 fw-bold">Iniciar sesión</h2>
                        <p class="fs-5 text-secondary mb-4">Bienvenido de nuevo a PetHome</p>

                        <?php if (isset($_GET['error'])) { ?>
                            <p class="error">Usuario o contraseña incorrectos.</p>
                        <?php } ?>

                        <?php if (isset($_GET['registrado'])) { ?>
                            <p class="ok">Usuario creado. Ya puedes iniciar sesión.</p>
                        <?php } ?>

                        <form action="validar.php" method="POST">
                            <p class="fw-bold mb-1">Usuario</p>
                            <input type="text" name="usuario" placeholder="Escribe tu usuario" required>

                            <p class="fw-bold mb-1">Contraseña</p>
                            <input type="password" name="contraseña" placeholder="Escribe tu contraseña" required>

                            <p><input type="checkbox"> Recordarme</p>

                            <button type="submit" class="btn boton-amarillo btn-lg">Iniciar sesión</button>
                        </form>

                        <p class="text-center mt-4">¿Aún no tienes cuenta? <a href="registro.php" class="link-verde">Regístrate</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
