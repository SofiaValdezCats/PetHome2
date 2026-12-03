<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
include 'conexion.php';

$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'];

// Buscar el id del usuario que inició sesión
$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$id_usuario = $stmt->get_result()->fetch_assoc()['id'];

// Traer sus mascotas
$stmt = $conexion->prepare("SELECT id, nombre, especie, raza FROM mascotas WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$mascotas = $stmt->get_result();

// Traer las vacunas de sus mascotas
$stmt = $conexion->prepare("
    SELECT mascotas.nombre AS mascota, vacunas.nombre AS vacuna, vacunas.fecha_aplicacion, vacunas.proxima_dosis, vacunas.lote, vacunas.veterinaria
    FROM vacunas
    INNER JOIN mascotas ON vacunas.id_mascota = mascotas.id
    WHERE mascotas.id_usuario = ?
");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$vacunas = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetHome - Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        body {
            background-color: #fdf8ee;
            padding-top: 30px;
            padding-bottom: 40px;
        }

        .logo {
            font-weight: bold;
            font-size: 36px;
            color: #222;
        }

        .huella {
            color: #f7c948;
        }

        .tarjeta {
            background-color: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .boton-amarillo {
            background-color: #f7c948;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: bold;
            color: #222;
            text-decoration: none;
            display: inline-block;
        }

        .boton-amarillo:hover {
            background-color: #f2bb1f;
            color: #222;
        }

        .link-verde {
            color: #1a7f5a;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- parte de arriba -->
        <div class="tarjeta">
            <h1 class="logo"><span class="huella">🐾</span> PetHome</h1>
            <p class="fs-5">Hola, <b><?= htmlspecialchars($usuario) ?></b> (<?= htmlspecialchars($rol) ?>)</p>

            <a href="mascotas.php" class="boton-amarillo">Mis mascotas</a>
            <a href="datos.php" class="link-verde ms-3">Datos personales</a>
            <a href="logout.php" class="text-danger ms-3">Cerrar sesión</a>
        </div>

        <div class="row">
            <!-- lista de mascotas -->
            <div class="col-md-4">
                <div class="tarjeta">
                    <h3>🐶 Mis mascotas</h3>
                    <hr>
                    <?php if ($mascotas->num_rows > 0): ?>
                        <ul>
                            <?php while ($m = $mascotas->fetch_assoc()): ?>
                                <li>
                                    <b><?= htmlspecialchars($m['nombre']) ?></b> -
                                    <?= htmlspecialchars($m['especie']) ?>
                                    <?= $m['raza'] ? '(' . htmlspecialchars($m['raza']) . ')' : '' ?>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p>Todavía no tienes mascotas.</p>
                    <?php endif; ?>

                    <a href="mascotas.php" class="link-verde">+ Agregar mascota</a>
                </div>
            </div>

            <!-- tabla de vacunas -->
            <div class="col-md-8">
                <div class="tarjeta">
                    <h3>💉 Vacunas</h3>
                    <hr>
                    <?php if ($vacunas->num_rows > 0): ?>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Mascota</th>
                                    <th>Vacuna</th>
                                    <th>Aplicación</th>
                                    <th>Próxima dosis</th>
                                    <th>Lote</th>
                                    <th>Veterinaria</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($v = $vacunas->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($v['mascota']) ?></td>
                                        <td><?= htmlspecialchars($v['vacuna']) ?></td>
                                        <td><?= htmlspecialchars($v['fecha_aplicacion']) ?></td>
                                        <td><?= htmlspecialchars($v['proxima_dosis']) ?></td>
                                        <td><?= htmlspecialchars($v['lote']) ?></td>
                                        <td><?= htmlspecialchars($v['veterinaria']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>No hay vacunas registradas.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
