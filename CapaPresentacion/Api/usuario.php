<?php
require_once __DIR__ . '/../../CapaNegocio/UsuarioNegocio.php';
session_start();

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

$negocio = new UsuarioNegocio();

try {

    $method = $_SERVER['REQUEST_METHOD'];

    /* =========================
       GET -> Listar / Obtener por ID
    ========================= */
    if ($method === 'GET') {

        if (isset($_GET['id'])) {
            echo json_encode($negocio->obtenerPorId($_GET['id']));
        } else {
            echo json_encode($negocio->listar());
        }
    }

    /* =========================
       POST -> Registrar usuario
    ========================= */
    elseif ($method === 'POST') {

        $data = json_decode(file_get_contents('php://input'), true);

        $res = $negocio->registrar(
            $data['nombre'],
            $data['email'],
            $data['password'],
            $data['rol_id'] ?? 2
        );

        echo json_encode(['success' => $res]);
    }

    /* =========================
       PUT -> Desbloquear usuario
       (porque tu negocio no tiene update general)
    ========================= */
    elseif ($method === 'PUT') {

        $data = json_decode(file_get_contents('php://input'), true);

        $res = $negocio->desbloquear($data['id']);

        echo json_encode(['success' => $res]);
    }

    /* =========================
       DELETE -> (Opcional)
       Si luego implementas eliminar
    ========================= */
    elseif ($method === 'DELETE') {
        echo json_encode([
            'success' => false,
            'error' => 'Eliminar usuario no implementado.'
        ]);
    }

} catch (Exception $e) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
