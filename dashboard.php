<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
include 'conexion.php';

$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'] ?? 'propietario';

$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$userRow = $stmt->get_result()->fetch_assoc();
$id_usuario = $userRow['id'] ?? 0;

$stmt = $conexion->prepare("SELECT id, nombre, especie, raza, sexo, fecha_nacimiento FROM mascotas WHERE id_usuario = ? ORDER BY id DESC");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$mascotas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt = $conexion->prepare(
    "SELECT v.nombre AS vacuna, v.fecha_aplicacion, v.proxima_dosis, v.lote, v.veterinaria, m.nombre AS mascota
     FROM vacunas v
     INNER JOIN mascotas m ON m.id = v.id_mascota
     WHERE m.id_usuario = ?
     ORDER BY v.proxima_dosis ASC, v.fecha_aplicacion DESC"
);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$vacunas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$totalMascotas = count($mascotas);
$totalVacunas = count($vacunas);
$proximaVacuna = null;
foreach ($vacunas as $v) {
    if (!empty($v['proxima_dosis'])) {
        $proximaVacuna = $v;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetHome - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #fdf8ee;
            color: #222;
        }
        .logo {
            font-weight: bold;
            font-size: 28px;
            color: #222;
            text-decoration: none;
        }
        .huella {
            color: #f7c948;
        }
        .tarjeta {
            background-color: #ffffff;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            height: 100%;
        }
        .boton-amarillo {
            background-color: #f7c948;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            color: #222;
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
        .link-verde:hover {
            text-decoration: underline;
        }
        .badge-rol {
            background-color: #e8f7f0;
            color: #1a7f5a;
            font-weight: 600;
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 14px;
        }
        .kpi-num {
            font-size: 36px;
            font-weight: 800;
            color: #222;
            margin: 6px 0 0;
        }
    </style>
</head>
<body>
    <div class="container-xl py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <span class="logo"><span class="huella">🐾</span> PetHome</span>
                <span class="badge-rol ms-2"><?= htmlspecialchars($rol) ?></span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="text-secondary me-2">Hola, <b><?= htmlspecialchars($usuario) ?></b></span>
                <a href="datos.php" class="btn btn-outline-secondary btn-sm rounded-3">Datos personales</a>
                <a href="mascotas.php" class="btn boton-amarillo btn-sm px-3">Mis mascotas</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-3">Cerrar sesión</a>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="tarjeta">
                    <span class="text-secondary fw-semibold">Mascotas registradas</span>
                    <p class="kpi-num"><?= $totalMascotas ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tarjeta">
                    <span class="text-secondary fw-semibold">Vacunas aplicadas</span>
                    <p class="kpi-num"><?= $totalVacunas ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tarjeta">
                    <span class="text-secondary fw-semibold">Próxima dosis</span>
                    <?php if ($proximaVacuna): ?>
                        <p class="kpi-num fs-3"><?= htmlspecialchars($proximaVacuna['proxima_dosis']) ?></p>
                        <small class="text-secondary"><?= htmlspecialchars($proximaVacuna['vacuna']) ?> · <?= htmlspecialchars($proximaVacuna['mascota']) ?></small>
                    <?php else: ?>
                        <p class="kpi-num fs-4 text-secondary">Sin pendientes</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="tarjeta">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="fs-4 fw-bold mb-0">🐶 Mis Mascotas</h2>
                        <a href="mascotas.php" class="link-verde">+ Agregar</a>
                    </div>
                    <?php if ($totalMascotas > 0): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($mascotas as $m): ?>
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                    <div>
                                        <b><?= htmlspecialchars($m['nombre']) ?></b>
                                        <div class="text-secondary small">
                                            <?= htmlspecialchars($m['especie']) ?>
                                            <?= $m['raza'] ? '· ' . htmlspecialchars($m['raza']) : '' ?>
                                            · <?= htmlspecialchars($m['sexo']) ?>
                                        </div>
                                    </div>
                                    <span class="badge text-bg-light border">#<?= (int)$m['id'] ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-secondary mb-0">Aún no tienes mascotas registradas.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="tarjeta">
                    <h2 class="fs-4 fw-bold mb-3">💉 Carnet de Vacunas</h2>
                    <?php if ($totalVacunas > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr class="text-secondary">
                                        <th>Mascota</th>
                                        <th>Vacuna</th>
                                        <th>Aplicación</th>
                                        <th>Próxima</th>
                                        <th>Lote</th>
                                        <th>Veterinaria</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vacunas as $v): ?>
                                        <tr>
                                            <td><b><?= htmlspecialchars($v['mascota']) ?></b></td>
                                            <td><?= htmlspecialchars($v['vacuna']) ?></td>
                                            <td><?= htmlspecialchars($v['fecha_aplicacion']) ?></td>
                                            <td><?= htmlspecialchars($v['proxima_dosis'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($v['lote'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($v['veterinaria'] ?? '-') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-secondary mb-0">No hay vacunas registradas aún.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
