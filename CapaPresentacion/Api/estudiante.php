<?php
require_once __DIR__ . '/../../CapaNegocio/EstudianteNegocio.php';
require_once __DIR__ . '/../../common/PaginationDTO.php';
session_start();
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");
$negocio = new EstudianteNegocio();

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {

        if (isset($_GET['id'])) {
            echo json_encode($negocio->obtenerPorId($_GET['id']));
        } else {

            $page  = $_GET['page']  ?? 1;
            $limit = $_GET['limit'] ?? 10;

            $pagination = new Pagination($page, $limit);
            echo json_encode(
                $negocio->listarPaginado($pagination)
            );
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
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
