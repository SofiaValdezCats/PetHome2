<?php
include 'sesion.php';

$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'];

// Traer las mascotas del usuario
$stmt = $conexion->prepare("SELECT id, nombre, especie, raza, sexo FROM mascotas WHERE id_usuario = ? ORDER BY id DESC");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$mascotas = $stmt->get_result();

// Traer las vacunas de sus mascotas
$stmt = $conexion->prepare("
    SELECT mascotas.nombre AS mascota, vacunas.nombre AS vacuna, vacunas.fecha_aplicacion, vacunas.veterinaria
    FROM vacunas
    INNER JOIN mascotas ON vacunas.id_mascota = mascotas.id
    WHERE mascotas.id_usuario = ?
    ORDER BY vacunas.fecha_aplicacion DESC
");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$vacunas = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PetHome - Dashboard</title>
    <style>
        body { background-color: #fdf8ee; font-family: Arial, sans-serif; color: #222; margin: 0; padding: 40px 16px; }
        .formulario { margin: 0 auto; background-color: #fff; border-radius: 20px; padding: 36px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .formulario h2, .formulario h3 { margin-top: 0; }
        .formulario input, .formulario select { padding: 10px; border: 1px solid #ddd; border-radius: 10px; }
        .formulario a { color: #1a7f5a; font-weight: bold; text-decoration: none; }
    </style>
    <link rel="stylesheet" href="tablas.css">
    <style>
        .cabecera {
            border-bottom: 1px solid #eee;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .menu {
            margin-top: 10px;
        }
        .resumen {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }
        .caja {
            flex: 1;
            background-color: #fdf8ee;
            border: 1px solid #e8d9b5;
            border-radius: 12px;
            padding: 14px;
            text-align: center;
        }
        .caja b {
            display: block;
            font-size: 24px;
            margin-top: 4px;
        }
        .fila-rapida {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 12px 0;
        }
        .fila-rapida input,
        .fila-rapida select {
            flex: 1;
            min-width: 120px;
        }
    </style>
</head>
<body>
    <div class="formulario">
        <!-- Parte superior del panel -->
        <div class="cabecera">
            <h2>🐾 PetHome</h2>
            <p>Bienvenido, <b><?= htmlspecialchars($usuario) ?></b> (rol: <b><?= htmlspecialchars($rol) ?></b>)</p>

            <div class="menu">
                <a class="btn" href="mascotas.php">🐶 Mis mascotas</a>
                <a class="btn" href="reporte.php">📊 Reporte de vacunas</a>
                <a class="btn" href="datos.php">👤 Datos personales</a>
                <a class="btn btn-rojo" href="logout.php">Cerrar sesión</a>
            </div>
        </div>

        <!-- Resumen rápido -->
        <div class="resumen">
            <div class="caja">
                <span>Mascotas registradas</span>
                <b id="total-mascotas"><?= $mascotas->num_rows ?></b>
            </div>
            <div class="caja">
                <span>Vacunas registradas</span>
                <b><?= $vacunas->num_rows ?></b>
            </div>
        </div>

        <!-- Agregar mascota en vivo usando fetch() a api/mascotas.php -->
        <h3>🐶 Mis mascotas (en vivo con API)</h3>
        <form id="form-rapido" onsubmit="agregarMascotaEnVivo(event)">
            <div class="fila-rapida">
                <input type="text" id="rapido-nombre" placeholder="Nombre de la mascota" required>
                <select id="rapido-especie">
                    <option value="perro">Perro</option>
                    <option value="gato">Gato</option>
                    <option value="ave">Ave</option>
                    <option value="conejo">Conejo</option>
                    <option value="otro">Otro</option>
                </select>
                <input type="text" id="rapido-raza" placeholder="Raza (opcional)">
                <select id="rapido-sexo">
                    <option value="macho">Macho</option>
                    <option value="hembra">Hembra</option>
                    <option value="desconocido">No sé</option>
                </select>
            </div>
            <button type="submit" class="btn">+ Agregar sin recargar</button>
            <span id="estado-api" style="margin-left: 8px; font-size: 13px;"></span>
        </form>

        <!-- Tabla de mascotas -->
        <table>
            <thead>
                <tr>
                    <th>Nombre</th><th>Especie</th><th>Raza</th><th>Sexo</th><th>Opciones</th>
                </tr>
            </thead>
            <tbody id="tabla-mascotas">
                <?php if ($mascotas->num_rows > 0): ?>
                    <?php while ($m = $mascotas->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($m['nombre']) ?></b></td>
                        <td><?= htmlspecialchars($m['especie']) ?></td>
                        <td><?= htmlspecialchars($m['raza'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($m['sexo']) ?></td>
                        <td>
                            <a class="btn" href="vacunas.php?id=<?= $m['id'] ?>">💉 Vacunas</a>
                            <a class="btn" href="editar.php?id=<?= $m['id'] ?>">✏️ Editar</a>
                            <button type="button" class="btn btn-rojo" onclick="eliminarEnVivo(<?= $m['id'] ?>)">🗑️ Eliminar</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">Todavía no has registrado mascotas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <hr>

        <!-- Tabla de vacunas -->
        <h3>💉 Vacunas registradas</h3>
        <?php if ($vacunas->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Mascota</th><th>Vacuna</th><th>Aplicación</th><th>Veterinaria</th>
                </tr>
                <?php while ($v = $vacunas->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($v['mascota']) ?></td>
                    <td><?= htmlspecialchars($v['vacuna']) ?></td>
                    <td><?= htmlspecialchars($v['fecha_aplicacion']) ?></td>
                    <td><?= htmlspecialchars($v['veterinaria'] ?? '-') ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No hay vacunas registradas aún.</p>
        <?php endif; ?>
    </div>

    <script>
        function escaparHTML(texto) {
            const div = document.createElement('div');
            div.textContent = texto ?? '';
            return div.innerHTML;
        }

        async function recargarTabla() {
            const res = await fetch('api/mascotas.php');
            const lista = await res.json();
            const tbody = document.getElementById('tabla-mascotas');
            document.getElementById('total-mascotas').textContent = lista.length;

            if (lista.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">Todavía no has registrado mascotas.</td></tr>';
                return;
            }

            tbody.innerHTML = lista.map(m => `
                <tr>
                    <td><b>${escaparHTML(m.nombre)}</b></td>
                    <td>${escaparHTML(m.especie)}</td>
                    <td>${escaparHTML(m.raza || '-')}</td>
                    <td>${escaparHTML(m.sexo)}</td>
                    <td>
                        <a class="btn" href="vacunas.php?id=${m.id}">💉 Vacunas</a>
                        <a class="btn" href="editar.php?id=${m.id}">✏️ Editar</a>
                        <button type="button" class="btn btn-rojo" onclick="eliminarEnVivo(${m.id})">🗑️ Eliminar</button>
                    </td>
                </tr>
            `).join('');
        }

        async function agregarMascotaEnVivo(e) {
            e.preventDefault();
            const estado = document.getElementById('estado-api');
            const datos = {
                nombre: document.getElementById('rapido-nombre').value,
                especie: document.getElementById('rapido-especie').value,
                raza: document.getElementById('rapido-raza').value,
                sexo: document.getElementById('rapido-sexo').value
            };

            const res = await fetch('api/mascotas.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datos)
            });

            if (res.ok) {
                document.getElementById('form-rapido').reset();
                estado.textContent = '✅ Guardado en vivo (POST 201)';
                await recargarTabla();
            } else {
                const err = await res.json();
                estado.textContent = '❌ ' + (err.error || 'Error');
            }
        }

        async function eliminarEnVivo(id) {
            if (!confirm('¿Eliminar esta mascota?')) return;
            const res = await fetch('api/mascotas.php?id=' + id, { method: 'DELETE' });
            if (res.ok) {
                document.getElementById('estado-api').textContent = '🗑️ Eliminada en vivo (DELETE 200)';
                await recargarTabla();
            }
        }
    </script>
</body>
</html>
