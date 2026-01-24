<?php
require_once __DIR__.'/../../CapaNegocio/NotaNegocio.php';
session_start();
header('Content-Type: application/json');

$negocio = new NotaNegocio();
$data = json_decode(file_get_contents('php://input'), true);

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            echo json_encode($negocio->obtenerPorId($_GET['id']));
        // } elseif (isset($_GET['matricula_id'])) {
        //     echo json_encode($negocio->listarPorMatricula($_GET['matricula_id']));
        } else {
            echo json_encode($negocio->listar());
        }
    } elseif ($method === 'POST') {
        $res = $negocio->crear(
            $data['matricula_id'],
            $data['nota'],
            $data['observacion']
        );
        echo json_encode(['success'=>$res]);
    } elseif ($method === 'PUT') {
        $res = $negocio->actualizar(
            $data['id'],
            $data['nota'],
            $data['observacion']
        );
        echo json_encode(['success'=>$res]);
    } elseif ($method === 'DELETE') {
        $res = $negocio->eliminar($_GET['id'] ?? null);
        echo json_encode(['success'=>$res]);
    } else {
        throw new Exception("Método no permitido");
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
