<?php
include 'sesion.php';

$stmt = $conexion->prepare("
    SELECT m.nombre AS mascota, m.especie, v.nombre AS vacuna, v.fecha_aplicacion, v.lote, v.veterinaria
    FROM vacunas v
    INNER JOIN mascotas m ON v.id_mascota = m.id
    WHERE m.id_usuario = ?
    ORDER BY v.fecha_aplicacion DESC
");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$lista = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Vacunas</title>
    <style>
        body { background-color: #fdf8ee; font-family: Arial, sans-serif; color: #222; margin: 0; padding: 40px 16px; }
        .formulario { margin: 0 auto; background-color: #fff; border-radius: 20px; padding: 36px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .formulario h2 { margin-top: 0; }
        .formulario a { color: #1a7f5a; font-weight: bold; text-decoration: none; }
    </style>
    <link rel="stylesheet" href="tablas.css">
</head>
<body>
    <div class="formulario">
        <h2>📊 Reporte de Vacunas</h2>

        <?php if ($lista->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Mascota</th><th>Especie</th><th>Vacuna</th><th>Aplicación</th><th>Lote</th><th>Veterinaria</th>
                </tr>
                <?php while ($r = $lista->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($r['mascota']) ?></td>
                    <td><?= htmlspecialchars($r['especie']) ?></td>
                    <td><?= htmlspecialchars($r['vacuna']) ?></td>
                    <td><?= htmlspecialchars($r['fecha_aplicacion']) ?></td>
                    <td><?= htmlspecialchars($r['lote'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['veterinaria'] ?? '-') ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
            <p><button type="button" class="btn" onclick="window.print()">🖨️ Imprimir reporte</button></p>
        <?php else: ?>
            <p>No hay vacunas registradas todavía.</p>
        <?php endif; ?>

        <p><a href="mascotas.php">Volver a mascotas</a> | <a href="logout.php">Cerrar sesión</a></p>
    </div>
</body>
</html>
