<?php
require_once __DIR__ . '/../../CapaNegocio/EstudianteNegocio.php';
session_start();
header("Access-Control-Allow-Origin: http://localhost:5173"); // Solo tu frontend
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");
$negocio = new EstudianteNegocio();

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
    //                 echo json_encode([
    //     "Hola" => ""
    // ]);

        if (isset($_GET['id'])) {
            echo json_encode($negocio->obtenerPorId($_GET['id']));
        } else {
            echo json_encode($negocio->listar());
        }
    } elseif ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $res = $negocio->crear($data['usuario_id'], $data['codigo_estudiante'], $data['carrera'], $data['semestre']);
        echo json_encode(['success' => $res]);
    } elseif ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        $res = $negocio->actualizar($data['id'], $data['usuario_id'], $data['codigo_estudiante'], $data['carrera'], $data['semestre']);
        echo json_encode(['success' => $res]);
    } elseif ($method === 'DELETE') {
        $res = $negocio->eliminar($_GET['id'] ?? null);
        echo json_encode(['success' => $res]);
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
