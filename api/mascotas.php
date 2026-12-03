<?php
// Indicamos que esta API siempre responde en formato JSON (no HTML)
header("Content-Type: application/json; charset=UTF-8");

session_start();
if (!isset($_SESSION['usuario'])) {
    http_response_code(401);
    echo json_encode(["error" => "Debes iniciar sesión primero"]);
    exit();
}

include '../conexion.php';

// Buscar el id del usuario que inició sesión
$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $_SESSION['usuario']);
$stmt->execute();
$id_usuario = (int)($stmt->get_result()->fetch_assoc()['id'] ?? 0);

// Detectar qué método HTTP llegó: GET, POST, PUT o DELETE
$metodo = $_SERVER['REQUEST_METHOD'];

// Leer el ?id=... de la URL si viene
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Leer el JSON que envían en POST o PUT
$datos = json_decode(file_get_contents("php://input"), true);
if (!is_array($datos)) {
    $datos = [];
}

switch ($metodo) {
    // 1. GET -> Consultar mascotas
    case 'GET':
        if ($id > 0) {
            $stmt = $conexion->prepare("SELECT id, nombre, especie, raza, sexo FROM mascotas WHERE id = ? AND id_usuario = ?");
            $stmt->bind_param("ii", $id, $id_usuario);
            $stmt->execute();
            $mascota = $stmt->get_result()->fetch_assoc();

            if (!$mascota) {
                http_response_code(404);
                echo json_encode(["error" => "Mascota no encontrada"]);
                break;
            }
            echo json_encode($mascota);
        } else {
            $stmt = $conexion->prepare("SELECT id, nombre, especie, raza, sexo FROM mascotas WHERE id_usuario = ? ORDER BY id DESC");
            $stmt->bind_param("i", $id_usuario);
            $stmt->execute();
            $lista = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            echo json_encode($lista);
        }
        break;

    // 2. POST -> Crear una mascota nueva
    case 'POST':
        $nombre = trim($datos['nombre'] ?? '');
        $especie = $datos['especie'] ?? '';
        $raza = trim($datos['raza'] ?? '');
        $sexo = $datos['sexo'] ?? 'desconocido';

        if ($nombre === '' || $especie === '') {
            http_response_code(400);
            echo json_encode(["error" => "Falta nombre o especie"]);
            break;
        }

        $stmt = $conexion->prepare("INSERT INTO mascotas (id_usuario, nombre, especie, raza, sexo) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $id_usuario, $nombre, $especie, $raza, $sexo);
        $stmt->execute();

        http_response_code(201); // 201 = Creado
        echo json_encode([
            "mensaje" => "Mascota creada correctamente",
            "mascota" => [
                "id" => $conexion->insert_id,
                "nombre" => $nombre,
                "especie" => $especie,
                "raza" => $raza,
                "sexo" => $sexo
            ]
        ]);
        break;

    // 3. PUT -> Actualizar una mascota existente (?id=...)
    case 'PUT':
        $nombre = trim($datos['nombre'] ?? '');
        $especie = $datos['especie'] ?? '';
        $raza = trim($datos['raza'] ?? '');
        $sexo = $datos['sexo'] ?? 'desconocido';

        if ($id <= 0 || $nombre === '' || $especie === '') {
            http_response_code(400);
            echo json_encode(["error" => "Debes enviar ?id= y los campos nombre y especie"]);
            break;
        }

        // Verificar que la mascota exista y sea de este usuario
        $check = $conexion->prepare("SELECT id FROM mascotas WHERE id = ? AND id_usuario = ?");
        $check->bind_param("ii", $id, $id_usuario);
        $check->execute();
        if (!$check->get_result()->fetch_assoc()) {
            http_response_code(404);
            echo json_encode(["error" => "Mascota no encontrada"]);
            break;
        }

        $stmt = $conexion->prepare("UPDATE mascotas SET nombre = ?, especie = ?, raza = ?, sexo = ? WHERE id = ? AND id_usuario = ?");
        $stmt->bind_param("ssssii", $nombre, $especie, $raza, $sexo, $id, $id_usuario);
        $stmt->execute();

        echo json_encode([
            "mensaje" => "Mascota actualizada correctamente",
            "id" => $id
        ]);
        break;

    // 4. DELETE -> Eliminar una mascota (?id=...)
    case 'DELETE':
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["error" => "Debes enviar ?id= en la URL"]);
            break;
        }

        $stmt = $conexion->prepare("DELETE FROM mascotas WHERE id = ? AND id_usuario = ?");
        $stmt->bind_param("ii", $id, $id_usuario);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            http_response_code(404);
            echo json_encode(["error" => "Mascota no encontrada"]);
            break;
        }

        echo json_encode([
            "mensaje" => "Mascota eliminada correctamente",
            "id" => $id
        ]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Método HTTP no permitido"]);
        break;
}
?>
