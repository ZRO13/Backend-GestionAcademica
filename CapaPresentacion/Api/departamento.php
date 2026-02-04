<?php
require_once __DIR__.'/../../CapaNegocio/DepartamentoNegocio.php';
session_start();
header("Access-Control-Allow-Origin: http://localhost:5173"); 
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

$negocio = new DepartamentoNegocio();
$data = json_decode(file_get_contents('php://input'), true);

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if($method === 'GET'){
        if(isset($_GET['id'])) echo json_encode($negocio->obtenerPorId($_GET['id']));
        elseif(isset($_GET['id_facultad'])) echo json_encode($negocio->listarPorFacultad($_GET['id_facultad']));
        else echo json_encode($negocio->listar());

    } elseif($method === 'POST'){
        $res = $negocio->crear($data['nombre'], $data['id_facultad']);
        echo json_encode(['success' => $res]);

    } elseif($method === 'PUT'){
        $res = $negocio->actualizar($data['id'], $data['nombre'], $data['id_facultad']);
        echo json_encode(['success' => $res]);

    } elseif($method === 'DELETE'){
        if(!isset($_GET['id'])) throw new Exception("ID requerido para eliminar");
        $res = $negocio->eliminar($_GET['id']);
        echo json_encode(['success' => $res]);

    } else throw new Exception("Método no permitido");

} catch(Exception $e){
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
